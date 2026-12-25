<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\ValuationData;
use App\Services\RentalMapData;

class ValuationMapController extends Controller
{
    public function index(): View
    {
        return view('main.valuation-map');
    }

    public function data(Request $request): JsonResponse
    {
        return $this->dataset($request, 'valuations.json');
    }

    public function parcels(Request $request): JsonResponse
    {
        return $this->dataset($request, 'parcels.geojson');
    }

    public function rentals(Request $request): JsonResponse
    {
        $bounds = $request->validate([
            'south' => 'required|numeric|between:-90,90',
            'north' => 'required|numeric|between:-90,90|gte:south',
            'west' => 'required|numeric|between:-180,180',
            'east' => 'required|numeric|between:-180,180|gte:west',
        ]);

        return response()->json(app(RentalMapData::class)->within($bounds), 200, [
            'Cache-Control' => 'no-store',
            'X-Content-Type-Options' => 'nosniff',
        ], JSON_UNESCAPED_UNICODE);
    }

    public function searchRentals(Request $request): JsonResponse
    {
        $input = $request->validate(['q' => 'required|string|max:150']);
        return response()->json(app(RentalMapData::class)->within([
            'south' => -90, 'north' => 90, 'west' => -180, 'east' => 180,
        ], $input['q'], 20), 200, [
            'Cache-Control' => 'no-store', 'X-Content-Type-Options' => 'nosniff',
        ], JSON_UNESCAPED_UNICODE);
    }

    private function dataset(Request $request, string $filename): JsonResponse
    {
        abort_unless(Schema::hasTable('valuation_state'), 503, 'Valuation database setup is required.');
        return DB::transaction(function () use ($request, $filename) {
            $state = DB::table('valuation_state')->where('id', 1)->sharedLock()->first();
            $response = response()->json(null, 200, [
                'Content-Type' => 'application/json; charset=utf-8',
                'Cache-Control' => 'public, max-age=0, must-revalidate',
                'X-Content-Type-Options' => 'nosniff',
            ], JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
            $response->setEtag('valuation-db-v1-'.$filename.'-'.$state->revision);
            if ($response->isNotModified($request)) return $response;
            $response->setData(app(ValuationData::class)->dataset($filename === 'parcels.geojson' ? 'boundaries' : 'records'));
            return $response;
        });
    }
}
