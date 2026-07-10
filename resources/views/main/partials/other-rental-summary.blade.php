@php
    $otherRentalTotal = isset($rentals) ? (int) $rentals->total() : 0;
    $otherRentalDemoCount = 8;
    $otherRentalCountLabel = $otherRentalTotal > 0 ? number_format($otherRentalTotal).'+' : $otherRentalDemoCount.'+';
    $selectedRentalTypeModel = !empty($type) ? \App\Models\Rental_Type::find($type) : null;
    $selectedRentalTypeTitle = $selectedRentalTypeModel?->{'title_'.app()->getLocale()} ?? $selectedRentalTypeModel?->title_en;
    $summaryTitle = !empty($selectedRentalTypeTitle)
        ? $selectedRentalTypeTitle . ' for Rent in Cambodia'
        : (!empty($popularOnly) ? 'Popular Other Rental in Cambodia' : 'All Other Rental Rent in Cambodia');
    $otherRentalMetaText = $otherRentalTotal > 0
        ? (!empty($selectedRentalTypeTitle) ? $selectedRentalTypeTitle . ' found' : (!empty($popularOnly) ? 'Popular Other Rental found' : 'All Other Rental found'))
        : 'Demo rental cards ready';
@endphp

<section class="other-rental-summary">
    <div class="container">
        <div class="other-rental-summary-shell">
            <h2 class="other-rental-summary-title">{{ $summaryTitle }}</h2>
            <p class="other-rental-summary-meta">{{ $otherRentalCountLabel }} {{ $otherRentalMetaText }}</p>
        </div>
    </div>
</section>
