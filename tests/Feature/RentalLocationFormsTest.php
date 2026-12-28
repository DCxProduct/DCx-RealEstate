<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\OtherRental;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminAccess;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RentalLocationFormsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_and_admin_post_and_edit_forms_use_the_resilient_picker_without_changing_actions(): void
    {
        $user = User::create(['name'=>'Location test','email'=>'location-'.bin2hex(random_bytes(6)).'@example.test','password'=>'unused','status'=>'active']);
        DB::table('subscriptions')->insert(['hash'=>bin2hex(random_bytes(16)),'user_id'=>$user->id,'plan_id'=>1,'status'=>'active']);
        $property = Property::firstOrFail()->replicate();
        $property->slug='location-test-'.bin2hex(random_bytes(6)); $property->user_id=$user->id; $property->user_type='user'; $property->save();
        $other = OtherRental::whereNotNull('info')->firstOrFail()->replicate();
        $other->slug='location-other-'.bin2hex(random_bytes(6)); $other->user_id=$user->id; $other->user_type='user'; $other->save();
        $role = new Role(); $role->role='Location preview'; $role->permissions=json_encode(AdminAccess::validPermissions()); $role->save();
        $admin = new Admin(); $admin->name='Location test'; $admin->email='location-admin-'.bin2hex(random_bytes(6)).'@example.test'; $admin->password='unused'; $admin->role=$role->id; $admin->save();

        foreach (['user','admin'] as $scope) {
            $this->actingAs($scope==='user'?$user:$admin, $scope==='user'?'web':'admin');
            foreach ([
                [$scope.'.post-new-rental', $property->property_type, $scope.'.submit-rental'],
                [$scope.'.post-new-other-rental', $other->type, $scope.'.submit-other-rental'],
                [$scope.'.edit-rental', $property->slug, $scope.'.update-rental'],
                [$scope.'.edit-other-rental', $other->slug, $scope.'.update-other-rental'],
            ] as [$route, $parameter, $action]) {
                $this->get(route($route,$parameter))->assertOk()
                    ->assertSee('rental-location-config',false)->assertSee('rental-location.js',false)
                    ->assertSee('name="latitude"',false)->assertSee('name="longitude"',false)
                    ->assertSee('action="'.route($action).'"',false)
                    ->assertDontSee('Geocoding failed:')->assertDontSee('callback=initMap',false);
            }
        }
    }
}
