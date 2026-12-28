@if(!empty($popularRentalTypes) && $popularRentalTypes->count() > 0)
<section class="other-rental-popular">
    <div class="other-rental-popular-top">
        <div>
            <h3 class="other-rental-popular-title">{{ __('Most Popular Categories') }}</h3>
            <p class="other-rental-popular-copy">{{ __('Browse all products grouped into one `Other Rental` category list.') }}</p>
        </div>
    </div>

    <div class="other-rental-popular-grid">
        @foreach($popularRentalTypes as $popularRentalType)
        <a
            href="{{ route('main.search-rental', ['type' => $popularRentalType->id]) }}"
            class="other-rental-popular-card {{ !empty($type) && (string) $type === (string) $popularRentalType->id ? 'is-active' : '' }}">
            <strong>{{ $popularRentalType->{'title_'.app()->getLocale()} ?? $popularRentalType->title_en }}</strong>
            <span>{{ number_format((int) $popularRentalType->listing_count) }} {{ __('listing') }}{{ (int) $popularRentalType->listing_count === 1 ? '' : 's' }}</span>
        </a>
        @endforeach
    </div>
</section>
@endif
