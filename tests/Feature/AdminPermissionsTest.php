<?php

namespace Tests\Feature;

use App\Http\Middleware\CheckAdminPermission;
use App\Models\Admin;
use App\Models\Role;
use App\Support\AdminAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminPermissionsTest extends TestCase
{
    private function requestPermission(string $routeName, array $permissions)
    {
        $role = new Role();
        $role->permissions = json_encode(AdminAccess::forStorage($permissions, true));
        $admin = new Admin();
        $admin->setRelation('roleRelation', $role);
        auth('admin')->setUser($admin);
        $route = app('router')->getRoutes()->getByName($routeName);
        $this->assertNotNull($route, $routeName);
        $request = Request::create('/permission-check');
        $request->setRouteResolver(fn () => $route);
        return (new CheckAdminPermission())->handle($request, fn () => response('Allowed'), 'legacy-group');
    }

    private function withRole(array $permissions, callable $check): void
    {
        DB::beginTransaction();
        try {
            $role = new Role();
            $role->role = 'Permission test';
            $role->permissions = json_encode(AdminAccess::forStorage($permissions, true));
            $role->save();
            $admin = new Admin();
            $admin->name = 'Permission test';
            $admin->email = 'permissions-'.bin2hex(random_bytes(8)).'@example.test';
            $admin->password = 'unused-no-login';
            $admin->role = $role->id;
            $admin->save();
            $this->actingAs($admin, 'admin');
            $check($admin, $role);
        } finally {
            DB::rollBack();
        }
    }

    public function test_every_permission_protected_route_is_explicitly_mapped(): void
    {
        $mapped = [];
        foreach (AdminAccess::modules() as $module => $definition) {
            $this->assertArrayHasKey('view', $definition['routes']);
            foreach ($definition['routes'] as $action => $routes) {
                foreach ($routes as $name) {
                    $this->assertArrayNotHasKey($name, $mapped, 'Route has multiple permission definitions: '.$name);
                    $mapped[$name] = [$module, $action];
                    $this->assertNotNull(app('router')->getRoutes()->getByName($name), $name);
                }
            }
        }
        foreach (app('router')->getRoutes() as $route) {
            foreach ($route->gatherMiddleware() as $middleware) {
                if (str_contains($middleware, 'admin.permission:') || str_contains($middleware, 'CheckAdminPermission:')) {
                    $this->assertSame($mapped[$route->getName()] ?? null, AdminAccess::routePermission($route->getName()));
                    $this->assertNotNull(AdminAccess::routePermission($route->getName()), $route->getName());
                }
            }
        }
        $this->assertArrayNotHasKey('create', AdminAccess::modules()['users']['routes']);
        $this->assertArrayNotHasKey('delete', AdminAccess::modules()['admins']['routes']);
        $this->assertSame(['view'], array_keys(AdminAccess::modules()['appointments']['routes']));
    }

    public function test_permission_editor_matches_current_admin_menu_labels_and_groups(): void
    {
        $this->withRole(AdminAccess::validPermissions(), function () {
            $this->withSession(['locale' => 'en']);
            $response = $this->get(route('admin.add-role'))->assertOk();
            $document = new \DOMDocument();
            @$document->loadHTML($response->getContent());
            $xpath = new \DOMXPath($document);

            $this->assertSame(count(AdminAccess::modules())-7, $xpath->query('//article[@data-permission-module]')->length);
            foreach (['workspace', 'property_settings', 'settings'] as $group) {
                $this->assertSame(1, $xpath->query('//section[@data-permission-group="'.$group.'"]')->length);
            }
            $sidebarLabels=[];
            foreach ($xpath->query('//*[@id="admin-sidebar"]//nav//a[@href]') as $link) {
                $path = parse_url($link->getAttribute('href'), PHP_URL_PATH);
                $route = app('router')->getRoutes()->match(Request::create($path));
                $permission = AdminAccess::routePermission($route->getName());
                if ($link->hasAttribute('data-valuation-workspace')) {
                    $rowLabel = $xpath->query('//article[@data-permission-module="land_price_map"]//*[@data-permission-label]')->item(0);
                    $this->assertSame('Land Price Map', trim($rowLabel->textContent));
                    $sidebarLabels[]='Land Price Map';
                    continue;
                }
                if ($link->hasAttribute('data-geo-workspace')) {
                    $this->assertSame(1, $xpath->query('//*[@data-permission-group="settings"]//article[@data-permission-module="geo_locations"]')->length);
                    $sidebarLabels[]=trim($xpath->query('./span',$link)->item(0)->textContent);
                    continue;
                }
                if (!$permission) continue; // Dashboard needs no separate permission.
                $label = $xpath->query('./span', $link)->item(0);
                $sidebarLabels[]=trim($label->textContent);
                $rowLabel = $xpath->query('//article[@data-permission-module="'.$permission[0].'"]//*[@data-permission-label]')->item(0);
                $this->assertNotNull($rowLabel, $route->getName());
                $this->assertSame(trim($label->textContent), trim($rowLabel->textContent), $route->getName());
            }
            $cardLabels=[];
            foreach($xpath->query('//article[@data-permission-module]//*[@data-permission-label]') as $label) $cardLabels[]=trim($label->textContent);
            $this->assertSame($sidebarLabels,$cardLabels,'Permission cards must match the sidebar menu order exactly.');
            $editResponse = $this->get(route('admin.edit-role', auth('admin')->user()->role))->assertOk();
            $editDocument = new \DOMDocument();
            @$editDocument->loadHTML($editResponse->getContent());
            $editXpath = new \DOMXPath($editDocument);
            $editLabels = [];
            foreach ($editXpath->query('//article[@data-permission-module]//*[@data-permission-label]') as $label) $editLabels[] = trim($label->textContent);
            $this->assertSame($sidebarLabels, $editLabels, 'Edit Role must use the same sidebar menu order as Add Role.');
            $this->assertSame(0, $xpath->query('//input[starts-with(@value,"downloads.") or starts-with(@value,"affiliates.") or starts-with(@value,"localization.") or starts-with(@value,"pages.")]')->length);
            $this->assertSame(0, $xpath->query('//input[starts-with(@value,"dashboard.") or starts-with(@value,"profile.")]')->length);
        });
    }

    public function test_existing_manage_grants_retain_their_original_route_access(): void
    {
        foreach (app('router')->getRoutes() as $route) {
            foreach ($route->gatherMiddleware() as $middleware) {
                if (preg_match('/(?:admin\.permission|CheckAdminPermission):(.+)$/', $middleware, $match)) {
                    $this->assertSame(200, $this->requestPermission($route->getName(), [$match[1]])->getStatusCode(), $route->getName());
                }
            }
        }
    }

    public function test_view_only_grants_deny_every_create_update_and_delete_route(): void
    {
        foreach (AdminAccess::modules() as $module => $definition) {
            foreach ($definition['routes'] as $action => $routes) {
                foreach ($routes as $name) {
                    $response = $this->requestPermission($name, [$module.'.view']);
                    $this->assertSame($action === 'view' ? 200 : 302, $response->getStatusCode(), $name);
                }
            }
        }
    }

    public function test_granular_actions_do_not_grant_other_actions_or_bypass_view(): void
    {
        foreach (AdminAccess::modules() as $module => $definition) {
            foreach ($definition['routes'] as $granted => $routes) {
                if ($granted === 'view') continue;
                $permissions = [$module.'.view', $module.'.'.$granted];
                foreach ($definition['routes'] as $action => $checks) {
                    $response = $this->requestPermission($checks[0], $permissions);
                    $this->assertSame(in_array($action, ['view', $granted], true) ? 200 : 302, $response->getStatusCode(), $module.' '.$action);
                }
                $this->assertSame(302, $this->requestPermission($routes[0], [$module.'.'.$granted])->getStatusCode());
            }
        }
        $this->assertSame(302, $this->requestPermission('admin.manage-users', ['plans.view'])->getStatusCode());
    }

    public function test_readonly_tables_hide_create_password_and_edit_controls(): void
    {
        $this->withRole(['admins.view', 'plans.view', 'settings.view', 'districts.view'], function () {
            $this->get('/admin/manage-admins')->assertOk()
                ->assertDontSee('class="btn-two adm-create-button"', false)
                ->assertDontSee('data-bs-target="#passModal-', false);
            $this->get('/admin/manage-plans')->assertOk()->assertDontSee('href="'.route('admin.add-plan').'"', false);
            $this->get('/admin/edit-settings')->assertOk()->assertSee('class="adm-authorized-fields" disabled', false)
                ->assertDontSee('Update Settings');
            $this->get('/admin/manage-districts')->assertRedirect(route('admin.geo-locations', ['type'=>'district']));
            $this->get('/admin/geo-locations?type=district')->assertOk()->assertDontSee('Create New')->assertDontSee('class="adm-geo-edit"', false);
            $this->get('/admin/create-admin')->assertRedirect(route('admin.dashboard'));
            $this->post('/admin/add-admin', [])->assertRedirect(route('admin.dashboard'));
        });
    }

    public function test_removed_localization_editor_is_unavailable_even_with_old_permissions(): void
    {
        $this->assertArrayNotHasKey('localization', AdminAccess::modules());
        $this->assertNull(app('router')->getRoutes()->getByName('admin.edit-localization-settings'));
        $this->assertNull(app('router')->getRoutes()->getByName('admin.update-localization-settings'));
        $this->get('/admin/localization-settings')->assertNotFound();
        $permissions=array_merge(AdminAccess::validPermissions(), ['Manage Localization', 'localization.view', 'localization.update']);
        $this->withRole($permissions, function () {
            $this->get('/admin/localization-settings')->assertNotFound();
            $this->post('/admin/localization-settings', [])->assertNotFound();
            $this->get('/admin/add-role')->assertOk()->assertDontSee('Manage Localization')->assertDontSee('localization.view');
        });
        $this->post('/switch-language', ['locale'=>'km'])->assertRedirect()->assertSessionHas('locale', 'km');
    }

    public function test_readonly_payments_cannot_approve_or_reject_by_direct_url(): void
    {
        $this->withRole(['payments.view'], function () {
            $id = DB::table('payments')->insertGetId(['user_id'=>0, 'plan_id'=>0, 'amount'=>10, 'status'=>'pending', 'created_at'=>now(), 'updated_at'=>now()]);
            $this->get(route('admin.payment.approve', $id))->assertRedirect(route('admin.dashboard'));
            $this->get(route('admin.payment.reject', $id))->assertRedirect(route('admin.dashboard'));
            $this->assertSame('pending', DB::table('payments')->where('id', $id)->value('status'));
        });
    }

    public function test_role_editor_and_save_validate_supported_permissions_and_view_dependency(): void
    {
        $this->withRole(['roles.view', 'roles.create', 'roles.update'], function () {
            $this->get('/admin/add-role')->assertOk()->assertSee('adm-permission-menus', false)
                ->assertSee('value="appointments.view"', false)->assertDontSee('value="users.create"', false)
                ->assertDontSee('value="payments.delete"', false);
            foreach ([['unknown.view'], ['users.create'], ['plans.create']] as $permissions) {
                $this->from(route('admin.add-role'))->post(route('admin.insert-role'), ['role'=>'Invalid test role', 'permissions'=>$permissions])
                    ->assertRedirect(route('admin.add-role'))->assertSessionHasErrors();
            }
            $this->from(route('admin.add-role'))->post(route('admin.insert-role'), ['role'=>'Temporary catalog editor', 'permission_schema'=>'2', 'permissions'=>['plans.view','plans.edit']])
                ->assertRedirect(route('admin.add-role'))->assertSessionHasNoErrors();
            $role = Role::where('role','Temporary catalog editor')->orderByDesc('id')->firstOrFail();
            $this->assertSame([AdminAccess::ACTION_SCHEMA,'plans.view','plans.edit'], json_decode($role->permissions, true));
            $editor = $this->get(route('admin.edit-role', $role->id))->assertOk()->assertSee('Temporary catalog editor');
            $document = new \DOMDocument();
            @$document->loadHTML($editor->getContent());
            $xpath = new \DOMXPath($document);
            $this->assertSame(1, $xpath->query('//input[@value="plans.view"][@checked]')->length);
            $this->assertSame(1, $xpath->query('//input[@value="plans.edit"][@checked]')->length);
            $this->assertSame(0, $xpath->query('//input[@value="roles.view"][@checked]')->length);
            $this->post(route('admin.update-role'), ['id'=>$role->id, 'role'=>$role->role, 'permission_schema'=>'2', 'permissions'=>['plans.view']])->assertRedirect();
            $this->assertSame([AdminAccess::ACTION_SCHEMA,'plans.view'], json_decode($role->fresh()->permissions, true));
            $role->permissions = json_encode(['Manage Plans']);
            $role->save();
            $legacyEditor = $this->get(route('admin.edit-role', $role->id))->assertOk();
            @$document->loadHTML($legacyEditor->getContent());
            $xpath = new \DOMXPath($document);
            foreach (array_keys(AdminAccess::actions('plans')) as $action) {
                $this->assertSame(1, $xpath->query('//input[@value="plans.'.$action.'"][@checked]')->length);
            }

        });
    }

    public function test_revenue_and_dashboard_controls_respect_module_view_permissions(): void
    {
        $this->get('/revenue-chart')->assertRedirect(route('auth.admin-login'));
        $this->withRole(['users.view'], function () {
            $this->get('/admin/dashboard')->assertOk()->assertSee('Total Users')
                ->assertDontSee('id="revenueChart"', false)->assertDontSee('data-bs-target="#listingModal"', false);
            $this->get('/revenue-chart')->assertRedirect(route('admin.dashboard'));
        });
    }

    public function test_old_crud_grants_keep_button_and_export_access_without_rewriting_roles(): void
    {
        foreach ([
            ['users', ['users.view','users.update'], ['view','block','unblock','change_password','export_excel']],
            ['rentals', ['rentals.view','rentals.update'], ['edit','verify','reject','feature','unfeature','delete_file','export_excel']],
            ['valuation_imports', ['valuation_imports.view','valuation_imports.create','valuation_imports.update'], ['view','download_template','import_data','submit']],
            ['valuation_publication', ['valuation_publication.view','valuation_publication.update'], ['publish','unpublish','publish_batch']],
        ] as [$module,$permissions,$actions]) {
            foreach ($actions as $action) $this->assertTrue(AdminAccess::permitsSelection($permissions,$module,$action),$module.'.'.$action);
        }
        $this->assertFalse(AdminAccess::permitsSelection(['rentals.view','rentals.update'],'rentals','delete'));
        $strict = AdminAccess::forStorage(['rentals.view','rentals.verify'], true);
        $this->assertTrue(AdminAccess::permitsSelection($strict,'rentals','verify'));
        foreach (['edit','reject','feature','unfeature','delete','export_excel'] as $action) {
            $this->assertFalse(AdminAccess::permitsSelection($strict,'rentals',$action),$action);
        }
    }

    public function test_export_options_are_rendered_only_for_the_selected_format(): void
    {
        $this->withRole(['users.view','users.export_excel'], function () {
            $page = $this->get('/admin/manage-users')->assertOk();
            $page->assertSee("extend: 'excel'",false);
            foreach (['copy','csv','pdf','print'] as $format) $page->assertDontSee("extend: '".$format."'",false);
        });
        $this->withRole(['users.view'], function () {
            $this->get('/admin/manage-users')->assertOk()->assertDontSee("extend: 'excel'",false);
        });
        $this->assertFalse(AdminAccess::permitsSelection(AdminAccess::forStorage(['users.export_excel'],true),'users','export_excel'));
    }

    public function test_action_editor_lists_only_existing_actions_and_import_formats(): void
    {
        $this->withRole(['roles.view','roles.create'], function () {
            $page=$this->get('/admin/add-role')->assertOk();
            $document=new \DOMDocument(); @$document->loadHTML($page->getContent()); $xpath=new \DOMXPath($document);
            foreach (AdminAccess::modules() as $module=>$definition) {
                if (in_array($definition['group'],['geo_locations','land_price_map'],true)) continue;
                $expected=array_map(fn($action)=>$module.'.'.$action,array_keys(AdminAccess::actions($module)));
                $actual=[];
                foreach ($xpath->query('//*[@data-permission-module="'.$module.'"]//input[@name="permissions[]"]') as $input) $actual[]=$input->getAttribute('value');
                $this->assertSame($expected,$actual,$module);
            }
            $this->assertSame(3,$xpath->query('//*[@data-permission-module="geo_locations"]//input[@data-permission-action]')->length);
            $this->assertSame(12,$xpath->query('//*[@data-permission-module="geo_locations"]//input[@data-permission-scope]')->length);
            $this->assertSame(0,$xpath->query('//article[@data-permission-module="provinces" or @data-permission-module="districts" or @data-permission-module="communes" or @data-permission-module="villages"]')->length);
            $this->assertSame(1,$xpath->query('//article[@data-permission-module="land_price_map"]')->length);
            $this->assertSame(14,$xpath->query('//*[@data-permission-module="land_price_map"]//input[@data-permission-action]')->length);
            $this->assertSame(0,$xpath->query('//article[@data-permission-module="valuations" or @data-permission-module="valuation_boundaries" or @data-permission-module="valuation_imports" or @data-permission-module="valuation_review" or @data-permission-module="valuation_publication"]')->length);
            $page->assertSee('value="users.change_password"',false)->assertSee('value="rentals.verify"',false)
                ->assertSee('value="valuation_imports.import_data"',false)->assertSee('value="roles.export_excel"',false)
                ->assertDontSee('value="provinces.import_excel"',false)->assertDontSee('value="payments.export_csv"',false)
                ->assertDontSee('value="users.create"',false)->assertDontSee('value="rentals.import_excel"',false);
        });
        $this->withRole(['valuation_imports.view'], function () {
            $this->get('/admin/valuation-imports/create')->assertRedirect(route('admin.dashboard'));
            $this->post('/admin/valuation-imports',[])->assertRedirect(route('admin.dashboard'));
            $this->get('/admin/valuation-imports/template')->assertRedirect(route('admin.dashboard'));
        });
    }

    public function test_listing_file_permission_is_separate_from_editing(): void
    {
        $property=\App\Models\Property::query()->firstOrFail();
        $rental=\App\Models\OtherRental::query()->firstOrFail();
        $this->withRole(['rentals.view','rentals.edit','other_rentals.view','other_rentals.edit'], function () use ($property,$rental) {
            $this->post(route('admin.deleteFile'),['property_id'=>$property->id,'file_name'=>'__permission_test_absent__.jpg'])->assertRedirect(route('admin.dashboard'));
            $this->post(route('admin.deleteRentalFile'),['property_id'=>$rental->id,'file_name'=>'__permission_test_absent__.jpg'])->assertRedirect(route('admin.dashboard'));
        });
        $this->withRole(['rentals.view','rentals.delete_file','other_rentals.view','other_rentals.delete_file'], function () use ($property,$rental) {
            // The filename is deliberately absent: verify dispatch without deleting any file.
            $this->post(route('admin.deleteFile'),['property_id'=>$property->id,'file_name'=>'__permission_test_absent__.jpg'])->assertOk()->assertJson(['success'=>false]);
            $this->post(route('admin.deleteRentalFile'),['property_id'=>$rental->id,'file_name'=>'__permission_test_absent__.jpg'])->assertOk()->assertJson(['success'=>false]);
            $this->assertSame($property->gallery,$property->fresh()->gallery);
            $this->assertSame($rental->gallery,$rental->fresh()->gallery);
        });
    }

    public function test_single_geo_card_preserves_existing_partial_level_access_when_saved_unchanged(): void
    {
        $this->withRole(['roles.view','roles.update'],function () {
            $permissions=['districts.view','districts.create','communes.view'];
            $role=new Role(); $role->role='Partial geo access'; $role->permissions=json_encode(AdminAccess::forStorage($permissions,true)); $role->save();
            $page=$this->get(route('admin.edit-role',$role->id))->assertOk();
            $document=new \DOMDocument(); @$document->loadHTML($page->getContent()); $xpath=new \DOMXPath($document);
            $this->assertSame(1,$xpath->query('//article[@data-permission-module="geo_locations"]')->length);
            $selected=[];
            foreach($xpath->query('//input[@name="permissions[]"][@checked]') as $input) $selected[]=$input->getAttribute('value');
            $this->assertEqualsCanonicalizing($permissions,$selected);
            $this->post(route('admin.update-role'),['id'=>$role->id,'role'=>$role->role,'permission_schema'=>'2','permissions'=>$selected])->assertRedirect()->assertSessionHasNoErrors();
            $stored=json_decode($role->fresh()->permissions,true);
            $this->assertEqualsCanonicalizing(AdminAccess::forStorage($permissions,true),$stored);
            $this->assertFalse(AdminAccess::permitsSelection($stored,'provinces','view'));
            $this->assertFalse(AdminAccess::permitsSelection($stored,'villages','view'));
            $this->assertTrue(AdminAccess::permitsSelection($stored,'districts','create'));
            $this->assertFalse(AdminAccess::permitsSelection($stored,'communes','create'));
        });
    }

    public function test_sidebar_land_price_map_card_keeps_feature_access_when_saved_unchanged(): void
    {
        $this->withRole(['roles.view','roles.update'],function () {
            $permissions=['valuations.view','valuations.edit','valuation_imports.view','valuation_imports.import_data'];
            $role=new Role();$role->role='Partial map access';$role->permissions=json_encode(AdminAccess::forStorage($permissions,true));$role->save();
            $page=$this->get(route('admin.edit-role',$role->id))->assertOk();
            $document=new \DOMDocument();@$document->loadHTML($page->getContent());$xpath=new \DOMXPath($document);
            $this->assertSame(1,$xpath->query('//article[@data-permission-module="land_price_map"]')->length);
            $selected=[];
            foreach($xpath->query('//input[@name="permissions[]"][@checked]') as $input)$selected[]=$input->getAttribute('value');
            $this->assertEqualsCanonicalizing($permissions,$selected);
            $this->post(route('admin.update-role'),['id'=>$role->id,'role'=>$role->role,'permission_schema'=>'2','permissions'=>$selected])->assertRedirect()->assertSessionHasNoErrors();
            $stored=json_decode($role->fresh()->permissions,true);
            $this->assertEqualsCanonicalizing(AdminAccess::forStorage($permissions,true),$stored);
            $this->assertTrue(AdminAccess::permitsSelection($stored,'valuation_imports','import_data'));
            $this->assertFalse(AdminAccess::permitsSelection($stored,'valuation_review','view'));
            $this->assertFalse(AdminAccess::permitsSelection($stored,'valuation_publication','publish'));
            $this->assertFalse(AdminAccess::permitsSelection($stored,'valuation_boundaries','view'));
        });
    }
}
