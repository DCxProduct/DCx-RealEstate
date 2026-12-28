@php
    $propertyTotal = isset($properties) ? (int) $properties->total() : 0;
    $propertyCountLabel = number_format($propertyTotal);
    $propertyMetaText = __('contents.frontend_properties_found');
@endphp

<section class="property-rental-summary">
    <div class="container">
        <div class="property-rental-summary-shell">
            <h1 class="property-rental-summary-title">{{ __('contents.frontend_properties_heading') }}</h1>
            <p class="property-rental-summary-meta">{{ $propertyCountLabel }} {{ $propertyMetaText }}</p>
        </div>
    </div>
</section>
