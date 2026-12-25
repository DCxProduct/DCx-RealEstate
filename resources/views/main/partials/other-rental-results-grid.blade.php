@php
    $resultStart = $rentals->firstItem();
    $resultEnd = $rentals->lastItem();
    $resultTotal = $rentals->total();
    $hasRentals = $rentals->isNotEmpty();
@endphp

<section class="other-rental-page">
    <div class="container">
        <div class="other-rental-page-shell">
            <div class="other-rental-toolbar">
                <span class="other-rental-toolbar-label">{{ __('Sort by:') }}</span>
                <div class="other-rental-sort-wrap">
                    <select id="sort-filter" class="other-rental-sort-select">
                        <option {{ (!empty($sort) && $sort === 'new') || empty($sort) ? __('selected') : '' }} value="new">{{ __('Newest') }}</option>
                        <option {{ !empty($sort) && $sort === 'lth' ? __('selected') : '' }} value="lth">{{ __('Price Low') }}</option>
                        <option {{ !empty($sort) && $sort === 'htl' ? __('selected') : '' }} value="htl">{{ __('Price High') }}</option>
                    </select>
                </div>
            </div>

            @if($hasRentals)
            <div class="other-rental-grid">
                @foreach($rentals as $rental)
                @php
                    $rental->incrementImpression();
                    $gallery = getMediaByType($rental->id, 'image', 'rental');
                    $gallery = collect($gallery)->filter()->values();
                    if ($gallery->isEmpty()) {
                        $gallery = collect(['default.png']);
                    }

                    $province = \App\Models\Province::where('code', $rental->province)->first();
                    $district = \App\Models\District::where('code', $rental->district)->first();
                    $commune = \App\Models\Commune::where('code', $rental->commune)->first();
                    $village = !empty($rental->village) ? \App\Models\Village::where('code', $rental->village)->first() : $commune;
                    $type = \App\Models\Rental_Type::find($rental->type);
                    $info = !empty($rental->info) ? json_decode($rental->info, true) : [];
                    $typeTitle = strtolower((string) ($type->{'title_'.app()->getLocale()} ?? $type->title_en ?? ''));
                    $isMotorcycleRental = \Illuminate\Support\Str::contains($typeTitle, ['motorcycle', 'moto']);

                    $locationParts = collect([
                        optional($village)->{'name_'.app()->getLocale()} ?? null,
                        optional($district)->{'name_'.app()->getLocale()} ?? null,
                        optional($province)->{'name_'.app()->getLocale()} ?? null,
                    ])->filter()->values();

                    $displayLocation = $locationParts->isNotEmpty()
                        ? $locationParts->take(2)->implode(', ')
                        : trim($rental->address ?: 'Cambodia');

                    $motorcycleBrand = $info['brand'] ?? ($info['model'] ?? '-');
                    $motorcycleTransmission = $info['transmission'] ?? '-';
                    $motorcycleSeats = !empty($info['seats']) ? $info['seats'] : '-';
                    $motorcycleRate = $settings->currency_symbol . number_format((float) $rental->price, 0) . '/Day';

                    $featureCatalog = [
                        ['key' => 'bedrooms', 'label' => __('contents.bedrooms'), 'icon' => 'fa-thin fa-bed-front', 'iconClass' => ''],
                        ['key' => 'bathrooms', 'label' => __('contents.bathrooms'), 'icon' => 'fa-thin fa-bath', 'iconClass' => ''],
                        ['key' => 'furnished', 'label' => __('contents.furnished'), 'icon' => 'fa-thin fa-house', 'iconClass' => ''],
                        ['key' => 'car_parking', 'label' => __('contents.carParking'), 'icon' => 'fa-thin fa-car-side', 'iconClass' => 'other-rental-card-feature-icon--parking'],
                        ['key' => 'motor_parking', 'label' => __('contents.motorParking'), 'icon' => 'fa-thin fa-car-side', 'iconClass' => 'other-rental-card-feature-icon--parking'],
                        ['key' => 'body_type', 'label' => __('contents.bodyType'), 'icon' => 'fa-thin fa-car', 'iconClass' => ''],
                        ['key' => 'brand', 'label' => __('contents.brand'), 'icon' => 'fa-thin fa-badge-check', 'iconClass' => ''],
                        ['key' => 'engine', 'label' => 'Engine', 'icon' => 'fa-thin fa-gauge', 'iconClass' => ''],
                        ['key' => 'seats', 'label' => 'Seats', 'icon' => 'fa-thin fa-people-group', 'iconClass' => ''],
                        ['key' => 'model', 'label' => __('contents.model'), 'icon' => 'fa-thin fa-car-building', 'iconClass' => ''],
                        ['key' => 'year', 'label' => __('contents.year'), 'icon' => 'fa-thin fa-calendar', 'iconClass' => ''],
                        ['key' => 'fuel', 'label' => __('contents.fuel'), 'icon' => 'fa-thin fa-gas-pump', 'iconClass' => ''],
                        ['key' => 'transmission', 'label' => __('contents.Transmission'), 'icon' => 'fa-thin fa-gear', 'iconClass' => ''],
                    ];

                    $rentalFeatures = $isMotorcycleRental
                        ? [
                            ['value' => $motorcycleBrand, 'label' => 'Brand', 'icon' => 'bi bi-bicycle', 'iconClass' => ''],
                            ['value' => $motorcycleTransmission, 'label' => 'Transmission', 'icon' => 'bi bi-gear', 'iconClass' => ''],
                            ['value' => $motorcycleSeats, 'label' => 'Seats', 'icon' => 'bi bi-people', 'iconClass' => ''],
                            ['value' => $motorcycleRate, 'label' => 'Per Day', 'icon' => 'bi bi-cash-stack', 'iconClass' => ''],
                        ]
                        : collect($featureCatalog)
                            ->map(function ($feature) use ($info) {
                                $value = $info[$feature['key']] ?? null;

                                if ($value === null || $value === '' || $value === ' ') {
                                    return null;
                                }

                                if ($feature['key'] === 'furnished') {
                                    $value = trim((string) \Illuminate\Support\Str::of($value)->replaceMatches('/\bfurnished\b/i', ''));
                                    $value = strcasecmp((string) $value, 'full') === 0 ? 'Fully' : $value;
                                    $value = $value !== '' ? $value : ($info[$feature['key']] ?? null);
                                }

                                return [
                                    'value' => $value,
                                    'label' => $feature['label'],
                                    'icon' => $feature['icon'],
                                    'iconClass' => $feature['iconClass'],
                                ];
                            })
                            ->filter()
                            ->take(4)
                            ->values()
                            ->all();

                    $thumbImages = $gallery->slice(1, 3);
                    while ($thumbImages->count() < 3) {
                        $thumbImages->push($gallery->first());
                    }
                @endphp
                <article class="other-rental-card">
                    <div class="other-rental-card-media">
                        <a href="{{ route('main.view-rental', $rental->slug) }}">
                            <img src="{{ asset('uploads/media/' . $gallery->first()) }}" alt="{{ $rental->{'title_'.app()->getLocale()} }}" class="other-rental-card-main-image">
                        </a>
                        <div class="other-rental-card-thumbs">
                            @foreach($thumbImages as $thumbImage)
                            <img src="{{ asset('uploads/media/' . $thumbImage) }}" alt="{{ $rental->{'title_'.app()->getLocale()} }}" class="other-rental-card-thumb">
                            @endforeach
                        </div>
                        <span class="other-rental-card-badge">{{ __('For') }}<br>{{ __('Rent') }}</span>
                        @include('shared.wishlist-button', ['listingId' => $rental->id, 'listingType' => 'rental', 'wishlistClass' => 'other-rental-card-fav', 'wishlistIcon' => 'bi bi-heart'])
                        <span class="other-rental-card-price">
                            {{ $settings->currency_symbol . number_format((float) $rental->price, 0) }}{{ $isMotorcycleRental ? ' / day' : ' / month' }}
                        </span>
                    </div>

                    <div class="other-rental-card-body">
                        <a href="{{ route('main.view-rental', $rental->slug) }}" class="other-rental-card-title">
                            {{ $rental->{'title_'.app()->getLocale()} ?: optional($type)->{'title_'.app()->getLocale()} }}
                        </a>

                        <div class="other-rental-card-location">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $displayLocation }}</span>
                        </div>

                        @if(!empty($rentalFeatures))
                        <div class="other-rental-card-features">
                            @foreach($rentalFeatures as $feature)
                            <div class="other-rental-card-feature">
                                <span class="other-rental-card-feature-icon {{ $feature['iconClass'] }}" aria-hidden="true">
                                    @if($feature['iconClass'] === 'other-rental-card-feature-icon--parking')
                                    <i class="fa-thin fa-car-side other-rental-card-feature-icon-car"></i>
                                    <i class="fa-thin fa-square-parking other-rental-card-feature-icon-badge"></i>
                                    @else
                                    <i class="{{ $feature['icon'] }}"></i>
                                    @endif
                                </span>
                                <div class="other-rental-card-feature-copy">
                                    <strong>{{ $feature['value'] }}</strong>
                                    <span>{{ $feature['label'] }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <div class="other-rental-card-actions">
                            <a href="{{ route('main.view-rental', $rental->slug) }}" class="other-rental-card-action">
                                <i class="bi bi-eye"></i>
                                <span>{{ __('View Details') }}</span>
                            </a>
                            <a href="{{ route('main.view-rental', $rental->slug) }}" class="other-rental-card-action is-primary">
                                <i class="bi bi-telephone"></i>
                                <span>{{ __('Contact Agent') }}</span>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach

            </div>

            @include('main.partials.other-rental-pagination', ['paginator' => $rentals])
            @else
           <div class="other-rental-card p-4 text-center" role="status">
               <h3 class="h5">{{ __('contents.frontend_no_rentals') }}</h3>
               <p>{{ __('contents.frontend_no_results_help') }}</p>
           </div>
           @endif

            <div class="other-rental-service-strip">
                <div class="other-rental-service-card">
                    <i class="bi bi-shield-check"></i>
                    <div>
                        <strong>{{ __('contents.frontend_service_properties') }}</strong>
                        <span>{{ __('contents.frontend_service_properties_text') }}</span>
                    </div>
                </div>
                <div class="other-rental-service-card">
                    <i class="bi bi-headset"></i>
                    <div>
                        <strong>{{ __('contents.frontend_service_agents') }}</strong>
                        <span>{{ __('contents.frontend_service_agents_text') }}</span>
                    </div>
                </div>
                <div class="other-rental-service-card">
                    <i class="bi bi-credit-card"></i>
                    <div>
                        <strong>{{ __('contents.frontend_service_payments') }}</strong>
                        <span>{{ __('contents.frontend_service_payments_text') }}</span>
                    </div>
                </div>
                <div class="other-rental-service-card">
                    <i class="bi bi-headphones"></i>
                    <div>
                        <strong>{{ __('contents.frontend_service_support') }}</strong>
                        <span>{{ __('contents.frontend_service_support_text') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
