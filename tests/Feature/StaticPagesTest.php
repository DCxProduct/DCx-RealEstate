<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Role;
use App\Support\AdminAccess;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StaticPagesTest extends TestCase
{
    use DatabaseTransactions;

    private function assertRetiredUrls(): void
    {
        foreach (['/admin/manage-pages', '/admin/add-page', '/admin/edit-page/terms-conditions', '/admin/edit-content/en/3', '/admin/edit-content/km/3', '/admin/delete-page/3', '/admin/activate-page/3', '/admin/deactivate-page/3'] as $url) {
            $this->get($url)->assertNotFound();
        }
        foreach (['/admin/update-page', '/admin/update-content', '/admin/submit-page'] as $url) {
            $this->post($url, ['page_id'=>3, 'content'=>'Should never be saved'])->assertNotFound();
        }
    }

    public function test_page_management_and_editor_are_removed_even_with_stored_permissions(): void
    {
        $before = DB::table('pages')->orderBy('id')->get()->toJson();
        $this->assertArrayNotHasKey('pages', AdminAccess::modules());
        $this->assertRetiredUrls();
        $role = new Role();
        $role->role = 'Retired page editor check';
        $role->permissions = json_encode(array_merge(AdminAccess::validPermissions(), ['Manage Pages', 'pages.view', 'pages.create', 'pages.update', 'pages.delete']));
        $role->save();
        $admin = new Admin();
        $admin->name = 'Static pages check';
        $admin->email = 'static-pages-'.bin2hex(random_bytes(6)).'@example.test';
        $admin->password = 'unused';
        $admin->role = $role->id;
        $admin->save();
        $this->actingAs($admin, 'admin');
        $this->assertRetiredUrls();
        $this->get('/admin/dashboard')->assertOk()->assertDontSee('/admin/manage-pages', false);
        $this->get('/admin/add-role')->assertOk()->assertDontSee('Manage Pages')->assertDontSee('pages.view');
        $this->assertSame($before, DB::table('pages')->orderBy('id')->get()->toJson());
        foreach (['manage-pages','add-page','submit-page','edit-page','edit-content','update-content','update-page','delete-page','activate-page','deactivate-page'] as $name) {
            $this->assertNull(app('router')->getRoutes()->getByName('admin.'.$name));
        }
    }

    public function test_public_content_is_static_in_both_languages_and_preserves_existing_layout(): void
    {
        DB::table('pages')->update(['description_en'=>'Retired English content marker', 'description_km'=>'Retired Khmer content marker', 'status'=>'inactive']);
        foreach (['en','km'] as $locale) {
            $this->withSession(['locale'=>$locale]);
            foreach (['/terms','/privacy-policy','/about','/contact'] as $path) {
                $this->get($path)->assertOk()->assertDontSee('Retired English content marker')->assertDontSee('Retired Khmer content marker')
                    ->assertDontSee('main/css/frontend-ui.css', false)->assertDontSee('contents.about');
            }
            $terms = $this->get('/terms')->assertOk()->assertSee(__('site_pages.terms.title'))
                ->assertSee(__('site_pages.terms.sections.5.0'))->assertSee('href="'.route('main.contact').'"',false)
                ->assertSee('href="'.route('main.privacy-policy').'"',false)->assertDontSee('Vivamus sagittis');
            $this->get('/privacy-policy')->assertOk()->assertSee(__('site_pages.privacy.sections.3.0'));
            $dom = new \DOMDocument(); @$dom->loadHTML($terms->getContent());
            $xpath = new \DOMXPath($dom);
            $this->assertSame(1, $xpath->query('//html')->length);
            $this->assertSame(1, $xpath->query('//body')->length);
            $this->assertSame(10, $xpath->query('//article[contains(@class,"site-information-content")]/section')->length);
        }
    }

    public function test_only_known_legacy_public_page_links_redirect_to_static_pages(): void
    {
        foreach (['about-us'=>'about','about'=>'about','contact-us'=>'contact','contact'=>'contact','terms-conditions'=>'terms','terms'=>'terms','privacy-policy'=>'privacy-policy'] as $slug=>$target) {
            $this->get('/pages/'.$slug)->assertStatus(301)->assertRedirect('/'.$target);
        }
        $this->get('/pages/no-longer-a-managed-page')->assertNotFound();
    }
}
