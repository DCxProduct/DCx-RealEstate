@php
    $detailMapConfig = ['pinIcon' => asset('main/images/rental-location-pin.svg'), 'labels' => trans('rental_detail_map')];
@endphp
<script id="rental-detail-map-config" type="application/json">@json($detailMapConfig)</script>
<script src="{{ asset('main/vendor/valuation-map/leaflet.js') }}"></script>
<script src="{{ asset('main/js/rental-detail-map.js') }}?v={{ filemtime(public_path('main/js/rental-detail-map.js')) }}"></script>
