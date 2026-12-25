<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Role;
use App\Services\GeoLocationDirectory;
use App\Support\AdminAccess;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class GeoLocationFormsTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(?array $permissions = null): void
    {
        $role = new Role();
        $role->role = 'Temporary geo forms check';
        $role->permissions = json_encode($permissions ?? AdminAccess::validPermissions());
        $role->save();
        $admin = new Admin();
        $admin->name = 'Temporary geo forms check';
        $admin->email = 'geo-forms-'.bin2hex(random_bytes(8)).'@example.test';
        $admin->password = 'unused-no-login';
        $admin->role = $role->id;
        $admin->save();
        $this->actingAs($admin, 'admin');
    }

    private function hierarchy(): array
    {
        $items = [];
        foreach (['province'=>'99', 'district'=>'9901', 'commune'=>'990101', 'village'=>'99010101'] as $type => $code) {
            $level = GeoLocationDirectory::LEVELS[$type];
            $payload = ['type'=>$type, 'code'=>$code, 'name_en'=>'Created '.$type, 'name_km'=>'ឈ្មោះសាកល្បង'];
            if ($level['parent']) $payload['parent_code'] = $items[$level['parent']]->code;
            $this->post(route('admin.geo.'.$type.'.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
            $items[$type] = DB::table($level['table'])->where('code', $code)->sole();
        }
        return $items;
    }

    public function test_all_four_forms_create_a_hierarchy_used_by_existing_posting_dropdowns(): void
    {
        $this->admin();
        foreach (array_keys(GeoLocationDirectory::LEVELS) as $type) {
            $this->get(route('admin.geo.'.$type.'.create'))->assertOk()
                ->assertSee('Create Geo Location')->assertSee('name="name_en"', false)->assertSee('name="name_km"', false)
                ->assertSee('geo-location-form.js')->assertDontSee('Update via Excel')->assertDontSee('name="file"', false);
        }
        $items = $this->hierarchy();
        $this->get('/admin/geo-locations?province=99')->assertOk()->assertViewHas('locations', fn($rows)=>$rows->total() === 4)
            ->assertSee('Created village')->assertSee('Create New')->assertDontSee('Update via Excel');
        foreach (['district'=>'province', 'commune'=>'district', 'village'=>'commune'] as $type => $parent) {
            $this->getJson(route('admin.geo-locations.parents', ['type'=>$type, 'q'=>$items[$parent]->code]))->assertOk()
                ->assertJsonFragment(['id'=>$items[$parent]->code]);
        }
        $this->getJson('/get-districts/99')->assertOk()->assertJsonFragment(['code'=>'9901', 'name'=>'Created district']);
        $this->getJson('/get-communes/9901')->assertOk()->assertJsonFragment(['code'=>'990101', 'name'=>'Created commune']);
        $this->withSession(['locale'=>'km'])->getJson('/get-villages/990101')->assertOk()->assertJsonFragment(['code'=>'99010101', 'name'=>'ឈ្មោះសាកល្បង']);
    }

    public function test_edits_preserve_location_identity_hierarchy_images_and_listing_references(): void
    {
        $this->admin();
        $items = $this->hierarchy();
        DB::table('provinces')->where('id', $items['province']->id)->update(['image'=>'preserved-province.jpg']);
        $listing = ['title_en'=>'Preserved geo rental', 'province'=>'99', 'district'=>'9901', 'commune'=>'990101', 'village'=>'99010101', 'price'=>'456.78', 'latitude'=>11.5, 'longitude'=>104.9];
        $ids = [];
        foreach (['properties', 'other_rentals'] as $table) {
            $ids[$table] = DB::table($table)->insertGetId($listing + ['slug'=>'geo-preserved-'.bin2hex(random_bytes(8))]);
        }
        $before = [];
        foreach ($ids as $table=>$id) $before[$table] = DB::table($table)->where('id', $id)->first();
        foreach ($items as $type=>$item) {
            $level = GeoLocationDirectory::LEVELS[$type];
            $this->get(route('admin.geo.'.$type.'.edit', $item->id))->assertOk()->assertSee('Edit Geo Location');
            $payload = ['type'=>$type, 'code'=>$item->code, 'name_en'=>'Updated '.$type, 'name_km'=>'ឈ្មោះថ្មី'];
            if ($level['parent']) $payload['parent_code'] = $item->{$level['column']};
            $this->put(route('admin.geo.'.$type.'.update', $item->id), $payload)->assertRedirect()->assertSessionHasNoErrors();
            $updated = DB::table($level['table'])->where('id', $item->id)->sole();
            $this->assertSame($item->code, $updated->code);
            $this->assertSame('Updated '.$type, $updated->name_en);
            if ($level['parent']) $this->assertSame($item->{$level['column']}, $updated->{$level['column']});
        }
        $this->assertSame('preserved-province.jpg', DB::table('provinces')->where('id', $items['province']->id)->value('image'));
        foreach ($ids as $table=>$id) $this->assertEquals($before[$table], DB::table($table)->where('id', $id)->first());
        $this->getJson('/get-villages/990101')->assertOk()->assertJsonFragment(['code'=>'99010101', 'name'=>'Updated village']);
        $this->put(route('admin.geo.village.update', $items['village']->id), ['type'=>'village', 'code'=>'99010102', 'name_en'=>'Attempted move', 'parent_code'=>'120110'])
            ->assertSessionHasErrors(['code', 'parent_code']);
        $this->assertSame('Updated village', DB::table('villages')->where('id', $items['village']->id)->value('name_en'));
    }

    public function test_invalid_duplicate_or_wrong_parent_codes_are_rejected_before_writing(): void
    {
        $this->admin();
        $items = $this->hierarchy();
        $before = DB::table('districts')->count();
        foreach ([['code'=>'9901', 'parent_code'=>'99', 'error'=>'code'], ['code'=>'9802', 'parent_code'=>'99', 'error'=>'code'],
            ['code'=>'9902', 'parent_code'=>'990101', 'error'=>'parent_code'], ['code'=>'abc', 'parent_code'=>'99', 'error'=>'code'],
            ['code'=>'99022', 'parent_code'=>'99', 'error'=>'code']] as $input) {
            $this->post(route('admin.geo.district.store'), ['type'=>'district', 'name_en'=>'Invalid district'] + $input)->assertSessionHasErrors($input['error']);
        }
        $this->assertSame($before, DB::table('districts')->count());
        $this->post(route('admin.geo.province.store'), ['type'=>'province', 'code'=>'9', 'name_en'=>'Padded province'])->assertSessionHasErrors('code');
        // 09 already exists, so the normalized value must be rejected as a duplicate.
    }

    public function test_view_only_permissions_do_not_grant_create_or_edit_and_legacy_manage_grants_still_work(): void
    {
        $this->admin();
        $items = $this->hierarchy();
        $this->admin(['districts.view']);
        $this->get('/admin/geo-locations')->assertOk()->assertDontSee('Create New')->assertDontSee('class="adm-geo-edit"', false);
        $this->get(route('admin.geo.district.create'))->assertRedirect(route('admin.dashboard'));
        $this->post(route('admin.geo.district.store'), [])->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.geo.district.edit', $items['district']->id))->assertRedirect(route('admin.dashboard'));
        $this->put(route('admin.geo.district.update', $items['district']->id), [])->assertRedirect(route('admin.dashboard'));
        $this->getJson(route('admin.geo-locations.parents', ['type'=>'province']))->assertForbidden();
        $this->admin(['districts.view', 'districts.create']);
        $this->get(route('admin.geo.district.create'))->assertOk()->assertViewHas('types', ['district']);
        $this->getJson(route('admin.geo-locations.parents', ['type'=>'district', 'q'=>'99']))->assertOk()->assertJsonFragment(['id'=>'99']);
        $this->get(route('admin.geo.province.create'))->assertRedirect(route('admin.dashboard'));
        $this->admin(['Manage Provinces']);
        foreach (array_keys($items) as $type) $this->get(route('admin.geo.'.$type.'.create'))->assertOk();
    }

    public function test_excel_endpoints_are_removed_and_old_directory_links_open_the_unified_list(): void
    {
        $this->admin();
        foreach (['districts', 'communes', 'villages'] as $table) {
            $this->get('/admin/'.$table.'-template')->assertNotFound();
            $this->post('/admin/'.$table.'-template', [])->assertNotFound();
            $this->assertNull(app('router')->getRoutes()->getByName('admin.'.$table.'-template'));
            $type = rtrim($table, 's');
            $this->get('/admin/manage-'.$table)->assertRedirect(route('admin.geo-locations', ['type'=>$type]));
        }
        $this->get('/admin/manage-province')->assertRedirect(route('admin.geo-locations', ['type'=>'province']));
    }

    public function test_parent_search_is_paginated_and_searches_khmer_names_and_codes(): void
    {
        $this->admin();
        DB::table('provinces')->insert(['code'=>'99', 'name_en'=>'Parent search province']);
        for ($i=1; $i<=51; $i++) DB::table('districts')->insert(['code'=>'99'.str_pad($i, 2, '0', STR_PAD_LEFT), 'name_en'=>'Paged parent '.$i, 'name_km'=>'ស្រុកសាកល្បង', 'province_code'=>'99']);
        $this->getJson(route('admin.geo-locations.parents', ['type'=>'commune', 'q'=>'PAGED PARENT']))->assertOk()->assertJsonCount(50, 'results')->assertJsonPath('pagination.more', true);
        $this->getJson(route('admin.geo-locations.parents', ['type'=>'commune', 'q'=>'Paged parent', 'page'=>2]))->assertOk()->assertJsonCount(1, 'results')->assertJsonPath('pagination.more', false);
        $this->withSession(['locale'=>'km'])->getJson(route('admin.geo-locations.parents', ['type'=>'commune', 'q'=>'ស្រុកសាកល្បង']))->assertOk()->assertJsonCount(50, 'results');
    }

    public function test_province_photos_use_the_existing_upload_directory(): void
    {
        $this->admin();
        $original = public_path();
        $temporary = sys_get_temp_dir().'/dcx-geo-image-'.bin2hex(random_bytes(8));
        mkdir($temporary, 0700, true);
        try {
            app()->usePublicPath($temporary);
            try {
                $this->post(route('admin.geo.province.store'), ['type'=>'province', 'code'=>'99', 'name_en'=>'Photo province', 'image'=>UploadedFile::fake()->image('province.png')])->assertSessionHasNoErrors();
            } finally { app()->usePublicPath($original); }
            $province = DB::table('provinces')->where('code', '99')->sole();
            $this->assertFileExists($temporary.'/uploads/Province/'.$province->image);
            $this->get(route('admin.geo.province.edit', $province->id))->assertOk()->assertSee(asset('uploads/Province/'.$province->image), false);
        } finally { app()->usePublicPath($original); File::deleteDirectory($temporary); }
    }
}
