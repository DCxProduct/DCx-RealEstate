<?php

namespace Tests\Feature;

use App\Models\OtherRental;
use App\Models\Property;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RentalDetailMapTest extends TestCase
{
    use DatabaseTransactions;

    public function test_both_public_detail_maps_use_saved_coordinates_and_match_the_land_price_map_feed(): void
    {
        DB::table('settings')->where('id',1)->update(['verified_properties_only'=>'yes']);
        foreach ([
            [Property::firstOrFail(), 'main.view-property', 'property:'],
            [OtherRental::whereNotNull('info')->firstOrFail(), 'main.view-rental', 'other:'],
        ] as [$source,$route,$prefix]) {
            $listing=$source->replicate();
            $listing->slug='detail-map-'.bin2hex(random_bytes(6));
            $listing->title_en='Phum Buon "Map" <test>';
            $listing->status='verified';
            $listing->latitude='11.5389085';
            $listing->longitude='104.9178028';
            $listing->save();
            $this->get(route($route,$listing->slug))->assertOk()
                ->assertSee('data-rental-detail-map',false)
                ->assertSee('data-map-lat="11.5389085"',false)
                ->assertSee('data-map-lng="104.9178028"',false)
                ->assertSee('Phum Buon &quot;Map&quot; &lt;test&gt;',false)
                ->assertSee('rental-detail-map.js',false)
                ->assertSee('rental-location-pin.svg',false)
                ->assertDontSee('new GMaps',false)
                ->assertDontSee('maps.google.com/maps/api/js',false);
            $feed=$this->getJson('/land-price-map/rentals?south=11.53&north=11.55&west=104.91&east=104.93')->assertOk()->json('listings');
            $pin=collect($feed)->firstWhere('id',$prefix.$listing->id);
            $this->assertNotNull($pin);
            $this->assertSame((float)$listing->latitude,$pin['latitude']);
            $this->assertSame((float)$listing->longitude,$pin['longitude']);
            $listing->refresh();
            $this->assertSame('11.5389085',(string)$listing->latitude);
            $this->assertSame('104.9178028',(string)$listing->longitude);
        }
    }

    public function test_a_legacy_listing_without_coordinates_does_not_receive_a_fake_map_point(): void
    {
        $listing=Property::firstOrFail()->replicate();
        $listing->slug='no-map-'.bin2hex(random_bytes(6));
        $listing->status='verified';
        $listing->latitude=null;
        $listing->longitude=null;
        $listing->save();
        $this->get(route('main.view-property',$listing->slug))->assertOk()
            ->assertSee('data-map-lat=""',false)->assertSee('data-map-lng=""',false)
            ->assertSee('A map location has not been saved for this rental.');
    }
}
