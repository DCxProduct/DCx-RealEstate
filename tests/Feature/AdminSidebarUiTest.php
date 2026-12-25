<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Role;
use App\Support\AdminAccess;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminSidebarUiTest extends TestCase
{
    public function test_sidebar_and_linked_create_pages_render_with_named_controls(): void
    {
        DB::beginTransaction();
        try {
            $role = new Role();
            $role->role = 'Temporary UI audit';
            $role->permissions = json_encode(AdminAccess::validPermissions());
            $role->save();
            $admin = new Admin();
            $admin->name = 'UI audit';
            $admin->email = 'ui-audit-'.bin2hex(random_bytes(8)).'@example.test';
            $admin->password = 'unused-no-login';
            $admin->role = $role->id;
            $admin->save();
            $this->actingAs($admin, 'admin');

            $dashboard = $this->get('/admin/dashboard')->assertOk();
            $xpath = $this->document($dashboard->getContent());
            $menuOrder = [];
            foreach ($xpath->query('//*[@id="admin-sidebar"]//nav//a/span[1] | //*[@id="admin-sidebar"]//nav//*[@class="nav-title"]') as $item) {
                $menuOrder[] = $this->text($item->textContent);
            }
            $this->assertSame([
                'Dashboard',
                'WORKSPACE', 'Land Price Map', 'Manage Rentals', 'Other Rentals', 'Appointments', 'Manage Subscriptions', 'Manage Payments',
                'PROPERTY SETTINGS', 'Rental Types', 'Other Rental Types', 'Amenities', 'Manage Plans', 'Contract Type',
                'SETTINGS', 'Geo Locations', 'Manage User', 'Manage Admin', 'Roles & Permissions', 'Manage Testimonials', 'Settings',
            ], $menuOrder);
            $paths = [];
            foreach ($xpath->query('//*[@id="admin-sidebar"]//nav//a[@href]') as $link) {
                $paths[] = parse_url($link->getAttribute('href'), PHP_URL_PATH);
            }
            $paths = array_values(array_unique($paths));
            $this->assertGreaterThanOrEqual(18, count($paths));
            foreach (['localization-settings', 'manage-downloads', 'edit-profile'] as $removedMenu) {
                $this->assertNotContains('/admin/'.$removedMenu, $paths);
            }
            $this->assertContains('/admin/geo-locations', $paths);
            $this->assertNotContains('/admin/affiliate-services', $paths);
            foreach (['manage-province', 'manage-districts', 'manage-communes', 'manage-villages'] as $oldMenu) {
                $this->assertNotContains('/admin/'.$oldMenu, $paths);
            }
            $this->assertSame(1, $xpath->query('//*[@id="admin-sidebar"]//a[@data-valuation-workspace]')->length);
            $linkedPages = [];
            $pending = $paths;
            $visited = [];
            while ($pending) {
                $path = array_shift($pending);
                if (isset($visited[$path])) continue;
                $visited[$path] = true;
                $page = $this->inspectPage($path);
                foreach ($page->query('//*[@id="admin-content"]//a[@href]') as $link) {
                    $target = parse_url($link->getAttribute('href'), PHP_URL_PATH) ?? '';
                    if (preg_match('~/admin/(?:create-[^/]+|add-[^/]+|post-(?:other-)?rental|valuation-imports(?:/create)?|valuation-review|valuation-publication|valuations/(?:records|boundaries)(?:/create)?)$~', $target)) {
                        $linkedPages[] = $target;
                        if (!isset($visited[$target])) $pending[] = $target;
                    }
                }
            }
            $this->assertContains('/admin/valuations/records/create', $linkedPages);
            $this->assertContains('/admin/valuation-imports/create', $linkedPages);
        } finally {
            DB::rollBack();
        }
    }

    private function inspectPage(string $path): DOMXPath
    {
        $response = $this->get($path)->assertOk();
        $xpath = $this->document($response->getContent());
        $this->assertSame(1, $xpath->query('//body[contains(@class,"dcx-admin")]')->length, $path);
        $this->assertSame(1, $xpath->query('//*[@id="admin-content"]')->length, $path);
        $this->assertSame(1, $xpath->query('//link[contains(@href,"/main/css/admin-ui.css?v=")]')->length, $path);
        foreach ($xpath->query('//button') as $button) {
            $text = $this->text($button->textContent);
            $name = $text ?: trim($button->getAttribute('aria-label') ?: $button->getAttribute('title'));
            $this->assertNotSame('', $name, $path.' has an unnamed button: '.$button->getAttribute('class'));
            if (str_contains($button->getAttribute('class'), 'action-btn')) {
                $this->assertSame('Actions', $text, $path.' action menus need visible text');
            }
        }
        foreach ($xpath->query('//*[@id="admin-content"]//a[contains(concat(" ",normalize-space(@class)," ")," btn ") or contains(@class,"btn-one") or contains(@class,"btn-two")]') as $link) {
            $this->assertNotSame('', $this->text($link->textContent), $path.' has an unlabeled action link');
        }
        return $xpath;
    }

    private function document(string $html): DOMXPath
    {
        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html);
        return new DOMXPath($document);
    }

    private function text(string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', preg_replace('/[\x{E000}-\x{F8FF}]/u', '', $value)));
    }
}
