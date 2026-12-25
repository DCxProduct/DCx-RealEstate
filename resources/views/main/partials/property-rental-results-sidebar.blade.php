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
    $hasProperties = $properties->isNotEmpty();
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
                            @if($hasProperties)
                            {{ __('Showing') }} <strong>{{ $resultStart }}-{{ $resultEnd }}</strong> {{ __('of') }} <strong>{{ $resultTotal }}</strong> {{ __('properties') }}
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
                    <div class="property-rental-grid">
                        @if($hasProperties)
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
                                    <span class="property-rental-card-badge">{{ __('For') }}<br>{{ __('Sale') }}</span>
                                    @include('shared.wishlist-button', ['listingId' => $property->id, 'listingType' => 'property', 'wishlistClass' => 'property-rental-card-fav', 'wishlistIcon' => 'bi bi-heart'])
                                    <span class="property-rental-card-price">{{ $settings->currency_symbol . number_format((float) $property->price, 2) }}</span>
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
                                            <span>{{ __('View Details') }}</span>
                                        </a>
                                        <a href="{{ route('main.view-property', $property->slug) }}" class="property-rental-card-action is-primary">
                                            <i class="bi bi-telephone"></i>
                                            <span>{{ __('Contact Seller') }}</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        @else
                        <div class="property-rental-card p-4 text-center" style="grid-column:1/-1" role="status">
                            <h3 class="h5">{{ __('contents.frontend_no_properties') }}</h3>
                            <p>{{ __('contents.frontend_no_results_help') }}</p>
                        </div>
                        @endif
                    </div>

                    @if($hasProperties)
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
                            <h3 class="property-rental-filter-title">{{ __('Filters') }}</h3>
                            <a href="{{ route('main.properties') }}" class="property-rental-filter-reset">{{ __('Reset') }}</a>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">{{ __('Location') }}</h4>
                            <div class="property-rental-filter-select-wrap">
                                <select name="province" class="property-rental-filter-select">
                                    <option value="">{{ __('All Location') }}</option>
                                    @foreach($provinceOptions as $provinceOption)
                                    <option value="{{ $provinceOption->code }}" {{ (string) $selectedProvince === (string) $provinceOption->code ? __('selected') : '' }}>
                                        {{ $provinceOption->{'name_'.app()->getLocale()} }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">{{ __('Property Type') }}</h4>
                            <div class="property-rental-filter-radio-list">
                                <label class="property-rental-filter-radio">
                                    <input type="radio" name="type" value="" {{ $selectedType === '' ? 'checked' : '' }}>
                                    <span>{{ __('All Types') }}</span>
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
                            <h4 class="property-rental-filter-section-title">{{ __('Price Range') }}</h4>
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
                            <h4 class="property-rental-filter-section-title">{{ __('Bedrooms') }}</h4>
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
                            <h4 class="property-rental-filter-section-title">{{ __('Bathrooms') }}</h4>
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
                            <h4 class="property-rental-filter-section-title">{{ __('Property Size (m²)') }}</h4>
                            <div class="property-rental-filter-size-grid">
                                <input type="number" min="0" step="0.01" name="min_size" value="{{ $selectedMinSize }}" class="property-rental-filter-input" placeholder="{{ __('Min') }}">
                                <input type="number" min="0" step="0.01" name="max_size" value="{{ $selectedMaxSize }}" class="property-rental-filter-input" placeholder="{{ __('Max') }}">
                            </div>
                        </div>

                        <div class="property-rental-filter-section">
                            <h4 class="property-rental-filter-section-title">{{ __('Amenities') }}</h4>
                            <div class="property-rental-filter-amenities">
                                @foreach($amenityOptions as $amenityOption)
                                <label class="property-rental-filter-check">
                                    <input type="checkbox" name="amenities[]" value="{{ $amenityOption->id }}" {{ in_array((string) $amenityOption->id, $selectedAmenities, true) ? 'checked' : '' }}>
                                    <span>{{ $amenityOption->{'title_'.app()->getLocale()} ?? $amenityOption->title_en }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="property-rental-filter-submit">{{ __('Submit Filters') }}</button>
                    </form>
                </aside>
            </div>
        </div>
    </div>
</section>
