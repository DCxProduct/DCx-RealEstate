@php
    $propertyTypes = \App\Models\Property_Type::where('status', 'active')->orderBy('id')->get();
    $locationNames = \Illuminate\Support\Facades\DB::table('properties')
        ->join('communes', 'communes.code', '=', 'properties.commune')
        ->join('districts', 'districts.code', '=', 'properties.district')
        ->join('provinces', 'provinces.code', '=', 'properties.province')
        ->select(\Illuminate\Support\Facades\DB::raw("CONCAT(communes.name_" . app()->getLocale() . ", ', ', districts.name_" . app()->getLocale() . ", ', ', provinces.name_" . app()->getLocale() . ") AS location"))
        ->distinct()
        ->orderBy('location')
        ->pluck('location');

    $selectedSort = $sort ?? request('sort', 'new');
    $selectedType = $type ?? request('type', '');
    $selectedLocation = $location ?? request('location', '');
    $selectedPriceRange = $priceRange ?? request('price_range', '');
    $selectedBedrooms = $bedrooms ?? request('bedrooms', '');
@endphp

<section class="property-rental-hero">
    <div class="container">
        <div class="property-rental-hero-inner">
            <h1 class="property-rental-hero-title">{{ __('Find Your Perfect Rental Property') }}</h1>
            <p class="property-rental-hero-text">{{ __('Homes, condos, apartments, and villas available in Cambodia') }}</p>
        </div>

        <div class="property-rental-search-card">
            <form id="property-rental-search-form" method="get" action="{{ route('main.search-query') }}" class="property-rental-search-form">
                <input type="hidden" name="sort" id="property-rental-sort" value="{{ $selectedSort }}">

                <div class="property-rental-search-field">
                    <span class="property-rental-search-icon" aria-hidden="true">
                        <i class="bi bi-geo-alt"></i>
                    </span>
                    <div class="property-rental-search-copy">
                        <label for="property-rental-location" class="property-rental-search-label">{{ __('Location') }}</label>
                        <div class="property-rental-search-select-wrap">
                            <select name="location" id="property-rental-location" class="property-rental-search-control">
                                <option value="">{{ __('Ex: Phnom Penh') }}</option>
                                @foreach($locationNames as $locationName)
                                <option value="{{ $locationName }}" {{ (string) $selectedLocation === (string) $locationName ? __('selected') : '' }}>
                                    {{ $locationName }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="property-rental-search-field">
                    <span class="property-rental-search-icon" aria-hidden="true">
                        <i class="bi bi-house-door"></i>
                    </span>
                    <div class="property-rental-search-copy">
                        <label for="property-rental-type" class="property-rental-search-label">{{ __('Property Type') }}</label>
                        <div class="property-rental-search-select-wrap">
                            <select name="type" id="property-rental-type" class="property-rental-search-control">
                                <option value="">{{ __('All Type') }}</option>
                                @foreach($propertyTypes as $propertyType)
                                <option value="{{ $propertyType->id }}" {{ (string) $selectedType === (string) $propertyType->id ? __('selected') : '' }}>
                                    {{ $propertyType->{'title_'.app()->getLocale()} ?? $propertyType->title_en }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="property-rental-search-field">
                    <span class="property-rental-search-icon" aria-hidden="true">
                        <i class="bi bi-cash-stack"></i>
                    </span>
                    <div class="property-rental-search-copy">
                        <label for="property-rental-price-range" class="property-rental-search-label">{{ __('Price Range') }}</label>
                        <div class="property-rental-search-select-wrap">
                            <select name="price_range" id="property-rental-price-range" class="property-rental-search-control">
                                <option value="">{{ __('Any Price') }}</option>
                                <option value="0-500" {{ $selectedPriceRange === '0-500' ? __('selected') : '' }}>$0 - $500</option>
                                <option value="500-1000" {{ $selectedPriceRange === '500-1000' ? __('selected') : '' }}>$500 - $1,000</option>
                                <option value="1000-2000" {{ $selectedPriceRange === '1000-2000' ? __('selected') : '' }}>$1,000 - $2,000</option>
                                <option value="2000-5000" {{ $selectedPriceRange === '2000-5000' ? __('selected') : '' }}>$2,000 - $5,000</option>
                                <option value="5000-plus" {{ $selectedPriceRange === '5000-plus' ? __('selected') : '' }}>$5,000+</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="property-rental-search-field">
                    <span class="property-rental-search-icon" aria-hidden="true">
                        <i class="bi bi-door-open"></i>
                    </span>
                    <div class="property-rental-search-copy">
                        <label for="property-rental-bedrooms" class="property-rental-search-label">{{ __('Bedrooms') }}</label>
                        <div class="property-rental-search-select-wrap">
                            <select name="bedrooms" id="property-rental-bedrooms" class="property-rental-search-control">
                                <option value="">{{ __('Any') }}</option>
                                <option value="1" {{ (string) $selectedBedrooms === '1' ? __('selected') : '' }}>1+</option>
                                <option value="2" {{ (string) $selectedBedrooms === '2' ? __('selected') : '' }}>2+</option>
                                <option value="3" {{ (string) $selectedBedrooms === '3' ? __('selected') : '' }}>3+</option>
                                <option value="4" {{ (string) $selectedBedrooms === '4' ? __('selected') : '' }}>4+</option>
                                <option value="5" {{ (string) $selectedBedrooms === '5' ? __('selected') : '' }}>5+</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="property-rental-search-submit">
                    <i class="bi bi-search"></i>
                    <span>{{ __('Search') }}</span>
                </button>
            </form>
        </div>
    </div>
</section>
