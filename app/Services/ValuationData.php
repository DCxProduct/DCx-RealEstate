<?php

namespace App\Services;

use App\Models\ValuationBoundary;
use App\Models\ValuationRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ValuationData
{
    public function model(string $kind): string
    {
        return match ($kind) {
            'records' => ValuationRecord::class,
            'boundaries' => ValuationBoundary::class,
            default => abort(404),
        };
    }

    public function record(array $input): array
    {
        $data = Validator::make($input, [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'rate_usd_sqm' => 'required|numeric|min:0|max:1000000000000',
            'year' => 'nullable|integer|between:0,2100',
            'property_type' => 'required|string|max:255',
            'case_number' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:4000',
            'market_value_usd' => 'nullable|numeric|min:0|max:1000000000000000',
            'land_area_sqm' => 'nullable|numeric|min:0|max:1000000000000',
            'source' => 'required|string|max:255',
        ])->validate();

        return [
            'latitude' => (float) $data['latitude'], 'longitude' => (float) $data['longitude'],
            'rate_usd_sqm' => (float) $data['rate_usd_sqm'], 'year' => (int) ($data['year'] ?? 0),
            'property_type' => trim($data['property_type']), 'case_number' => (string) ($data['case_number'] ?? ''),
            'address' => (string) ($data['address'] ?? ''),
            'market_value_usd' => isset($data['market_value_usd']) ? (float) $data['market_value_usd'] : null,
            'land_area_sqm' => isset($data['land_area_sqm']) ? (float) $data['land_area_sqm'] : null,
            'source' => trim($data['source']),
        ];
    }

    public function boundary(array $input): array
    {
        $data = Validator::make($input, [
            'name' => 'required|string|max:255', 'source' => 'required|string|max:255',
            'geometry' => 'required|array', 'geometry.type' => 'required|in:Polygon,MultiPolygon',
            'geometry.coordinates' => 'required|array|min:1', 'properties' => 'sometimes|array',
        ])->validate();
        $polygons = $data['geometry']['type'] === 'Polygon' ? [$data['geometry']['coordinates']] : $data['geometry']['coordinates'];
        $vertices = 0;
        foreach ($polygons as $polygon) {
            $valid = is_array($polygon) && count($polygon) > 0;
            foreach ($valid ? $polygon : [] as $ring) {
                $valid = is_array($ring) && count($ring) >= 4 && $ring[0] === $ring[count($ring) - 1];
                foreach ($valid ? $ring : [] as $point) {
                    $vertices++;
                    if (!is_array($point) || count($point) < 2 || count($point) > 3
                        || !is_numeric($point[0]) || !is_numeric($point[1])
                        || !is_finite((float) $point[0]) || !is_finite((float) $point[1])
                        || abs((float) $point[0]) > 180 || abs((float) $point[1]) > 90 || $vertices > 100000) {
                        $valid = false;
                        break;
                    }
                }
                if (!$valid) break;
            }
            if (!$valid) throw ValidationException::withMessages(['geometry' => 'Use closed Polygon/MultiPolygon rings with valid longitude/latitude coordinates (maximum 100,000 vertices).']);
        }
        return ['name' => trim($data['name']), 'source' => trim($data['source']), 'geometry' => $data['geometry'],
            'properties' => array_merge($data['properties'] ?? [], ['name' => trim($data['name'])])];
    }

    public function fingerprint(array $data): string
    {
        unset($data['source'], $data['_submission']);
        return hash('sha256', json_encode($data, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION));
    }

    public function event(string $kind, ?int $id, string $action, ?int $actor, array $details = []): void
    {
        DB::table('valuation_events')->insert(['kind' => $kind, 'item_id' => $id, 'action' => $action,
            'actor_id' => $actor, 'details' => json_encode($details, JSON_THROW_ON_ERROR), 'created_at' => now()]);
    }

    public function changed(): void
    {
        DB::table('valuation_state')->where('id', 1)->increment('revision', 1, ['updated_at' => now()]);
    }

    public function published(string $kind): array
    {
        $model = $this->model($kind);
        return $model::query()->whereNotNull('published_data')->orderBy('id')->pluck('published_data')->all();
    }

    public function dataset(string $kind): array
    {
        if ($kind === 'boundaries') {
            return ['type' => 'FeatureCollection', 'features' => array_map(fn ($item) => [
                'type' => 'Feature', 'properties' => $item['properties'], 'geometry' => $item['geometry'],
            ], $this->published('boundaries'))];
        }

        $records = $this->published('records');
        $types = array_values(array_unique(array_column($records, 'property_type')));
        sort($types, SORT_STRING);
        $indices = array_flip($types);
        $years = array_values(array_filter(array_column($records, 'year')));
        $sources = array_values(array_unique(array_column($records, 'source')));
        $sourceIndices = array_flip($sources);
        return [
            'types' => $types,
            'rows' => array_map(fn ($row) => [
                $row['latitude'], $row['longitude'], $row['rate_usd_sqm'], $row['year'], $indices[$row['property_type']],
                $row['case_number'], $row['address'], $row['market_value_usd'], $row['land_area_sqm'],
            ], $records),
            'meta' => ['recordCount' => count($records), 'boundaryCount' => ValuationBoundary::whereNotNull('published_data')->count(),
                'firstYear' => $years ? min($years) : null, 'lastYear' => $years ? max($years) : null,
                'sources' => $sources, 'sourceIndices' => array_map(fn ($row) => $sourceIndices[$row['source']], $records),
                'revision' => DB::table('valuation_state')->where('id', 1)->value('revision')],
        ];
    }
}
