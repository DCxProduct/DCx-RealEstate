<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Role;
use App\Services\CandidateGeoImporter;
use App\Support\AdminAccess;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GeoLocationsTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(array $permissions): void
    {
        $role = new Role();
        $role->role = 'Geo test'; $role->permissions = json_encode($permissions); $role->save();
        $admin = new Admin();
        $admin->name = 'Geo test'; $admin->email = 'geo-'.bin2hex(random_bytes(6)).'@example.test';
        $admin->password = 'unused'; $admin->role = $role->id; $admin->save();
        $this->actingAs($admin, 'admin');
    }

    private function source(): array
    {
        return [
            ['id'=>1,'type'=>'province','code'=>'99','parent_id'=>null,'name_en'=>'Geo audit province','name_kh'=>'ខេត្តសាកល្បង','is_active'=>true],
            ['id'=>2,'type'=>'district','code'=>'9901','parent_id'=>1,'name_en'=>'Geo audit district','name_kh'=>'ស្រុកសាកល្បង','is_active'=>true],
            ['id'=>3,'type'=>'commune','code'=>'990101','parent_id'=>2,'name_en'=>'Geo audit commune','name_kh'=>'ឃុំសាកល្បង','is_active'=>true],
            ['id'=>4,'type'=>'village','code'=>'99010101','parent_id'=>3,'name_en'=>'Geo audit village','name_kh'=>'ភូមិសាកល្បង','is_active'=>true],
        ];
    }

    public function test_one_menu_opens_the_combined_searchable_hierarchy(): void
    {
        $this->admin(AdminAccess::validPermissions());
        app(CandidateGeoImporter::class)->import($this->source(), true);
        $response = $this->get('/admin/geo-locations?q=Geo%20audit')->assertOk()
            ->assertViewHas('locations', fn ($rows) => $rows->total() === 4)
            ->assertSee('Geo audit province')->assertSee('Geo audit village');
        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
        $xpath = new DOMXPath($document);
        $this->assertSame(1, $xpath->query('//*[@id="admin-sidebar"]//a[@data-geo-workspace]')->length);
        foreach (['manage-province','manage-districts','manage-communes','manage-villages'] as $path) {
            $this->assertSame(0, $xpath->query('//*[@id="admin-sidebar"]//a[contains(@href,"/'.$path.'")]')->length);
        }
        foreach (['province'=>4,'district'=>3,'commune'=>2,'village'=>1] as $type=>$count) {
            $code = ['province'=>'99','district'=>'9901','commune'=>'990101','village'=>'99010101'][$type];
            $this->get('/admin/geo-locations?'.$type.'='.$code)->assertOk()
                ->assertViewHas('locations', fn ($rows) => $rows->total() === $count);
        }
        $this->get('/admin/geo-locations?q=GEO%20AUDIT&type=village')->assertOk()
            ->assertViewHas('locations', fn ($rows) => $rows->total() === 1);
        $this->withSession(['locale'=>'km'])->get('/admin/geo-locations?province=99')->assertOk()->assertSee('ខេត្តសាកល្បង')->assertSee('ភូមិសាកល្បង');
    }

    public function test_existing_module_permissions_still_limit_rows_and_updates(): void
    {
        $this->admin(['districts.view']);
        $this->get('/admin/geo-locations')->assertOk()
            ->assertViewHas('types', ['district'])
            ->assertViewHas('locations', fn ($rows) => $rows->every(fn ($row) => $row->type === 'district'))
            ->assertDontSee('Update via Excel')->assertDontSee(route('admin.manage-province'));
        $this->getJson('/admin/geo-locations?type=province')->assertUnprocessable();
        $this->post('/admin/districts-template')->assertNotFound();
        $this->admin(['plans.view']);
        $this->get('/admin/geo-locations')->assertForbidden();
    }

    public function test_import_preserves_existing_identity_images_relationships_and_listing_data(): void
    {
        $id = DB::table('provinces')->insertGetId(['code'=>'99','name_en'=>'Old province','name_km'=>'Old Khmer','image'=>'original.jpg']);
        $legacy = DB::table('districts')->insertGetId(['code'=>'9999','province_code'=>'99','name_en'=>'Legacy district']);
        $listingId = DB::table('properties')->insertGetId(['slug'=>'geo-'.bin2hex(random_bytes(6)),'title_en'=>'Preserved rental','price'=>'456.78','province'=>'99','district'=>'9999','latitude'=>11.5,'longitude'=>104.9]);
        $before = DB::table('properties')->where('id',$listingId)->first();
        $importer = app(CandidateGeoImporter::class);
        $preview = $importer->import($this->source());
        $this->assertSame('Old province', DB::table('provinces')->where('id',$id)->value('name_en'));
        $this->assertSame(1, $preview['levels']['provinces']['updated_names']);
        $report = $importer->import($this->source(), true);
        $province = DB::table('provinces')->where('id',$id)->first();
        $this->assertSame('99', $province->code);
        $this->assertSame('original.jpg', $province->image);
        $this->assertSame('Geo audit province', $province->name_en);
        $this->assertTrue(DB::table('districts')->where('id',$legacy)->where('province_code','99')->exists());
        $this->assertEquals($before, DB::table('properties')->where('id',$listingId)->first());
        $again = $importer->import($this->source(), true);
        foreach ($again['levels'] as $level) {
            $this->assertSame(0, $level['inserted']); $this->assertSame(0, $level['updated_names']);
        }
        $this->get('/get-districts/99')->assertOk()->assertJsonFragment(['code'=>'9901','name'=>'Geo audit district']);
        $this->get('/get-communes/9901')->assertOk()->assertJsonFragment(['code'=>'990101','name'=>'Geo audit commune']);
        $this->withSession(['locale'=>'km'])->get('/get-villages/990101')->assertOk()->assertJsonFragment(['code'=>'99010101','name'=>'ភូមិសាកល្បង']);
    }

    public function test_inactive_candidate_locations_and_descendants_are_not_added(): void
    {
        $rows = $this->source(); $rows[2]['is_active'] = false;
        $result = app(CandidateGeoImporter::class)->import($rows, true);
        $this->assertSame(2, $result['skipped_inactive_or_parent']);
        $this->assertFalse(DB::table('communes')->where('code','990101')->exists());
        $this->assertFalse(DB::table('villages')->where('code','99010101')->exists());
    }

    public function test_invalid_hierarchy_is_rejected_before_any_changes(): void
    {
        $rows = $this->source(); $rows[3]['parent_id'] = 1;
        $before = DB::table('provinces')->count();
        try {
            app(CandidateGeoImporter::class)->import($rows, true);
            $this->fail('Invalid hierarchy should not import.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('parent hierarchy', $e->getMessage());
        }
        $this->assertSame($before, DB::table('provinces')->count());
    }
}
