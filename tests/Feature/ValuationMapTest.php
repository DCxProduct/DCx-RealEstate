<?php

namespace Tests\Feature;

use Tests\TestCase;

class ValuationMapTest extends TestCase
{
    public function test_map_is_available_to_visitors_without_signing_in(): void
    {
        $this->get('/land-price-map')
            ->assertOk()
            ->assertSee('Cambodia Land Price Map')
            ->assertSee('vm-filter-form', false)
            ->assertSee('vm-draw-parcel', false);
    }

    public function test_valuation_records_are_public_and_database_backed(): void
    {
        $response = $this->get('/land-price-map/data')->assertOk();
        $response->assertHeader('Content-Type', 'application/json; charset=utf-8');
        $data = $response->json();

        $this->assertCount(\App\Models\ValuationRecord::whereNotNull('published_data')->count(), $data['rows']);
        $this->assertSame(count($data['rows']), $data['meta']['recordCount']);
        $this->assertArrayHasKey('revision', $data['meta']);
        $this->assertArrayHasKey('types', $data);
    }

    public function test_kml_boundaries_are_available_separately_and_support_cache_validation(): void
    {
        $response = $this->get('/land-price-map/parcels')->assertOk();
        $data = $response->json();
        $this->assertSame('FeatureCollection', $data['type']);
        $this->assertCount(\App\Models\ValuationBoundary::whereNotNull('published_data')->count(), $data['features']);
        $ring = $data['features'][0]['geometry']['coordinates'][0];
        $this->assertSame($ring[0], $ring[count($ring) - 1]);

        $this->withHeader('If-None-Match', $response->headers->get('ETag'))
            ->get('/land-price-map/parcels')->assertStatus(304);
    }
}
