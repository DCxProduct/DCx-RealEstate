@extends('layouts.main')
@section('title') {{ __('contents.newOtherRental') }} @endsection
@section('style')
<style type="text/css">
    #keyword.form-control {
        height: 50px;
        border: none;
        background-color: #fff;
        font-size: 16px;
        color: #1e1e1e;
        padding-right: 20px; /* To make space for the icon */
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
        padding-right: 40px; /* space for icon */
        box-shadow: none;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 50px;
        padding-left: 15px;
        color: #1e1e1e;
        border: none !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        display: none; /* Hide default arrow */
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
    .ad{
        width: 100%;
        min-height: 500px;
        background-image: url('<?= asset("uploads/media/$settings->ad_image"); ?>');
        padding: 45px 15px;
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
    }
    .search-wrapper-one .bg-wrapper .search-btn {
        min-width: 100% !important;

    }
</style>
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
                            <h3>{{ __('contents.rentalsH1') }} <span> {{ __('contents.rentalsH2') }} <img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/title_shape_02.svg') }}" alt="" class="lazy-img"></span></h3>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <p class="sub-heading">{{ __('contents.rentalsT') }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xxl-10 m-auto">
                        <div class="search-wrapper-one layout-one bg position-relative">
                            <div class="bg-wrapper border-0">
                                <form id="search-form" method="post" action="{{ route('main.search-rentals') }}">
                                    @csrf
                                    <input type="hidden" name="sort" id="sort" value="<?= (!empty($sort))?$sort:'new';?>">
                                    <div class="row gx-0 align-items-center">
                                        <div class="col-lg-3">
                                            <div class="input-box-one border-left">
                                                <div class="label" style="transform: translateY(10px);">Keyword</div>
                                                <input placeholder="Enter a Keyword ...." type="text" name="keyword" id="keyword"  value="<?= (!empty($keyword))?$keyword:'';?>" class="form-control">
                                                <i class="fa fa-search position-absolute text-muted"  style="right: 15px; top: 50%; transform: translateY(35%); pointer-events: none;color: black;"></i>
                                            </div>
                                            <!-- /.input-box-one -->
                                        </div>
                                        @php
                                        $types = \App\Models\Rental_Type::where('status','active')->get();
                                        @endphp
                                        <div class="col-lg-3">
                                            <div class="input-box-one border-left">
                                                <div class="label">I’m looking for...</div>
                                                <select name="type" class="nice-select">
                                                    <option value="">Any Rental Type</option>
                                                    @foreach($types as $t)
                                                    <option value="{{ $t->id }}" @if(!empty($type))<?= ( $type == $t->id)?'selected':'';?> @endif>{{ $t->{'title_'.app()->getLocale()} }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- /.input-box-one -->
                                        </div>
                                        @php
                                        if(app()->getLocale() == 'en'){
                                            $location_names =  DB::table('other_rentals')
                                            ->join('communes', 'communes.code', '=', 'other_rentals.commune')
                                            ->join('districts', 'districts.code', '=', 'other_rentals.district')
                                            ->join('provinces', 'provinces.code', '=', 'other_rentals.province')
                                            ->select(
                                                DB::raw("CONCAT(communes.name_en, ', ', districts.name_en, ', ', provinces.name_en) AS location")
                                            )
                                            ->distinct()
                                            ->pluck('location');
                                        }else{
                                            $location_names =  DB::table('other_rentals')
                                            ->join('communes', 'communes.code', '=', 'other_rentals.commune')
                                            ->join('districts', 'districts.code', '=', 'other_rentals.district')
                                            ->join('provinces', 'provinces.code', '=', 'other_rentals.province')
                                            ->select(
                                                DB::raw("CONCAT(communes.name_km, ', ', districts.name_km, ', ', provinces.name_km) AS location")
                                            )
                                            ->distinct()
                                            ->pluck('location');
                                        }
                                        @endphp
                                        <div class="col-lg-3">
                                            <div class="input-box-one border-left position-relative">
                                                <div class="label">Location</div>
                                                <select class="form-control location-select select2" name="location" id="location">
                                                    <option value="">Any Location</option>
                                                    @foreach($location_names as $name)
                                                    <option @if(!empty($location))<?= ( $location == $name)?'selected':'';?> @endif >{{ $name }}</option>
                                                    @endforeach
                                                    <!-- Add more options -->
                                                </select>
                                                <i class="fa-regular fa-location-dot position-absolute location-icon" style="right: 15px; top: 50%; transform: translateY(35%); pointer-events: none;color: black;"></i>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="input-box-one md-mt-10">
                                                <div class="d-flex align-items-center justify-content-center justify-content-lg-end">
                                                    
                                                    <button class="fw-500 text-uppercase tran3s search-btn w-auto m0">Search</button>
                                                </div>
                                            </div>
                                            <!-- /.input-box-one -->
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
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
                    <div class="google-map-home" style="min-height: 500px" id="contact-google-map" data-map-lat="40.925372" data-map-lng="-74.276544" data-icon-path="{{ asset('main/images/home2/map-icon.png') }}" data-map-title="Awesome Place" data-map-zoom="18"></div>
                </div>
            </div>
            <div class="row gx-0">
				<div class="col-md-12">
					<div class="bg-light pl-40 pr-40 pt-35 pb-60">
                        <div class="row">
                            <div class="col-md-9">
                                @if($rentals->count() > 0)
                                @php
                                    $start = $rentals->firstItem();
                                    $end = $rentals->lastItem();
                                    $total = $rentals->total();
                                @endphp
                                <div class="listing-header-filter d-sm-flex justify-content-between align-items-center mb-40 lg-mb-30">
                                    <div>Showing <span class="color-dark fw-500">{{ $start }}–{{ $end }}</span> of <span class="color-dark fw-500">{{ $total }}</span> results</div>
                                    <div class="d-flex align-items-center xs-mt-20">
                                        <div class="short-filter d-flex align-items-center">
                                            <div class="fs-16 me-2">Sort by:</div>
                                            <select  id="sort-filter" class="nice-select">
                                                <option <?= (!empty($sort) && $sort == 'new')?'selected':'';?> value="new">Newest</option>
                                                <option <?= (!empty($sort) && $sort == 'lth')?'selected':'';?> value="lth">Price Low</option>
                                                <option <?= (!empty($sort) && $sort == 'htl')?'selected':'';?> value="htl">Price High</option>
                                            </select>
                                        </div>
                                        <a href="{{ route('main.switch-view',['view'=>'list']) }}" class="tran3s layout-change rounded-circle ms-auto ms-sm-3" data-bs-toggle="tooltip" title="Switch To List View"><i class="fa-regular fa-bars"></i></a>
                                        <a href="{{ route('main.switch-view',['view'=>'grid','map'=>'false']) }}" class="tran3s layout-change rounded-circle ms-auto ms-sm-3" data-bs-toggle="tooltip" title="OFF Map"><i class="fa-solid fa-location-pin-lock"></i></a>
                                    </div>
                                </div>
                                <!-- /.listing-header-filter -->
                                <div class="row">
                                    @php $i = 1; @endphp
                                    @foreach($rentals as $rental)
                                    @php
                                        $rental->incrementImpression();
                                        
                                        // 1. Fetch the full gallery as a fallback
                                        $gallery = getMediaByType($rental->id, 'image', 'rental');

                                        // 🟢 2. THE FIX: Prioritize the "Caught" Cover Image
                                        $cover = $rental->thumbnail;
                                        if (!empty($cover) && in_array($cover, $gallery)) {
                                            // Remove cover from current spot and push to index 0
                                            $gallery = array_diff($gallery, [$cover]);
                                            array_unshift($gallery, $cover);
                                            $gallery = array_values($gallery); // Re-index for loops
                                        }

                                        // Determine primary display image
                                        $display_img = (!empty($gallery[0])) 
                                            ? asset("uploads/media/$gallery[0]") 
                                            : asset('uploads/Type/default.png');

                                        $province = \App\Models\Province::where('code',$rental->province)->first();
                                        $district = \App\Models\District::where('code',$rental->district)->first();
                                        $commune = \App\Models\Commune::where('code',$rental->commune)->first();
                                        $village = !empty($rental->village) ? \App\Models\Village::where('code',$rental->village)->first() : null;

                                        // 🟢 3. THE ADDRESS FIX: Build safely to prevent fatal errors
                                        $address = $rental->address;
                                        if($village){
                                            $address .= " , " . ($village->{'name_'.app()->getLocale()} ?? '');
                                        }
                                        $address .= ", " . ($commune->{'name_'.app()->getLocale()} ?? '') . 
                                                    ", " . ($district->{'name_'.app()->getLocale()} ?? '') . 
                                                    ", " . ($province->{'name_'.app()->getLocale()} ?? '') . ", Cambodia";

                                        $type = \App\Models\Rental_Type::findorfail($rental->type);
                                    @endphp

                                    <div class="col-md-6 d-flex mb-40 wow fadeInUp" data-wow-delay="{{ ($i % 2 == 0) ? '0.1s' : '0s' }}">
                                        <div class="listing-card-one style-three border-30 w-100 h-100">
                                            <div class="img-gallery p-15">
                                                <div class="position-relative border-20 overflow-hidden">
                                                    <div class="tag bg-white text-dark fw-500 border-20">{{ $type->{'title_'.app()->getLocale()} }}</div>
                                                    
                                                    {{-- 🟢 Correct Cover Image Display --}}
                                                    <img src='{{ $display_img }}' style="width: 100%; height: 260px; object-fit: cover;" class="w-100 border-20" alt="...">
                                                    
                                                    <a href="{{ route('main.view-rental',$rental->slug) }}" class="btn-four inverse rounded-circle position-absolute"><i class="bi bi-arrow-up-right"></i></a>
                                                    
                                                    <div class="img-slider-btn">
                                                        {{ count($gallery) }} <i class="fa-regular fa-image"></i>
                                                        @foreach($gallery as $m)
                                                            {{-- 🟢 Sync Fancybox sequence with cover selection --}}
                                                            <a href='{{ asset("uploads/media/$m") }}' class="d-block" data-fancybox="img-search-{{ $rental->id }}" data-caption="{{ $rental->title }}"></a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="property-info pe-4 ps-4">
                                                <a href="{{ route('main.view-rental',$rental->slug) }}" class="title tran3s">
                                                    {{ (mb_strlen($rental->{'title_'.app()->getLocale()}, 'UTF-8') > 50) 
                                                        ? mb_substr($rental->{'title_'.app()->getLocale()}, 0, 50, 'UTF-8') . "..." 
                                                        : $rental->{'title_'.app()->getLocale()} 
                                                    }}
                                                </a>
                                                <div class="address">{{ $address }}</div>
                                                <div class="pl-footer m0 d-flex align-items-center justify-content-between">
                                                    <strong class="price fw-500 color-dark">
                                                        {{ $settings->currency_symbol." ".number_format($rental->price)." ".$settings->currency_code }}
                                                    </strong>
                                                    <ul class="style-none d-flex action-icons">
                                                        <li><a href="{{ route('main.add-wishlist',[$rental->id,'rental']) }}"><i class="fa-light fa-heart"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @php $i++; @endphp
                                    @endforeach
                                </div>
                                {!! $rentals->links() !!}
                                @else
                                <h5><span>Oops! <img src='{{ asset("main/images/shape/title_shape_02.svg") }}' alt="" class="lazy-img" style=""></span>It looks like no relevant rentals found.</h5>
                                @endif
                            </div>
                            <div class="col-md-3 service-details">
                                <div class="service-sidebar mt-80 mb-80">
                                    <div class="contact-banner text-center mt-45">
                                        <h4 class="mb-35 text-white">Any Questions? <br>Let’s talk</h4>
                                        <a href="{{ route('main.contact') }}" class="btn-two">Let’s Talk</a>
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
<script type="text/javascript">
    $('#sort-filter').change(function(){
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
<script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>
<script type="text/javascript">
    "use strict";

    function gMapHome() {
        if ($('.google-map-home').length) {
            $('.google-map-home').each(function () {
                var Self = $(this);
                var mapName = Self.attr('id');
                var mapLat = parseFloat(Self.data('map-lat'));
                var mapLng = parseFloat(Self.data('map-lng'));
                var mapZoom = parseInt(Self.data('map-zoom')) || 12;

                var mapStyles = [
                    {
                        featureType: "administrative",
                        elementType: "labels.text.fill",
                        stylers: [{ color: "#444444" }]
                    },
                    {
                        featureType: "landscape",
                        elementType: "all",
                        stylers: [{ color: "#f2f2f2" }]
                    },
                    {
                        featureType: "poi",
                        elementType: "all",
                        stylers: [{ visibility: "off" }]
                    },
                    {
                        featureType: "road",
                        elementType: "all",
                        stylers: [
                            { saturation: -100 },
                            { lightness: 45 }
                        ]
                    },
                    {
                        featureType: "water",
                        elementType: "all",
                        stylers: [
                            { color: "#cbf0ff" },
                            { visibility: "on" }
                        ]
                    }
                ];

                // Initialize the map
                var map = new google.maps.Map(document.getElementById(mapName), {
                    center: { lat: mapLat, lng: mapLng },
                    zoom: mapZoom,
                    styles: mapStyles,
                    scrollwheel: false,
                });

                var markers = []; // Array to store markers
                var infoWindows = []; // Array to manage info windows
                var bounds = new google.maps.LatLngBounds(); // To auto-center and fit markers

                // Add properties dynamically from PHP
                <?php foreach ($rentals as $prop) {

                    $province = \App\Models\Province::where('code',$prop->province)->first();

                    $district = \App\Models\District::where('code',$prop->district)->first();

                    $commune = \App\Models\Commune::where('code',$prop->commune)->first();


                    $village = !empty(\App\Models\Commune::where('code',$prop->commune)->first()) ? \App\Models\Commune::where('code',$prop->commune)->first() : null;

                    $address = $prop->address;
                    if(!empty($village)){
                        $address = $address." ,".$village->{'name_'.app()->getLocale() };
                    }
                    $address = $address.", ".$commune->{'name_'.app()->getLocale() }.", ".$district->{'name_'.app()->getLocale() }.", ".$province->{'name_'.app()->getLocale() }.", Cambodia";
                    $type = \App\Models\Rental_Type::findorfail($prop->type);
                    $image = getMediaByType($prop->id, 'image','rental')[0];
                ?>
                (function () {
                    var marker = new google.maps.Marker({
                        position: { lat: <?= $prop->latitude; ?>, lng: <?= $prop->longitude; ?> },
                        title: '<?= addslashes($prop->{'title_'.app()->getLocale()}); ?>',
                        icon: '<?= asset('main/images/map/map.svg'); ?>',
                        map: map,
                    });

                    var infoWindowContent = `
                        <div style="max-width: 300px;">
                            <a href="<?= route('main.view-rental', $prop->slug); ?>">
                                <img src="<?= asset('uploads/media/' . $image); ?>" alt="<?= addslashes($prop->{'title_'.app()->getLocale()}); ?>" style="width:100%; border-radius: 10px;">
                                <h5><?= addslashes($prop->{'title_'.app()->getLocale()}); ?></h5>
                                <p><?= $address; ?></p>
                            </a>
                        </div>
                    `;

                    var infoWindow = new google.maps.InfoWindow({
                        content: infoWindowContent,
                    });

                    // Add click event to the marker
                    marker.addListener('click', function () {
                        // Close all other info windows
                        infoWindows.forEach(function (iw) {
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
                    algorithm: new markerClusterer.SuperClusterAlgorithm({ radius: 80 }), // Customize clustering radius
                });
            });
        }
    }

    // Run the function when DOM is ready
    $(document).ready(function () {
        gMapHome();
    });
</script>
@endsection