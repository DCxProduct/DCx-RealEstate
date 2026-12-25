<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Role;
use App\Models\User;
use App\Models\ValuationRecord;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UserValuationTest extends TestCase
{
    use DatabaseTransactions;

    private function user(): User
    {
        return User::create(['name'=>'Valuation user','email'=>'valuation-user-'.bin2hex(random_bytes(6)).'@example.test','password'=>'unused','status'=>'active']);
    }

    private function payload(): array
    {
        return ['case_number'=>'USER-VAL-'.bin2hex(random_bytes(6)),'property_type'=>'Residential Property',
            'latitude'=>'11.5389085','longitude'=>'104.9178028','rate_usd_sqm'=>'125.50','year'=>'2026',
            'market_value_usd'=>'12550','land_area_sqm'=>'100','province'=>'12','district'=>'1201',
            'commune'=>'120110','village'=>'12011004','address'=>'Phum Buon, Tuol Tumpung Ti Muoy, Phnom Penh'];
    }

    private function createRecord(array $payload): ValuationRecord
    {
        $this->post(route('user.valuations.store'),$payload)->assertRedirect(route('user.valuations.index'))->assertSessionHasNoErrors();
        return ValuationRecord::where('data->case_number',$payload['case_number'])->sole();
    }

    private function admin(): Admin
    {
        $role=new Role();$role->role='User valuation reviewer';$role->permissions=json_encode(['valuations.view','valuations.update','valuation_review.view','valuation_review.update','valuation_publication.view','valuation_publication.update']);$role->save();
        $admin=new Admin();$admin->name='Valuation reviewer';$admin->email='reviewer-'.bin2hex(random_bytes(6)).'@example.test';$admin->password='unused';$admin->role=$role->id;$admin->save();
        return $admin;
    }

    private function publish(ValuationRecord $item, Admin $admin): void
    {
        $this->actingAs($admin,'admin');
        foreach(['review','publish'] as $action) {
            $item->refresh();
            $group=$action==='review'?'valuation-review':'valuation-publication';
            $this->post(route('admin.'.$group.'.'.$action,['kind'=>'records','id'=>$item->id]),['version'=>$item->version])->assertRedirect()->assertSessionHasNoErrors();
        }
    }

    public function test_users_can_open_their_workspace_and_form_with_geography_and_membership_unchanged(): void
    {
        $user=$this->user();$this->actingAs($user,'web');
        $this->get(route('user.valuations.index'))->assertOk()->assertSee('Add Valuation');
        $this->get(route('user.valuations.create'))->assertOk()->assertSee('Submit for admin review')
            ->assertSee('rental-location-config',false)->assertSee('name="rate_usd_sqm"',false)
            ->assertSee('name="province"',false)->assertSee('name="village"',false)
            ->assertSee('user-valuation-location.js',false);
        $this->get(route('user.dashboard'))->assertOk()->assertSee(route('user.valuations.index'));
        $this->assertSame(0,DB::table('subscriptions')->where('user_id',$user->id)->count());
    }

    public function test_user_submission_is_private_and_uses_existing_admin_review_and_publication(): void
    {
        $user=$this->user();$this->actingAs($user,'web');
        $before=$this->getJson('/land-price-map/data')->assertOk();$etag=$before->headers->get('ETag');
        $payload=$this->payload();
        $item=$this->createRecord($payload+['status'=>'published','published_data'=>['spoof'=>true],'created_by'=>999,'source'=>'Spoofed source','_submission'=>['user_id'=>999]]);
        $this->assertSame('pending_review',$item->status);$this->assertNull($item->published_data);$this->assertNull($item->created_by);
        $this->assertSame($user->id,$item->data['_submission']['user_id']);$this->assertSame('User submission',$item->data['source']);
        $this->assertSame($before->json(),$this->getJson('/land-price-map/data')->assertOk()->json());
        $this->withHeader('If-None-Match',$etag)->get('/land-price-map/data')->assertStatus(304);$this->flushHeaders();
        $admin=$this->admin();$this->actingAs($admin,'admin');
        $this->get(route('admin.valuation-review.index'))->assertOk()->assertSee($payload['case_number'])->assertSee('Submitted by user #'.$user->id);
        $this->publish($item,$admin);
        $published=$this->getJson('/land-price-map/data')->assertOk();
        $index=array_search($payload['case_number'],array_column($published->json('rows'),5),true);
        $this->assertNotFalse($index);$row=$published->json('rows')[$index];
        $this->assertEquals(125.50,$row[2]);$this->assertEquals(11.5389085,$row[0]);$this->assertEquals(104.9178028,$row[1]);
        $this->assertNotSame($etag,$published->headers->get('ETag'));
        $this->assertStringNotContainsString('_submission',$published->getContent());
        $this->actingAs($user,'web')->get(route('user.valuations.index'))->assertOk()->assertSee($payload['case_number'])->assertSee('Published');
    }

    public function test_ownership_is_scoped_to_user_metadata_and_admin_edits_preserve_it(): void
    {
        $owner=$this->user();$other=$this->user();$this->actingAs($owner,'web');$payload=$this->payload();$item=$this->createRecord($payload);
        $this->actingAs($other,'web')->get(route('user.valuations.index'))->assertOk()->assertViewHas('items',fn($items)=>$items->total()===0);
        $this->get(route('user.valuations.edit',$item->id))->assertNotFound();
        $this->put(route('user.valuations.update',$item->id),$payload+['version'=>$item->version])->assertNotFound();
        $legacy=ValuationRecord::whereNull('data->_submission')->firstOrFail();
        $this->get(route('user.valuations.edit',$legacy->id))->assertNotFound();
        $admin=$this->admin();$this->actingAs($admin,'admin');
        $this->put(route('admin.valuations.update',$item->id),$payload+['version'=>$item->version])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($owner->id,$item->fresh()->data['_submission']['user_id']);
        $this->actingAs($owner,'web')->get(route('user.valuations.edit',$item->id))->assertOk()->assertSee('Phum Buon');
    }

    public function test_user_amendments_keep_the_published_snapshot_and_require_review_again(): void
    {
        $user=$this->user();$this->actingAs($user,'web');$payload=$this->payload();$item=$this->createRecord($payload);
        $this->publish($item,$this->admin());$item->refresh();$version=$item->version;
        $before=$this->getJson('/land-price-map/data')->assertOk()->json();
        $this->actingAs($user,'web');$changed=array_merge($payload,['rate_usd_sqm'=>'200','version'=>$version]);
        $this->put(route('user.valuations.update',$item->id),$changed)->assertRedirect()->assertSessionHasNoErrors();
        $item->refresh();$this->assertSame('pending_review',$item->status);$this->assertEquals(200,$item->data['rate_usd_sqm']);$this->assertEquals(125.5,$item->published_data['rate_usd_sqm']);
        $this->assertSame($before,$this->getJson('/land-price-map/data')->json());
        $this->put(route('user.valuations.update',$item->id),$changed)->assertSessionHasErrors('workflow');
        $this->assertSame($item->version,$item->fresh()->version);
        $event=DB::table('valuation_events')->where('item_id',$item->id)->where('action','update')->latest('id')->first();
        $this->assertNull($event->actor_id);$this->assertSame($user->id,json_decode($event->details,true)['user_id']);
    }

    public function test_location_and_value_validation_use_existing_rules_and_guest_access_requires_login(): void
    {
        $this->get(route('user.valuations.create'))->assertRedirect();
        $this->actingAs($this->user(),'web');$payload=$this->payload();
        foreach([['village'=>'01020101'],['rate_usd_sqm'=>-1],['latitude'=>''],['year'=>2101],['commune'=>''],['address'=>'']] as $change) {
            $this->postJson(route('user.valuations.store'),array_merge($payload,$change))->assertUnprocessable();
        }
        $this->assertSame(0,$this->ownedCount());
    }

    private function ownedCount(): int { return ValuationRecord::where('data->_submission->user_id',auth('web')->id())->count(); }
}
