<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\OtherRental;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RentalApprovalSearchTest extends TestCase
{
    use DatabaseTransactions;

    private function user(): User
    {
        $user=User::create(['name'=>'Approval test','email'=>'approval-'.bin2hex(random_bytes(6)).'@example.test','password'=>'unused','status'=>'active']);
        DB::table('subscriptions')->insert(['hash'=>bin2hex(random_bytes(16)),'user_id'=>$user->id,'plan_id'=>1,'status'=>'active']);
        return $user;
    }

    private function admin(): Admin
    {
        $role=new Role();$role->role='Approval test';$role->permissions=json_encode(['rentals.view','rentals.update','other_rentals.view','other_rentals.update']);$role->save();
        $admin=new Admin();$admin->name='Approval test';$admin->email='approval-admin-'.bin2hex(random_bytes(6)).'@example.test';$admin->password='unused';$admin->role=$role->id;$admin->save();
        return $admin;
    }

    private function search(string $query)
    {
        return $this->getJson('/land-price-map/rentals/search?'.http_build_query(['q'=>$query]));
    }

    public function test_user_posts_stay_pending_until_the_existing_admin_verify_action_then_appear_in_search_and_map(): void
    {
        Mail::fake();
        DB::table('settings')->where('id',1)->update(['verified_properties_only'=>'yes']);
        $owner=$this->user();$admin=$this->admin();
        $before=$this->getJson('/land-price-map/data')->assertOk()->json();
        foreach ([
            ['properties','user.submit-rental','property_type','main.view-property','admin.verify-rental','property:'],
            ['other_rentals','user.submit-other-rental','type','main.view-rental','admin.verify-other-rental','other:'],
        ] as [$table,$post,$type,$view,$verify,$prefix]) {
            $token='Approval Phum Buon '.bin2hex(random_bytes(6));
            $this->actingAs($owner,'web')->post(route($post),[
                'title'=>$token,$type=>1,'contact'=>'Test contact','gallery'=>['test.jpg'],
                'latitude'=>11.5389085,'longitude'=>104.9178028,'province'=>'12','district'=>'1201',
                'commune'=>'120110','village'=>'12011004','address'=>$token.' Phnom Penh','price'=>'300',
            ])->assertRedirect()->assertSessionHasNoErrors();
            $row=DB::table($table)->where('title_en',$token)->sole();
            $this->assertSame('pending',$row->status);
            $this->get(route($view,$row->slug))->assertOk()->assertSee('Awaiting admin approval.');
            $this->app['auth']->guard('web')->logout();
            $this->get(route($view,$row->slug))->assertNotFound();
            if($table==='properties') $this->get('/visit-property/'.$row->slug)->assertNotFound();
            $this->search($token)->assertOk()->assertJsonCount(0,'listings');
            $this->get('/search-'.($table==='properties'?'properties':'rentals').'?keyword='.urlencode($token))->assertOk()
                ->assertViewHas($table==='properties'?'properties':'rentals', fn($rows)=>$rows->total()===0);
            $this->actingAs($admin,'admin')->get(route($verify,$row->id))->assertRedirect();
            $this->assertSame('verified',DB::table($table)->where('id',$row->id)->value('status'));
            $this->app['auth']->guard('admin')->logout();
            $pin=$this->search($token)->assertOk()->assertJsonCount(1,'listings')->json('listings.0');
            $this->assertSame($prefix.$row->id,$pin['id']);
            $this->assertSame('300.00',$pin['price']);
            $this->assertSame(11.5389085,$pin['latitude']);
            $this->assertSame(104.9178028,$pin['longitude']);
            $this->get(route($view,$row->slug))->assertOk()->assertDontSee('Awaiting admin approval.');
            DB::table($table)->where('id',$row->id)->update(['status'=>'unverified']);
            $this->search($token)->assertJsonCount(0,'listings');
            $this->get(route($view,$row->slug))->assertNotFound();
        }
        $this->assertSame($before,$this->getJson('/land-price-map/data')->assertOk()->json());
        Mail::assertNothingSent();
    }

    public function test_rental_search_is_global_localized_literal_and_limited_to_public_map_points(): void
    {
        DB::table('settings')->where('id',1)->update(['verified_properties_only'=>'yes']);
        $token='GlobalFind'.bin2hex(random_bytes(6));
        $listing=Property::firstOrFail()->replicate();
        $listing->slug=strtolower($token);$listing->title_en=$token.' 50%_';$listing->title_km='ភូមិបួន '.$token;
        $listing->address='Address '.$token;$listing->latitude=13.36;$listing->longitude=103.85;$listing->status='verified';$listing->save();
        $this->search(strtolower($token))->assertOk()->assertJsonCount(1,'listings');
        $this->search('Address '.$token)->assertOk()->assertJsonCount(1,'listings');
        $this->search($token.' 50%_')->assertJsonCount(1,'listings');
        $this->search($token.' 50%_wrong')->assertJsonCount(0,'listings');
        $this->withSession(['locale'=>'km']);
        $this->search('ភូមិបួន '.$token)->assertJsonPath('listings.0.title','ភូមិបួន '.$token);
        $listing->latitude=null;$listing->save();
        $this->search($token)->assertJsonCount(0,'listings');
        $rows=[];
        for($i=0;$i<21;$i++) $rows[]=['title_en'=>$token.' limit '.$i,'slug'=>$token.'-'.$i,'status'=>'verified','latitude'=>11.5,'longitude'=>104.9];
        DB::table('properties')->insert($rows);
        $this->search($token)->assertJsonCount(20,'listings')->assertJsonPath('limited',true);
        $this->getJson('/land-price-map/rentals/search')->assertUnprocessable();
        $this->search(str_repeat('x',151))->assertUnprocessable();
    }

    public function test_other_users_cannot_preview_a_pending_listing(): void
    {
        DB::table('settings')->where('id',1)->update(['verified_properties_only'=>'yes']);
        $owner=$this->user();$viewer=$this->user();
        $listing=Property::firstOrFail()->replicate();
        $listing->slug='private-preview-'.bin2hex(random_bytes(6));$listing->user_id=$owner->id;$listing->user_type='user';$listing->status='pending';$listing->save();
        $this->actingAs($viewer)->get(route('main.view-property',$listing->slug))->assertNotFound();
        $this->actingAs($owner)->get(route('main.view-property',$listing->slug))->assertOk()->assertSee('Awaiting admin approval.');
    }
}
