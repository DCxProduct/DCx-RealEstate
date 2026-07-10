@php
    $resultStart = $rentals->firstItem();
    $resultEnd = $rentals->lastItem();
    $resultTotal = $rentals->total();
    $showDemoRentals = $rentals->count() === 0;
    $demoRentals = collect([
        [
            'title' => 'Single Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3500,
            'bedrooms' => 5,
            'bathrooms' => 3,
            'furnished' => 'Yes',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_01.jpg'),
                asset('main/images/listing/img_02.jpg'),
                asset('main/images/listing/img_03.jpg'),
                asset('main/images/listing/img_04.jpg'),
            ],
        ],
        [
            'title' => 'Queen Villa',
            'location' => 'Dangkao, Phnom Penh',
            'price' => 4500,
            'bedrooms' => 6,
            'bathrooms' => 4,
            'furnished' => 'Full',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_05.jpg'),
                asset('main/images/listing/img_06.jpg'),
                asset('main/images/listing/img_07.jpg'),
                asset('main/images/listing/img_08.jpg'),
            ],
        ],
        [
            'title' => 'Link House',
            'location' => 'Chbar Ampov, Phnom Penh',
            'price' => 3200,
            'bedrooms' => 4,
            'bathrooms' => 3,
            'furnished' => 'Yes',
            'parking' => 1,
            'images' => [
                asset('main/images/listing/img_09.jpg'),
                asset('main/images/listing/img_10.jpg'),
                asset('main/images/listing/img_11.jpg'),
                asset('main/images/listing/floor_1.jpg'),
            ],
        ],
        [
            'title' => 'Link House',
            'location' => 'Chbar Ampov, Phnom Penh',
            'price' => 3300,
            'bedrooms' => 4,
            'bathrooms' => 3,
            'furnished' => 'Full',
            'parking' => 1,
            'images' => [
                asset('main/images/listing/img_04.jpg'),
                asset('main/images/listing/floor_2.jpg'),
                asset('main/images/listing/img_06.jpg'),
                asset('main/images/listing/floor_3.jpg'),
            ],
        ],
        [
            'title' => 'Single Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3500,
            'bedrooms' => 5,
            'bathrooms' => 3,
            'furnished' => 'Yes',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_02.jpg'),
                asset('main/images/listing/img_08.jpg'),
                asset('main/images/listing/floor_1.jpg'),
                asset('main/images/listing/img_03.jpg'),
            ],
        ],
        [
            'title' => 'Single Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3500,
            'bedrooms' => 5,
            'bathrooms' => 3,
            'furnished' => 'Full',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_03.jpg'),
                asset('main/images/listing/floor_2.jpg'),
                asset('main/images/listing/img_10.jpg'),
                asset('main/images/listing/floor_3.jpg'),
            ],
        ],
        [
            'title' => 'Single Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3500,
            'bedrooms' => 5,
            'bathrooms' => 3,
            'furnished' => 'Yes',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_07.jpg'),
                asset('main/images/listing/img_09.jpg'),
                asset('main/images/listing/floor_1.jpg'),
                asset('main/images/listing/img_05.jpg'),
            ],
        ],
        [
            'title' => 'Single Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3500,
            'bedrooms' => 5,
            'bathrooms' => 3,
            'furnished' => 'Yes',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_11.jpg'),
                asset('main/images/listing/img_01.jpg'),
                asset('main/images/listing/floor_2.jpg'),
                asset('main/images/listing/img_06.jpg'),
            ],
        ],
    ]);
    $demoFillers = collect();
@endphp

<section class="other-rental-page">
    <div class="container">
        <div class="other-rental-page-shell">
            <div class="other-rental-toolbar">
                <span class="other-rental-toolbar-label">Sort by:</span>
                <div class="other-rental-sort-wrap">
                    <select id="sort-filter" class="other-rental-sort-select">
                        <option {{ (!empty($sort) && $sort === 'new') || empty($sort) ? 'selected' : '' }} value="new">Newest</option>
                        <option {{ !empty($sort) && $sort === 'lth' ? 'selected' : '' }} value="lth">Price Low</option>
                        <option {{ !empty($sort) && $sort === 'htl' ? 'selected' : '' }} value="htl">Price High</option>
                    </select>
                </div>
            </div>

            @if(!$showDemoRentals)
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
                    $village = !empty(\App\Models\Commune::where('code', $rental->commune)->first()) ? \App\Models\Commune::where('code', $rental->commune)->first() : null;
                    $type = \App\Models\Rental_Type::find($rental->type);
                    $info = !empty($rental->Info) ? json_decode($rental->Info, true) : [];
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
                    $motorcycleSeats = !empty($info['seats']) ? $info['seats'] : '2';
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
                        <span class="other-rental-card-badge">For<br>Rent</span>
                        <a href="{{ route('main.add-wishlist',[$rental->id,'rental']) }}" class="other-rental-card-fav" aria-label="Add to wishlist">
                            <i class="bi bi-heart"></i>
                        </a>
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
                                <span>View Details</span>
                            </a>
                            <a href="{{ route('main.view-rental', $rental->slug) }}" class="other-rental-card-action is-primary">
                                <i class="bi bi-telephone"></i>
                                <span>Contact Agent</span>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach

                @foreach($demoFillers as $demoRental)
                <article class="other-rental-card">
                    <div class="other-rental-card-media">
                        <a href="javascript:void(0);" aria-label="{{ $demoRental['title'] }}">
                            <img src="{{ $demoRental['images'][0] }}" alt="{{ $demoRental['title'] }}" class="other-rental-card-main-image">
                        </a>
                        <div class="other-rental-card-thumbs">
                            @foreach(collect($demoRental['images'])->slice(1, 3) as $demoThumb)
                            <img src="{{ $demoThumb }}" alt="{{ $demoRental['title'] }}" class="other-rental-card-thumb">
                            @endforeach
                        </div>
                        <span class="other-rental-card-badge">For<br>Rent</span>
                        <a href="javascript:void(0);" class="other-rental-card-fav" aria-label="Add to wishlist">
                            <i class="bi bi-heart"></i>
                        </a>
                        <span class="other-rental-card-price">{{ $settings->currency_symbol . number_format((float) $demoRental['price'], 0) }} / month</span>
                    </div>

                    <div class="other-rental-card-body">
                        <a href="javascript:void(0);" class="other-rental-card-title">{{ $demoRental['title'] }}</a>

                        <div class="other-rental-card-location">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $demoRental['location'] }}</span>
                        </div>

                        <div class="other-rental-card-features">
                            <div class="other-rental-card-feature other-rental-card-feature--bedrooms">
                                <span class="other-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-bed-front"></i>
                                </span>
                                <div class="other-rental-card-feature-copy">
                                    <strong>{{ $demoRental['bedrooms'] }}</strong>
                                    <span>{{ __('contents.bedrooms') }}</span>
                                </div>
                            </div>
                            <div class="other-rental-card-feature other-rental-card-feature--bathrooms">
                                <span class="other-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-bath"></i>
                                </span>
                                <div class="other-rental-card-feature-copy">
                                    <strong>{{ $demoRental['bathrooms'] }}</strong>
                                    <span>{{ __('contents.bathrooms') }}</span>
                                </div>
                            </div>
                            <div class="other-rental-card-feature other-rental-card-feature--furnished">
                                <span class="other-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-house"></i>
                                </span>
                                <div class="other-rental-card-feature-copy">
                                    <strong>{{ strcasecmp(trim((string) \Illuminate\Support\Str::of($demoRental['furnished'])->replaceMatches('/\bfurnished\b/i', '')), 'full') === 0 ? 'Fully' : (trim((string) \Illuminate\Support\Str::of($demoRental['furnished'])->replaceMatches('/\bfurnished\b/i', '')) ?: $demoRental['furnished']) }}</strong>
                                    <span>{{ __('contents.furnished') }}</span>
                                </div>
                            </div>
                            <div class="other-rental-card-feature other-rental-card-feature--parking">
                                <span class="other-rental-card-feature-icon other-rental-card-feature-icon--parking" aria-hidden="true">
                                    <i class="fa-thin fa-car-side other-rental-card-feature-icon-car"></i>
                                    <i class="fa-thin fa-square-parking other-rental-card-feature-icon-badge"></i>
                                </span>
                                <div class="other-rental-card-feature-copy">
                                    <strong>{{ $demoRental['parking'] }}</strong>
                                    <span>{{ __('contents.carParking') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="other-rental-card-actions">
                            <a href="javascript:void(0);" class="other-rental-card-action">
                                <i class="bi bi-eye"></i>
                                <span>View Details</span>
                            </a>
                            <a href="javascript:void(0);" class="other-rental-card-action is-primary">
                                <i class="bi bi-telephone"></i>
                                <span>Contact Agent</span>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            @include('main.partials.other-rental-pagination', ['paginator' => $rentals])
            @else
            <div class="other-rental-grid">
                @foreach($demoRentals as $demoRental)
                <article class="other-rental-card">
                    <div class="other-rental-card-media">
                        <a href="javascript:void(0);" aria-label="{{ $demoRental['title'] }}">
                            <img src="{{ $demoRental['images'][0] }}" alt="{{ $demoRental['title'] }}" class="other-rental-card-main-image">
                        </a>
                        <div class="other-rental-card-thumbs">
                            @foreach(collect($demoRental['images'])->slice(1, 3) as $demoThumb)
                            <img src="{{ $demoThumb }}" alt="{{ $demoRental['title'] }}" class="other-rental-card-thumb">
                            @endforeach
                        </div>
                        <span class="other-rental-card-badge">For<br>Rent</span>
                        <a href="javascript:void(0);" class="other-rental-card-fav" aria-label="Add to wishlist">
                            <i class="bi bi-heart"></i>
                        </a>
                        <span class="other-rental-card-price">{{ $settings->currency_symbol . number_format((float) $demoRental['price'], 0) }} / month</span>
                    </div>

                    <div class="other-rental-card-body">
                        <a href="javascript:void(0);" class="other-rental-card-title">{{ $demoRental['title'] }}</a>

                        <div class="other-rental-card-location">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $demoRental['location'] }}</span>
                        </div>

                        <div class="other-rental-card-features">
                            <div class="other-rental-card-feature other-rental-card-feature--bedrooms">
                                <span class="other-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-bed-front"></i>
                                </span>
                                <div class="other-rental-card-feature-copy">
                                    <strong>{{ $demoRental['bedrooms'] }}</strong>
                                    <span>{{ __('contents.bedrooms') }}</span>
                                </div>
                            </div>
                            <div class="other-rental-card-feature other-rental-card-feature--bathrooms">
                                <span class="other-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-bath"></i>
                                </span>
                                <div class="other-rental-card-feature-copy">
                                    <strong>{{ $demoRental['bathrooms'] }}</strong>
                                    <span>{{ __('contents.bathrooms') }}</span>
                                </div>
                            </div>
                            <div class="other-rental-card-feature other-rental-card-feature--furnished">
                                <span class="other-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-house"></i>
                                </span>
                                <div class="other-rental-card-feature-copy">
                                    <strong>{{ strcasecmp(trim((string) \Illuminate\Support\Str::of($demoRental['furnished'])->replaceMatches('/\bfurnished\b/i', '')), 'full') === 0 ? 'Fully' : (trim((string) \Illuminate\Support\Str::of($demoRental['furnished'])->replaceMatches('/\bfurnished\b/i', '')) ?: $demoRental['furnished']) }}</strong>
                                    <span>{{ __('contents.furnished') }}</span>
                                </div>
                            </div>
                            <div class="other-rental-card-feature other-rental-card-feature--parking">
                                <span class="other-rental-card-feature-icon other-rental-card-feature-icon--parking" aria-hidden="true">
                                    <i class="fa-thin fa-car-side other-rental-card-feature-icon-car"></i>
                                    <i class="fa-thin fa-square-parking other-rental-card-feature-icon-badge"></i>
                                </span>
                                <div class="other-rental-card-feature-copy">
                                    <strong>{{ $demoRental['parking'] }}</strong>
                                    <span>{{ __('contents.carParking') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="other-rental-card-actions">
                            <a href="javascript:void(0);" class="other-rental-card-action">
                                <i class="bi bi-eye"></i>
                                <span>View Details</span>
                            </a>
                            <a href="javascript:void(0);" class="other-rental-card-action is-primary">
                                <i class="bi bi-telephone"></i>
                                <span>Contact Agent</span>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <div class="other-rental-pagination">
                <span class="other-rental-pagination-link is-disabled" aria-label="Previous page">
                    <i class="bi bi-chevron-left"></i>
                </span>
                <span class="other-rental-pagination-link is-active">1</span>
                <span class="other-rental-pagination-link">2</span>
                <span class="other-rental-pagination-link">3</span>
                <span class="other-rental-pagination-link is-disabled">...</span>
                <span class="other-rental-pagination-link">21</span>
                <span class="other-rental-pagination-link" aria-label="Next page">
                    <i class="bi bi-chevron-right"></i>
                </span>
            </div>
            @endif

            <div class="other-rental-service-strip">
                <div class="other-rental-service-card">
                    <i class="bi bi-shield-check"></i>
                    <div>
                        <strong>Verified Properties</strong>
                        <span>All Properties are checked</span>
                    </div>
                </div>
                <div class="other-rental-service-card">
                    <i class="bi bi-headset"></i>
                    <div>
                        <strong>Trusted Agents</strong>
                        <span>Professional & experienced</span>
                    </div>
                </div>
                <div class="other-rental-service-card">
                    <i class="bi bi-credit-card"></i>
                    <div>
                        <strong>Secure Payments</strong>
                        <span>Safe & reliable</span>
                    </div>
                </div>
                <div class="other-rental-service-card">
                    <i class="bi bi-headphones"></i>
                    <div>
                        <strong>24/7 Support</strong>
                        <span>We're here to help</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
