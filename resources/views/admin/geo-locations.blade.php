@extends('layouts.admin')
@section('title', __('geo_locations.title'))
@section('style')<link rel="stylesheet" href="{{ asset('main/css/geo-locations.css') }}?v={{ filemtime(public_path('main/css/geo-locations.css')) }}">@endsection
@section('content')
<div class="adm-geo-workspace">
    
    <div class="bg-white card-box dcx-list-panel border-20 adm-geo-card">
<div class="dcx-list-heading adm-page-toolbar">
        <div><span class="adm-eyebrow">{{ __('geo_locations.settings') }}</span><h1>{{ __('geo_locations.title') }}</h1><p>{{ __('geo_locations.description') }}</p></div>
        @if($createTypes)
        @php $createType = in_array(request('type'), $createTypes, true) ? request('type') : $createTypes[0]; @endphp
        <a class="btn-two" href="{{ route('admin.geo.'.$createType.'.create') }}"><i class="fa-regular fa-plus" aria-hidden="true"></i> {{ __('geo_locations.create') }}</a>
        @endif
    </div>

        <form method="get" class="adm-geo-filters" id="geo-filters" data-auto-filter>
            <div class="adm-geo-search"><label for="geo-search">{{ __('geo_locations.search') }}</label><input type="search" id="geo-search" name="q" value="{{ request('q') }}" maxlength="200" placeholder="{{ __('geo_locations.search_hint') }}"></div>
            <div><label for="geo-type">{{ __('geo_locations.show_type') }}</label><select id="geo-type" name="type"><option value="">{{ __('geo_locations.all_types') }}</option>@foreach($types as $type)<option value="{{ $type }}" @selected(request('type')===$type)>{{ __('geo_locations.types.'.$type) }}</option>@endforeach</select></div>
            @foreach(['province','district','commune','village'] as $type)
            <div><label for="geo-{{ $type }}">{{ __('geo_locations.types.'.$type) }}</label><select id="geo-{{ $type }}" name="{{ $type }}" data-geo-level="{{ $type }}" @disabled($type!=='province' && $options[$type]->isEmpty())><option value="">{{ __('geo_locations.all') }}</option>@foreach($options[$type] as $option)<option value="{{ $option->code }}" @selected(request($type)===$option->code)>{{ app()->getLocale()==='km' ? ($option->name_km ?: $option->name_en) : $option->name_en }}</option>@endforeach</select></div>
            @endforeach
            <a class="btn btn-outline-secondary" href="{{ route('admin.geo-locations') }}">{{ __('geo_locations.reset') }}</a>
            <noscript><button class="btn-two" type="submit">{{ __('geo_locations.apply') }}</button></noscript>
        </form>
        <div class="adm-geo-result-count">{{ number_format($locations->total()) }} {{ __('geo_locations.results') }}</div>
        <div class="table-responsive"><table class="table property-list-table adm-geo-table">
            <thead><tr><th>#</th><th>{{ __('geo_locations.name') }}</th><th>{{ __('geo_locations.code') }}</th><th>{{ __('geo_locations.type') }}</th><th>{{ __('geo_locations.parent') }}</th><th>{{ __('geo_locations.actions') }}</th></tr></thead>
            <tbody>@forelse($locations as $location)
                <tr>
                    <td>{{ $locations->firstItem()+$loop->index }}</td>
                    <td><strong>{{ app()->getLocale()==='km' ? ($location->name_km ?: $location->name_en) : $location->name_en }}</strong><small>{{ app()->getLocale()==='km' ? $location->name_en : $location->name_km }}</small></td>
                    <td><code>{{ $location->code }}</code></td>
                    <td><span class="adm-geo-type" data-type="{{ $location->type }}">{{ __('geo_locations.types.'.$location->type) }}</span></td>
                    <td>{{ app()->getLocale()==='km' ? ($location->parent_name_km ?: $location->parent_name_en) : $location->parent_name_en }}@if($location->parent_code)<small>{{ $location->parent_code }}</small>@else — @endif</td>
                    <td>
                        @php $editRoute = 'admin.geo.'.$location->type.'.edit'; @endphp
                        @adminRoute($editRoute)<a class="adm-geo-edit" href="{{ route($editRoute, $location->id) }}"><i class="fa-regular fa-pen" aria-hidden="true"></i> {{ __('geo_locations.edit') }}</a>@endadminRoute
                    </td>
                </tr>
            @empty<tr><td colspan="6" class="text-center py-5">{{ __('geo_locations.empty') }}</td></tr>@endforelse</tbody>
        </table></div>
        <div class="adm-geo-footer dcx-list-footer">
            <div class="adm-geo-per-page"><label for="geo-per-page">{{ __('geo_locations.per_page') }}</label><select id="geo-per-page" name="per_page" form="geo-filters">@foreach([20,50,100] as $size)<option value="{{ $size }}" @selected((int)request('per_page',20)===$size)>{{ $size }}</option>@endforeach</select></div>
            <div class="adm-geo-pagination">{{ $locations->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
document.getElementById('geo-per-page').addEventListener('change', () => document.getElementById('geo-filters').requestSubmit());
document.querySelectorAll('[data-geo-level]').forEach(select => select.addEventListener('change', () => {
    const levels = ['province','district','commune','village'];
    levels.slice(levels.indexOf(select.dataset.geoLevel)+1).forEach(level => { document.getElementById('geo-'+level).value = ''; });
}));
</script>
@endsection
