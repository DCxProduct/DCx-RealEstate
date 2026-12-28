<link rel="stylesheet" href="{{ asset('main/vendor/valuation-map/leaflet.css') }}">
<link rel="stylesheet" href="{{ asset('main/css/rental-location.css') }}?v={{ filemtime(public_path('main/css/rental-location.css')) }}">
@php
    $rentalLocationConfig = ['key' => trim((string) ($locationKey ?? $settings->map_api_key)), 'boundaries' => asset('main/data/cambodia-provinces.geojson'), 'areaUrl' => route('main.rental-location.area'), 'images' => asset('main/vendor/valuation-map/images'), 'pinIcon' => asset('main/images/rental-location-pin.svg'), 'labels' => array_replace(trans('rental_location'), $locationLabels ?? [])];
@endphp
<script id="rental-location-config" type="application/json">@json($rentalLocationConfig)</script>
<script src="{{ asset('main/vendor/valuation-map/leaflet.js') }}"></script>
<script src="{{ asset('main/js/rental-location-engine.js') }}?v={{ filemtime(public_path('main/js/rental-location-engine.js')) }}"></script>
<script src="{{ asset('main/js/rental-location.js') }}?v={{ filemtime(public_path('main/js/rental-location.js')) }}"></script>
