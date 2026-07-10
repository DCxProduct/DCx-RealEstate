@extends('layouts.main')
@section('title') {{ $rental->{'title_'.app()->getLocale()} }} @endsection

@section('style')
<link href="https://vjs.zencdn.net/8.10.0/video-js.css" rel="stylesheet" />
<style type="text/css">
    .my-gallery {
        width: 100% !important;
        height: 700px !important;
    }

    .my-btns {
        width: 100%;
        height: 120px;
    }

    @media (max-width: 768px) {
        .my-gallery {
            height: 300px !important;
        }

        .my-btns {
            height: 65px;
        }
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
@php
// 1. Get all images
$gallery = getMediaByType($rental->id, 'image', 'rental');

// 2. Priority Reordering for the Cover Image
if (!empty($rental->thumbnail)) {
$key = array_search($rental->thumbnail, $gallery);
if ($key !== false) { unset($gallery[$key]); }
array_unshift($gallery, $rental->thumbnail);
}
$gallery = array_values($gallery);

// 3. Display Image for Map/Meta
$first_image = (isset($gallery[0])) ? $gallery[0] : 'default.png';

// 4. Safe Address Logic
$province = \App\Models\Province::where('code',$rental->province)->first();
$district = \App\Models\District::where('code',$rental->district)->first();
$commune = \App\Models\Commune::where('code',$rental->commune)->first();
$village = !empty($rental->village) ? \App\Models\Village::where('code',$rental->village)->first() : null;

$full_address = ($rental->address ?? '');
if($village) $full_address .= ", " . ($village->{'name_'.app()->getLocale()} ?? '');
$full_address .= ", " . ($commune->{'name_'.app()->getLocale()} ?? '') .
", " . ($district->{'name_'.app()->getLocale()} ?? '') .
", " . ($province->{'name_'.app()->getLocale()} ?? '') . ", Cambodia";

$prop_info = json_decode($rental->Info);
$prop_others = json_decode($rental->others);

$user = ($rental->user_type == 'admin')
? \App\Models\Admin::find($rental->user_id)
: \App\Models\User::find($rental->user_id);
@endphp

<div class="listing-details-one theme-details-one bg-blue pt-180 lg-pt-150 pb-150 xl-pb-120">
    <div class="container">

        <div class="row">
            <div class="col-lg-6">
                <h3 class="property-titlee">{{ $rental->{'title_'.app()->getLocale() } }}</h3>
                <div class="d-flex flex-wrap mt-10">
                    <div class="list-type text-uppercase border-20 mt-15 me-3">FOR RENT</div>
                    <div class="address mt-15"><i class="bi bi-geo-alt"></i> {{ $full_address }}</div>
                </div>
            </div>
            <div class="col-lg-6 text-lg-end">
                <div class="d-inline-block md-mt-40">
                    <div class="price color-dark fw-500">
                        Price: {{$settings->currency_symbol." ".number_format($rental->price)." ".$settings->currency_code }}
                    </div>
                    <ul class="style-none d-flex align-items-center action-btns">
                        <li id="shareButton" style="cursor:pointer;" class="me-auto fw-500 color-dark">
                            <i class="fa-sharp fa-regular fa-share-nodes me-2"></i> Share
                        </li>
                        <li>
                            <a href="{{ route('main.add-wishlist',[$rental->id,'rental']) }}"
                                class="d-flex align-items-center justify-content-center rounded-circle tran3s">
                                <i class="fa-light fa-heart"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Media Gallery --}}
        <div class="media-gallery mt-100 xl-mt-80 lg-mt-60">
            <div id="media_slider" class="carousel slide row">
                <div class="col-lg-10" style="max-height:750px; overflow:hidden;">
                    <div class="bg-white shadow4 border-20 p-30 md-mb-20">
                        <div class="position-relative z-1 overflow-hidden border-20">

                            <div class="img-fancy-btn border-10 fw-500 fs-16 color-dark">
                                See all {{ count($gallery) }} Photos
                                @foreach($gallery as $img)
                                <a href='{{ asset("uploads/media/$img") }}'
                                    class="d-block"
                                    data-fancybox="mainImg"
                                    data-caption="{{ $rental->{'title_'.app()->getLocale()} }}"></a>
                                @endforeach
                            </div>

                            <div class="carousel-inner">
                                @forelse($gallery as $index => $img)
                                <div class="carousel-item {{ ($index == 0) ? 'active' : '' }}">
                                    <img class="my-gallery border-20 w-100"
                                        src='{{ asset("uploads/media/$img") }}'
                                        style="object-fit: cover;" alt="">
                                </div>
                                @empty
                                <div class="carousel-item active">
                                    <img class="my-gallery border-20 w-100"
                                        src='{{ asset("uploads/media/default.png") }}'
                                        style="object-fit: cover;" alt="">
                                </div>
                                @endforelse
                            </div>

                            <button class="carousel-control-prev" type="button" data-bs-target="#media_slider" data-bs-slide="prev">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#media_slider" data-bs-slide="next">
                                <i class="bi bi-chevron-right"></i>
                            </button>

                        </div>
                    </div>
                </div>

                <div class="col-lg-2">
                    <div style="max-height: 750px; overflow:auto;"
                        class="carousel-indicators position-relative border-15 bg-white shadow4 p-15 w-100 h-100">
                        @foreach($gallery as $index => $img)
                        <button type="button" data-bs-target="#media_slider" data-bs-slide-to="{{ $index }}"
                            class="{{ ($index == 0) ? 'active' : '' }}">
                            <img src='{{ asset("uploads/media/$img") }}'
                                alt=""
                                class="border-10 my-btns w-100"
                                style="object-fit: cover;">
                        </button>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
        <!-- =========fix========= -->


        <!-- ======end fix========= -->

        {{-- Rental Info --}}
        <div class="property-feature-list bg-white shadow4 border-20 p-40 mt-50 mb-60">
            <h4 class="sub-title-one mb-40 lg-mb-20">{{ __('contents.Rinfo') }}</h4>
            <ul class="list-unstyled d-flex flex-wrap justify-content-start gap-4">
                @if(!empty($prop_info->body_type))
                <li class="text-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-2" style="width:60px; height:60px;">
                        <i class="fa-solid fa-car fa-2x text-primary"></i>
                    </div>
                    <div class="text-muted fw-bold small">{{ __('contents.bodyType') }}</div>
                    <div class="fw-semibold">{{ $prop_info->body_type }}</div>
                </li>
                @endif

                @if(!empty($prop_info->brand))
                <li class="text-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-2" style="width:60px; height:60px;">
                        <i class="fa-solid fa-certificate fa-2x text-success"></i>
                    </div>
                    <div class="text-muted fw-bold small">{{ __('contents.brand') }}</div>
                    <div class="fw-semibold">{{ $prop_info->brand }}</div>
                </li>
                @endif

                @if(!empty($prop_info->year))
                <li class="text-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-2" style="width:60px; height:60px;">
                        <i class="fa-solid fa-calendar-days fa-2x text-warning"></i>
                    </div>
                    <div class="text-muted fw-bold small">{{ __('contents.year') }}</div>
                    <div class="fw-semibold">{{ $prop_info->year }}</div>
                </li>
                @endif

                @if(!empty($prop_info->fuel))
                <li class="text-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-2" style="width:60px; height:60px;">
                        <i class="fa-solid fa-gas-pump fa-2x text-danger"></i>
                    </div>
                    <div class="text-muted fw-bold small">{{ __('contents.fuel') }}</div>
                    <div class="fw-semibold">{{ $prop_info->fuel }}</div>
                </li>
                @endif
            </ul>

        </div>

        <div class="row">
            {{-- LEFT CONTENT --}}
            <div class="col-xl-8">

                <div class="property-overview bg-white shadow4 border-20 p-40 mb-50">
                    <h4 class="mb-20">Overview</h4>
                    <p style="text-align: justify;" class="fs-20 lh-lg">{!! $rental->{'description_'.app()->getLocale() } !!}</p>
                </div>

                {{-- REVIEWS LIST --}}
                @if(count($ratings) > 0)
                <div class="review-panel-one bg-white shadow4 border-20 p-40 mb-50 mt-50">
                    <div class="position-relative z-1">
                        <div class="d-sm-flex justify-content-between align-items-center mb-10">
                            <h4 class="m0 xs-pb-30">Reviews</h4>
                        </div>

                        <div class="review-wrapper mb-35">
                            @php $count = 1; $hidden = false; if(count($ratings) > 2) $hidden = true; @endphp

                            @foreach($ratings as $rating)
                            @php
                            $count++;
                            $r_user = \App\Models\User::findorfail($rating->user_id);
                            @endphp

                            <div class="review {{ ($count > 3) ? 'hide' : '' }}">
                                <img src='{{ (!empty($r_user->profile_picture))? asset("main/images/user/$r_user->profile_picture"): asset("main/images/user/user.png") }}' alt="" class="rounded-circle avatar">
                                <div class="text">
                                    <div class="d-sm-flex justify-content-between">
                                        <div>
                                            <h6 class="name">{{ $r_user->name }}</h6>
                                            <div class="time fs-16">{{ date("M d, Y", strtotime($rating->created_at)) }}</div>
                                        </div>
                                        <ul class="rating style-none d-flex xs-mt-10">
                                            <li>&nbsp;</li>
                                            @for($i=0; $i < $rating->score; $i++)
                                                <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                                @endfor
                                                @if($rating->score < 5)
                                                    @php $s=5 - $rating->score; @endphp
                                                    @for($j=0; $j<$s; $j++)
                                                        <li><i class="fa-sharp fa-thin fa-star"></i></li>
                                                        @endfor
                                                        @endif
                                        </ul>
                                    </div>

                                    <p class="fs-20 mt-20 mb-30">{{ $rating->comments }}</p>

                                    @if(!empty($rating->gallery))
                                    <ul class="style-none d-flex flex-wrap review-gallery pb-30">
                                        @php $c_count = 1; $comments = json_decode($rating->gallery); @endphp

                                        @if(count($comments) > 3)
                                        @for($c = 0; $c < 3; $c++)
                                            @php $c_count++; @endphp
                                            <li><a href='{{ asset("uploads/media/$comments[$c]") }}' class="d-block" data-fancybox="revImg" data-caption="{{ $rental->{'title_'.app()->getLocale()} }}"><img src='{{ asset("uploads/media/$comments[$c]") }}' alt=""></a></li>
                                            @endfor

                                            @if(count($comments) > $c_count)
                                            <li>
                                                <div class="position-relative more-img">
                                                    <img src='{{ asset("uploads/media/$comments[3]") }}' alt="">
                                                    <span>{{ count($comments) - $c_count }}+</span>
                                                    @for($c=3; $c < count($comments); $c++ )
                                                        <a href='{{ asset("uploads/media/$comments[$c]") }}' class="d-block" data-fancybox="revImg" data-caption="{{ $rental->{'title_'.app()->getLocale()} }}"></a>
                                                        @endfor
                                                </div>
                                            </li>
                                            @endif
                                            @else
                                            @foreach($comments as $comment)
                                            <li><a href='{{ asset("uploads/media/$comment") }}' class="d-block" data-fancybox="revImg" data-caption="{{ $rental->{'title_'.app()->getLocale()} }}"><img src='{{ asset("uploads/media/$comment") }}' alt=""></a></li>
                                            @endforeach
                                            @endif
                                    </ul>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>

                        @if($hidden == true)
                        <div class="load-more-review text-uppercase w-100 border-15 tran3s">
                            VIEW ALL {{ count($ratings) }} REVIEWS <i class="bi bi-arrow-up-right"></i>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Leave a Review Form --}}
                @if(empty(auth()->user()))

                <div class="review-form bg-white shadow4 border-20 p-40 mb-50">
                    <h4 class="mb-20">Leave A Review</h4>
                    <p class="fs-20 lh-lg pb-15">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"
                            class="color-dark fw-500 text-decoration-underline">
                            Sign in
                        </a>
                        to post your review or signup if you don't have any account.
                    </p>
                </div>

                @elseif($rental->user_id != auth()->user()->id)

                <div class="review-form bg-white shadow4 border-20 p-40 mb-50">

                    <h4 class="mb-20">Leave A Review</h4>

                    @php
                    $user_comments = \App\Models\Rating::where('property_id',$rental->id)
                    ->where('user_id',auth()->user()->id)
                    ->where('type','rental')
                    ->count();
                    @endphp

                    @if($user_comments > 0)

                    <p class="fs-20 lh-lg pb-15">
                        You have already shared your thoughts. Thank you.
                    </p>

                    @else

                    <form method="post" action="{{ route('user.submit-review') }}">
                        @csrf

                        <input type="hidden" name="property" value="{{ $rental->id }}">
                        <input type="hidden" name="type" value="rental">

                        <div class="row">

                            {{-- STAR RATING --}}
                            <div class="col-12 mb-30">
                                <div class="label mb-2">Ratings*</div>

                                <div class="star-rating d-flex flex-row-reverse justify-content-end">

                                    <input type="radio" id="star5" name="score" value="5" required>
                                    <label for="star5"><i class="fa-solid fa-star"></i></label>

                                    <input type="radio" id="star4" name="score" value="4">
                                    <label for="star4"><i class="fa-solid fa-star"></i></label>

                                    <input type="radio" id="star3" name="score" value="3">
                                    <label for="star3"><i class="fa-solid fa-star"></i></label>

                                    <input type="radio" id="star2" name="score" value="2">
                                    <label for="star2"><i class="fa-solid fa-star"></i></label>

                                    <input type="radio" id="star1" name="score" value="1">
                                    <label for="star1"><i class="fa-solid fa-star"></i></label>

                                </div>
                            </div>

                            {{-- COMMENTS --}}
                            <div class="col-12">
                                <div class="label">Comments*</div>
                                <div class="input-box-two mb-30">
                                    <textarea name="comments" placeholder="Write your review here..." required></textarea>
                                </div>
                            </div>
                        </div>
                        <button class="btn-five text-uppercase sm">Post Review</button>
                    </form>
                    @endif
                </div>
                @endif

                @if(!empty($prop_others->minimum_deposit) || !empty($prop_others->contract_type))
                <div class="property-feature-accordion bg-white shadow4 border-20 p-40 mb-50">
                    <h4 class="mb-20">{{ __('contents.otherTerms') }}</h4>
                    <div class="feature-list-two">
                        <ul class="style-none d-flex flex-wrap justify-content-between">
                            <li><span>{{ __('contents.minimumDeposit') }}: </span>
                                <span class="fw-500 color-dark">{{ $prop_others->minimum_deposit ?? '-' }}</span>
                            </li>

                            @if(!empty($prop_others->contract_type))
                            <li><span>{{ __('contents.minimumRentalContract') }}: </span>
                                <span class="fw-500 color-dark">
                                    @php $cType = \App\Models\Contract_Type::find($prop_others->contract_type); @endphp
                                    {{ $cType->{'title_'.app()->getLocale()} ?? '-' }}
                                </span>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
                @endif

                {{-- VIDEOS --}}
                @if(count($videos) > 0)
                <div class="property-video-tour mb-50">
                    <h4 class="mb-40">Video Tour</h4>
                    <div class="bg-white shadow4 border-20 p-15">
                        @foreach($videos as $v)
                        <video class="video-js" controls preload="auto" width="800" height="400"
                            poster="{{ asset('uploads/media/thumbnail.png') }}"
                            data-setup='{"fluid": true}'>
                            <source src='{{ asset("uploads/media/$v") }}' type="video/mp4" />
                        </video>
                        <br><br>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- MAIN LOCATION --}}
                <div class="property-location mb-50">
                    <h4 class="mb-40">Location</h4>
                    <div class="bg-white shadow4 border-20 p-30">
                        <div class="map-banner overflow-hidden border-15">
                            <div class="gmap_canvas h-100 w-100">
                                <div class="google-map-home h-100"
                                    id="location-map-main"
                                    data-map-lat="{{ $rental->latitude }}"
                                    data-map-lng="{{ $rental->longitude }}"
                                    data-icon-path="{{ asset('main/images/map/map.svg') }}"
                                    data-map-title="{{ $rental->{'title_'.app()->getLocale()} }}"
                                    data-map-zoom="18"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- RIGHT SIDEBAR (ONLY ONCE) --}}
            <div class="col-xl-4 col-lg-8 me-auto ms-auto">
                <div class="theme-sidebar-one dot-bg p-30 ms-xxl-3 lg-mt-80">

                    <div class="agent-info bg-white border-20 p-30 mb-40 text-center">
                        <img src='{{ (!empty($user->profile_picture))? asset("main/images/user/$user->profile_picture"): asset("main/images/user/user.png") }}'
                            alt=""
                            class="rounded-circle avatar ms-auto me-auto"
                            style="width:100px; height:100px; object-fit:cover;">
                        <div class="mt-25">
                            <h6 class="name">{{ $user->name ?? 'User' }}</h6>
                        </div>
                        <div class="divider-line mt-40 mb-45 pt-20">
                            <ul class="style-none text-start">
                                @if(!empty($user->email))<li>Email: <span><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></span></li>@endif
                                @if(!empty($user->phone))<li>Phone: <span><a href="tel:{{ $user->phone }}">{{ $user->phone }}</a></span></li>@endif
                            </ul>
                        </div>
                    </div>

                    @if(!empty($settings->ad_image))
                    <div class="ad mt-80 mb-80"></div>
                    @endif

                    {{-- Featured Listing (ONE) --}}
                    @if(count($featured_rentals) > 0)
                    <div class="feature-listing bg-white border-20 p-30">
                        <h5 class="mb-40">Featured Listing</h5>
                        <div id="F-listing" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                @for($i=0; $i< count($featured_rentals); $i++)
                                    <button type="button" data-bs-target="#F-listing" data-bs-slide-to="{{ $i }}" <?= ($i == 0) ? 'class="active"' : ''; ?> aria-current="true" aria-label="Slide {{ $i+1 }}"></button>
                                    @endfor
                            </div>
                            <div class="carousel-inner">
                                @foreach($featured_rentals as $index => $fp)
                                @php
                                $fp->incrementImpression();
                                $f_list = getMediaByType($fp->id,'image','rental');
                                $f_cover = $fp->thumbnail;
                                if ($f_cover && in_array($f_cover, $f_list)) {
                                $f_list = array_values(array_diff($f_list, [$f_cover]));
                                array_unshift($f_list, $f_cover);
                                }
                                $f_display = (!empty($f_list[0])) ? $f_list[0] : "default.png";
                                $f_type = \App\Models\Rental_Type::find($fp->type);
                                @endphp

                                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                    <div class="listing-card-one style-three border-10">
                                        <div class="img-gallery">
                                            <div class="position-relative border-10 overflow-hidden">
                                                <div class="tag bg-white text-dark fw-500 border-20">{{ $f_type->{'title_'.app()->getLocale()} ?? 'Rental' }}</div>
                                                <img src='{{ asset("uploads/media/$f_display") }}' class="w-100 border-10" style="height:200px; object-fit:cover;">
                                                <div class="img-slider-btn">
                                                    {{ count($f_list) }} <i class="fa-regular fa-image"></i>
                                                    @foreach($f_list as $im)
                                                    <a href='{{ asset("uploads/media/$im") }}' class="d-block" data-fancybox="imgA" data-caption="$fp->title"></a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="property-info mt-15">
                                            <strong class="price fw-500 color-dark">{{ mb_strimwidth($fp->{'title_'.app()->getLocale()}, 0, 25, "...") }}</strong>
                                            <p class="m0">{{ $settings->currency_symbol." ".number_format($fp->price) }}</p>
                                            <a href="{{ route('main.view-rental',$fp->slug) }}" class="btn-four rounded-circle mt-10"><i class="bi bi-arrow-up-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.getElementById('shareButton')?.addEventListener('click', async () => {
        const shareData = {
            title: 'Check out this Rental!',
            text: 'I found this amazing Product for Rent. Take a look!',
            url: window.location.href,
        };

        if (navigator.share) {
            try {
                await navigator.share(shareData);
                toastr.success('Content shared successfully!');
            } catch (err) {
                console.error('Error sharing:', err);
            }
        } else {
            toastr.error('Web Share API is not supported in this browser.');
        }
    });
</script>

<script type="text/javascript">
    "use strict";

    function gMapHome() {
        if ($('.google-map-home').length) {
            $('.google-map-home').each(function() {
                var Self = $(this);
                var mapName = Self.attr('id');
                var mapLat = Self.data('map-lat');
                var mapLng = Self.data('map-lng');
                var iconPath = Self.data('icon-path');
                var mapZoom = Self.data('map-zoom') || 18;
                var mapTitle = Self.data('map-title');

                var styles = [{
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
                        }, {
                            lightness: 45
                        }]
                    },
                    {
                        featureType: "road.highway",
                        elementType: "all",
                        stylers: [{
                            visibility: "simplified"
                        }]
                    },
                    {
                        featureType: "road.arterial",
                        elementType: "labels.icon",
                        stylers: [{
                            visibility: "off"
                        }]
                    },
                    {
                        featureType: "transit",
                        elementType: "all",
                        stylers: [{
                            visibility: "off"
                        }]
                    },
                    {
                        featureType: "water",
                        elementType: "all",
                        stylers: [{
                            color: "#cbf0ff"
                        }, {
                            visibility: "on"
                        }]
                    }
                ];

                var map = new GMaps({
                    div: '#' + mapName,
                    scrollwheel: false,
                    lat: mapLat,
                    lng: mapLng,
                    styles: styles,
                    zoom: mapZoom
                });

                map.addMarker({
                    icon: iconPath,
                    lat: mapLat,
                    lng: mapLng,
                    title: mapTitle,
                    infoWindow: {
                        content: '<img src="{{ asset("uploads/media/$first_image") }}" width="280" class="border-20 mb-10" alt="...">' +
                            '<h5>{{ $rental->{"title_".app()->getLocale()} }}</h5>' +
                            '<p>{{ $full_address }}</p>'
                    }
                });
            });
        }
    }

    $(document).ready(function() {
        gMapHome();
    });
</script>

<script src="https://vjs.zencdn.net/8.10.0/video.min.js"></script>
@endsection
