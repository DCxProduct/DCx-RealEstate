@extends('layouts.admin')
@section('title', __($item ? 'geo_locations.edit_location' : 'geo_locations.create_location'))
@section('style')<link rel="stylesheet" href="{{ asset('main/css/geo-locations.css') }}?v={{ filemtime(public_path('main/css/geo-locations.css')) }}">@endsection
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><div class="adm-page-toolbar"><div><span class="adm-eyebrow">{{ __('geo_locations.title') }}</span><h1>{{ __($item ? 'geo_locations.edit_location' : 'geo_locations.create_location') }}</h1><p>{{ __('geo_locations.form_description') }}</p></div></div></div>@include('admin.partials.geo-back')</div>
<div class="dcx-form-content">
<div class="adm-geo-workspace">
    
    
    <div class="bg-white card-box border-20 dcx-form-section">
        <form id="geo-location-form" method="post" enctype="multipart/form-data" action="{{ $item ? route('admin.geo.'.$type.'.update', $item->id) : route('admin.geo.'.$type.'.store') }}" data-editing="{{ $item ? 'yes' : 'no' }}" data-parents-url="{{ route('admin.geo-locations.parents') }}">
            @csrf
            @if($item) @method('PUT') @endif
            @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <div class="adm-geo-form-grid">
                <div class="dash-input-wrapper"><label for="geo-name-en">{{ __('geo_locations.name_en') }} *</label><input id="geo-name-en" name="name_en" value="{{ old('name_en', $item?->name_en) }}" maxlength="255" required></div>
                <div class="dash-input-wrapper"><label for="geo-name-km">{{ __('geo_locations.name_km') }}</label><input id="geo-name-km" name="name_km" value="{{ old('name_km', $item?->name_km) }}" maxlength="255"></div>
                <div class="dash-input-wrapper"><label for="geo-form-type">{{ __('geo_locations.type') }} *</label>
                    <select id="geo-form-type" name="type" @disabled($item) required>
                        @foreach($types as $choice)<option value="{{ $choice }}" @selected($choice===$type) data-action="{{ route('admin.geo.'.$choice.'.store') }}" data-digits="{{ \App\Services\GeoLocationDirectory::LEVELS[$choice]['digits'] }}">{{ __('geo_locations.types.'.$choice) }}</option>@endforeach
                    </select>
                    @if($item)<input type="hidden" name="type" value="{{ $type }}">@endif
                </div>
                <div class="dash-input-wrapper"><label for="geo-form-code">{{ __('geo_locations.code') }} *</label><input id="geo-form-code" name="code" inputmode="numeric" value="{{ $item ? $item->code : old('code') }}" @readonly($item) @if(!$item) maxlength="{{ $level['digits'] }}" pattern="[0-9]{1,{{ $level['digits'] }}}" @endif required><small id="geo-code-help" data-template="{{ __('geo_locations.code_help', ['digits'=>':digits']) }}">{{ __('geo_locations.code_help', ['digits'=>$level['digits']]) }}</small></div>
                <div class="dash-input-wrapper adm-geo-parent-field" @if(!$level['parent']) hidden @endif>
                    <label for="geo-form-parent">{{ __('geo_locations.parent') }} *</label>
                    <select id="geo-form-parent" name="parent_code" data-placeholder="{{ __('geo_locations.select_parent') }}" @disabled($item || !$level['parent']) @required(!$item && $level['parent'])>
                        <option value="">{{ __('geo_locations.select_parent') }}</option>
                        @if($parent)<option value="{{ $parent->code }}" selected>{{ app()->getLocale()==='km' ? ($parent->name_km ?: $parent->name_en) : $parent->name_en }} ({{ $parent->code }})</option>@endif
                    </select>
                    @if($item && $level['parent'])<input type="hidden" name="parent_code" value="{{ $item->{$level['column']} }}">@endif
                    <small>{{ __('geo_locations.parent_help') }}</small>
                </div>
                <div class="dash-input-wrapper adm-geo-image-field" @if($type!=='province') hidden @endif>
                    <label for="geo-form-image">{{ __('geo_locations.image') }}</label><input id="geo-form-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" @disabled($type!=='province')>
                    @if($item && !empty($item->image))<img class="adm-geo-image-preview" src="{{ asset('uploads/Province/'.$item->image) }}" alt="{{ $item->name_en }}">@endif
                </div>
            </div>
            @if($item)<p class="text-muted mt-3">{{ __('geo_locations.identity_kept') }}</p>@endif
            <div class="adm-geo-form-actions"><button type="submit" class="btn-two"><i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> {{ __($item ? 'geo_locations.save' : 'geo_locations.create') }}</button><a href="{{ route('admin.geo-locations', ['type'=>$type]) }}">{{ __('geo_locations.cancel') }}</a></div>
        </form>
    </div>
</div>

</div>
</section>
@endsection
@section('script')
<script src="{{ asset('main/js/geo-location-form.js') }}?v={{ filemtime(public_path('main/js/geo-location-form.js')) }}"></script>
@endsection
