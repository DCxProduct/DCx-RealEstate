@php
    $propertyTotal = isset($properties) ? (int) $properties->total() : 0;
    $propertyDemoCount = 9;
    $propertyCountLabel = $propertyTotal > 0 ? number_format($propertyTotal) : $propertyDemoCount;
    $propertyMetaText = $propertyTotal > 0 ? 'properties found' : 'demo properties ready';
@endphp

<section class="property-rental-summary">
    <div class="container">
        <div class="property-rental-summary-shell">
            <h1 class="property-rental-summary-title">Properties for Rent in Cambodia</h1>
            <p class="property-rental-summary-meta">{{ $propertyCountLabel }} {{ $propertyMetaText }}</p>
        </div>
    </div>
</section>
