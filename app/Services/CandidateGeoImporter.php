<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class CandidateGeoImporter
{
    public function import(array $rows, bool $apply = false): array
    {
        $source = [];
        $codes = [];
        foreach ($rows as $row) {
            $level = GeoLocationDirectory::LEVELS[$row['type'] ?? ''] ?? null;
            if (!$level || !preg_match('/^\d{'.$level['digits'].'}$/D', (string) ($row['code'] ?? '')) || empty($row['name_en'])) {
                throw new RuntimeException('Candidate contains a location with an invalid type, code or name.');
            }
            $key = $row['type'].':'.$row['code'];
            if (isset($codes[$key]) || isset($source[$row['id']])) throw new RuntimeException('Candidate contains duplicate geographic identifiers.');
            $codes[$key] = true;
            $source[$row['id']] = $row;
        }
        foreach ($source as $row) {
            $level = GeoLocationDirectory::LEVELS[$row['type']];
            if (!$level['parent']) continue;
            $parent = $source[$row['parent_id'] ?? ''] ?? null;
            if (!$parent || $parent['type'] !== $level['parent'] || !str_starts_with($row['code'], $parent['code'])) {
                throw new RuntimeException('Candidate contains an invalid parent hierarchy at '.$row['code'].'.');
            }
        }
        $enabled = function ($row) use ($source): bool {
            while ($row) {
                if (!in_array($row['is_active'] ?? false, [true, 1, '1', 't'], true)) return false;
                $row = $source[$row['parent_id'] ?? ''] ?? null;
            }
            return true;
        };

        return DB::transaction(function () use ($source, $apply, $enabled) {
            $report = ['applied' => $apply, 'source_records' => count($source), 'skipped_inactive_or_parent' => 0, 'levels' => []];
            $mapping = [];
            foreach (GeoLocationDirectory::LEVELS as $type => $level) {
                $query = DB::table($level['table'])->orderBy('id');
                $current = ($apply ? $query->lockForUpdate() : $query)->get();
                $index = [];
                foreach ($current as $record) {
                    $canonical = str_pad($record->code, $level['digits'], '0', STR_PAD_LEFT);
                    if (isset($index[$canonical])) throw new RuntimeException('Existing geographic codes are ambiguous at '.$canonical.'.');
                    $index[$canonical] = $record;
                    $mapping[$type][$canonical] = $record->code;
                }
                $counts = ['before' => $current->count(), 'inserted' => 0, 'updated_names' => 0, 'unchanged' => 0, 'legacy_retained' => 0];
                $seen = [];
                $updates = [];
                foreach ($source as $row) {
                    if ($row['type'] !== $type) continue;
                    if (!$enabled($row)) { $report['skipped_inactive_or_parent']++; continue; }
                    $parentCode = null;
                    if ($level['parent']) {
                        $parent = $source[$row['parent_id']];
                        $parentCode = $mapping[$level['parent']][$parent['code']] ?? null;
                        if ($parentCode === null) throw new RuntimeException('A required target parent is missing.');
                    }
                    $existing = $index[$row['code']] ?? null;
                    if ($existing && $level['column'] && $existing->{$level['column']} !== $parentCode) {
                        throw new RuntimeException('Import would change an existing parent at '.$row['code'].'.');
                    }
                    $seen[$row['code']] = true;
                    $values = ['code' => $existing?->code ?? $row['code'], 'name_en' => $row['name_en'], 'name_km' => $row['name_kh'] ?: $row['name_en']];
                    if ($level['column']) $values[$level['column']] = $parentCode;
                    $mapping[$type][$row['code']] = $values['code'];
                    if (!$existing) {
                        $counts['inserted']++;
                        if ($apply) DB::table($level['table'])->insert($values + ['created_at' => now(), 'updated_at' => now()]);
                    } elseif ($existing->name_en !== $values['name_en'] || $existing->name_km !== $values['name_km']) {
                        $counts['updated_names']++;
                        $updates[] = $values + ['id' => $existing->id, 'updated_at' => now()];
                    } else {
                        $counts['unchanged']++;
                    }
                }
                if ($apply) {
                    foreach (array_chunk($updates, 400) as $chunk) {
                        DB::table($level['table'])->upsert($chunk, ['code'], ['name_en', 'name_km', 'updated_at']);
                    }
                }
                $counts['legacy_retained'] = count(array_diff_key($index, $seen));
                $counts['after'] = $counts['before'] + $counts['inserted'];
                $report['levels'][$level['table']] = $counts;
            }
            return $report;
        });
    }
}
