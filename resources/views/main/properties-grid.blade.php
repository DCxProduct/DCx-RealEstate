@extends('layouts.main')
@section('title') {{ __('Properties') }} @endsection
@section('style')
<style type="text/css">
    #keyword.form-control {
        height: 50px;
        border: none;
        background-color: #fff;
        font-size: 16px;
        color: #1e1e1e;
        padding-right: 20px;
        width: 100%;
        box-shadow: none;
    }

    .input-box-one i.fa-search {
        font-size: 16px;
        color: #999;
    }

    .select2-container--default .select2-selection--single {
        height: 50px;
        line-height: 50px;
        background-color: #fff;
        border: none;
        border-radius: 0;
        font-size: 16px;
        color: #1e1e1e;
        padding-right: 40px;
        box-shadow: none;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 50px;
        padding-left: 15px;
        color: #1e1e1e;
        border: none !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        display: none;
    }

    .location-icon-right {
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
        color: #999;
        pointer-events: none;
    }

    .select2-container {
        width: 100% !important;
    }

    .ad {
        width: 100%;
        min-height: 500px;
        background-image: url('<?= asset("uploads/media/$settings->ad_image"); ?>');
        padding: 45px 15px;
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
    }
</style>
@endsection

@section('content')
<div class="inner-banner-two inner-banner z-1 pt-170 xl-pt-150 md-pt-130 pb-100 xl-pb-80 md-pb-50 position-relative" style="background-image: url('{{ asset("uploads/media/$settings->banner_image") }}');">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="title-one mb-30 md-mb-20">
                    <h3>{{ __('contents.propertiesH1') }} <span>{{ __('contents.propertiesH2') }} <img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/title_shape_02.svg') }}" alt="" class="lazy-img"></span></h3>
                </div>
            </div>
            <div class="col-lg-6">
                <p class="sub-heading">{{ __('contents.propertiesT') }}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xxl-10 m-auto">
                <div class="search-wrapper-one layout-one bg position-relative">
                    <div class="bg-wrapper border-0">
                        <form id="search-form" method="post" action="{{ route('main.search-properties') }}">
                            @csrf
                            <input type="hidden" name="sort" id="sort" value="<?= (!empty($sort)) ? $sort : 'new'; ?>">
                            <div class="row gx-0 align-items-center">
                                <div class="col-lg-3">
                                    <div class="input-box-one border-left">
                                        <div class="label" style="transform: translateY(10px);">{{ __('Keyword') }}</div>
                                        <input placeholder="{{ __('Enter a Keyword ....') }}" type="text" name="keyword" id="keyword" value="<?= (!empty($keyword)) ? $keyword : ''; ?>" class="form-control">
                                        <i class="fa fa-search position-absolute text-muted" style="right: 15px; top: 50%; transform: translateY(35%); pointer-events: none;color: black;"></i>
                                    </div>
                                </div>
                                @php
                                $types = \App\Models\Property_Type::where('status','active')->get();
                                @endphp
                                <div class="col-lg-3">
                                    <div class="input-box-one border-left">
                                        <div class="label">{{ __('I’m looking for...') }}</div>
                                        <select name="type" class="nice-select">
                                            <option value="">{{ __('Any Property Type') }}</option>
                                            @foreach($types as $t)
                                            <option value="{{ $t->id }}" @if(!empty($type))<?= ($type == $t->id) ? 'selected' : ''; ?> @endif>{{ $t->{'title_'.app()->getLocale()} }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @php
                                $location_names = DB::table('properties')
                                ->join('communes', 'communes.code', '=', 'properties.commune')
                                ->join('districts', 'districts.code', '=', 'properties.district')
                                ->join('provinces', 'provinces.code', '=', 'properties.province')
                                ->select(DB::raw("CONCAT(communes.name_" . app()->getLocale() . ", ', ', districts.name_" . app()->getLocale() . ", ', ', provinces.name_" . app()->getLocale() . ") AS location"))
                                ->distinct()
                                ->pluck('location');
                                @endphp
                                <div class="col-lg-3">
                                    <div class="input-box-one border-left position-relative">
                                        <div class="label">{{ __('Location') }}</div>
                                        <select class="form-control location-select select2" name="location" id="location">
                                            <option value="">{{ __('Any Location') }}</option>
                                            @foreach($location_names as $name)
                                            <option @if(!empty($location))<?= ($location == $name) ? 'selected' : ''; ?> @endif>{{ $name }}</option>
                                            @endforeach
                                        </select>
                                        <i class="fa-regular fa-location-dot position-absolute location-icon" style="right: 15px; top: 50%; transform: translateY(35%); pointer-events: none;color: black;"></i>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="input-box-one md-mt-10">
                                        <div class="d-flex align-items-center justify-content-center justify-content-lg-end">
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#advanceFilterModal" class="search-modal-btn sm rounded-circle tran3s text-uppercase fw-500 d-inline-flex align-items-center justify-content-center me-3">
                                                <i class="fa-light fa-sliders-up"></i>
                                            </a>
                                            <button class="fw-500 text-uppercase tran3s search-btn w-auto m0">{{ __('Search') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                @if(!empty($amenities) || (!empty($pr)))
                <div class="listing-type-filter">
                    <div class="wrapper">
                        <ul class="style-none d-flex flex-wrap align-items-center justify-content-center justify-content-xxl-between">
                            <li>{{ __('Filters:') }}</li>
                            @if(!empty($pr))
                            @php $p = \App\Models\Province::where('code', $pr)->first(); @endphp
                            @if($p)
                            <li>
                                <a href="javascript:void(0);" class="filter-chip active remove-filter" data-type="province" data-value="{{ $pr }}">
                                    {{ $p->{'name_'.app()->getLocale() } }} <span class="remove-symbol">×</span>
                                </a>
                            </li>
                            @endif
                            @endif

                            @if(!empty($amenities))
                            @foreach($amenities as $amenityId)
                            @php $a = \App\Models\Aminity::find($amenityId); @endphp
                            @if($a)
                            <li>
                                <a href="javascript:void(0);" class="filter-chip active remove-filter" data-type="amenity" value="{{ $amenityId }}">
                                    {{ $a->{'title_'.app()->getLocale()} }} <span class="remove-symbol">×</span>
                                </a>
                            </li>
                            @endif
                            @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="property-listing-eight">
    <div class="row gx-0">
        @php
        $start = $properties->firstItem();
        $end = $properties->lastItem();
        $total = $properties->total();
        @endphp
        <div class="col-md-12">
            <div class="bg-light pl-40 pr-40 pt-35 pb-60">
                <div class="row">
                    <div class="col-md-9">
                        @if($properties->count() > 0)
                        <div class="listing-header-filter d-sm-flex justify-content-between align-items-center mb-40 lg-mb-30">
                            <div>{{ __('Showing') }} <span class="color-dark fw-500">{{ $start }}–{{ $end }}</span> {{ __('of') }} <span class="color-dark fw-500">{{ $total }}</span> {{ __('results') }}</div>
                            <div class="short-filter d-flex align-items-center xs-mt-20">
                                <div class="fs-16 me-2">{{ __('Sort by:') }}</div>
                                <select id="sort-filter" class="nice-select">
                                    <option <?= (!empty($sort) && $sort == 'new') ? 'selected' : ''; ?> value="new">Newest</option>
                                    <option <?= (!empty($sort) && $sort == 'lth') ? 'selected' : ''; ?> value="lth">Price Low</option>
                                    <option <?= (!empty($sort) && $sort == 'htl') ? 'selected' : ''; ?> value="htl">Price High</option>
                                </select>
                                <a href="{{ route('main.switch-view','list') }}" class="tran3s layout-change rounded-circle ms-auto ms-sm-3" data-bs-toggle="tooltip" title="{{ __('Switch To List View') }}"><i class="fa-regular fa-bars"></i></a>
                            <a href="{{ route('main.switch-view',['view'=>'grid','map'=>'true']) }}" class="tran3s layout-change rounded-circle ms-auto ms-sm-3" data-bs-toggle="tooltip" title="{{ __('Show Map') }}"><i class="fa-regular fa-location-dot"></i></a>
                            </div>
                        </div>

                        <div class="row">
                            @php $i = 1; @endphp
                            @foreach($properties as $property)
                            @php
                            $property->incrementImpression();

                            //  THE COVER FIX
                            $gallery = getMediaByType($property->id, 'image');
                            if (!empty($property->thumbnail)) {
                            $display_img = asset("uploads/media/$property->thumbnail");
                            } elseif (!empty($gallery) && isset($gallery[0])) {
                            $display_img = asset("uploads/media/$gallery[0]");
                            } else {
                            $display_img = asset('uploads/Type/default.png');
                            }

                            //  THE ADDRESS FIX
                            $province = \App\Models\Province::where('code', $property->province)->first();
                            $district = \App\Models\District::where('code', $property->district)->first();
                            $commune = \App\Models\Commune::where('code', $property->commune)->first();
                            $village = !empty($property->village) ? \App\Models\Village::where('code', $property->village)->first() : null;

                            $address = ($property->address ?? '');
                            if($village) $address .= " , " . ($village->{'name_'.app()->getLocale()} ?? '');

                            $address .= ", " . ($commune->{'name_'.app()->getLocale()} ?? '') . ", " .
                            ($district->{'name_'.app()->getLocale()} ?? '') . ", " .
                            ($province->{'name_'.app()->getLocale()} ?? '') . ", Cambodia";

                            $type = \App\Models\Property_Type::find($property->property_type);
                            $info = !empty($property->info) ? json_decode($property->info, true) : [];
                            @endphp

                            <div class="col-md-4 d-flex mb-40 wow fadeInUp">
                                <div class="listing-card-one style-three border-30 w-100 h-100">
                                    <div class="img-gallery p-15">
                                        <div class="position-relative border-20 overflow-hidden">
                                            <div class="tag bg-white text-dark fw-500 border-20">{{ $type->{'title_'.app()->getLocale()} ?? __('Property') }}</div>
                                            <img src='{{ $display_img }}' style="width: 100%; height: 260px; object-fit: cover;" class="w-100 border-20" alt="...">
                                            <a href="{{ route('main.view-property', $property->slug) }}" class="btn-four inverse rounded-circle position-absolute"><i class="bi bi-arrow-up-right"></i></a>

                                            <div class="img-slider-btn">
                                                {{ count($gallery) }} <i class="fa-regular fa-image"></i>
                                                @foreach($gallery as $m)
                                                <a href='{{ asset("uploads/media/$m") }}' class="d-block" data-fancybox="img-{{$property->id}}" data-caption="{{ $property->{'title_'.app()->getLocale()} }}"></a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="property-info pe-4 ps-4 pb-20">
                                        <a href="{{ route('main.view-property', $property->slug) }}" class="title tran3s mb-15">
                                            {{ mb_strimwidth($property->{'title_'.app()->getLocale()}, 0, 50, "...") }}
                                        </a>
                                        <div class="address">{{ $address }}</div>

                                        <div class="pl-footer m0 d-flex align-items-center justify-content-between">
                                            <strong class="price fw-500 color-dark">
                                                {{ $settings->currency_symbol }} {{ number_format($property->price, 2) }} {{ $settings->currency_code }}
                                            </strong>
                                            <ul class="style-none d-flex action-icons">
                                                <li>@include('shared.wishlist-button', ['listingId' => $property->id, 'listingType' => 'property', 'wishlistClass' => '', 'wishlistIcon' => 'fa-light fa-heart'])</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php $i++; @endphp
                            @endforeach
                        </div>
                        {!! $properties->links() !!}

                        @else
                        <div class="col-12 p-5 justify-content-center">
                            <h5><span>{{ __('Oops!') }} <img src='{{ asset("main/images/shape/title_shape_02.svg") }}' alt="" class="lazy-img"></span>{{ __('It looks like no relevant properties found.') }}</h5>
                        </div>
                        @endif
                    </div>

                    <div class="col-md-3 service-details">
                        <div class="service-sidebar mt-80 mb-80">
                            <div class="contact-banner text-center mt-45">
                                <h4 class="mb-35 text-white">{{ __('Any Questions?') }} <br>{{ __('Let’s talk') }}</h4>
                                <a href="{{ route('main.contact') }}" class="btn-two">{{ __('Let’s Talk') }}</a>
                            </div>
                        </div>
                        @if(!empty($settings->ad_image))
                        <div class="ad mt-80 mb-80"></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
    $('#sort-filter').change(function() {
        $('#sort').val($('#sort-filter').val());
        $('#search-form').submit();
    });

    $('.select2').select2({
        width: '100%',
        allowClear: true,
        placeholder: "{{ __('contents.select') }}"
    });

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.remove-filter').forEach(function(el) {
            el.addEventListener('click', function() {
                let type = this.dataset.type;
                let url = new URL(window.location.href);
                let params = url.searchParams;

                if (type === 'province') {
                    params.delete('province');
                } else if (type === 'amenity') {
                    let amenities = params.getAll('amenities[]');
                    let value = this.getAttribute('value') || this.dataset.value;
                    amenities = amenities.filter(id => id !== value);
                    params.delete('amenities[]');
                    amenities.forEach(id => params.append('amenities[]', id));
                }

                window.location.href = params.toString() ? url.pathname + '?' + params.toString() : url.pathname;
            });
        });
    });
</script>

@php $all_amenities = \App\Models\Aminity::where('status','active')->get(); @endphp
@if($all_amenities->count() > 0)
<div class="modal fade" id="advanceFilterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 m-auto">
                    <div class="modal-content">
                        <button type="button" class="btn-close ms-auto mt-20 me-4" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"><i class="fa-regular fa-xmark"></i></button>
                        <div class="advance-search-panel">
                            <div class="main-bg border-0">
                                <form id="filer-form" action="{{ route('main.search-query') }}">
                                    <div class="row gx-lg-5">
                                        <div class="col-12">
                                            <h6 class="block-title fw-bold mb-30">{{ __('Amenities') }}</h6>
                                            <ul class="style-none d-flex flex-wrap justify-content-between filter-input">
                                                @foreach($all_amenities as $a)
                                                <li>
                                                    <input type="checkbox" name="amenities[]" value="{{ $a->id }}" <?= (!empty($_GET['amenities']) && in_array($a->id, $_GET["amenities"])) ? 'checked' : ''; ?>>
                                                    <label>{{ $a->{'title_'.app()->getLocale()} }}</label>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="col-12">
                                            <button class="fw-500 text-uppercase tran3s apply-search w-100 mt-40 mb-25">
                                                <i class="fa-light fa-magnifying-glass"></i>
                                                <span>{{ __('Search') }}</span>
                                            </button>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex justify-content-between form-widget">
                                                <a href="{{ route('main.properties') }}" class="tran3s">
                                                    <i class="fa-regular fa-arrows-rotate"></i>
                                                    <span>{{ __('Reset Filter') }}</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection