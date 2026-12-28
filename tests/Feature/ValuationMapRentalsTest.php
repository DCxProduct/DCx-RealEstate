<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ValuationMapRentalsTest extends TestCase
{
    use DatabaseTransactions;

    private const AREA = '/land-price-map/rentals?south=11&north=12&west=104&east=105';

    private function listing(string $table, array $attributes = []): int
    {
        return DB::table($table)->insertGetId(array_merge([
            'slug' => 'map-rental-'.bin2hex(random_bytes(8)),
            'title_en' => 'Map test rental', 'title_km' => 'ផ្ទះជួលសាកល្បង',
            'latitude' => 11.55, 'longitude' => 104.92, 'price' => '123.45',
            'status' => 'verified', 'user_type' => 'user', 'address' => 'Test address',
            'contact' => 'Private contact data', 'created_at' => now(), 'updated_at' => now(),
        ], $attributes));
    }

    private function ids(): array
    {
        return array_column($this->getJson(self::AREA)->assertOk()->json('listings'), 'id');
    }

    public function test_public_map_contains_both_user_rental_types_and_original_prices(): void
    {
        DB::table('settings')->where('id', 1)->update(['verified_properties_only' => 'yes']);
        $property = $this->listing('properties');
        $other = $this->listing('other_rentals');
        $response = $this->getJson(self::AREA)->assertOk();
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $rows = collect($response->json('listings'))->keyBy('id');
        foreach (['property:'.$property => 'main.view-property', 'other:'.$other => 'main.view-rental'] as $id => $route) {
            $row = $rows[$id];
            $table = str_starts_with($id, 'property:') ? 'properties' : 'other_rentals';
            $slug = DB::table($table)->where('id', explode(':', $id)[1])->value('slug');
            $this->assertSame('123.45', $row['price']);
            $this->assertStringContainsString('123.45', $row['price_label']);
            $this->assertSame(route($route, $slug), $row['url']);
            $this->assertArrayNotHasKey('contact', $row);
            $this->assertArrayNotHasKey('user_id', $row);
            $this->assertArrayNotHasKey('rate_usd_sqm', $row);
        }
        $this->get('/land-price-map')->assertOk()->assertSee('vm-show-rentals', false)
            ->assertSee(route('user.post-rental'))->assertSee(route('user.post-other-rental'));
    }

    public function test_visibility_coordinates_edits_and_deletion_follow_live_database(): void
    {
        DB::table('settings')->where('id', 1)->update(['verified_properties_only' => 'yes']);
        foreach (['properties' => 'property:', 'other_rentals' => 'other:'] as $table => $prefix) {
            $pending = $this->listing($table, ['status' => 'pending']);
            $missing = $this->listing($table, ['latitude' => null]);
            $outside = $this->listing($table, ['latitude' => 14]);
            $zero = $this->listing($table, ['latitude' => 0, 'longitude' => 0]);
            $this->assertNotContains($prefix.$pending, $this->ids());
            DB::table($table)->where('id', $pending)->update(['status' => 'verified', 'price' => '456.78']);
            $row = collect($this->getJson(self::AREA)->assertOk()->json('listings'))->firstWhere('id', $prefix.$pending);
            $this->assertSame('456.78', $row['price']);
            foreach ([$missing, $outside, $zero] as $id) $this->assertNotContains($prefix.$id, $this->ids());
            DB::table($table)->where('id', $pending)->delete();
            $this->assertNotContains($prefix.$pending, $this->ids());

            $legacy = $this->listing($table, ['status' => 'pending']);
            DB::table('settings')->where('id', 1)->update(['verified_properties_only' => 'no']);
            $this->assertContains($prefix.$legacy, $this->ids());
            DB::table('settings')->where('id', 1)->update(['verified_properties_only' => 'yes']);
            $this->assertNotContains($prefix.$legacy, $this->ids());
        }
    }

    public function test_user_posts_appear_automatically_without_changing_valuation_data(): void
    {
        Mail::fake();
        DB::table('settings')->where('id', 1)->update(['verified_properties_only' => 'no']);
        $user = User::create(['name' => 'Map test user', 'email' => 'map-'.bin2hex(random_bytes(6)).'@example.test', 'password' => 'unused', 'status' => 'active']);
        DB::table('subscriptions')->insert(['hash' => bin2hex(random_bytes(16)), 'user_id' => $user->id, 'plan_id' => 1, 'status' => 'active']);
        $before = $this->getJson('/land-price-map/data')->assertOk()->json();
        $this->actingAs($user);
        foreach ([['properties', 'user.submit-rental', 'property_type', 'property:'], ['other_rentals', 'user.submit-other-rental', 'type', 'other:']] as [$table, $route, $type, $prefix]) {
            $title = 'User map post '.bin2hex(random_bytes(6));
            $this->post(route($route), [
                'title' => $title, $type => 1, 'contact' => 'Test contact', 'gallery' => ['test-gallery.jpg'],
                'latitude' => 11.55, 'longitude' => 104.92, 'province' => '1', 'district' => '1',
                'commune' => '1', 'address' => 'User map test location', 'price' => '321.09',
            ])->assertRedirect()->assertSessionHasNoErrors();
            $listing = DB::table($table)->where('title_en', $title)->sole();
            $this->assertSame('user', $listing->user_type);
            $this->assertSame('321.09', $listing->price);
            $this->assertContains($prefix.$listing->id, $this->ids());

            DB::table('settings')->where('id', 1)->update(['verified_properties_only' => 'yes']);
            $pendingTitle = $title.' awaiting approval';
            $this->post(route($route), [
                'title' => $pendingTitle, $type => 1, 'contact' => 'Test contact', 'gallery' => ['test-gallery.jpg'],
                'latitude' => 11.55, 'longitude' => 104.92, 'province' => '1', 'district' => '1',
                'commune' => '1', 'address' => 'User map test location', 'price' => '321.09',
            ])->assertRedirect()->assertSessionHasNoErrors();
            $pending = DB::table($table)->where('title_en', $pendingTitle)->sole();
            $this->assertSame('pending', $pending->status);
            $this->assertNotContains($prefix.$pending->id, $this->ids());
            DB::table($table)->where('id', $pending->id)->update(['status' => 'verified']);
            $this->assertContains($prefix.$pending->id, $this->ids());
            DB::table('settings')->where('id', 1)->update(['verified_properties_only' => 'no']);
        }
        $this->assertSame($before, $this->getJson('/land-price-map/data')->assertOk()->json());
        Mail::assertNothingSent();
    }

    public function test_feed_uses_locale_fallback_and_validates_viewport(): void
    {
        $id = $this->listing('properties');
        $rows = $this->withSession(['locale' => 'km'])->getJson(self::AREA)->assertOk()->json('listings');
        $this->assertSame('ផ្ទះជួលសាកល្បង', collect($rows)->firstWhere('id', 'property:'.$id)['title']);
        DB::table('properties')->where('id', $id)->update(['title_km' => null]);
        $rows = $this->getJson(self::AREA)->assertOk()->json('listings');
        $this->assertSame('Map test rental', collect($rows)->firstWhere('id', 'property:'.$id)['title']);
        $this->getJson('/land-price-map/rentals')->assertUnprocessable();
        $this->getJson('/land-price-map/rentals?south=12&north=11&west=104&east=105')->assertUnprocessable();
        $this->getJson('/land-price-map/rentals?south=-100&north=90&west=-180&east=180')->assertUnprocessable();
    }

    public function test_large_viewports_are_bounded_and_report_that_zooming_is_needed(): void
    {
        $token = bin2hex(random_bytes(8));
        $rows = [];
        for ($i = 0; $i < 501; $i++) {
            $rows[] = ['slug' => 'map-limit-'.$token.'-'.$i, 'title_en' => 'Map limit test',
                'latitude' => 11.5, 'longitude' => 104.5, 'status' => 'verified'];
        }
        DB::table('properties')->insert($rows);
        $newest = $this->listing('properties');
        $response = $this->getJson(self::AREA)->assertOk()->assertJsonCount(500, 'listings')->assertJsonPath('limited', true);
        $this->assertContains('property:'.$newest, array_column($response->json('listings'), 'id'));
    }
}
