<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RentalAreaLookupTest extends TestCase
{
    use DatabaseTransactions;

    private const BASE = '/rental-location/area?province=12&district=1201&commune=120110';

    public function test_each_hierarchy_level_resolves_its_own_reference_point(): void
    {
        foreach ([
            ['province=12','province','12'],
            ['province=12&district=1201','district','1201'],
            ['province=12&district=1201&commune=120110','commune','120110'],
            ['province=12&district=1201&commune=120110&village=12011004','village','12011004'],
        ] as [$query,$type,$code]) {
            $this->getJson('/rental-location/area?'.$query)->assertOk()
                ->assertJsonPath('location.type',$type)->assertJsonPath('location.code',$code)
                ->assertJsonPath('location.precision','selected_area');
        }
        $buon = $this->getJson(self::BASE.'&village=12011004')->assertOk()->json('location');
        $muoy = $this->getJson(self::BASE.'&village=12011001')->assertOk()->json('location');
        $this->assertSame('Phum Buon',$buon['label']);
        $this->assertEqualsWithDelta(11.5386253,$buon['latitude'],0.0000001);
        $this->assertEqualsWithDelta(104.9170806,$buon['longitude'],0.0000001);
        $this->assertNotSame($buon['latitude'],$muoy['latitude']);
        $this->assertNotSame($buon['longitude'],$muoy['longitude']);
    }

    public function test_children_must_belong_to_the_selected_parent_chain(): void
    {
        $this->getJson(self::BASE.'&village=01020101')->assertUnprocessable()->assertJsonValidationErrors('village');
        $this->getJson('/rental-location/area?province=12&district=0102')->assertUnprocessable()->assertJsonValidationErrors('district');
        $this->getJson('/rental-location/area?province=12&village=12011004')->assertUnprocessable();
        $this->getJson('/rental-location/area?province=unknown')->assertUnprocessable();
    }

    public function test_unmapped_or_renamed_villages_fall_back_to_their_mapped_parent_without_fake_coordinates(): void
    {
        DB::table('villages')->insert(['code'=>'12011099','commune_code'=>'120110','name_en'=>'A new village']);
        $this->getJson(self::BASE.'&village=12011099')->assertOk()->assertJsonPath('requested_type','village')
            ->assertJsonPath('location.type','commune')->assertJsonPath('location.precision','parent_area');
        DB::table('villages')->where('code','12011004')->update(['name_en'=>'A completely different location']);
        $this->getJson(self::BASE.'&village=12011004')->assertOk()->assertJsonPath('location.type','commune');
    }

    public function test_display_names_use_the_existing_database_and_language(): void
    {
        DB::table('villages')->where('code','12011004')->update(['name_km'=>'ភូមិបួនសាកល្បង']);
        $this->withSession(['locale'=>'km'])->getJson(self::BASE.'&village=12011004')->assertOk()
            ->assertJsonPath('location.label','ភូមិបួនសាកល្បង');
        $this->getJson('/get-villages/120110')->assertOk()->assertJsonFragment(['code'=>'12011004','name'=>'ភូមិបួនសាកល្បង']);
    }
}
