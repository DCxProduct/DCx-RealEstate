<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class RentalMapData
{
    public function within(array $bounds, ?string $search = null, int $limit = 500): array
    {
        $settings = Setting::findOrFail(1);
        $locale = app()->getLocale() === 'km' ? 'km' : 'en';
        $listings = collect();

        foreach ([
            ['properties', 'property_types', 'property_type', 'property', 'main.view-property'],
            ['other_rentals', 'other_rental_types', 'type', 'other', 'main.view-rental'],
        ] as [$table, $types, $typeColumn, $kind, $route]) {
            $query = DB::table($table.' as listing')
                ->leftJoin($types.' as category', 'category.id', '=', 'listing.'.$typeColumn)
                ->whereBetween('listing.latitude', [$bounds['south'], $bounds['north']])
                ->whereBetween('listing.longitude', [$bounds['west'], $bounds['east']])
                ->where(fn ($q) => $q->where('listing.latitude', '!=', 0)->orWhere('listing.longitude', '!=', 0))
                ->whereNotNull('listing.slug')->where('listing.slug', '!=', '');

            // Match the public rental directories, including user-owned listings.
            if ($settings->verified_properties_only === 'yes') {
                $query->where('listing.status', 'verified');
            }
            if ($search !== null) {
                $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower(trim($search))).'%';
                $query->where(function ($query) use ($pattern) {
                    foreach (['title_en', 'title_km', 'address'] as $column) {
                        $query->orWhereRaw("LOWER(COALESCE(listing.{$column}, '')) LIKE ? ESCAPE '!'", [$pattern]);
                    }
                });
            }

            $rows = $query->select([
                'listing.id', 'listing.slug', 'listing.title_en', 'listing.title_km',
                'listing.price', 'listing.latitude', 'listing.longitude', 'listing.address', 'listing.updated_at',
                'category.title_en as category_en', 'category.title_km as category_km',
            ])->orderByRaw('CASE WHEN listing.updated_at IS NULL THEN 1 ELSE 0 END')
                ->orderByDesc('listing.updated_at')->orderByDesc('listing.id')->limit($limit + 1)->get();

            foreach ($rows as $row) {
                $listings->push([
                    'id' => $kind.':'.$row->id,
                    'kind' => $kind,
                    'title' => $row->{'title_'.$locale} ?: $row->title_en,
                    'category' => $row->{'category_'.$locale} ?: $row->category_en,
                    'latitude' => (float) $row->latitude,
                    'longitude' => (float) $row->longitude,
                    'price' => $row->price,
                    'price_label' => trim($settings->currency_symbol.number_format((float) $row->price, 2).' '.($settings->currency_code ?: $settings->currency)),
                    'address' => $row->address,
                    'url' => route($route, $row->slug),
                    '_updated_at' => $row->updated_at,
                ]);
            }
        }

        return [
            'listings' => $listings->sortByDesc('_updated_at')->take($limit)
                ->map(fn ($listing) => collect($listing)->except('_updated_at')->all())->values()->all(),
            'limited' => $listings->count() > $limit,
        ];
    }
}
