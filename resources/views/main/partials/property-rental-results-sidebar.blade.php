@php
    $selectedSort = $sort ?? request('sort', 'new');
    $selectedProvince = $pr ?? request('province', '');
    $selectedType = $type ?? request('type', '');
    $selectedPriceRange = $priceRange ?? request('price_range', '');
    $selectedBedrooms = $bedrooms ?? request('bedrooms', '');
    $selectedBathrooms = $bathrooms ?? request('bathrooms', '');
    $selectedMinSize = $minSize ?? request('min_size', '');
    $selectedMaxSize = $maxSize ?? request('max_size', '');
    $selectedAmenities = collect($amenities ?? request('amenities', []))
        ->filter()
        ->map(fn ($value) => (string) $value)
        ->values()
        ->all();

    $propertyTypes = \App\Models\Property_Type::where('status', 'active')->orderBy('title_en')->get();
    $provinceOptions = \App\Models\Province::orderBy('name_'.app()->getLocale())->get();
    $amenityOptions = \App\Models\Aminity::where('status', 'active')->orderBy('title_'.app()->getLocale())->get();
    $resultStart = $properties->firstItem();
    $resultEnd = $properties->lastItem();
    $resultTotal = $properties->total();
    $showDemoProperties = $properties->count() === 0;
    $demoProperties = collect([
        [
            'title' => 'Single Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3500,
            'bedrooms' => 5,
            'bathrooms' => 3,
            'furnished' => 'Fully',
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
            'furnished' => 'Fully',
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
            'furnished' => 'Partial',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_09.jpg'),
                asset('main/images/listing/img_10.jpg'),
                asset('main/images/listing/img_11.jpg'),
                asset('main/images/listing/img_12.jpg'),
            ],
        ],
        [
            'title' => 'Single Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3300,
            'bedrooms' => 5,
            'bathrooms' => 3,
            'furnished' => 'Fully',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_13.jpg'),
                asset('main/images/listing/img_14.jpg'),
                asset('main/images/listing/img_15.jpg'),
                asset('main/images/listing/img_16.jpg'),
            ],
        ],
        [
            'title' => 'Single Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3500,
            'bedrooms' => 5,
            'bathrooms' => 3,
            'furnished' => 'Fully',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_01.jpg'),
                asset('main/images/listing/img_04.jpg'),
                asset('main/images/listing/img_05.jpg'),
                asset('main/images/listing/img_06.jpg'),
            ],
        ],
        [
            'title' => 'Single Villa',
            'location' => 'Sen Sok, Phnom Penh',
            'price' => 3600,
            'bedrooms' => 5,
            'bathrooms' => 4,
            'furnished' => 'Fully',
            'parking' => 2,
            'images' => [
                asset('main/images/listing/img_07.jpg'),
                asset('main/images/listing/img_08.jpg'),
                asset('main/images/listing/img_09.jpg'),
                asset('main/images/listing/img_10.jpg'),
            ],
        ],
    ]);

    if ($demoProperties->count() < 9) {
        $demoProperties = $demoProperties
            ->concat(
                $demoProperties->map(function (array $demoProperty, int $index) {
                    $titlePrefixes = ['Garden', 'Modern', 'City', 'Royal', 'Prime', 'Sky'];
                    $locationSuffixes = ['Chamkar Mon', 'Tuol Kork', 'Boeung Keng Kang', 'Russey Keo', 'Chroy Changvar', 'Mean Chey'];

                    $demoProperty['title'] = ($titlePrefixes[$index % count($titlePrefixes)] ?? 'Featured') . ' ' . $demoProperty['title'];
                    $demoProperty['location'] = $locationSuffixes[$index % count($locationSuffixes)] . ', Phnom Penh';
                    $demoProperty['price'] += ($index + 1) * 150;
                    $demoProperty['images'] = collect($demoProperty['images'])->reverse()->values()->all();

                    return $demoProperty;
                })
            )
            ->take(9)
            ->values();
    }

    $priceOptions = [
        '' => 'Any Price',
        '0-500' => '$0 - $500',
        '500-1000' => '$500 - $1,000',
        '1000-2000' => '$1,000 - $2,000',
        '2000-5000' => '$2,000 - $5,000',
        '5000-plus' => '$5,000+',
    ];
@endphp

<section class="property-rental-page">
    <div class="container">
        <div class="property-rental-page-shell">
            <div class="property-rental-layout">
                <div class="property-rental-content">
                    <div class="property-rental-toolbar">
                        <div class="property-rental-results-copy">
                            @if(!$showDemoProperties)
                            Showing <strong>{{ $resultStart }}-{{ $resultEnd }}</strong> of <strong>{{ $resultTotal }}</strong> properties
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
                    <div class="property-rental-grid">
                        @if(!$showDemoProperties)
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
                                    <span class="property-rental-card-badge">For<br>Sale</span>
                                    <a href="{{ route('main.add-wishlist',[$property->id,'property']) }}" class="property-rental-card-fav" aria-label="Add to wishlist">
                                        <i class="bi bi-heart"></i>
                                    </a>
                                    <span class="property-rental-card-price">{{ $settings->currency_symbol . number_format((float) $property->price, 0) }}</span>
                                </div>

                                <div class="property-rental-card-body">
                                    <a href="{{ route('main.view-property', $property->slug) }}" class="property-rental-card-title">
                                        {{ \Illuminate\Support\Str::limit($property->{'title_'.app()->getLocale()} ?: ($typeModel->{'title_'.app()->getLocale()} ?? 'Property Listing'), 38) }}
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
                                            <span>Contact Seller</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        @else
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
                                    <span class="property-rental-card-badge">For<br>Sale</span>
                                    <a href="javascript:void(0);" class="property-rental-card-fav" aria-label="Add to wishlist">
                                        <i class="bi bi-heart"></i>
                                    </a>
                                    <span class="property-rental-card-price">{{ $settings->currency_symbol . number_format((float) $demoProperty['price'], 0) }}</span>
                                </div>

                                <div class="property-rental-card-body">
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
                                            <span>Contact Seller</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        @endif
                    </div>

                    @if(!$showDemoProperties)
                    @include('main.partials.property-rental-pagination', ['paginator' => $properties])
                    @endif
                </div>

                <aside class="property-rental-sidebar">
                    <form id="property-rental-filter-form" action="{{ route('main.search-query') }}" method="get" class="property-rental-filter-panel">
                        <input type="hidden" name="sort" id="property-rental-sort" value="{{ $selectedSort }}">
                        @if(!empty($keyword))
                        <input type="hidden" name="keyword" value="{{ $keyword }}">
                        @endif

                        <div class="property-rental-filter-header">
                            <h3 class="property-rental-filter-title">Filters</h3>
                            <a href="{{ route('main.properties') }}" class="property-rental-filter-reset">Reset</a>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">Location</h4>
                            <div class="property-rental-filter-select-wrap">
                                <select name="province" class="property-rental-filter-select">
                                    <option value="">All Location</option>
                                    @foreach($provinceOptions as $provinceOption)
                                    <option value="{{ $provinceOption->code }}" {{ (string) $selectedProvince === (string) $provinceOption->code ? 'selected' : '' }}>
                                        {{ $provinceOption->{'name_'.app()->getLocale()} }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">Property Type</h4>
                            <div class="property-rental-filter-radio-list">
                                <label class="property-rental-filter-radio">
                                    <input type="radio" name="type" value="" {{ $selectedType === '' ? 'checked' : '' }}>
                                    <span>All Types</span>
                                </label>
                                @foreach($propertyTypes as $propertyType)
                                <label class="property-rental-filter-radio">
                                    <input type="radio" name="type" value="{{ $propertyType->id }}" {{ (string) $selectedType === (string) $propertyType->id ? 'checked' : '' }}>
                                    <span>{{ $propertyType->{'title_'.app()->getLocale()} ?? $propertyType->title_en }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">Price Range</h4>
                            <div class="property-rental-filter-radio-list">
                                @foreach($priceOptions as $priceValue => $priceLabel)
                                <label class="property-rental-filter-radio">
                                    <input type="radio" name="price_range" value="{{ $priceValue }}" {{ (string) $selectedPriceRange === (string) $priceValue ? 'checked' : '' }}>
                                    <span>{{ $priceLabel }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">Bedrooms</h4>
                            <div class="property-rental-filter-chip-grid">
                                @foreach(['' => 'Any', '1' => '1', '2' => '2', '3' => '3', '4' => '4+'] as $bedValue => $bedLabel)
                                <label>
                                    <input type="radio" name="bedrooms" value="{{ $bedValue }}" class="property-rental-filter-chip-input" {{ (string) $selectedBedrooms === (string) $bedValue ? 'checked' : '' }}>
                                    <span class="property-rental-filter-chip">{{ $bedLabel }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">Bathrooms</h4>
                            <div class="property-rental-filter-chip-grid">
                                @foreach(['' => 'Any', '1' => '1', '2' => '2', '3' => '3', '4' => '4+'] as $bathValue => $bathLabel)
                                <label>
                                    <input type="radio" name="bathrooms" value="{{ $bathValue }}" class="property-rental-filter-chip-input" {{ (string) $selectedBathrooms === (string) $bathValue ? 'checked' : '' }}>
                                    <span class="property-rental-filter-chip">{{ $bathLabel }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">Property Size (m²)</h4>
                            <div class="property-rental-filter-size-grid">
                                <input type="number" min="0" step="0.01" name="min_size" value="{{ $selectedMinSize }}" class="property-rental-filter-input" placeholder="Min">
                                <input type="number" min="0" step="0.01" name="max_size" value="{{ $selectedMaxSize }}" class="property-rental-filter-input" placeholder="Max">
                            </div>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">Amenities</h4>
                            <div class="property-rental-filter-amenities">
                                @foreach($amenityOptions as $amenityOption)
                                <label class="property-rental-filter-check">
                                    <input type="checkbox" name="amenities[]" value="{{ $amenityOption->id }}" {{ in_array((string) $amenityOption->id, $selectedAmenities, true) ? 'checked' : '' }}>
                                    <span>{{ $amenityOption->{'title_'.app()->getLocale()} ?? $amenityOption->title_en }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="property-rental-filter-submit">Submit Filters</button>
                    </form>
                </aside>
            </div>
        </div>
    </div>
</section>
