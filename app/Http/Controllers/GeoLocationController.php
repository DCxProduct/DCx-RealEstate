<?php

namespace App\Http\Controllers;

use App\Services\GeoLocationDirectory;
use App\Support\AdminAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GeoLocationController extends Controller
{
    public function index(Request $request, GeoLocationDirectory $directory)
    {
        $types = $directory->allowedTypes();
        abort_if(!$types, 403);
        $filters = $request->validate([
            'type' => ['nullable', Rule::in($types)],
            'q' => 'nullable|string|max:200',
            'province' => 'nullable|string|max:32', 'district' => 'nullable|string|max:32',
            'commune' => 'nullable|string|max:32', 'village' => 'nullable|string|max:32',
            'per_page' => ['nullable', Rule::in([20, 50, 100])],
        ]);
        $query = $directory->query($types);
        if (!empty($filters['type'])) $query->where('type', $filters['type']);
        foreach (['province', 'district', 'commune', 'village'] as $type) {
            if (!empty($filters[$type])) $query->where($type.'_code', $filters[$type]);
        }
        if (filled($filters['q'] ?? null)) {
            $term = '%'.mb_strtolower(trim($filters['q'])).'%';
            $query->where(function ($search) use ($term) {
                foreach (['name_en', 'name_km', 'code', 'parent_name_en', 'parent_name_km'] as $column) {
                    $search->orWhereRaw('LOWER('.$column.') LIKE ?', [$term]);
                }
            });
        }
        $locations = $query->orderBy('code')->orderBy('type')->paginate((int) ($filters['per_page'] ?? 20))->withQueryString();
        $options = ['province' => DB::table('provinces')->orderBy('name_en')->get(['code', 'name_en', 'name_km'])];
        foreach (['district' => 'province', 'commune' => 'district', 'village' => 'commune'] as $type => $parent) {
            $level = GeoLocationDirectory::LEVELS[$type];
            $options[$type] = !empty($filters[$parent])
                ? DB::table($level['table'])->where($level['column'], $filters[$parent])->orderBy('name_en')->get(['code', 'name_en', 'name_km'])
                : collect();
        }
        $createTypes = $directory->allowedTypes('create');
        return view('admin.geo-locations', compact('locations', 'types', 'options', 'createTypes'));
    }

    private function level(string $type): array
    {
        abort_unless(isset(GeoLocationDirectory::LEVELS[$type]), 404);
        return GeoLocationDirectory::LEVELS[$type];
    }

    public function legacyIndex(Request $request, string $type)
    {
        return redirect()->route('admin.geo-locations', ['type'=>$type]);
    }

    public function create(Request $request, string $type, GeoLocationDirectory $directory)
    {
        return $this->form($type, null, $directory);
    }

    public function edit(Request $request, int $id, string $type, GeoLocationDirectory $directory)
    {
        $item = DB::table($this->level($type)['table'])->where('id', $id)->first();
        abort_unless($item, 404);
        return $this->form($type, $item, $directory);
    }

    private function form(string $type, ?object $item, GeoLocationDirectory $directory)
    {
        $types = $item ? [$type] : $directory->allowedTypes('create');
        if (!$item && in_array(old('type'), $types, true)) $type = old('type');
        $level = $this->level($type);
        $parent = null;
        $parentCode = $item && $level['parent'] ? $item->{$level['column']} : old('parent_code');
        if ($level['parent'] && filled($parentCode)) {
            $parent = DB::table(GeoLocationDirectory::LEVELS[$level['parent']]['table'])->where('code', $parentCode)->first();
        }
        return view('admin.geo-location-form', compact('type', 'level', 'types', 'item', 'parent'));
    }

    public function parents(Request $request, GeoLocationDirectory $directory)
    {
        $input = $request->validate(['type'=>['required', Rule::in(array_keys(GeoLocationDirectory::LEVELS))], 'q'=>'nullable|string|max:200', 'page'=>'nullable|integer|min:1']);
        $level = $this->level($input['type']);
        abort_unless(AdminAccess::allows(auth('admin')->user(), $level['table']), 403);
        if (!$level['parent']) return response()->json(['results'=>[], 'pagination'=>['more'=>false]]);
        $query = $directory->query([$level['parent']]);
        if (filled($input['q'] ?? null)) {
            $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower(trim($input['q']))).'%';
            $query->where(function ($q) use ($pattern) {
                foreach (['name_en','name_km','code','parent_name_en','parent_name_km'] as $column) {
                    $q->orWhereRaw('LOWER('.$column.') LIKE ? ESCAPE \'!\'', [$pattern]);
                }
            });
        }
        $rows = $query->orderBy('name_en')->paginate(50);
        $results = $rows->getCollection()->map(function ($row) {
            $name = app()->getLocale() === 'km' ? ($row->name_km ?: $row->name_en) : $row->name_en;
            $parent = app()->getLocale() === 'km' ? ($row->parent_name_km ?: $row->parent_name_en) : $row->parent_name_en;
            return ['id'=>$row->code, 'text'=>$name.' ('.$row->code.')'.($parent ? ' — '.$parent : '')];
        });
        return response()->json(['results'=>$results, 'pagination'=>['more'=>$rows->hasMorePages()]]);
    }

    private function payload(Request $request, string $type, ?object $item = null): array
    {
        $level = $this->level($type);
        $rules = ['name_en'=>'required|string|max:255', 'name_km'=>'nullable|string|max:255',
            'type'=>['required', Rule::in([$type])], 'image'=>$type === 'province' ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048' : 'prohibited'];
        if ($item) {
            $rules['code'] = ['sometimes', Rule::in([$item->code])];
            $rules['parent_code'] = $level['parent'] ? ['sometimes', Rule::in([$item->{$level['column']}])] : 'prohibited';
        } else {
            $rawCode = $request->input('code', '');
            $code = is_scalar($rawCode) ? trim((string)$rawCode) : '';
            if (ctype_digit($code) && strlen($code) <= $level['digits']) $request->merge(['code'=>str_pad($code, $level['digits'], '0', STR_PAD_LEFT)]);
            $rules['code'] = ['required', 'string', 'regex:/^[0-9]{'.$level['digits'].'}$/', Rule::unique($level['table'], 'code')];
            $rules['parent_code'] = $level['parent'] ? ['required', 'string', Rule::exists(GeoLocationDirectory::LEVELS[$level['parent']]['table'], 'code')] : 'prohibited';
        }
        $input = $request->validate($rules);
        $data = ['name_en'=>$input['name_en'], 'name_km'=>$input['name_km'] ?? null, 'updated_at'=>now()];
        if (!$item) {
            $data['code'] = $input['code'];
            $data['created_at'] = now();
            if ($level['parent']) {
                $parentLevel = GeoLocationDirectory::LEVELS[$level['parent']];
                $prefix = str_pad($input['parent_code'], $parentLevel['digits'], '0', STR_PAD_LEFT);
                if (!str_starts_with($data['code'], $prefix)) {
                    throw ValidationException::withMessages(['code'=>__('geo_locations.code_prefix', ['code'=>$prefix])]);
                }
                $data[$level['column']] = $input['parent_code'];
            }
        }
        return $data;
    }

    private function save(Request $request, string $type, ?object $item = null)
    {
        $data = $this->payload($request, $type, $item);
        $filePath = null;
        try {
            if ($request->hasFile('image')) {
                $filename = 'Province-'.Str::uuid().'.'.$request->file('image')->extension();
                $filePath = public_path('uploads/Province/'.$filename);
                $request->file('image')->move(dirname($filePath), $filename);
                $data['image'] = $filename;
            }
            DB::transaction(function () use ($type, $item, $data) {
                $query = DB::table($this->level($type)['table']);
                if ($item) $query->where('id', $item->id)->update($data);
                else $query->insert($data);
            });
        } catch (\Throwable $error) {
            if ($filePath && is_file($filePath)) unlink($filePath);
            if ($error instanceof \Illuminate\Database\QueryException && $error->getCode() === '23505') {
                throw ValidationException::withMessages(['code'=>__('validation.unique', ['attribute'=>__('geo_locations.code')])]);
            }
            throw $error;
        }
        return redirect()->route('admin.geo-locations', ['type'=>$type, 'q'=>$item?->code ?? $data['code']])
            ->with('success', __($item ? 'geo_locations.updated' : 'geo_locations.created'));
    }

    public function store(Request $request, string $type) { return $this->save($request, $type); }

    public function update(Request $request, int $id, string $type)
    {
        $item = DB::table($this->level($type)['table'])->where('id', $id)->first();
        abort_unless($item, 404);
        return $this->save($request, $type, $item);
    }

    public function legacyUpdateProvince(Request $request)
    {
        $request->validate(['id'=>'required|integer']);
        $request->merge(['type'=>'province']);
        return $this->update($request, (int)$request->id, 'province');
    }
}
