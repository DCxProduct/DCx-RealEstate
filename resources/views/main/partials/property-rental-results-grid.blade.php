@php
    $selectedSort = $sort ?? request('sort', 'new');
    $resultStart = $properties->firstItem();
    $resultEnd = $properties->lastItem();
    $resultTotal = $properties->total();
    $hasProperties = $properties->isNotEmpty();
@endphp

<section class="property-rental-page">
    <div class="container">
        <div class="property-rental-page-shell">
            <div class="property-rental-toolbar">
                <div class="property-rental-results-copy">
                    @if($hasProperties)
                    {{ __('Showing') }} <strong>{{ $resultStart }}-{{ $resultEnd }}</strong> {{ __('of') }} <strong>{{ $resultTotal }}</strong> {{ __('results') }}
                    @else
                    {{ __('contents.frontend_no_properties') }}
                    @endif
                </div>
                <div class="property-rental-sort">
                    <span class="property-rental-sort-label">{{ __('Sort by:') }}</span>
                    <div class="property-rental-sort-wrap">
                        <select id="property-rental-sort-filter" class="property-rental-sort-select">
                            <option value="new" {{ $selectedSort === 'new' ? __('selected') : '' }}>{{ __('Newest') }}</option>
                            <option value="lth" {{ $selectedSort === 'lth' ? __('selected') : '' }}>{{ __('Price Low') }}</option>
                            <option value="htl" {{ $selectedSort === 'htl' ? __('selected') : '' }}>{{ __('Price High') }}</option>
                        </select>
                    </div>
                </div>
            </div>

            @if($hasProperties)
            <div class="property-rental-grid">
                @foreach($properties as $property)
                @php
                    $property->incrementImpression();

                    $gallery = collect(getMediaByType($property->id, 'image'))->filter()->values();
                    if (!empty($property->thumbnail)) {
                        $gallery->prepend($property->thumbnail);
                    }
                    $gallery = $gallery->unique()->values();
                    if ($gallery->isEmpty()) {
                        $gallery = collect(['default.png']);
                    }

                    $province = \App\Models\Province::where('code', $property->province)->first();
                    $district = \App\Models\District::where('code', $property->district)->first();
                    $commune = \App\Models\Commune::where('code', $property->commune)->first();
                    $village = !empty($property->village) ? \App\Models\Village::where('code', $property->village)->first() : null;
                    $typeModel = \App\Models\Property_Type::find($property->property_type);
                    $info = !empty($property->info) ? json_decode($property->info, true) : [];

                    $locationParts = collect([
                        optional($commune)->{'name_'.app()->getLocale()} ?? null,
                        optional($district)->{'name_'.app()->getLocale()} ?? null,
                        optional($province)->{'name_'.app()->getLocale()} ?? null,
                    ])->filter()->values();

                    $displayLocation = $locationParts->isNotEmpty()
                        ? $locationParts->take(2)->implode(', ')
                        : trim($property->address ?: 'Cambodia');

                    $featureBedrooms = $info['bedrooms'] ?? '-';
                    $featureBathrooms = $info['bathrooms'] ?? '-';
                    $featureFurnished = $info['furnished'] ?? '-';
                    $featureParking = $info['car_parking'] ?? ($info['motor_parking'] ?? '-');
                    $featureFurnishedValue = $featureFurnished;
                    if (is_string($featureFurnishedValue) && $featureFurnishedValue !== '-') {
                        $featureFurnishedValue = trim((string) \Illuminate\Support\Str::of($featureFurnishedValue)->replaceMatches('/\bfurnished\b/i', ''));
                        $featureFurnishedValue = strcasecmp($featureFurnishedValue, 'full') === 0 ? 'Fully' : $featureFurnishedValue;
                        $featureFurnishedValue = $featureFurnishedValue !== '' ? $featureFurnishedValue : $featureFurnished;
                    }

                    $featureParkingLabel = !empty($info['car_parking'])
                        ? __('contents.carParking')
                        : (!empty($info['motor_parking']) ? __('contents.motorParking') : 'Parking');

                    $thumbImages = $gallery->slice(1, 3);
                    while ($thumbImages->count() < 3) {
                        $thumbImages->push($gallery->first());
                    }
                @endphp
                <article class="property-rental-card">
                    <div class="property-rental-card-media">
                        <a href="{{ route('main.view-property', $property->slug) }}">
                            <img src="{{ asset('uploads/media/' . $gallery->first()) }}" alt="{{ $property->{'title_'.app()->getLocale()} }}" class="property-rental-card-main-image">
                        </a>
                        <div class="property-rental-card-thumbs">
                            @foreach($thumbImages as $thumbImage)
                            <img src="{{ asset('uploads/media/' . $thumbImage) }}" alt="{{ $property->{'title_'.app()->getLocale()} }}" class="property-rental-card-thumb">
                            @endforeach
                        </div>
                        <span class="property-rental-card-badge">{{ __('For') }}<br>{{ __('Rent') }}</span>
                        @include('shared.wishlist-button', ['listingId' => $property->id, 'listingType' => 'property', 'wishlistClass' => 'property-rental-card-fav', 'wishlistIcon' => 'bi bi-heart'])
                        <span class="property-rental-card-price">{{ $settings->currency_symbol . number_format((float) $property->price, 2) }}</span>
                    </div>

                    <div class="property-rental-card-body">
                        <span class="property-rental-card-type">{{ $typeModel->{'title_'.app()->getLocale()} ?? __('Property') }}</span>
                        <a href="{{ route('main.view-property', $property->slug) }}" class="property-rental-card-title">
                            {{ \Illuminate\Support\Str::limit($property->{'title_'.app()->getLocale()} ?: 'Property Listing', 54) }}
                        </a>

                        <div class="property-rental-card-location">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $displayLocation }}</span>
                        </div>

                        <div class="property-rental-card-features">
                            <div class="property-rental-card-feature">
                                <span class="property-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-bed-front"></i>
                                </span>
                                <div class="property-rental-card-feature-copy">
                                    <strong>{{ $featureBedrooms }}</strong>
                                    <span>{{ __('contents.bedrooms') }}</span>
                                </div>
                            </div>
                            <div class="property-rental-card-feature">
                                <span class="property-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-bath"></i>
                                </span>
                                <div class="property-rental-card-feature-copy">
                                    <strong>{{ $featureBathrooms }}</strong>
                                    <span>{{ __('contents.bathrooms') }}</span>
                                </div>
                            </div>
                            <div class="property-rental-card-feature">
                                <span class="property-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-house"></i>
                                </span>
                                <div class="property-rental-card-feature-copy">
                                    <strong>{{ $featureFurnishedValue }}</strong>
                                    <span>{{ __('contents.furnished') }}</span>
                                </div>
                            </div>
                            <div class="property-rental-card-feature">
                                <span class="property-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-car-side"></i>
                                </span>
                                <div class="property-rental-card-feature-copy">
                                    <strong>{{ $featureParking }}</strong>
                                    <span>{{ $featureParkingLabel }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="property-rental-card-actions">
                            <a href="{{ route('main.view-property', $property->slug) }}" class="property-rental-card-action">
                                <i class="bi bi-eye"></i>
                                <span>{{ __('View Details') }}</span>
                            </a>
                            <a href="{{ route('main.view-property', $property->slug) }}" class="property-rental-card-action is-primary">
                                <i class="bi bi-telephone"></i>
                                <span>{{ __('Contact Agent') }}</span>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            @include('main.partials.property-rental-pagination', ['paginator' => $properties])
            @else
                        <div class="property-rental-card p-4 text-center" style="grid-column:1/-1" role="status">
                            <h3 class="h5">{{ __('contents.frontend_no_properties') }}</h3>
                            <p>{{ __('contents.frontend_no_results_help') }}</p>
                        </div>
                        @endif
        </div>
    </div>
</section>
