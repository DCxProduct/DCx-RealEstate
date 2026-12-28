<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Plan;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminAccess;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DownloadsRemovalTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): Admin
    {
        $role = new Role();
        $role->role = 'Downloads removal check';
        $role->permissions = json_encode(array_merge(AdminAccess::validPermissions(), ['Manage Downloads', 'downloads.view', 'downloads.update']));
        $role->save();
        $admin = new Admin();
        $admin->name = 'Downloads removal check';
        $admin->email = 'downloads-check-'.bin2hex(random_bytes(8)).'@example.test';
        $admin->password = 'unused-no-login';
        $admin->role = $role->id;
        $admin->save();
        return $admin;
    }

    private function member(): User
    {
        return User::create(['name'=>'Downloads removal check', 'email'=>'downloads-member-'.bin2hex(random_bytes(8)).'@example.test', 'password'=>'unused-no-login', 'status'=>'active']);
    }

    private function assertRemovedUrls(): void
    {
        foreach (['/admin/manage-downloads', '/admin/create-download', '/admin/edit-download/999999999', '/admin/delete-download/999999999', '/user/view-downloads'] as $url) {
            $this->get($url)->assertNotFound();
        }
        foreach (['/admin/add-download', '/admin/update-download'] as $url) {
            $this->post($url, [])->assertNotFound();
        }
    }

    public function test_download_pages_and_urls_are_removed_for_guests_admins_and_members(): void
    {
        $before = DB::table('downloads')->count();
        $this->assertArrayNotHasKey('downloads', AdminAccess::modules());
        foreach (['admin.manage-downloads', 'admin.create-download', 'admin.add-download', 'admin.edit-download', 'admin.update-download', 'admin.delete-download', 'user.view-downloads'] as $name) {
            $this->assertNull(app('router')->getRoutes()->getByName($name));
        }
        $this->assertRemovedUrls();
        $this->actingAs($this->admin(), 'admin');
        $this->assertRemovedUrls();
        $this->get(route('admin.dashboard'))->assertOk()->assertDontSee('/admin/manage-downloads', false);
        $this->get(route('admin.add-role'))->assertOk()->assertDontSee('Manage Downloads')->assertDontSee('downloads.view');
        $this->actingAs($this->member(), 'web');
        $this->assertRemovedUrls();
        $this->get(route('user.dashboard'))->assertOk()->assertDontSee('/user/view-downloads', false);
        $this->get(route('user.membership'))->assertOk()->assertDontSee('View Downloads');
        $this->assertSame($before, DB::table('downloads')->count());
    }

    public function test_plans_can_be_created_and_updated_without_download_controls_or_changes_to_existing_flags(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $this->get(route('admin.add-plan'))->assertOk()->assertDontSee('name="access_downloads"', false)->assertDontSee('name="access_affiliates"', false);
        $payload = ['title_en'=>'Plan check '.bin2hex(random_bytes(6)), 'title_km'=>'Plan check', 'monthly_price'=>'12.50', 'yearly_price'=>'125.00',
            'allowed_properties'=>'7', 'get_market_price'=>'yes', 'social_media_boost'=>'no', 'enable_trial'=>'no', 'status'=>'on'];
        $this->post(route('admin.insert-plan'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $plan = Plan::where('title_en', $payload['title_en'])->sole();
        $plan->access_downloads = 'yes';
        $plan->access_affiliates = 'yes';
        $plan->save();
        $before = $plan->fresh()->getAttributes();
        $this->get(route('admin.edit-plan', $plan->id))->assertOk()->assertDontSee('name="access_downloads"', false)->assertDontSee('name="access_affiliates"', false);
        $this->get(route('admin.manage-plans'))->assertOk()->assertDontSee('Access Downloads')->assertDontSee('Access Affiliates');
        $this->post(route('admin.update-plan'), $payload + ['plan'=>$plan->id])->assertRedirect()->assertSessionHasNoErrors();
        $after = $plan->fresh()->getAttributes();
        foreach (['monthly_price', 'yearly_price', 'allowed_properties', 'get_market_price', 'social_media_boost', 'access_affiliates', 'enable_trial', 'status', 'access_downloads'] as $field) {
            $this->assertSame($before[$field], $after[$field], $field);
        }
    }

    public function test_affiliate_pages_and_urls_are_removed_for_guests_admins_and_members(): void
    {
        $before = DB::table('affiliate_services')->count();
        $this->assertArrayNotHasKey('affiliates', AdminAccess::modules());
        foreach (['admin.affiliate-services', 'admin.create-affiliate-service', 'admin.add-affiliate-service', 'admin.edit-affiliate-service', 'admin.update-affiliate-service', 'admin.delete-affiliate-service', 'user.view-affiliates'] as $name) {
            $this->assertNull(app('router')->getRoutes()->getByName($name));
        }
        $check = function () {
            foreach (['/admin/affiliate-services', '/admin/create-affiliate-service', '/admin/edit-affiliate-service/999999999', '/admin/delete-affiliate-service/999999999', '/user/view-affiliates'] as $url) {
                $this->get($url)->assertNotFound();
            }
            foreach (['/admin/add-affiliate-service', '/admin/update-affiliate-service'] as $url) {
                $this->post($url, [])->assertNotFound();
            }
        };
        $check();
        $admin = $this->admin();
        $role = $admin->roleRelation;
        $role->permissions = json_encode(array_merge(AdminAccess::validPermissions(), ['Manage Affiliates', 'affiliates.view', 'affiliates.update']));
        $role->save();
        $this->actingAs($admin, 'admin');
        $check();
        $this->get(route('admin.add-role'))->assertOk()->assertDontSee('Manage Affiliates')->assertDontSee('affiliates.view');
        $this->actingAs($this->member(), 'web');
        $check();
        $this->get(route('user.membership'))->assertOk()->assertDontSee('View Affiliates');
        $this->assertSame($before, DB::table('affiliate_services')->count());
    }
}
