<div id="{{ $mapId }}" class="google-map-home rental-detail-map h-100"
    data-rental-detail-map
    data-map-lat="{{ $listing->latitude }}"
    data-map-lng="{{ $listing->longitude }}"
    data-map-title="{{ $listing->{'title_'.app()->getLocale()} ?: $listing->title_en }}"
    data-map-address="{{ $listing->address }}"
    data-map-zoom="17"
    aria-label="{{ __('rental_detail_map.location') }}"></div>
<p class="rental-detail-map-message" role="status" hidden></p>
