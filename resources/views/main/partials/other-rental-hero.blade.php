@php
    $heroTypes = \App\Models\Rental_Type::where('status', 'active')->get();
    $heroSearchValue = trim(($location ?? '') !== '' ? $location : ($keyword ?? ''));
@endphp

<section class="other-rental-hero">
    <div class="container">
        <div class="other-rental-hero-layout">
            <div class="other-rental-hero-copy">
                <h1 class="other-rental-hero-title">{{ __('Find the Perfect Rental Property') }}</h1>
                <p class="other-rental-hero-text">{{ __('Choose what you need and discover the best options available') }}</p>
            </div>

            <div class="other-rental-search-card">
                <form id="search-form" method="post" action="{{ route('main.search-rentals') }}" class="other-rental-search-form">
                    @csrf
                    <input type="hidden" name="sort" id="sort" value="{{ !empty($sort) ? $sort : 'new' }}">
                    @if(!empty($popularOnly))
                    <input type="hidden" name="popular_only" value="yes">
                    @endif

                    <div class="other-rental-search-field">
                        <label class="other-rental-search-label" for="hero-rental-type">{{ __('I\'m Looking For') }}</label>
                        <div class="other-rental-search-select-wrap">
                            <select name="type" id="hero-rental-type" class="other-rental-search-control other-rental-search-select">
                                <option value="">{{ __('Select Rental Type') }}</option>
                                @foreach($heroTypes as $heroType)
                                <option value="{{ $heroType->id }}" @if(!empty($type) && (string) $type === (string) $heroType->id) selected @endif>
                                    {{ $heroType->{'title_'.app()->getLocale()} }}
                                </option>
                                @endforeach
                            </select>
                            <span class="other-rental-search-select-icon"><i class="bi bi-chevron-down"></i></span>
                        </div>
                    </div>

                    <div class="other-rental-search-field">
                        <label class="other-rental-search-label" for="hero-rental-location">{{ __('Location') }}</label>
                        <div class="other-rental-search-input-wrap">
                            <span class="other-rental-search-input-icon"><i class="bi bi-geo-alt"></i></span>
                            <input
                                type="text"
                                name="keyword"
                                id="hero-rental-location"
                                value="{{ $heroSearchValue }}"
                                class="other-rental-search-control other-rental-search-input"
                                placeholder="{{ __('Enter Location') }}">
                        </div>
                    </div>

                    <button type="submit" class="other-rental-search-btn">
                        <i class="bi bi-search"></i>
                        <span>{{ __('Search') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
