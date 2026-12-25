<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MemberWishlistTest extends TestCase
{
    use DatabaseTransactions;

    private function member(): User
    {
        return User::create(['name'=>'Wishlist check', 'email'=>'wishlist-'.bin2hex(random_bytes(6)).'@example.test', 'password'=>'unused', 'status'=>'active']);
    }

    private function listings(): int
    {
        DB::table('settings')->where('id',1)->update(['verified_properties_only'=>'yes']);
        $id = max((int)DB::table('properties')->max('id'), (int)DB::table('other_rentals')->max('id')) + 200;
        $base = ['id'=>$id, 'status'=>'verified', 'user_type'=>'admin', 'price'=>'321.50', 'address'=>'Wishlist check address', 'created_at'=>now(), 'updated_at'=>now()];
        DB::table('properties')->insert($base+['slug'=>'wishlist-property-'.$id, 'title_en'=>'Wishlist property check', 'title_km'=>'ផ្ទះសាកល្បង']);
        DB::table('other_rentals')->insert($base+['slug'=>'wishlist-other-'.$id, 'title_en'=>'Wishlist equipment check', 'title_km'=>'ឧបករណ៍សាកល្បង']);
        return $id;
    }

    public function test_public_wishlist_is_removed_and_guest_saving_requires_login(): void
    {
        $id = $this->listings();
        $before = DB::table('wishlist')->count();
        foreach (['/wishlist', '/wishlist/'.$id.'/property/add', '/wishlist/'.$id.'/property/remove'] as $url) $this->get($url)->assertNotFound();
        $this->get('/user/wishlist')->assertRedirect(route('login'));
        $this->post(route('user.wishlist.store', [$id,'property']))->assertRedirect(route('login'));
        $this->delete(route('user.wishlist.destroy', 999999999))->assertRedirect(route('login'));
        $this->assertSame($before, DB::table('wishlist')->count());
        $this->assertNull(app('router')->getRoutes()->getByName('main.wishlist'));
        $response = $this->get('/search-properties?keyword=Wishlist%20property%20check')->assertOk()
            ->assertSee(__('wishlist.login_to_save'))->assertDontSee('href="'.url('/wishlist').'"',false);
        $dom = new \DOMDocument(); @$dom->loadHTML($response->getContent()); $xpath = new \DOMXPath($dom);
        $this->assertSame(1, $xpath->query('//a[contains(@class,"property-rental-card-fav") and @href="#loginModal" and @data-bs-target="#loginModal"]')->length);
        $this->assertSame(0, $xpath->query('//form[contains(@class,"wishlist-save-form")]')->length);
    }

    public function test_both_listing_types_save_once_and_display_in_the_member_table(): void
    {
        $id = $this->listings(); $user = $this->member(); $this->actingAs($user);
        foreach (['property','rental','property'] as $type) {
            $this->from('/properties')->post(route('user.wishlist.store',[$id,$type]))->assertStatus(303)->assertSessionHas('success');
        }
        $this->assertSame(2, DB::table('wishlist')->where('user_id',$user->id)->count());
        $this->assertSame(0, DB::table('wishlist')->where('user_id',$user->id)->whereNotNull('ip_address')->count());
        $response = $this->get(route('user.wishlist'))->assertOk()->assertSee('Wishlist property check')->assertSee('Wishlist equipment check')
            ->assertSee(route('main.view-property','wishlist-property-'.$id))->assertSee(route('main.view-rental','wishlist-other-'.$id))
            ->assertSee('321.50')->assertSee('Wishlist check address');
        $dom = new \DOMDocument(); @$dom->loadHTML($response->getContent()); $xpath = new \DOMXPath($dom);
        $this->assertSame(2, $xpath->query('//table[contains(@class,"member-wishlist-table")]/tbody/tr')->length);
        $this->assertSame(1, $xpath->query('//*[@id="member-sidebar"]//a[@href="'.route('user.wishlist').'" and contains(@class,"active")]')->length);
        $this->get('/user/dashboard')->assertOk()->assertSee(route('user.wishlist'));
        $this->get('/search-properties?keyword=Wishlist%20property%20check')->assertOk()->assertSee('method="post"',false)->assertSee(route('user.wishlist.store',[$id,'property']));
        $this->get('/search-rentals?keyword=Wishlist%20equipment%20check')->assertOk()->assertSee(route('user.wishlist.store',[$id,'rental']));
        $entry = DB::table('wishlist')->where('user_id',$user->id)->where('type','property')->first();
        $this->delete(route('user.wishlist.destroy',$entry->id))->assertStatus(303)->assertRedirect(route('user.wishlist'));
        $this->assertFalse(DB::table('wishlist')->where('id',$entry->id)->exists());
        $this->assertTrue(DB::table('wishlist')->where('user_id',$user->id)->where('type','rental')->exists());
        $this->withSession(['locale'=>'km'])->get(route('user.wishlist'))->assertOk()->assertSee('ឧបករណ៍សាកល្បង')->assertSee(__('wishlist.remove'));
    }

    public function test_wishlists_are_private_to_the_account_and_ip_entries_are_not_adopted(): void
    {
        $id=$this->listings(); $owner=$this->member(); $other=$this->member();
        $entry=DB::table('wishlist')->insertGetId(['user_id'=>$owner->id,'property_id'=>$id,'type'=>'property']);
        $anonymous=DB::table('wishlist')->insertGetId(['user_id'=>null,'ip_address'=>'127.0.0.1','property_id'=>$id,'type'=>'rental']);
        $this->actingAs($other);
        $this->get(route('user.wishlist'))->assertOk()->assertDontSee('Wishlist property check')->assertDontSee('Wishlist equipment check')->assertSee(__('wishlist.empty'));
        $this->delete(route('user.wishlist.destroy',$entry))->assertNotFound();
        $this->delete(route('user.wishlist.destroy',$anonymous))->assertNotFound();
        $this->assertTrue(DB::table('wishlist')->where('id',$entry)->exists());
        $this->assertTrue(DB::table('wishlist')->where('id',$anonymous)->exists());
    }

    public function test_missing_or_unpublished_listings_are_not_saved_and_saved_unavailable_rows_remain_removable(): void
    {
        $id=$this->listings(); $user=$this->member(); $this->actingAs($user);
        $this->post(route('user.wishlist.store',[$id,'property']))->assertStatus(303);
        $this->post('/user/wishlist/'.$id.'/invalid-type')->assertNotFound();
        $this->post('/user/wishlist/'.($id+1).'/property')->assertNotFound();
        DB::table('properties')->where('id',$id)->update(['status'=>'pending']);
        DB::table('other_rentals')->where('id',$id)->update(['status'=>'pending']);
        $this->post(route('user.wishlist.store',[$id,'rental']))->assertNotFound();
        $response=$this->get(route('user.wishlist'))->assertOk()->assertSee(__('wishlist.unavailable'))->assertDontSee('Wishlist property check')->assertDontSee('Wishlist check address');
        $entry=DB::table('wishlist')->where('user_id',$user->id)->first();
        $this->delete(route('user.wishlist.destroy',$entry->id))->assertStatus(303);
        DB::table('properties')->where('id',$id)->update(['status'=>'verified']);
        $this->post(route('user.wishlist.store',[$id,'property']))->assertStatus(303);
        DB::table('properties')->where('id',$id)->delete();
        $this->get(route('user.wishlist'))->assertOk()->assertSee(__('wishlist.unavailable'));
    }

    public function test_member_table_paginates_without_losing_saved_records(): void
    {
        $id=$this->listings();$user=$this->member();$this->actingAs($user);
        for($i=0;$i<21;$i++) DB::table('wishlist')->insert(['user_id'=>$user->id,'property_id'=>$id+$i,'type'=>'property']);
        $this->get(route('user.wishlist'))->assertOk()->assertViewHas('wishlists',fn($rows)=>$rows->total()===21 && $rows->count()===20)->assertSee('?page=2',false);
        $this->get(route('user.wishlist',['page'=>2]))->assertOk()->assertViewHas('wishlists',fn($rows)=>$rows->count()===1);
    }

    private function heartState(string $html, string $url): array
    {
        $dom = new \DOMDocument(); @$dom->loadHTML($html); $xpath = new \DOMXPath($dom);
        $form = $xpath->query('//form[@action="'.$url.'"]')->item(0);
        $this->assertNotNull($form);
        $button = $xpath->query('.//button', $form)->item(0);
        return [
            'pressed'=>$button->getAttribute('aria-pressed'),
            'label'=>$button->getAttribute('aria-label'),
            'saved'=>$xpath->query('.//input[@name="saved"]', $form)->item(0)->getAttribute('value'),
            'fill'=>$xpath->query('.//*[local-name()="svg"]', $button)->item(0)->getAttribute('fill'),
            'class'=>$button->getAttribute('class'),
        ];
    }

    public function test_heart_renders_saved_state_and_second_click_removes_it(): void
    {
        $id=$this->listings(); $user=$this->member(); $this->actingAs($user);
        $url=route('user.wishlist.store',[$id,'property']);
        $page='/search-properties?keyword=Wishlist%20property%20check';
        $before=$this->heartState($this->get($page)->assertOk()->getContent(),$url);
        $this->assertSame('false',$before['pressed']);
        $this->assertSame('1',$before['saved']);
        $this->assertSame('none',$before['fill']);
        $this->assertSame(__('wishlist.add'),$before['label']);
        $this->from($page)->post($url,['saved'=>'1'])->assertStatus(303)->assertSessionHas('success',__('wishlist.saved'));
        $after=$this->heartState($this->get($page)->assertOk()->getContent(),$url);
        $this->assertSame('true',$after['pressed']);
        $this->assertSame('0',$after['saved']);
        $this->assertSame('currentColor',$after['fill']);
        $this->assertStringContainsString('is-saved',$after['class']);
        $this->assertSame(__('wishlist.remove_saved'),$after['label']);
        $this->from($page)->post($url,['saved'=>'0'])->assertStatus(303)->assertSessionHas('success',__('wishlist.removed'));
        $this->assertFalse(DB::table('wishlist')->where('user_id',$user->id)->where('property_id',$id)->exists());
        $after=$this->heartState($this->get($page)->assertOk()->getContent(),$url);
        $this->assertSame('false',$after['pressed']);
        $this->assertSame('none',$after['fill']);
    }

    public function test_repeated_heart_submissions_keep_requested_state_and_preserve_other_accounts_and_types(): void
    {
        $id=$this->listings();$user=$this->member();$other=$this->member();$this->actingAs($user);
        DB::table('wishlist')->insert(['user_id'=>$other->id,'property_id'=>$id,'type'=>'property']);
        foreach(['property','rental'] as $type) {
            $url=route('user.wishlist.store',[$id,$type]);
            $this->post($url,['saved'=>'1'])->assertStatus(303);
            $this->post($url,['saved'=>'1'])->assertStatus(303);
        }
        $this->assertSame(2, DB::table('wishlist')->where('user_id',$user->id)->count());
        $url=route('user.wishlist.store',[$id,'property']);
        $this->post($url,['saved'=>'0'])->assertStatus(303);
        $this->post($url,['saved'=>'0'])->assertStatus(303);
        $this->assertSame(1,DB::table('wishlist')->where('user_id',$user->id)->where('type','rental')->count());
        $this->assertSame(0,DB::table('wishlist')->where('user_id',$user->id)->where('type','property')->count());
        $this->assertSame(1,DB::table('wishlist')->where('user_id',$other->id)->count());
        $state=$this->heartState($this->get('/search-rentals?keyword=Wishlist%20equipment%20check')->assertOk()->getContent(),route('user.wishlist.store',[$id,'rental']));
        $this->assertSame('true',$state['pressed']);
        $this->post($url,['saved'=>'anything'])->assertSessionHasErrors('saved');
        DB::table('other_rentals')->where('id',$id)->update(['status'=>'pending']);
        $this->post(route('user.wishlist.store',[$id,'rental']),['saved'=>'0'])->assertStatus(303);
        $this->assertSame(0,DB::table('wishlist')->where('user_id',$user->id)->count());
    }


    public function test_heart_json_requests_add_and_remove_without_redirects_or_flash_messages(): void
    {
        $id=$this->listings();$user=$this->member();$this->actingAs($user);
        foreach(['property','rental'] as $type) {
            $url=route('user.wishlist.store',[$id,$type]);
            $this->postJson($url,['saved'=>true])->assertOk()->assertExactJson(['saved'=>true,'message'=>__('wishlist.saved')])->assertSessionMissing('success');
            $this->assertTrue(DB::table('wishlist')->where(['user_id'=>$user->id,'property_id'=>$id,'type'=>$type])->exists());
            $this->postJson($url,['saved'=>false])->assertOk()->assertExactJson(['saved'=>false,'message'=>__('wishlist.removed')])->assertSessionMissing('success');
            $this->assertFalse(DB::table('wishlist')->where(['user_id'=>$user->id,'property_id'=>$id,'type'=>$type])->exists());
        }
        $this->get('/search-properties?keyword=Wishlist%20property%20check')->assertOk()->assertSee('main/js/wishlist.js?v=',false)->assertSee('id="wishlist-feedback"',false);
        $this->postJson(route('user.wishlist.store',[$id,'property']),['saved'=>'bad'])->assertUnprocessable();
    }

    public function test_expired_login_returns_json_401_without_saving(): void
    {
        $id=$this->listings();$before=DB::table('wishlist')->count();
        $this->postJson(route('user.wishlist.store',[$id,'property']),['saved'=>true])->assertUnauthorized();
        $this->assertSame($before,DB::table('wishlist')->count());
    }

}
