@php
    $otherRentalTotal = isset($rentals) ? (int) $rentals->total() : 0;
    $otherRentalCountLabel = number_format($otherRentalTotal);
    $selectedRentalTypeModel = !empty($type) ? \App\Models\Rental_Type::find($type) : null;
    $selectedRentalTypeTitle = $selectedRentalTypeModel?->{'title_'.app()->getLocale()} ?? $selectedRentalTypeModel?->title_en;
    $summaryTitle = !empty($selectedRentalTypeTitle)
        ? $selectedRentalTypeTitle . ' for Rent in Cambodia'
        : (!empty($popularOnly) ? 'Popular Other Rental in Cambodia' : __('contents.frontend_rentals_heading'));
    $otherRentalMetaText = __('contents.frontend_rentals_found');
@endphp

<section class="other-rental-summary">
    <div class="container">
        <div class="other-rental-summary-shell">
            <h2 class="other-rental-summary-title">{{ $summaryTitle }}</h2>
            <p class="other-rental-summary-meta">{{ $otherRentalCountLabel }} {{ $otherRentalMetaText }}</p>
        </div>
    </div>
</section>
