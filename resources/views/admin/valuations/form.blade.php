@extends('layouts.admin')
@section('title', ($readonly ? __('View').' ' : ($item ? __('Edit').' ' : __('Create').' ')).($kind === 'records' ? __('valuation') : __('reference boundary')))
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><div class="adm-create-intro"><span class="adm-eyebrow">{{ $item ? __('RECORD #').$item->id : __('NEW RECORD') }}</span><h1>{{ $readonly ? __('View') : ($item ? __('Edit') : __('Create')) }} {{ $kind === 'records' ? __('valuation') : __('reference boundary') }}</h1><p>{{ __('Save a draft or submit it for review. Publication is a separate permission and action.') }}</p></div></div><a class="adm-back-link" href="{{ route($routePrefix.'index') }}">{{ __('← Back to') }} {{ $kind === 'records' ? __('valuation records') : __('reference boundaries') }}</a></div>
<div class="dcx-form-content">
<div class="valuation-admin adm-create-page">
@include('admin.valuations.shared')


@if($item && $item->published_data !== null && !$item->trashed())<p class="va-alert">{{ __('This record has a public snapshot. Editing does not change that snapshot until the amendment is reviewed and published.') }}</p>@endif
@if($item?->trashed())<p class="va-alert">{{ __('This item is in Trash and hidden from the public map. Restore it as a private draft before editing or publishing.') }}</p>@endif
@if($item?->review_note)<p class="va-alert">{{ __('Review note:') }} {{ $item->review_note }}</p>@endif
<div class="bg-white card-box border-20 va-panel dcx-form-section">
@php $values=$item?->data ?? []; $isDisabled=$readonly || $item?->trashed(); @endphp
<form method="post" action="{{ $item ? route($routePrefix.'update',['id'=>$item->id]) : route($routePrefix.'store') }}">
@csrf @if($item) @method('PUT')<input type="hidden" name="version" value="{{ $item->version }}">@endif
<fieldset @disabled($isDisabled)><div class="va-grid">
@if($kind === 'records')
@foreach([
 'case_number'=>['Case number','text',false], 'property_type'=>['Property type','text',true],
 'latitude'=>['Latitude','number',true], 'longitude'=>['Longitude','number',true],
 'rate_usd_sqm'=>['Land rate (USD / m²)','number',true], 'year'=>['Valuation year','number',false],
 'market_value_usd'=>['Market valuation (USD)','number',false], 'land_area_sqm'=>['Land area (m²)','number',false],
] as $field=>[$label,$type,$required])
<div class="va-field"><label for="va-{{ $field }}">{{ __($label) }}{{ $required ? ' *' : '' }}</label><input class="form-control" id="va-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field,$values[$field] ?? '') }}" @required($required) @if($type==='number') step="{{ $field==='year' ? '1' : 'any' }}" @endif @if($field==='latitude') min="-90" max="90" @elseif($field==='longitude') min="-180" max="180" @elseif($type==='number') min="0" @endif @if($type==='text') maxlength="255" @endif>@if($field==='year')<small class="va-help">{{ __('Leave blank or enter 0 when the year is unknown.') }}</small>@endif</div>
@endforeach
<div class="va-field va-full"><label for="va-address">{{ __('Address') }}</label><textarea class="form-control" id="va-address" name="address" maxlength="4000">{{ old('address',$values['address'] ?? '') }}</textarea></div>
@else
<div class="va-field va-full"><label for="va-name">{{ __('Boundary name *') }}</label><input class="form-control" id="va-name" name="name" value="{{ old('name',$values['name'] ?? '') }}" required maxlength="255"></div>
<div class="va-field va-full"><label for="va-geometry">{{ __('GeoJSON geometry *') }}</label><textarea class="form-control" id="va-geometry" name="geometry" required style="min-height:260px">{{ old('geometry',isset($values['geometry']) ? json_encode($values['geometry'],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) : '') }}</textarea><small class="va-help">{{ __('A Polygon or MultiPolygon geometry object with type and coordinates in longitude, latitude order. Use Imports for KML or full GeoJSON files. These are reference boundaries, not verified cadastral boundaries.') }}</small></div>
@endif
</div>
@unless($isDisabled)<div class="va-actions mt-4"><button class="btn btn-outline-secondary" name="submit_review" value="0">{{ __('Save draft') }}</button><button class="btn-two" name="submit_review" value="1">{{ __('Save & submit for review') }}</button></div>@endunless
</fieldset></form>
</div>
@if($item)
@include('admin.valuations.history')
@endif
</div>

</div>
</section>
@endsection
