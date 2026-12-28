@extends('layouts.main')
@section('title') {{ __('Land Price Map') }} @endsection

@section('style')
<link rel="stylesheet" href="{{ asset('main/vendor/valuation-map/leaflet.css') }}">
<link rel="stylesheet" href="{{ asset('main/vendor/valuation-map/leaflet-draw.css') }}">
<link rel="stylesheet" href="{{ asset('main/css/valuation-map.css') }}?v={{ filemtime(public_path('main/css/valuation-map.css')) }}">
@endsection

@section('content')
<svg class="vm-icon-definitions" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <symbol id="vm-i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></symbol>
    <symbol id="vm-i-arrow" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></symbol>
    <symbol id="vm-i-pin" viewBox="0 0 24 24"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="vm-i-filter" viewBox="0 0 24 24"><path d="M4 7h16M4 17h16"/><circle cx="9" cy="7" r="2"/><circle cx="15" cy="17" r="2"/></symbol>
    <symbol id="vm-i-layers" viewBox="0 0 24 24"><path d="m12 3 10 6-10 6L2 9l10-6Zm-9 10 9 5 9-5M3 17l9 5 9-5"/></symbol>
    <symbol id="vm-i-draw" viewBox="0 0 24 24"><path d="m5 5 14 2-2 12-12-2V5Z"/><path d="M3 3h4v4H3zM17 5h4v4h-4zM15 17h4v4h-4zM3 15h4v4H3z"/></symbol>
    <symbol id="vm-i-ruler" viewBox="0 0 24 24"><path d="m3 16 13-13 5 5L8 21l-5-5Zm8-8 3 3m0-6 3 3M8 11l3 3m-6 0 3 3"/></symbol>
    <symbol id="vm-i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2"/><path d="M12 1v4m0 14v4M1 12h4m14 0h4"/></symbol>
    <symbol id="vm-i-expand" viewBox="0 0 24 24"><path d="M9 3H3v6m12-6h6v6M3 15v6h6m6 0h6v-6"/></symbol>
    <symbol id="vm-i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M6 18 18 6"/></symbol>
    <symbol id="vm-i-download" viewBox="0 0 24 24"><path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/></symbol>
    <symbol id="vm-i-folder" viewBox="0 0 24 24"><path d="M3 6h7l2 3h9v11H3V6Zm0 3V4h7l2 2h7v3"/></symbol>
    <symbol id="vm-i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-11v2"/></symbol>
    <symbol id="vm-i-chart" viewBox="0 0 24 24"><path d="M4 3v17h17M7 14l4-5 4 3 6-8"/></symbol>
</svg>

<section class="valuation-page" id="valuation-page"
    data-records-url="{{ route('main.valuation-map.data') }}"
    data-parcels-url="{{ route('main.valuation-map.parcels') }}"
    data-rentals-url="{{ route('main.valuation-map.rentals') }}"
    data-rental-search-url="{{ route('main.valuation-map.rentals.search') }}"
    data-assets-url="{{ asset('main/vendor/valuation-map') }}">
    <div class="vm-page-heading">
        <div>
            <div class="vm-eyebrow"><span class="vm-live-dot"></span> DCx Analytics <span class="vm-eyebrow-divider">/</span> {{ __('Land intelligence') }}</div>
            <h1>{{ __('Cambodia Land Price Map') }}<span>.</span></h1>
            <p>{{ __('A clearer view of land values, backed by local valuation evidence.') }}</p>
        </div>
        <a class="vm-properties-link" href="{{ route('main.properties') }}">{{ __('Explore properties') }} <svg class="vm-icon"><use href="#vm-i-arrow"/></svg></a>
    </div>

    <div class="vm-metrics" aria-label="{{ __('Valuation dataset overview') }}">
        <div class="vm-metric"><span class="vm-metric-icon"><svg class="vm-icon"><use href="#vm-i-pin"/></svg></span><div><span class="vm-metric-label">{{ __('Valuation records') }}</span><strong id="vm-total-records">—</strong></div></div>
        <div class="vm-metric"><span class="vm-metric-icon"><svg class="vm-icon"><use href="#vm-i-chart"/></svg></span><div><span class="vm-metric-label">{{ __('Median land rate') }} <small>{{ __('USD / m²') }}</small></span><strong id="vm-median-rate">—</strong></div></div>
        <div class="vm-metric"><span class="vm-metric-icon"><svg class="vm-icon"><use href="#vm-i-layers"/></svg></span><div><span class="vm-metric-label">{{ __('Reference boundaries') }}</span><strong id="vm-boundary-count">—</strong></div></div>
        <div class="vm-metric vm-metric-source"><span class="vm-source-tag" id="vm-source-name">LK Valuation</span><span id="vm-coverage">{{ __('Loading source data…') }}</span><small>{{ __('Historical valuation evidence') }}</small></div>
    </div>

    <div class="vm-workspace" id="vm-workspace">
        <aside class="vm-sidebar" id="vm-sidebar" aria-label="{{ __('Map filters and valuation details') }}">
            <div class="vm-sidebar-heading"><span>{{ __('Explore the market') }}</span><button type="button" class="vm-icon-button vm-sidebar-close" id="vm-sidebar-close" aria-label="{{ __('Close filters and details') }}"><svg class="vm-icon"><use href="#vm-i-close"/></svg></button></div>
            <form id="vm-filter-form" class="vm-filter-form">
                <label class="vm-input-label" for="vm-search">{{ __('rental_map.valuation_search_label') }}</label>
                <div class="vm-search-field"><svg class="vm-icon"><use href="#vm-i-search"/></svg><input id="vm-search" type="search" maxlength="150" placeholder="{{ __('rental_map.valuation_search_placeholder') }}" autocomplete="off"><button type="submit" aria-label="{{ __('rental_map.valuation_search_action') }}"><svg class="vm-icon"><use href="#vm-i-arrow"/></svg></button></div>
                <div class="vm-filter-heading"><span><svg class="vm-icon"><use href="#vm-i-filter"/></svg> {{ __('Refine your view') }}</span><button type="button" id="vm-reset">{{ __('Reset') }}</button></div>
                <p class="vm-valuation-filter-hint">{{ __('rental_map.valuation_filters_hint') }}</p>
                <div class="vm-filter-grid">
                    <div class="vm-field"><label for="vm-year">{{ __('Valuation year') }}</label><select id="vm-year"><option value="">{{ __('rental_map.all_years') }}</option></select></div>
                    <div class="vm-field"><label for="vm-type">{{ __('Property type') }}</label><select id="vm-type"><option value="">{{ __('rental_map.all_types') }}</option></select></div>
                    <div class="vm-field"><label for="vm-min">{{ __('Min. USD / m²') }}</label><input id="vm-min" type="number" min="0" step="any" placeholder="{{ __('No minimum') }}"></div>
                    <div class="vm-field"><label for="vm-max">{{ __('Max. USD / m²') }}</label><input id="vm-max" type="number" min="0" step="any" placeholder="{{ __('No maximum') }}"></div>
                </div>
                <p id="vm-rate-range" class="vm-valuation-filter-hint" role="status"></p>
                <button class="vm-apply-button" id="vm-apply" type="submit" disabled>{{ __('Apply filters') }} <svg class="vm-icon"><use href="#vm-i-arrow"/></svg></button>
                <p class="vm-filter-summary" id="vm-filter-summary" role="status" aria-live="polite">{{ __('Preparing the map…') }}</p>
            </form>

            <div class="vm-rentals-panel">
                <div class="vm-rentals-heading">
                    <label><input type="checkbox" id="vm-show-rentals" checked> {{ __('contents.map_rental_listings') }}</label>
                    <button type="button" id="vm-refresh-rentals">{{ __('contents.map_refresh') }}</button>
                </div>
                <div class="vm-rental-key"><span><i></i> {{ __('contents.map_property_rental') }}</span><span><i class="vm-rental-key-other"></i> {{ __('contents.map_other_rental') }}</span></div>
                <form id="vm-rental-search-form" class="vm-rental-search-form">
                    <label class="vm-input-label" for="vm-rental-search">{{ __('rental_map.search_label') }}</label>
                    <div class="vm-search-field"><svg class="vm-icon"><use href="#vm-i-search"/></svg><input id="vm-rental-search" type="search" maxlength="150" placeholder="{{ __('rental_map.search_placeholder') }}" autocomplete="off"><button type="submit" aria-label="{{ __('rental_map.search_action') }}"><svg class="vm-icon"><use href="#vm-i-search"/></svg></button></div>
                    <p id="vm-rental-search-status" class="vm-search-status" role="status" aria-live="polite"></p>
                    <div id="vm-rental-search-results" class="vm-rental-search-results"></div>
                </form>
                <p id="vm-rentals-status" role="status" aria-live="polite">{{ __('contents.map_rentals_loading') }}</p>
                <small>{{ __('contents.map_rentals_note') }}</small>
                <div class="vm-rental-post-links"><a href="{{ route('user.post-rental') }}">+ {{ __('contents.newRental') }}</a><a href="{{ route('user.post-other-rental') }}">+ {{ __('contents.map_other_rental') }}</a> <a href="{{ route('user.valuations.create') }}">+ {{ __('user_valuation.create') }}</a></div>
            </div>

            <div class="vm-inspector" id="vm-inspector">
                <div class="vm-empty-inspector" id="vm-empty-inspector">
                    <span class="vm-empty-icon"><svg class="vm-icon"><use href="#vm-i-target"/></svg></span>
                    <h2>{{ __('Every location has a story.') }}</h2>
                    <p>{{ __('Click the map to explore indicative land values and nearby comparables.') }}</p>
                    <div class="vm-quick-locations" aria-label="{{ __('Explore a city') }}">
                        <button type="button" data-location="11.5564,104.9282">Phnom Penh <span>↗</span></button>
                        <button type="button" data-location="13.3633,103.8564">Siem Reap <span>↗</span></button>
                        <button type="button" data-location="10.6104,104.1815">Kampot <span>↗</span></button>
                    </div>
                </div>
                <div id="vm-location-details" hidden></div>
            </div>
            <div class="vm-sidebar-footnote"><svg class="vm-icon"><use href="#vm-i-info"/></svg><p>{{ __('Valuation opinions, not recorded sale prices. Estimates are indicative and do not replace a property appraisal.') }}</p></div>
        </aside>

        <div class="vm-map-panel">
            <div id="vm-map" aria-label="{{ __('Interactive Cambodia land valuation map') }}"></div>
            <div class="vm-map-topline">
                <button type="button" class="vm-mobile-filters vm-map-pill" id="vm-mobile-filters" aria-controls="vm-sidebar"><svg class="vm-icon"><use href="#vm-i-filter"/></svg> {{ __('Filters & insights') }}</button>
                <span class="vm-country-pill vm-map-pill"><span class="vm-live-dot"></span> {{ __('Cambodia') }} <span id="vm-map-records">{{ __('— valuations') }}</span></span>
                <div class="vm-basemaps" role="group" aria-label="{{ __('Basemap') }}"><button type="button" data-basemap="street" aria-pressed="true">{{ __('Map') }}</button><button type="button" data-basemap="satellite" aria-pressed="false">{{ __('Satellite') }}</button></div>
            </div>

            <div class="vm-map-actions">
                <button type="button" class="vm-icon-button" id="vm-fit" aria-label="{{ __('Show all matching valuations') }}" title="{{ __('Show all matching valuations') }}"><svg class="vm-icon"><use href="#vm-i-layers"/></svg></button>
                <button type="button" class="vm-icon-button" id="vm-locate" aria-label="{{ __('Find my location') }}" title="{{ __('Find my location') }}"><svg class="vm-icon"><use href="#vm-i-target"/></svg></button>
                <button type="button" class="vm-icon-button" id="vm-fullscreen" aria-label="{{ __('Expand map') }}" aria-pressed="false" title="{{ __('Expand map') }}"><svg class="vm-icon"><use href="#vm-i-expand"/></svg></button>
            </div>

            <div class="vm-no-results" id="vm-no-results" hidden><svg class="vm-icon"><use href="#vm-i-search"/></svg><strong>{{ __('No matching valuations') }}</strong><p>{{ __('Try a wider price range or a different location.') }}</p><button type="button" id="vm-empty-reset">{{ __('Reset filters') }}</button></div>

            <div class="vm-tools-panel" id="vm-tools-panel" hidden>
                <div class="vm-tools-heading"><strong>{{ __('Your map workspace') }}</strong><button class="vm-icon-button" type="button" id="vm-tools-close" aria-label="{{ __('Close map workspace') }}"><svg class="vm-icon"><use href="#vm-i-close"/></svg></button></div>
                <p>{{ __('Draw parcels to measure their area and estimate a value from nearby evidence.') }}</p>
                <span class="vm-saved-count" id="vm-saved-count">{{ __('0 saved shapes · on this device') }}</span>
                <button type="button" id="vm-export-shapes"><svg class="vm-icon"><use href="#vm-i-download"/></svg> {{ __('Export my shapes') }}</button>
                <button type="button" id="vm-import-shapes"><svg class="vm-icon"><use href="#vm-i-folder"/></svg> {{ __('Import GeoJSON shapes') }}</button>
                <button type="button" id="vm-export-points"><svg class="vm-icon"><use href="#vm-i-download"/></svg> {{ __('Export matching valuations') }}</button>
                <button type="button" id="vm-clear-shapes" class="vm-danger-button">{{ __('Clear my shapes') }}</button>
                <input id="vm-import-file" type="file" accept=".json,.geojson,application/geo+json,application/json" hidden>
            </div>

            <div class="vm-map-bottom">
                <div class="vm-legend"><strong>{{ __('Land rate') }} <span>{{ __('USD / m²') }}</span></strong><div class="vm-legend-ramp"><span></span><span></span><span></span><span></span><span></span></div><div class="vm-legend-labels"><span>&lt;10</span><span>50</span><span>200</span><span>700+</span></div></div>
                <div class="vm-draw-tools" role="group" aria-label="{{ __('Map measurement tools') }}">
                    <button type="button" id="vm-draw-parcel"><svg class="vm-icon"><use href="#vm-i-draw"/></svg><span>{{ __('Draw parcel') }}</span></button>
                    <button type="button" id="vm-measure"><svg class="vm-icon"><use href="#vm-i-ruler"/></svg><span>{{ __('Measure') }}</span></button>
                    <button type="button" id="vm-saved-shapes" aria-expanded="false" aria-controls="vm-tools-panel"><svg class="vm-icon"><use href="#vm-i-folder"/></svg><span>{{ __('My shapes') }}</span><span class="vm-shape-count" id="vm-shape-count">0</span></button>
                </div>
            </div>
            <label class="vm-parcels-toggle"><input type="checkbox" id="vm-show-parcels"><span class="vm-switch"></span><span>{{ __('Reference boundaries') }}</span><small id="vm-parcels-state">KML</small></label>
            <div class="vm-map-message" id="vm-map-message" role="status" aria-live="polite" hidden></div>
            <div class="vm-loading" id="vm-loading" role="status"><span class="vm-loading-spinner"></span><strong>{{ __('Bringing the market into view') }}</strong><span>{{ __('Loading LK valuation records…') }}</span></div>
        </div>
    </div>
    <div class="vm-page-note"><span><span class="vm-live-dot"></span> {{ __('Source:') }} <span id="vm-source-footer">LK Valuation</span> {{ __('· Land rates in USD per square metre') }}</span><span>{{ __('Click to explore. Draw to understand.') }}</span></div>
</section>
@endsection

@section('script')
<script src="{{ asset('main/vendor/valuation-map/leaflet.js') }}"></script>
<script src="{{ asset('main/vendor/valuation-map/leaflet-draw.js') }}"></script>
<script src="{{ asset('main/js/valuation-map-engine.js') }}?v={{ filemtime(public_path('main/js/valuation-map-engine.js')) }}"></script>
<script type="application/json" id="vm-rental-labels">@json(trans('rental_map'))</script>
<script src="{{ asset('main/js/valuation-map-rentals.js') }}?v={{ filemtime(public_path('main/js/valuation-map-rentals.js')) }}"></script>
<script src="{{ asset('main/js/valuation-map.js') }}?v={{ filemtime(public_path('main/js/valuation-map.js')) }}"></script>
@endsection
