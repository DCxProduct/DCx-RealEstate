@extends('layouts.user')
@section('title', __($item ? 'user_valuation.edit' : 'user_valuation.create'))
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><div class="adm-create-intro"><h1>{{ __($item ? 'user_valuation.edit' : 'user_valuation.create') }}</h1><p>{{ __('user_valuation.intro') }}</p></div></div><a class="adm-back-link" href="{{ route('user.valuations.index') }}">← {{ __('user_valuation.back') }}</a></div>
<div class="dcx-form-content">
@php $values=$item?->data ?? []; @endphp
<div class="valuation-admin adm-create-page">


@if($errors->any())<div class="va-alert va-errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@if($item?->review_note)<p class="va-alert">{{ $item->review_note }}</p>@endif
@if($item && $item->published_data !== null)<p class="va-alert">{{ __('user_valuation.previous') }}</p>@endif
<form method="post" action="{{ $item ? route('user.valuations.update',$item->id) : route('user.valuations.store') }}" id="user-valuation-form">
@csrf @if($item) @method('PUT')<input type="hidden" name="version" value="{{ $item->version }}">@endif
<div class="bg-white card-box border-20 va-panel mb-4 dcx-form-section"><h2>{{ __('user_valuation.details') }}</h2><div class="va-grid">
@foreach(['case_number'=>['case','text',false], 'property_type'=>['type','text',true], 'rate_usd_sqm'=>['rate','number',true], 'year'=>['year','number',false], 'market_value_usd'=>['market_value','number',false], 'land_area_sqm'=>['area','number',false]] as $field=>[$label,$type,$required])
<div class="va-field"><label for="valuation-{{ $field }}">{{ __('user_valuation.'.$label) }}{{ $required ? ' *' : '' }}</label><input class="form-control" id="valuation-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field,$values[$field] ?? ($field==='year' ? now()->year : '')) }}" @required($required) @if($type==='number') min="0" step="{{ $field==='year' ? '1' : 'any' }}" @if($field==='year') max="2100" @endif @else maxlength="255" @endif @if($field==='property_type') list="valuation-property-types" @endif>@if($field==='year')<small class="va-help">{{ __('user_valuation.year_hint') }}</small>@elseif($field==='rate_usd_sqm')<small class="va-help">{{ __('user_valuation.rate_hint') }}</small>@endif</div>
@endforeach
<datalist id="valuation-property-types">@foreach($types as $type)<option value="{{ $type }}">@endforeach</datalist>
</div></div>
<div class="bg-white card-box border-20 va-panel dcx-form-section"><h2>{{ __('user_valuation.location') }}</h2><div class="va-grid" id="valuation-location-fields" data-districts-url="{{ route('getDistricts','__code__') }}" data-communes-url="{{ route('getCommunes','__code__') }}" data-villages-url="{{ route('getVillages','__code__') }}" data-error="{{ __('user_valuation.geo_error') }}">
@foreach(['province'=>$provinces,'district'=>$districts,'commune'=>$communes,'village'=>$villages] as $field=>$places)
<div class="va-field"><label for="{{ $field }}">{{ __('user_valuation.'.$field) }}{{ $field!=='village' ? ' *' : '' }}</label><select class="form-control" name="{{ $field }}" id="{{ $field }}" @required($field!=='village') @disabled($field!=='province' && $places->isEmpty())><option value="">{{ __('user_valuation.choose') }}</option>@foreach($places as $place)<option value="{{ $place->code }}" @selected((string)old($field,$selection[$field] ?? '')===(string)$place->code)>{{ $place->{'name_'.app()->getLocale()} ?: $place->name_en }}</option>@endforeach</select></div>
@endforeach
<div class="va-field va-full"><label for="address">{{ __('user_valuation.address') }} *</label><textarea class="form-control" id="address" name="address" maxlength="4000" required>{{ old('address',$values['address'] ?? '') }}</textarea></div>
</div><p id="valuation-geo-error" class="va-alert" role="alert" hidden></p>
<input type="hidden" name="latitude" id="latitude" value="{{ old('latitude',$values['latitude'] ?? '') }}"><input type="hidden" name="longitude" id="longitude" value="{{ old('longitude',$values['longitude'] ?? '') }}">
<p class="va-help mt-4">{{ __('user_valuation.confirm') }}</p><div id="map"></div>
<div class="va-actions mt-4"><button type="submit" class="btn-two">{{ __('user_valuation.submit') }}</button></div></div>
</form></div>

</div>
</section>
@endsection
@section('script')
@include('shared.rental-location-scripts', ['locationKey'=>'', 'locationLabels'=>[
 'ready'=>__('user_valuation.map_ready'),'fallback'=>__('user_valuation.map_fallback'),'selected'=>__('user_valuation.map_selected'),
 'required'=>__('user_valuation.map_required'),'pin'=>__('user_valuation.map_pin'),'area_reference'=>__('user_valuation.map_area'),'parent_reference'=>__('user_valuation.map_parent'),
]])
<script src="{{ asset('main/js/user-valuation-location.js') }}?v={{ filemtime(public_path('main/js/user-valuation-location.js')) }}"></script>
@endsection
