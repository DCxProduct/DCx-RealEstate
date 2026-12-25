<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RentalAreaLookup
{
    public function locate(array $selection): array
    {
        $chain = [];
        foreach (GeoLocationDirectory::LEVELS as $type => $level) {
            if (empty($selection[$type])) break;
            $query = DB::table($level['table'])->where('code', $selection[$type]);
            if ($level['parent']) $query->where($level['column'], $chain[$level['parent']]->code);
            $row = $query->first(['code', 'name_en', 'name_km']);
            if (!$row) throw ValidationException::withMessages([$type => 'Select a location belonging to its selected parent.']);
            $chain[$type] = $row;
        }
        $requested = array_key_last($chain);
        $result = ['requested_type' => $requested, 'requested_code' => $chain[$requested]->code, 'location' => null];
        $path = resource_path('data/rental-area-points.json');
        $points = is_file($path) ? (json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR)['points'] ?? []) : [];
        foreach (array_reverse($chain, true) as $type => $row) {
            $canonical = str_pad($row->code, GeoLocationDirectory::LEVELS[$type]['digits'], '0', STR_PAD_LEFT);
            $point = $points[$canonical] ?? null;
            // Codes can be reassigned after administrative changes; require a matching name too.
            if (!$point || $this->nameKey($point[2]) !== $this->nameKey($row->name_en)) continue;
            $result['location'] = [
                'type' => $type, 'code' => $row->code,
                'label' => app()->getLocale() === 'km' ? ($row->name_km ?: $row->name_en) : $row->name_en,
                'latitude' => $point[0], 'longitude' => $point[1],
                'zoom' => ['province'=>9, 'district'=>12, 'commune'=>15, 'village'=>17][$type],
                'precision' => $type === $requested ? 'selected_area' : 'parent_area',
            ];
            break;
        }
        return $result;
    }

    private function nameKey(string $name): string
    {
        $name = strtolower(Str::ascii($name));
        $name = preg_replace('/\b(province|capital|district|khan|commune|sangkat|village|khum|khaet|krong)\b/', '', $name);
        $name = preg_replace('/[^a-z0-9]/', '', $name);
        // The gazetteer's printed 120110 label truncates "Ti Muoy" to "Ti Muo".
        return preg_replace('/timuoy?$/', 'timuoy', $name);
    }
}
