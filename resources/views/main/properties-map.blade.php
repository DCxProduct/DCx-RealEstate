@extends('layouts.main')
@section('title') {{ __('Properties') }} @endsection
@section('style')
@section('style')
<style type="text/css">
    #keyword.form-control {
        height: 50px;
        border: none;
        background-color: #fff;
        font-size: 16px;
        color: #1e1e1e;
        padding-right: 20px;
        /* To make space for the icon */
        width: 100%;
        box-shadow: none;
    }

    .input-box-one i.fa-search {
        font-size: 16px;
        color: #999;
    }

    /* Make select2 look like a borderless input */
    .select2-container--default .select2-selection--single {
        height: 50px;
        line-height: 50px;
        background-color: #fff;
        border: none;
        border-radius: 0;
        font-size: 16px;
        color: #1e1e1e;
        padding-right: 40px;
        /* space for icon */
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
        /* Hide default arrow */
    }

    /* Custom location icon on the right */
    .location-icon-right {
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
        color: #999;
        pointer-events: none;
    }

    /* Ensure select2 fully fills the width */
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
@endsection
@section('content')
<!-- 
        =============================================
            Inner Banner
        ============================================== 
        -->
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
                                    <!-- /.input-box-one -->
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
                                    <!-- /.input-box-one -->
                                </div>
                                @php
                                if(app()->getLocale() == 'en'){
                                $location_names = DB::table('properties')
                                ->join('communes', 'communes.code', '=', 'properties.commune')
                                ->join('districts', 'districts.code', '=', 'properties.district')
                                ->join('provinces', 'provinces.code', '=', 'properties.province')
                                ->select(
                                DB::raw("CONCAT(communes.name_en, ', ', districts.name_en, ', ', provinces.name_en) AS location")
                                )
                                ->distinct()
                                ->pluck('location');
                                }else{
                                $location_names = DB::table('properties')
                                ->join('communes', 'communes.code', '=', 'properties.commune')
                                ->join('districts', 'districts.code', '=', 'properties.district')
                                ->join('provinces', 'provinces.code', '=', 'properties.province')
                                ->select(
                                DB::raw("CONCAT(communes.name_km, ', ', districts.name_km, ', ', provinces.name_km) AS location")
                                )
                                ->distinct()
                                ->pluck('location');
                                }
                                @endphp
                                <div class="col-lg-3">
                                    <div class="input-box-one border-left position-relative">
                                        <div class="label">{{ __('Location') }}</div>
                                        <select class="form-control location-select select2" name="location" id="location">
                                            <option value="">{{ __('Any Location') }}</option>
                                            @foreach($location_names as $name)
                                            <option @if(!empty($location))<?= ($location == $name) ? 'selected' : ''; ?> @endif>{{ $name }}</option>
                                            @endforeach
                                            <!-- Add more options -->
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
                                    <!-- /.input-box-one -->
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
                            @php
                            $p = \App\Models\Province::where('code', $pr)->first();
                            @endphp
                            @if($p)
                            <li>
                                <a href="javascript:void(0);"
                                    class="filter-chip active remove-filter"
                                    data-type="province"
                                    data-value="{{ $pr }}">
                                    {{ $p->{'name_'.app()->getLocale() } }} <span class="remove-symbol">×</span>
                                </a>
                            </li>
                            @endif
                            @endif

                            @if(!empty($amenities))
                            @foreach($amenities as $amenityId)
                            @php
                            $a = \App\Models\Aminity::find($amenityId);
                            @endphp
                            @if($a)
                            <li>
                                <a href="javascript:void(0);"
                                    class="filter-chip active remove-filter"
                                    data-type="amenity"
                                    value="{{ $amenityId }}">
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
<!-- /.inner-banner-two -->
<!--
		=====================================================
			Property Listing Eight
		=====================================================
		-->
<div class="property-listing-eight ">
    <div class="row">
        <div id="google-map-area" class="h-100">
            <div class="google-map-home" style="min-height: 500px" id="contact-google-map" data-map-lat="40.925372" data-map-lng="-74.276544" data-icon-path="{{ asset('main/images/home2/map-icon.png') }}" data-map-title="{{ __('Awesome Place') }}" data-map-zoom="18"></div>
        </div>
    </div>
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
                            <div class="d-flex align-items-center xs-mt-20">
                                <div class="short-filter d-flex align-items-center">
                                    <div class="fs-16 me-2">{{ __('Sort by:') }}</div>
                                    <select id="sort-filter" class="nice-select">
                                        <option <?= (!empty($sort) && $sort == 'new') ? 'selected' : ''; ?> value="new">Newest</option>
                                        <option <?= (!empty($sort) && $sort == 'lth') ? 'selected' : ''; ?> value="lth">Price Low</option>
                                        <option <?= (!empty($sort) && $sort == 'htl') ? 'selected' : ''; ?> value="htl">Price High</option>
                                    </select>
                                </div>
                                @php
                                $q = request()->query();
                                $view = $q['view'] ?? session('view','grid');
                                $map = $q['map'] ?? session('map','true');

                                $keep = collect($q)->except(['view','map','page'])->toArray();
                                $nextMap = ($map === 'true') ? 'false' : 'true';
                                @endphp

                                {{-- Grid --}}
                                <a href="{{ route('main.switch-view', ['view'=>'grid','map'=>$map]) . (count($keep)?'?'.http_build_query($keep):'') }}"
                                    class="tran3s layout-change rounded-circle ms-auto ms-sm-3 {{ $view==='grid' ? 'is-active' : '' }}"
                                    data-bs-toggle="tooltip" title="{{ __('Switch To Grid View') }}">
                                    <i class="fa-regular fa-grid-2"></i>
                                </a>

                                {{-- Map toggle --}}
                                <a href="{{ route('main.switch-view', ['view'=>$view,'map'=>$nextMap]) . (count($keep)?'?'.http_build_query($keep):'') }}"
                                    class="tran3s layout-change rounded-circle ms-auto ms-sm-3 {{ $map==='true' ? 'is-active' : '' }}"
                                    data-bs-toggle="tooltip" title="{{ $map==='true' ? 'OFF Map' : __('Show Map') }}">
                                    <i class="{{ $map==='true' ? 'fa-solid fa-location-pin-lock' : 'fa-regular fa-location-dot' }}"></i>
                                </a>
                            </div>
                        </div>
                        <!-- /.listing-header-filter -->
                        @foreach($properties as $property)
                        @php
                        $property->incrementImpression();
                        $gallery = getMediaByType($property->id,'image');

                        $province = \App\Models\Province::where('code',$property->province)->first();

                        $district = \App\Models\District::where('code',$property->district)->first();

                        $commune = \App\Models\Commune::where('code',$property->commune)->first();


                        $village = !empty(\App\Models\Commune::where('code',$property->commune)->first()) ? \App\Models\Commune::where('code',$property->commune)->first() : null;

                        $address = $property->address;
                        if(!empty($village)){
                        $address = $address." ,".$village->{'name_'.app()->getLocale() };
                        }
                        $address = $address.", ".$commune->{'name_'.app()->getLocale() }.", ".$district->{'name_'.app()->getLocale() }.", ".$province->{'name_'.app()->getLocale() }.", Cambodia";
                        $type = \App\Models\Property_Type::findorfail($property->property_type);
                        $info = [];
                        $info = !empty($property->info) ? json_decode($property->info,true):[];

                        @endphp
                        <div class="listing-card-seven border-20 p-20 mb-35 wow fadeInUp">
                            <div class="d-flex flex-wrap layout-one">
                                <div class="img-gallery position-relative  border-20 overflow-hidden" style="background-image: url('{{ asset("uploads/media/$gallery[0]")  }}');">
                                    @include('shared.wishlist-button', ['listingId' => $property->id, 'listingType' => 'property', 'wishlistClass' => 'fav-btn tran3s', 'wishlistIcon' => 'fa-light fa-heart'])
                                    <div class="img-slider-btn">
                                        {{ count($gallery) }} <i class="fa-regular fa-image"></i>
                                        @foreach($gallery as $m)
                                        <a href='{{ asset("uploads/media/$m") }}' class="d-block" data-fancybox="img1" data-caption="{{ $property->{'title_'.app()->getLocale()} }}"></a>
                                        @endforeach
                                    </div>
                                </div>
                                <!-- /.img-gallery -->
                                <div class="property-info">
                                    <div class="tag border-20 fw-500 sale">{{ $type->{'title_'.app()->getLocale()} }}</div>
                                    <div class="address fs-16 mt-20"><i class="bi bi-geo-alt"></i> {{ $address }}</div>
                                    <br>
                                    <a href="{{ route('main.view-property',$property->slug) }}" class="title tran3s mb-15">{{ (mb_strlen($property->{'title_'.app()->getLocale()}, 'UTF-8') > 50) 
                                                ? mb_substr($property->{'title_'.app()->getLocale()}, 0, 50, 'UTF-8') . "..." 
                                                : $property->{'title_'.app()->getLocale()} 
                                            }}</a>
                                    <div class="feature2 fs-16 color-dark mt-20 mb-30 pb-5">
                                        @if(!empty($info['bedrooms']) || !empty($info["bathrooms"]) || !empty($info["car_parking"]) || !empty($info["motor_parking"]) )
                                        <ul class="style-none d-flex flex-wrap align-items-center justify-content-between">
                                            @if(!empty($info['bedrooms']))
                                            <li class="d-flex align-items-center mt-15">
                                                <img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_05.svg') }}" alt="" class="lazy-img icon me-2">
                                                <span class="fs-16">{{ $info['bedrooms'] }} {{ __('bed') }}</span>
                                            </li>
                                            @endif
                                            @if(!empty($info['bathrooms']))
                                            <li class="d-flex align-items-center mt-15">
                                                <img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_06.svg') }}" alt="" class="lazy-img icon me-2">
                                                <span class="fs-16">{{ $info['bathrooms'] }} {{ __('bath') }}</span>
                                            </li>
                                            @endif
                                            @if(!empty($info['car_parking']))
                                            <li class="d-flex align-items-center mt-15">
                                                <i class="fa-regular fa-car icon me-2"></i>
                                                <span class="fs-16">{{ $info['car_parking'] }} {{ __('Car Parking') }}</span>
                                            </li>
                                            @endif
                                            {{-- @if(!empty($info['motor_parking']))
                                                    <li class="d-flex align-items-center mt-15">
                                                        <i  class="fa-regular fa-motorcycle icon me-2"></i>
                                                        <span class="fs-16">{{ $info['motor_parking'] }} Motor Parking</span>
                                            </li>
                                            @endif --}}
                                        </ul>
                                        @else
                                        <ul class="style-none d-flex flex-wrap align-items-center justify-content-between">
                                            <li class="d-flex align-items-center mt-15">&nbsp;</li>
                                        </ul>
                                        @endif
                                    </div>
                                    <div class="pl-footer d-flex align-items-center justify-content-between">
                                        <strong class="price fw-500 color-dark sm w-auto m0">{{ $settings->currency_symbol." ".$property->price." ".$settings->currency_code }}</strong>
                                        <a href="{{ route('main.view-property',$property->slug) }}" class="btn-four rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
                                    </div>
                                </div>
                                <!-- /.property-info -->
                            </div>
                        </div>
                        @endforeach
                        {!! $properties->links() !!}
                        @else
                        <div class="col-12 p-5 justify-content-center">
                            <h5><span>{{ __('Oops!') }} <img src='{{ asset("main/images/shape/title_shape_02.svg") }}' alt="" class="lazy-img" style=""></span>{{ __('It looks like no relevant properties found.') }}</h5>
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
                        <div class="ad mt-80 mb-80">
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- /.property-listing-eight -->

@endsection
@section('script')
<script>
    (function() {
        const KEY = "props_scrollY";

        // restore
        function restore() {
            const saved = sessionStorage.getItem(KEY);
            if (saved === null) return;
            const y = parseInt(saved, 10) || 0;

            const doScroll = () => window.scrollTo({
                top: y,
                left: 0,
                behavior: "auto"
            });

            // restore multiple times (map/images cause layout shift)
            doScroll();
            requestAnimationFrame(doScroll);
            window.addEventListener("load", function() {
                doScroll();
                setTimeout(doScroll, 150);
                setTimeout(doScroll, 350);
                sessionStorage.removeItem(KEY);
            }, {
                once: true
            });
        }

        document.addEventListener("DOMContentLoaded", restore);

        // save when clicking layout-change buttons only
        document.addEventListener("click", function(e) {
            const a = e.target.closest("a.layout-change");
            if (!a) return;
            sessionStorage.setItem(KEY, String(window.scrollY));
        });
    })();
</script>
<script type="text/javascript">
    $('#sort-filter').change(function() {
        $('#sort').val($('#sort-filter').val());
        $('#search-form').submit();
    });
</script>
<script type="text/javascript">
    $('.select2').select2({
        width: '100%',
        allowClear: true,
        placeholder: "{{ __('contents.select') }}"
    });
</script>
<script>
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

                    // Filter out the clicked one
                    amenities = amenities.filter(id => id !== value);

                    // Remove all amenities from URL first
                    params.delete('amenities[]');

                    if (amenities.length > 0) {
                        // Re-add remaining ones
                        amenities.forEach(id => params.append('amenities[]', id));
                    } else {
                        // If no amenities left → remove all other params too (optional)
                        // params = new URLSearchParams(); // Uncomment if you want a clean URL
                    }
                }

                let newUrl = params.toString() ?
                    url.pathname + '?' + params.toString() :
                    url.pathname;

                window.location.href = newUrl;
            });
        });
    });
</script>
<script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>
<script type="text/javascript">
    "use strict";

    function gMapHome() {
        if ($('.google-map-home').length) {
            $('.google-map-home').each(function() {
                var Self = $(this);
                var mapName = Self.attr('id');
                var mapLat = parseFloat(Self.data('map-lat'));
                var mapLng = parseFloat(Self.data('map-lng'));
                var mapZoom = parseInt(Self.data('map-zoom')) || 12;

                var mapStyles = [{
                        featureType: "administrative",
                        elementType: "labels.text.fill",
                        stylers: [{
                            color: "#444444"
                        }]
                    },
                    {
                        featureType: "landscape",
                        elementType: "all",
                        stylers: [{
                            color: "#f2f2f2"
                        }]
                    },
                    {
                        featureType: "poi",
                        elementType: "all",
                        stylers: [{
                            visibility: "off"
                        }]
                    },
                    {
                        featureType: "road",
                        elementType: "all",
                        stylers: [{
                                saturation: -100
                            },
                            {
                                lightness: 45
                            }
                        ]
                    },
                    {
                        featureType: "water",
                        elementType: "all",
                        stylers: [{
                                color: "#cbf0ff"
                            },
                            {
                                visibility: "on"
                            }
                        ]
                    }
                ];

                // Initialize the map
                var map = new google.maps.Map(document.getElementById(mapName), {
                    center: {
                        lat: mapLat,
                        lng: mapLng
                    },
                    zoom: mapZoom,
                    styles: mapStyles,
                    scrollwheel: false,
                });

                var markers = []; // Array to store markers
                var infoWindows = []; // Array to manage info windows
                var bounds = new google.maps.LatLngBounds(); // To auto-center and fit markers

                // Add properties dynamically from PHP
                <?php foreach ($properties as $prop) {

                    $province = \App\Models\Province::where('code', $prop->province)->first();

                    $district = \App\Models\District::where('code', $prop->district)->first();

                    $commune = \App\Models\Commune::where('code', $prop->commune)->first();

                    $village = !empty(\App\Models\Commune::where('code', $prop->commune)->first()) ? \App\Models\Commune::where('code', $prop->commune)->first() : null;

                    $address = $prop->address;
                    if (!empty($village)) {
                        $address = $address . " ," . $village->{'name_' . app()->getLocale()};
                    }
                    $address = $address . ", " . $commune->{'name_' . app()->getLocale()} . ", " . $district->{'name_' . app()->getLocale()} . ", " . $province->{'name_' . app()->getLocale()} . ", Cambodia";
                    $type = \App\Models\Property_Type::findorfail($prop->property_type);
                    $image = getMediaByType($prop->id, 'image')[0];
                ?>
                        (function() {
                            var marker = new google.maps.Marker({
                                position: {
                                    lat: <?= $prop->latitude; ?>,
                                    lng: <?= $prop->longitude; ?>
                                },
                                title: '<?= addslashes($prop->{'title_' . app()->getLocale()}); ?>',
                                icon: '<?= asset('main/images/map/map.svg'); ?>',
                                map: map,
                            });

                            var infoWindowContent = `
                        <div style="max-width: 300px;">
                            <a href="<?= route('main.view-property', $prop->slug); ?>">
                                <img src="<?= asset('uploads/media/' . $image); ?>" alt="<?= addslashes($prop->{'title_' . app()->getLocale()}); ?>" style="width:100%; border-radius: 10px;">
                                <h5><?= addslashes($prop->{'title_' . app()->getLocale()}); ?></h5>
                                <p><?= $address; ?></p>
                            </a>
                        </div>
                    `;

                            var infoWindow = new google.maps.InfoWindow({
                                content: infoWindowContent,
                            });

                            // Add click event to the marker
                            marker.addListener('click', function() {
                                // Close all other info windows
                                infoWindows.forEach(function(iw) {
                                    iw.close();
                                });

                                // Open the current marker's info window
                                infoWindow.open(map, marker);
                            });

                            markers.push(marker);
                            infoWindows.push(infoWindow);

                            // Extend map bounds for the current marker
                            bounds.extend(marker.getPosition());
                        })(); // Immediately-invoked function expression (IIFE)
                <?php } ?>

                // Auto-adjust the map to fit all markers
                map.fitBounds(bounds);

                // Initialize MarkerClusterer
                const markerCluster = new markerClusterer.MarkerClusterer({
                    map: map,
                    markers: markers,
                    algorithm: new markerClusterer.SuperClusterAlgorithm({
                        radius: 80
                    }), // Customize clustering radius
                });
            });
        }
    }

    // Run the function when DOM is ready
    $(document).ready(function() {
        gMapHome();
    });
</script>
<!-- Modal -->
@php $amenities = \App\Models\Aminity::where('status','active')->get(); @endphp
@if(!empty($amenities))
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
                                                @foreach($amenities as $a)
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
                            <!-- /.main-bg -->
                        </div>
                        <!-- /.advance-search-panel -->
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection