<?php

namespace App\Services;

use App\Support\AdminAccess;
use Illuminate\Support\Facades\DB;

class GeoLocationDirectory
{
    public const LEVELS = [
        'province' => ['table' => 'provinces', 'digits' => 2, 'parent' => null, 'column' => null],
        'district' => ['table' => 'districts', 'digits' => 4, 'parent' => 'province', 'column' => 'province_code'],
        'commune' => ['table' => 'communes', 'digits' => 6, 'parent' => 'district', 'column' => 'district_code'],
        'village' => ['table' => 'villages', 'digits' => 8, 'parent' => 'commune', 'column' => 'commune_code'],
    ];

    public function allowedTypes(string $action = 'view'): array
    {
        return array_keys(array_filter(self::LEVELS, fn ($level) => AdminAccess::allows(auth('admin')->user(), $level['table'], $action)));
    }

    public function query(array $types)
    {
        $union = null;
        foreach ($types as $type) {
            $level = self::LEVELS[$type];
            $query = DB::table($level['table'].' as location');
            $paths = ['province' => 'NULL', 'district' => 'NULL', 'commune' => 'NULL', 'village' => 'NULL'];
            $paths[$type] = 'location.code';
            $columns = ['location.id', 'location.code', 'location.name_en', 'location.name_km'];
            if ($level['parent']) {
                $parent = self::LEVELS[$level['parent']];
                $query->leftJoin($parent['table'].' as parent', 'parent.code', '=', 'location.'.$level['column']);
                $columns = array_merge($columns, ['parent.code as parent_code', 'parent.name_en as parent_name_en', 'parent.name_km as parent_name_km']);
                $paths[$level['parent']] = 'location.'.$level['column'];
                if ($parent['parent']) {
                    $grandparent = self::LEVELS[$parent['parent']];
                    $query->leftJoin($grandparent['table'].' as grandparent', 'grandparent.code', '=', 'parent.'.$parent['column']);
                    $paths[$parent['parent']] = 'parent.'.$parent['column'];
                    if ($grandparent['parent']) $paths[$grandparent['parent']] = 'grandparent.'.$grandparent['column'];
                }
            } else {
                $columns = array_merge($columns, [DB::raw('NULL as parent_code'), DB::raw('NULL as parent_name_en'), DB::raw('NULL as parent_name_km')]);
            }
            $query->select($columns)->selectRaw("'{$type}' as type");
            foreach ($paths as $name => $expression) $query->selectRaw($expression.' as '.$name.'_code');
            $union = $union ? $union->unionAll($query) : $query;
        }
        return DB::query()->fromSub($union, 'geo');
    }
}
