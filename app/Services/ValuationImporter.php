<?php

namespace App\Services;

use App\Models\ValuationImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ValuationImporter
{
    public function __construct(private ValuationData $data) {}

    public function parse(string $contents, string $extension, string $kind, string $source): array
    {
        if (strlen($contents) > 20 * 1024 * 1024) $this->invalid('Import files up to 20 MB at a time.');
        $this->importMemory();
        if ($extension === 'csv' && $kind === 'records') {
            $stream = fopen('php://temp', 'r+');
            fwrite($stream, $contents);
            rewind($stream);
            $headers = fgetcsv($stream, escape: '');
            if (!$headers) $this->invalid('The CSV has no header.');
            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
            if (count(array_unique($headers)) !== count($headers)) $this->invalid('CSV header names must be unique.');
            $rows = [];
            while (($values = fgetcsv($stream, escape: '')) !== false) {
                if ($values === [null]) continue;
                if (count($values) !== count($headers)) $this->invalid('CSV column count does not match its header.');
                $rows[] = array_combine($headers, array_map(fn ($value) => $value === '' ? null : $value, $values));
                if (count($rows) > 50000) $this->invalid('Import up to 50,000 records at a time.');
            }
            fclose($stream);
            return $this->normalize($rows, $kind, $source);
        }
        if ($extension === 'kml' && $kind === 'boundaries') {
            return $this->normalize($this->kml($contents), $kind, $source);
        }
        if (!in_array($extension, ['json', 'geojson'], true)) $this->invalid('Use JSON/CSV for valuations or KML/GeoJSON for boundaries.');
        try {
            $input = json_decode($contents, true, 64, JSON_THROW_ON_ERROR);
        } catch (\JsonException $error) {
            $this->invalid('The JSON file is invalid: '.$error->getMessage());
        }
        if (!is_array($input)) $this->invalid('Use a JSON array or dataset object.');
        if ($kind === 'records' && isset($input['rows'], $input['types'])) {
            if (!is_array($input['rows']) || !array_is_list($input['rows']) || !is_array($input['types']) || !array_is_list($input['types'])) {
                $this->invalid('The legacy dataset must contain rows and types arrays.');
            }
            $rows = [];
            foreach ($input['rows'] as $index => $row) {
                if (!is_array($row) || !array_is_list($row) || count($row) !== 9 || !is_int($row[4]) || !isset($input['types'][$row[4]])) {
                    $this->invalid('Invalid legacy valuation row '.($index + 1).'.');
                }
                $rows[] = ['latitude' => $row[0], 'longitude' => $row[1], 'rate_usd_sqm' => $row[2],
                    'year' => $row[3], 'property_type' => $input['types'][$row[4]], 'case_number' => $row[5],
                    'address' => $row[6], 'market_value_usd' => $row[7], 'land_area_sqm' => $row[8]];
            }
            return $this->normalize($rows, $kind, $source);
        }
        if ($kind === 'boundaries') {
            if (($input['type'] ?? '') !== 'FeatureCollection' || !is_array($input['features'] ?? null)) {
                $this->invalid('Use a GeoJSON FeatureCollection for reference boundaries.');
            }
            return $this->normalize($input['features'], $kind, $source);
        }
        if (isset($input['records']) && !is_array($input['records'])) $this->invalid('The records field must be an array.');
        return $this->normalize($input['records'] ?? $input, $kind, $source);
    }

    private function normalize(array $rows, string $kind, string $source): array
    {
        if (!array_is_list($rows) || count($rows) < 1 || count($rows) > 50000) $this->invalid('Import between 1 and 50,000 records.');
        $result = [];
        $errors = [];
        foreach ($rows as $index => $row) {
            try {
                if (!is_array($row)) $this->invalid('Each record must be an object.');
                if ($kind === 'boundaries') {
                    if (!is_array($row['properties'] ?? [])) $this->invalid('GeoJSON properties must be an object.');
                    $row = ['name' => $row['properties']['name'] ?? $row['name'] ?? 'Reference boundary '.($index + 1),
                        'geometry' => $row['geometry'] ?? null, 'properties' => $row['properties'] ?? [], 'source' => $source];
                } else {
                    $row['source'] = $source;
                }
                $result[] = $kind === 'records' ? $this->data->record($row) : $this->data->boundary($row);
            } catch (ValidationException $error) {
                $errors[] = 'Row '.($index + 1).': '.implode(' ', $error->validator->errors()->all());
                if (count($errors) >= 20) break;
            }
        }
        if ($errors) $this->invalid(implode("\n", $errors).' No records were imported.');
        return $result;
    }

    private function kml(string $contents): array
    {
        // No external entities, DTDs or network fetches are accepted in uploaded XML.
        if (preg_match('/<!\s*(DOCTYPE|ENTITY)/i', $contents)) $this->invalid('KML must not contain DTD or entity declarations.');
        $previous = libxml_use_internal_errors(true);
        try {
            $xml = simplexml_load_string($contents, \SimpleXMLElement::class, LIBXML_NONET);
            if (!$xml) $this->invalid('The KML file could not be read.');
            $features = [];
            foreach ($xml->xpath('//*[local-name()="Placemark"]') as $placemark) {
                $names = $placemark->xpath('./*[local-name()="name"]');
                foreach ($placemark->xpath('.//*[local-name()="Polygon"]') as $polygon) {
                    $rings = [];
                    foreach (['outerBoundaryIs', 'innerBoundaryIs'] as $boundary) {
                        foreach ($polygon->xpath('./*[local-name()="'.$boundary.'"]//*[local-name()="coordinates"]') as $coordinate) {
                            $ring = [];
                            foreach (preg_split('/\s+/', trim((string) $coordinate)) as $position) {
                                $parts = explode(',', $position);
                                if (count($parts) < 2 || !is_numeric($parts[0]) || !is_numeric($parts[1])) $this->invalid('Invalid KML coordinate.');
                                $ring[] = [(float) $parts[0], (float) $parts[1]];
                            }
                            if ($ring && $ring[0] !== end($ring)) $ring[] = $ring[0];
                            $rings[] = $ring;
                        }
                    }
                    $features[] = ['geometry' => ['type' => 'Polygon', 'coordinates' => $rings],
                        'properties' => ['name' => (string) ($names[0] ?? 'Reference boundary')]];
                    if (count($features) > 50000) $this->invalid('Import up to 50,000 polygons at a time.');
                }
            }
            return $features;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    public function stage(string $contents, string $filename, string $kind, string $source, ?int $actor, bool $keepDuplicates = false): ValuationImport
    {
        $fingerprint = hash('sha256', $contents);
        $existing = ValuationImport::where('fingerprint', $fingerprint)->first();
        if ($existing) {
            if ($existing->status === 'staged') return $existing;
            $this->invalid('This exact file has already been imported (batch #'.$existing->id.').');
        }
        $rows = $this->parse($contents, strtolower(pathinfo($filename, PATHINFO_EXTENSION)), $kind, $source);
        $model = $this->data->model($kind);
        $known = $model::withTrashed()->pluck('fingerprint')->flip()->all();
        $seen = [];
        $accepted = [];
        $duplicates = 0;
        foreach ($rows as $row) {
            $key = $this->data->fingerprint($row);
            if (isset($known[$key]) || isset($seen[$key])) {
                $duplicates++;
                if (!$keepDuplicates) continue;
            }
            $seen[$key] = true;
            $accepted[] = $row;
        }
        return DB::transaction(function () use ($accepted, $duplicates, $rows, $source, $filename, $kind, $actor, $fingerprint, $keepDuplicates) {
            $import = ValuationImport::create(['source_name' => $source, 'filename' => basename($filename), 'kind' => $kind,
                'fingerprint' => $fingerprint, 'staged_data' => $accepted, 'created_by' => $actor,
                'summary' => ['received' => count($rows), 'accepted' => count($accepted), 'duplicates' => $duplicates,
                    'kept_duplicates' => $keepDuplicates], 'metadata' => ['format' => strtolower(pathinfo($filename, PATHINFO_EXTENSION))]]);
            $this->data->event('imports', $import->id, 'staged', $actor, $import->summary);
            return $import;
        });
    }

    public function commit(int $id, ?int $actor): ValuationImport
    {
        $this->importMemory();
        return DB::transaction(function () use ($id, $actor) {
            $import = ValuationImport::lockForUpdate()->findOrFail($id);
            if ($import->status !== 'staged') $this->invalid('This batch has already been committed.');
            DB::table('valuation_state')->where('id', 1)->lockForUpdate()->first();
            $model = $this->data->model($import->kind);
            // Recheck while committing: another batch may have imported the same rows after preview.
            $known = $model::withTrashed()->pluck('fingerprint')->flip()->all();
            $inserted = 0;
            foreach (array_chunk($import->staged_data ?? [], 250) as $chunk) {
                $values = [];
                foreach ($chunk as $row) {
                    $key = $this->data->fingerprint($row);
                    if (!($import->summary['kept_duplicates'] ?? false) && isset($known[$key])) continue;
                    $known[$key] = true;
                    $values[] = ['import_id' => $import->id, 'data' => json_encode($row, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION),
                        'fingerprint' => $key, 'status' => 'draft', 'version' => 1, 'created_by' => $actor,
                        'updated_by' => $actor, 'created_at' => now(), 'updated_at' => now()];
                }
                if ($values) $model::insert($values);
                $inserted += count($values);
            }
            $import->update(['status' => 'committed', 'committed_at' => now(), 'staged_data' => null,
                'summary' => array_merge($import->summary, ['inserted' => $inserted])]);
            $this->data->event('imports', $import->id, 'committed', $actor, ['inserted' => $inserted]);
            return $import;
        });
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['file' => $message]);
    }

    private function importMemory(): void
    {
        // Bounded bulk parsing is heavier than a normal page. This changes only
        // this PHP process/request, never the site's saved PHP configuration.
        $limit = ini_get('memory_limit');
        $bytes = (int) $limit * match (strtolower(substr($limit, -1))) { 'g' => 1073741824, 'm' => 1048576, 'k' => 1024, default => 1 };
        if ($bytes > 0 && $bytes < 512 * 1024 * 1024) ini_set('memory_limit', '512M');
    }
}
