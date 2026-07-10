@php
    $selectedSort = $sort ?? request('sort', 'new');
    $resultStart = $properties->firstItem();
    $resultEnd = $properties->lastItem();
    $resultTotal = $properties->total();
    $showDemoProperties = $properties->count() === 0;
    $demoProperties = collect([
        [
            'title' => 'City View Condo',
            'location' => 'BKK1, Phnom Penh',
            'price' => 950,
            'type' => 'Condo',
            'bedrooms' => 2,
            'bathrooms' => 2,
            'furnished' => 'Fully',
            'parking' => 1,
            'images' => [
                asset('main/images/listing/img_10.jpg'),
                asset('main/images/listing/img_11.jpg'),
                asset('main/images/listing/img_12.jpg'),
                asset('main/images/listing/img_13.jpg'),
            ],
        ],
        [
            'title' => 'Garden Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3200,
            'type' => 'Villa',
            'bedrooms' => 5,
            'bathrooms' => 4,
            'furnished' => 'Fully',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_01.jpg'),
                asset('main/images/listing/img_03.jpg'),
                asset('main/images/listing/img_04.jpg'),
                asset('main/images/listing/img_05.jpg'),
            ],
        ],
        [
            'title' => 'Modern Apartment',
            'location' => 'Toul Kork, Phnom Penh',
            'price' => 680,
            'type' => 'Apartment',
            'bedrooms' => 1,
            'bathrooms' => 1,
            'furnished' => 'Yes',
            'parking' => 1,
            'images' => [
                asset('main/images/listing/img_14.jpg'),
                asset('main/images/listing/img_15.jpg'),
                asset('main/images/listing/img_16.jpg'),
                asset('main/images/listing/img_17.jpg'),
            ],
        ],
        [
            'title' => 'Family Link House',
            'location' => 'Chbar Ampov, Phnom Penh',
            'price' => 1400,
            'type' => 'Link House',
            'bedrooms' => 4,
            'bathrooms' => 3,
            'furnished' => 'Partial',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_06.jpg'),
                asset('main/images/listing/img_07.jpg'),
                asset('main/images/listing/img_08.jpg'),
                asset('main/images/listing/img_09.jpg'),
            ],
        ],
    ]);
@endphp

<section class="property-rental-page">
    <div class="container">
        <div class="property-rental-page-shell">
            <div class="property-rental-toolbar">
                <div class="property-rental-results-copy">
                    @if(!$showDemoProperties)
                    Showing <strong>{{ $resultStart }}-{{ $resultEnd }}</strong> of <strong>{{ $resultTotal }}</strong> results
                    @else
                    Showing curated demo rental cards while listings are being prepared
                    @endif
                </div>
                <div class="property-rental-sort">
                    <span class="property-rental-sort-label">Sort by:</span>
                    <div class="property-rental-sort-wrap">
                        <select id="property-rental-sort-filter" class="property-rental-sort-select">
                            <option value="new" {{ $selectedSort === 'new' ? 'selected' : '' }}>Newest</option>
                            <option value="lth" {{ $selectedSort === 'lth' ? 'selected' : '' }}>Price Low</option>
                            <option value="htl" {{ $selectedSort === 'htl' ? 'selected' : '' }}>Price High</option>
                        </select>
                    </div>
                </div>
            </div>

            @if(!$showDemoProperties)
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
                    $info = !empty($property->Info) ? json_decode($property->Info, true) : [];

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
                        <span class="property-rental-card-badge">For<br>Rent</span>
                        <a href="{{ route('main.add-wishlist',[$property->id,'property']) }}" class="property-rental-card-fav" aria-label="Add to wishlist">
                            <i class="bi bi-heart"></i>
                        </a>
                        <span class="property-rental-card-price">{{ $settings->currency_symbol . number_format((float) $property->price, 0) }}</span>
                    </div>

                    <div class="property-rental-card-body">
                        <span class="property-rental-card-type">{{ $typeModel->{'title_'.app()->getLocale()} ?? 'Property' }}</span>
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
                                <span>View Details</span>
                            </a>
                            <a href="{{ route('main.view-property', $property->slug) }}" class="property-rental-card-action is-primary">
                                <i class="bi bi-telephone"></i>
                                <span>Contact Agent</span>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            @include('main.partials.property-rental-pagination', ['paginator' => $properties])
            @else
            <div class="property-rental-grid">
                @foreach($demoProperties as $demoProperty)
                <article class="property-rental-card">
                    <div class="property-rental-card-media">
                        <a href="javascript:void(0);" aria-label="{{ $demoProperty['title'] }}">
                            <img src="{{ $demoProperty['images'][0] }}" alt="{{ $demoProperty['title'] }}" class="property-rental-card-main-image">
                        </a>
                        <div class="property-rental-card-thumbs">
                            @foreach(collect($demoProperty['images'])->slice(1, 3) as $demoThumb)
                            <img src="{{ $demoThumb }}" alt="{{ $demoProperty['title'] }}" class="property-rental-card-thumb">
                            @endforeach
                        </div>
                        <span class="property-rental-card-badge">For<br>Rent</span>
                        <a href="javascript:void(0);" class="property-rental-card-fav" aria-label="Add to wishlist">
                            <i class="bi bi-heart"></i>
                        </a>
                        <span class="property-rental-card-price">{{ $settings->currency_symbol . number_format((float) $demoProperty['price'], 0) }}</span>
                    </div>

                    <div class="property-rental-card-body">
                        <span class="property-rental-card-type">{{ $demoProperty['type'] }}</span>
                        <a href="javascript:void(0);" class="property-rental-card-title">{{ $demoProperty['title'] }}</a>

                        <div class="property-rental-card-location">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $demoProperty['location'] }}</span>
                        </div>

                        <div class="property-rental-card-features">
                            <div class="property-rental-card-feature">
                                <span class="property-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-bed-front"></i>
                                </span>
                                <div class="property-rental-card-feature-copy">
                                    <strong>{{ $demoProperty['bedrooms'] }}</strong>
                                    <span>{{ __('contents.bedrooms') }}</span>
                                </div>
                            </div>
                            <div class="property-rental-card-feature">
                                <span class="property-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-bath"></i>
                                </span>
                                <div class="property-rental-card-feature-copy">
                                    <strong>{{ $demoProperty['bathrooms'] }}</strong>
                                    <span>{{ __('contents.bathrooms') }}</span>
                                </div>
                            </div>
                            <div class="property-rental-card-feature">
                                <span class="property-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-house"></i>
                                </span>
                                <div class="property-rental-card-feature-copy">
                                    <strong>{{ $demoProperty['furnished'] }}</strong>
                                    <span>{{ __('contents.furnished') }}</span>
                                </div>
                            </div>
                            <div class="property-rental-card-feature">
                                <span class="property-rental-card-feature-icon" aria-hidden="true">
                                    <i class="fa-thin fa-car-side"></i>
                                </span>
                                <div class="property-rental-card-feature-copy">
                                    <strong>{{ $demoProperty['parking'] }}</strong>
                                    <span>{{ __('contents.carParking') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="property-rental-card-actions">
                            <a href="javascript:void(0);" class="property-rental-card-action">
                                <i class="bi bi-eye"></i>
                                <span>View Details</span>
                            </a>
                            <a href="javascript:void(0);" class="property-rental-card-action is-primary">
                                <i class="bi bi-telephone"></i>
                                <span>Contact Agent</span>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>
