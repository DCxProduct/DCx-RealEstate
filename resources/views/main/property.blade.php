@extends('layouts.main')
@section('title') {{ $property->{'title_'.app()->getLocale()} }} @endsection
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
			width: 100% !important;
			height: 300px !important;
		}

		.my-btns {
			width: 100%;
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
<style>
	#map {
		height: 100vh;
		/* Full-screen height */
		width: 100%;
		/* Full-screen width */
	}
</style>

<style>
	.property-info-list {
		display: flex;
		flex-wrap: wrap;
		gap: 8px 0;
		padding: 20px 0;
	}

	.info-item {
		width: 48%;
		/* បង្ហាញ ២ ក្នុងមួយជួរ */
		display: flex;
		justify-content: space-between;
		align-items: center;
		padding: 10px 0;
		border-bottom: 1px solid #eaeaea;
		/* បន្ថែមបន្ទាត់ខណ្ឌស្តើងៗ */
	}

	.label-group {
		display: flex;
		align-items: center;
		gap: 12px;
		/* គម្លាតរវាង Icon និង Title */
	}

	.label-group i {
		width: 24px;
		font-size: 18px;
		color: #717171;
		/* ពណ៌ប្រផេះ Airbnb */
		text-align: center;
	}

	.label-group span {
		font-size: 15px;
		color: #484848;
	}

	.value {
		font-weight: 600;
		color: #222222;
	}

	/* សម្រាប់ទូរស័ព្ទ (Mobile Friendly) */
	@media (max-width: 768px) {
		.info-item {
			width: 100%;
		}
	}
</style>

@endsection
@section('content')
<!--
=====================================================
	Property Listing Details
=====================================================
-->

@php
$settings = \App\Models\Setting::first();
$gallery = json_decode($property->gallery) ?? [];
$cover = $property->thumbnail;
if($cover && is_array($gallery) && in_array($cover, $gallery)){
$gallery = array_diff($gallery, [$cover]);
array_unshift($gallery, $cover);
}
$gallery = array_values($gallery);
$first_image = $gallery[0] ?? 'default.png';
$village = "";
if(!empty($property->village)){
$village = \App\Models\Village::where('code',$property->village)->first();
}
$commune = \App\Models\Commune::where('code',$property->commune)->first();
$district = \App\Models\District::where('code',$property->district)->first();
$province = \App\Models\Province::where('code',$property->province)->first();

$prop_info = json_decode($property->Info);
$prop_utilites = json_decode($property->utilities);
$prop_others = json_decode($property->others);
$prop_variations = json_decode($property->variations);
$variationData = $property->variations ? json_decode($property->variations, true) : [];
@endphp
<?php $type = \App\Models\Property_Type::findorfail($property->property_type);
$aminities = (!empty($property->amenities)) ? json_decode($property->amenities) : ''; ?>
<div class="listing-details-one theme-details-one bg-blue pt-180 lg-pt-150 pb-150 xl-pb-120">
	<div class="container">
		<div class="row">
			{{-- <div class="col-lg-6">
				<h3 class="property-title">{{ $property->{'title_'.app()->getLocale() } }}</h3>
			<div class="d-flex flex-wrap mt-10">
				<div class="list-type text-uppercase border-20 mt-15 me-3">FOR RENT</div>
				<div class="address mt-15"><i class="bi bi-geo-alt"></i>{{ $property->address." ," }}<?= (!empty($village)) ? $village->{'name_' . app()->getLocale()} . " , " : ''; ?> {{ $commune->{'name_'.app()->getLocale() }.", ".$district->{'name_'.app()->getLocale() }.", ".$province->{'name_'.app()->getLocale() } }}, Cambodia</div>
			</div>
		</div> --}}
		<div class="col-lg-6">
			<h3 class="property-title">{{ $property->{'title_'.app()->getLocale() } }}</h3>
			<div class="d-flex flex-wrap mt-10">
				<div class="list-type text-uppercase border-20 mt-15 me-3">FOR RENT</div>
				<div class="address mt-15">
					<i class="bi bi-geo-alt"></i>
					@if(!empty($property->home_number))
					Home: {{ $property->home_number }},
					@endif
					@if(!empty($property->street))
					Street: {{ $property->street }},
					@endif
					{{ $property->address." ," }}
					<?= (!empty($village)) ? $village->{'name_' . app()->getLocale()} . " , " : ''; ?>
					{{ $commune->{'name_'.app()->getLocale() }.", ".$district->{'name_'.app()->getLocale() }.", ".$province->{'name_'.app()->getLocale() } }}, Cambodia
				</div>
			</div>
		</div>
		<div class="col-lg-6 text-lg-end">
			<div class="d-inline-block md-mt-40">
				<div class="price color-dark fw-500">
					Price: {{ $settings->currency_symbol . ' ' . number_format($property->price, 0, '.', ',') . ' ' . $settings->currency_code }}
				</div>
				<ul class="style-none d-flex align-items-center action-btns">
					<li id="shareButton" style="cursor:pointer;" class="me-auto fw-500 color-dark"><i class="fa-sharp fa-regular fa-share-nodes me-2"></i> Share</li>
					<li>
						<a href="{{ Auth::check() ? route('main.add-wishlist',[$property->id,'property']) : 'javascript:void(0)' }}"
							class="d-flex align-items-center justify-content-center rounded-circle tran3s"
							@if(!Auth::check())
							data-bs-toggle="modal"
							data-bs-target="#loginModal"
							@endif>
							<i class="fa-light fa-heart"></i>
						</a>
					</li>
					@if(empty($prop_variations))
					<a href="{{ route('main.visit-property',[$property->slug]) }}" class="btn btn-two btn-lg btn-block"><i class="fa-light fa-eye"></i> Visit Property</a>
					@endif
				</ul>
			</div>
		</div>
	</div>
	<div class="media-gallery mt-100 xl-mt-80 lg-mt-60">
		<div id="media_slider" class="carousel slide row">
			<div class="col-lg-10" style="max-height:750px;overflow: hidden;">
				<div class="bg-white shadow4 border-20 p-30 md-mb-20">
					<div class="position-relative z-1 overflow-hidden border-20">
						<div class="img-fancy-btn border-10 fw-500 fs-16 color-dark">
							Sell all {{ count($gallery) }} Photos
							@for($m=0; $m< count($gallery); $m++)
								<a href='{{ asset("uploads/media/$gallery[$m]") }}' class="d-block" data-fancybox="mainImg" data-caption="{{ $property->{'title_'.app()->getLocale() } }}"></a>
								@endfor
						</div>
						<div class="carousel-inner">
							@for($m=0; $m< count($gallery); $m++)
								<div class="carousel-item {{ ($m == 0)?'active':'' }}">
								<img class="my-gallery" src='{{ asset("uploads/media/$gallery[$m]") }}' alt="" class="border-20 w-100">
						</div>
						@endfor
					</div>
					<button class="carousel-control-prev" type="button" data-bs-target="#media_slider" data-bs-slide="prev">
						<i class="bi bi-chevron-left"></i>
						<span class="visually-hidden">Previous</span>
					</button>
					<button class="carousel-control-next" type="button" data-bs-target="#media_slider" data-bs-slide="next">
						<i class="bi bi-chevron-right"></i>
						<span class="visually-hidden">Next</span>
					</button>
				</div>
			</div>
		</div>
		<div class="col-lg-2">
			<div style="max-height: 750px; overflow: auto;" class="carousel-indicators position-relative border-15 bg-white shadow4 p-15 w-100 h-100">
				@for($j=0; $j< count($gallery); $j++)
					<button type="button" data-bs-target="#media_slider" data-bs-slide-to="{{ $j }}" class="active" aria-current="true" aria-label="Slide 1">
					<img src='{{ asset("uploads/media/$gallery[$j]") }}' alt="" class="border-10 my-btns w-100">
					</button>
					@endfor
			</div>
		</div>
	</div>
</div>
<!-- /.media-gallery -->



<div class="property-feature-list bg-white shadow4 border-20 p-40 mt-50 mb-60">
	<h4 class="sub-title-one mb-40 lg-mb-20">{{ __('contents.Pinfo') }}</h4>
	<ul class="list-group list-group-flush property-info">

		@if(!empty($prop_info->container_access))
		<li class="list-group-item d-flex align-items-center gap-3">
			<i class="fa-thin fa-truck fa-lg text-primary"></i>
			<div>
				<p class="mb-0 fw-bold">{{ __('contents.containerAccess') }}</p>
				<small class="text-muted">{{ $prop_info->container_access }}</small>
			</div>
		</li>
		@endif

		@if(!empty($prop_info->rooms))
		<li class="list-group-item d-flex align-items-center gap-3">
			<i class="fa-thin fa-door-open fa-lg text-primary"></i>
			<div>
				<p class="mb-0 fw-bold">{{ __('contents.rooms') }}</p>
				<small class="text-muted">{{ $prop_info->rooms }}</small>
			</div>
		</li>
		@endif

		@if(!empty($prop_info->story_number))
		<li class="list-group-item d-flex align-items-center gap-3">
			<i class="fa-thin fa-building fa-lg text-primary"></i>
			<div>
				<p class="mb-0 fw-bold">Stories</p>
				<small class="text-muted">{{ $prop_info->story_number }}</small>
			</div>
		</li>
		@endif

		@if(!empty($prop_info->bedrooms))
		<li class="list-group-item d-flex align-items-center gap-3">
			<i class="fa-thin fa-bed fa-lg text-primary"></i>
			<div>
				<p class="mb-0 fw-bold">Bedrooms</p>
				<small class="text-muted">{{ $prop_info->bedrooms }}</small>
			</div>
		</li>
		@endif

		@if(!empty($prop_info->bathrooms))
		<li class="list-group-item d-flex align-items-center gap-3">
			<i class="fa-thin fa-bath fa-lg text-primary"></i>
			<div>
				<p class="mb-0 fw-bold">Bathrooms</p>
				<small class="text-muted">{{ $prop_info->bathrooms }}</small>
			</div>
		</li>
		@endif

		@if(!empty($prop_info->livingrooms))
		<li class="list-group-item d-flex align-items-center gap-3">
			<i class="fa-thin fa-couch fa-lg text-primary"></i>
			<div>
				<p class="mb-0 fw-bold">Living Rooms</p>
				<small class="text-muted">{{ $prop_info->livingrooms }}</small>
			</div>
		</li>
		@endif

		<li class="list-group-item d-flex align-items-center gap-3">
			<i class="fa-thin fa-house fa-lg text-primary"></i>
			<div>
				<p class="mb-0 fw-bold">Type</p>
				<small class="text-muted">{{ $type->{'title_'.app()->getLocale() } }}</small>
			</div>
		</li>

	</ul>


</div>
<!-- /.property-feature-list -->
<div class="row">
	<div class="col-xl-8">
		<div class="property-overview bg-white shadow4 border-20 p-40 mb-50">
			<h4 class="mb-20">Overview</h4>
			<p style="text-align: justify;" class="fs-20 lh-lg">{!! $property->{'description_'.app()->getLocale() } !!}</p>
		</div>
		<!-- /.property-overview -->
		@if(!empty($prop_info->story_number) || !empty($prop_info->bedrooms) || !empty($prop_info->bathrooms) || !empty($prop_info->living_rooms) || !empty($prop_info->kitchen) || !empty($prop_info->balcony) || !empty($prop_info->furnished) || !empty($prop_info->car_parking) || !empty($prop_info->motor_parking) || !empty($prop_info->building_width) || !empty($prop_info->building_length) || !empty($prop_info->building_area) || !empty($prop_info->land_width) || !empty($prop_info->land_length) || !empty($prop_info->land_area) ||!empty($prop_info->container_access) || !empty($prop_info->rooms) || !empty($prop_info->land_zone) || !empty($prop_info->access_road) || !empty($prop_info->space_width) || !empty($prop_info->space_length) || !empty($prop_info->space_area) )
		<div class="property-feature-accordion bg-white shadow4 border-20 p-40 mb-50">
			<h4 class="mb-20">{{ __('contents.Pinfo') }}</h4>
			<p class="fs-20 lh-lg">You can check all the details of this property here.</p>
			<div class="feature-list-two">
				<ul class="style-none d-flex flex-wrap justify-content-between property-info-list">

					{{-- Story, Bedrooms, Bathrooms --}}
					@if(!empty($prop_info->story_number))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-building"></i><span>{{ __('contents.storyNumber') }}:</span></div>
						<span class="value">{{ $prop_info->story_number }}</span>
					</li>
					@endif

					@if(!empty($prop_info->bedrooms))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-bed"></i><span>{{ __('contents.bedroomNumber') }}:</span></div>
						<span class="value">{{ $prop_info->bedrooms }}</span>
					</li>
					@endif

					@if(!empty($prop_info->bathrooms))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-bath"></i><span>{{ __('contents.bathroomNumber') }}:</span></div>
						<span class="value">{{ $prop_info->bathrooms }}</span>
					</li>
					@endif

					{{-- Kitchen, Balcony, Furnished --}}
					@if(!empty($prop_info->kitchen))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-kitchen-set"></i><span>{{ __('contents.haveKitchen') }}:</span></div>
						<span class="value">{{ $prop_info->kitchen }}</span>
					</li>
					@endif

					@if(!empty($prop_info->balcony))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-door-open"></i><span>{{ __('contents.haveBalcony') }}:</span></div>
						<span class="value">{{ $prop_info->balcony }}</span>
					</li>
					@endif

					@if(!empty($prop_info->furnished))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-couch"></i><span>{{ __('contents.isFurnished') }}:</span></div>
						<span class="value">{{ $prop_info->furnished }}</span>
					</li>
					@endif

					{{-- Parking --}}
					@if(!empty($prop_info->car_parking))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-car"></i><span>{{ __('contents.carParking') }}:</span></div>
						<span class="value">{{ $prop_info->car_parking }}</span>
					</li>
					@endif

					@if(!empty($prop_info->motor_parking))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-motorcycle"></i><span>{{ __('contents.motorParking') }}:</span></div>
						<span class="value">{{ $prop_info->motor_parking }}</span>
					</li>
					@endif

					{{-- Building Dimensions --}}
					@if(!empty($prop_info->building_length))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-ruler-vertical"></i><span>{{ __('contents.buildingLength') }} (m):</span></div>
						<span class="value">{{ $prop_info->building_length }}</span>
					</li>
					@endif

					@if(!empty($prop_info->building_area))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-maximize"></i><span>{{ __('contents.bulidingArea') }} (sqm):</span></div>
						<span class="value">{{ $prop_info->building_area }}</span>
					</li>
					@endif

					{{-- Land Dimensions --}}
					@if(!empty($prop_info->land_width))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-ruler-horizontal"></i><span>{{ __('contents.landWidth') }} (m):</span></div>
						<span class="value">{{ $prop_info->land_width }}</span>
					</li>
					@endif

					@if(!empty($prop_info->land_length))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-ruler-vertical"></i><span>{{ __('contents.landLength') }} (m):</span></div>
						<span class="value">{{ $prop_info->land_length }}</span>
					</li>
					@endif

					@if(!empty($prop_info->land_area))
					<li class="info-item">
						<div class="label-group"><i class="fa-solid fa-vector-square"></i><span>{{ __('contents.landArea') }} (sqm):</span></div>
						<span class="value">{{ $prop_info->land_area }}</span>
					</li>
					@endif
				</ul>
			</div>
		</div>
		@endif

		@if(!empty($prop_variations))
		@php $varitaions = json_decode($type->variations); @endphp
		<template id="unit-template">
			<div class="bg-blue mt-20 p-4 border-20 feature-list-two">
				<ul class="style-none d-flex flex-wrap justify-content-between property-info-list">
					{{-- ID --}}
					@if(in_array("ID", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-fingerprint"></i>
							<span>ID*:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="id"></span>
					</li>
					@endif

					{{-- Availability --}}
					@if(in_array("Availability", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-calendar-check"></i>
							<span>Availability:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="Availability"></span>
					</li>
					@endif

					{{-- Price --}}
					@if(in_array("Price", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-tag"></i>
							<span>Price*:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="price"></span>
					</li>
					@endif

					{{-- Floor --}}
					@if(in_array("Floor", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-stairs"></i>
							<span>Floor:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="floor"></span>
					</li>
					@endif

					{{-- Width --}}
					@if(in_array("Width", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-ruler-horizontal"></i>
							<span>Width:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="width"></span>
					</li>
					@endif

					{{-- Length --}}
					@if(in_array("Length", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-ruler-vertical"></i>
							<span>Length:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="length"></span>
					</li>
					@endif

					{{-- Area --}}
					@if(in_array("Area", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-vector-square"></i>
							<span>Area:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="area"></span>
					</li>
					@endif

					{{-- Bedroom --}}
					@if(in_array("Bedroom", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-bed"></i>
							<span>Bedroom #:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="bedroom"></span>
					</li>
					@endif

					{{-- Bathroom --}}
					@if(in_array("Bathroom", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-bath"></i>
							<span>Bathroom #:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="bathroom"></span>
					</li>
					@endif
          
					{{-- Motor Parking --}}
					@if(in_array("Motor Parking", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-motorcycle"></i>
							<span>Motor Parking:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="motorParking"></span>
					</li>
					@endif

					{{-- Car Parking --}}
					@if(in_array("Car Parking", $varitaions))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-car"></i>
							<span>Car Parking:</span>
						</div>
						<span class="fw-500 color-dark value" data-field="carParking"></span>
					</li>
					@endif
          
					{{-- Visit Property Button --}}
						@if(!empty($prop_variations))
						<li class="w-100 mt-3">
							<a href="{{ route('main.visit-property',[$property->slug]) }}" class="btn btn-two btn-block">
								<i class="fa-light fa-eye me-2"></i> Visit Property
							</a>
						</li>
						@endif
					</ul>
				</div>
			</template>
			<div class="property-feature-accordion bg-white shadow4 border-20 p-40 mb-50">
				<h4 class="mb-20">{{ __('contents.variationHeading') }}</h4>
				<div class="row align-items-end" id="units-wrapper"></div>
			</div>
			@endif

			{{-- Visit Property Button --}}
					@if(!empty($prop_variations))
					<li class="w-100 mt-3">
						<a href="{{ route('main.visit-property',[$property->slug]) }}" class="btn btn-two btn-block">
							<i class="fa-light fa-eye me-2"></i> Visit Property
						</a>
					</li>
					@endif
				</ul>
			</div>
		</template>
		<div class="property-feature-accordion bg-white shadow4 border-20 p-40 mb-50">
			<h4 class="mb-20">{{ __('contents.variationHeading') }}</h4>
			<div class="row align-items-end" id="units-wrapper">

			</div>
		</div>
		@endif

		<!-- /.property-feature-accordion -->
		@if(!empty($aminities) && $type->allow_amenities == 'yes')
		<div class="property-amenities bg-white shadow4 border-20 p-40 mb-50">
			<h4 class="mb-20">Amenities</h4>
			<p class="fs-20 lh-lg pb-25">The property is equiped with:</p>
			<ul class="style-none d-flex flex-wrap justify-content-between list-style-two">
				@foreach($aminities as $a)
				@php $am = \App\Models\Aminity::findorfail($a); @endphp
				<li>{{ $am->{'title_'.app()->getLocale() } }}</li>
				@endforeach
			</ul>
			<!-- /.list-style-two -->
		</div>
		<!-- /.property-amenities -->
		@endif

		@if(!empty($prop_utilites->electricity_price) || !empty($prop_utilites->water_price) || !empty($prop_utilites->garbage_price) || !empty($prop_utilites->other_price) || !empty($prop_utilites->phase) || !empty($prop_utilites->cable_price) || !empty($prop_utilites->cleaning_price)|| !empty($prop_utilites->security_price)|| !empty($prop_utilites->parking_price)|| !empty($prop_utilites->management_price) )
		<div class="property-feature-accordion bg-white shadow4 border-20 p-40 mb-50">
			<h4 class="mb-20">{{ __('contents.PU') }}</h4>
			<p class="fs-20 lh-lg">You can check all the details of this property here.</p>
			<div class="feature-list-two">
				<ul class="style-none d-flex flex-wrap justify-content-between property-info-list">

					{{-- Electricity Phase --}}
					@if(!empty($prop_utilites->phase))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-bolt"></i>
							<span>{{ __('contents.electricityPhase') }}:</span>
						</div>
						<span class="fw-500 color-dark value">
							{{ (!empty($prop_utilites->phase))?$prop_utilites->phase: '-' }}
							@if(!empty($prop_utilites->amperes)) / {{ $prop_utilites->amperes }}A @endif
						</span>
					</li>
					@endif

					{{-- Electricity Price --}}
					@if(!empty($prop_utilites->electricity_price))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-file-invoice-dollar"></i>
							<span>{{ __('contents.electricityPrice') }}:</span>
						</div>
						<span class="fw-500 color-dark value">{{ (!empty($prop_utilites->electricity_price))?$prop_utilites->electricity_price: '-' }}</span>
					</li>
					@endif

					{{-- Garbage Price --}}
					@if(!empty($prop_utilites->garbage_price))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-trash-can"></i>
							<span>{{ __('contents.garbagePrice') }}:</span>
						</div>
						<span class="fw-500 color-dark value">{{ (!empty($prop_utilites->garbage_price))?$prop_utilites->garbage_price: '-' }}</span>
					</li>
					@endif

					{{-- Water Price --}}
					@if(!empty($prop_utilites->water_price))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-droplet"></i>
							<span>{{ __('contents.waterPrice') }}:</span>
						</div>
						<span class="fw-500 color-dark value">{{ (!empty($prop_utilites->water_price))?$prop_utilites->water_price: '-' }}</span>
					</li>
					@endif

					{{-- Internet / Cable Price --}}
					@if(!empty($prop_utilites->cable_price))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-wifi"></i>
							<span>{{ __('contents.cablePrice') }}:</span>
						</div>
						<span class="fw-500 color-dark value">{{ (!empty($prop_utilites->cable_price))?$prop_utilites->cable_price: '-' }}</span>
					</li>
					@endif

					{{-- Cleaning Price --}}
					@if(!empty($prop_utilites->cleaning_price))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-broom"></i>
							<span>{{ __('contents.cleaningPrice') }}:</span>
						</div>
						<span class="fw-500 color-dark value">{{ (!empty($prop_utilites->cleaning_price))?$prop_utilites->cleaning_price: '-' }}</span>
					</li>
					@endif

					{{-- Security Price --}}
					@if(!empty($prop_utilites->security_price))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-shield-halved"></i>
							<span>{{ __('contents.securityPrice') }}:</span>
						</div>
						<span class="fw-500 color-dark value">{{ (!empty($prop_utilites->security_price))?$prop_utilites->security_price: '-' }}</span>
					</li>
					@endif

					{{-- Parking Price --}}
					@if(!empty($prop_utilites->parking_price))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-square-p"></i>
							<span>{{ __('contents.parkingPrice') }}:</span>
						</div>
						<span class="fw-500 color-dark value">{{ (!empty($prop_utilites->parking_price))?$prop_utilites->parking_price: '-' }}</span>
					</li>
					@endif

					{{-- Management Fee --}}
					@if(!empty($prop_utilites->management_price))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-screwdriver-wrench"></i>
							<span>{{ __('contents.managementFee') }}:</span>
						</div>
						<span class="fw-500 color-dark value">{{ (!empty($prop_utilites->management_price))?$prop_utilites->management_price: '-' }}</span>
					</li>
					@endif

					{{-- Other --}}
					@if(!empty($prop_utilites->other_price))
					<li class="info-item">
						<div class="label-group">
							<i class="fa-solid fa-circle-info"></i>
							<span>{{ __('contents.other') }}:</span>
						</div>
						<span class="fw-500 color-dark value">{{ (!empty($prop_utilites->other_price))?$prop_utilites->other_price: '-' }}</span>
					</li>
					@endif

				</ul>
			</div>
		</div>
		@endif



		@if(!empty($prop_others->minimum_deposit) || !empty($prop_others->contract_type))
		<div class="property-feature-accordion bg-white shadow4 border-20 p-40 mb-50">
			<h4 class="mb-20">{{ __('contents.otherTerms') }}</h4>
			<p class="fs-20 lh-lg">You can check all the details of this property here.</p>
			<div class="feature-list-two">
				<ul class="style-none d-flex flex-wrap justify-content-between">
					<li><span>{{ __('contents.minimumDeposit') }}: </span> <span class="fw-500 color-dark">{{ (!empty($prop_others->minimum_deposit))?$prop_others->minimum_deposit: '-' }}</span></li>
					<li><span>{{ __('contents.minimumRentalContract') }}: </span> <span class="fw-500 color-dark">
							@php $contract_type = \App\Models\Contract_Type::findorfail($prop_others->contract_type); @endphp
							@if(!empty($contract_type))
							{{ $contract_type->{'title_'.app()->getLocale()} }}
							@else
							-
							@endif
						</span></li>
				</ul>
			</div>
		</div>
		@endif

		@if(count($videos) > 0)
		<div class="property-video-tour mb-50">
			<h4 class="mb-40">Video Tour</h4>
			<div class="bg-white shadow4 border-20 p-15">
				@foreach($videos as $v)
				<video id="my-video" class="video-js" controls preload="auto" width="800" height="400" poster="{{ asset('uploads/media/thumbnail.png') }}" data-setup='{"fluid": true}'>
					<source src='{{ asset("uploads/media/$v") }}' type="video/mp4" />
				</video>
				<br><br clear="all">
				@endforeach
			</div>
		</div>
		@endif

		<!-- ========fix====== -->

		@if(count($ratings) > 0)
		<div class="review-panel-one bg-white shadow4 border-20 p-40 mb-50">
			<div class="position-relative z-1">
				<div class="d-sm-flex justify-content-between align-items-center mb-10">
					<h4 class="m0 xs-pb-30">Reviews</h4>
          
			@if(!empty($prop_others->minimum_deposit) || !empty($prop_others->contract_type))
			<div class="property-feature-accordion bg-white shadow4 border-20 p-40 mb-50">
				<h4 class="mb-20">{{ __('contents.otherTerms') }}</h4>
				<p class="fs-20 lh-lg">You can check all the details of this property here.</p>
				<div class="feature-list-two">
					<ul class="style-none d-flex flex-wrap justify-content-between">
						<li><span>{{ __('contents.minimumDeposit') }}: </span> <span class="fw-500 color-dark">{{ (!empty($prop_others->minimum_deposit))?$prop_others->minimum_deposit: '-' }}</span></li>
						<li><span>{{ __('contents.minimumRentalContract') }}: </span> <span class="fw-500 color-dark">
								@php $contract_type = \App\Models\Contract_Type::findorfail($prop_others->contract_type); @endphp
								@if(!empty($contract_type))
								{{ $contract_type->{'title_'.app()->getLocale()} }}
								@else
								-
								@endif
							</span>
							</li>
					</ul>
				</div>
			</div>
			@endif

				</div>
				<div class="review-wrapper mb-35">
					@php $count = 1; $hidden = false; if(count($ratings) > 2) $hidden = true; @endphp
					@foreach($ratings as $rating)
					<?php
					$count++;
					$r_user = \App\Models\User::findorfail($rating->user_id);
					?>
					<div class="review <?= ($count > 3) ? 'hide' : ''; ?>">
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
								<?php $c_count = 1;
								$comments = json_decode($rating->gallery); ?>
								@if(count($comments) > 3)
								@for($c = 0; $c < 3; $c++)
									@php $c_count++; @endphp
									<li><a href='{{ asset("uploads/media/$comments[$c]") }}' class="d-block" data-fancybox="revImg" data-caption="{{ $property->{'title_'.app()->getLocale()} }}"><img src='{{ asset("uploads/media/$comments[$c]") }}' alt=""></a></li>
									@endfor
									@if(count($comments) > $c_count)
									<li>
										<div class="position-relative more-img">
											<img src='{{ asset("uploads/media/$comments[3]") }}' alt="">
											<span>{{ count($comments) - $c_count }}+</span>
											@for($c=3; $c < count($comments); $c++ )
												<a href='{{ asset("uploads/media/$comments[$c]") }}' class="d-block" data-fancybox="revImg" data-caption="{{ $property->title }}"></a>
												@endfor
										</div>
									</li>
									@endif
									@else
									@foreach($comments as $comment)
									<li><a href='{{ asset("uploads/media/$comment") }}' class="d-block" data-fancybox="revImg" data-caption="{{ $property->title }}"><img src='{{ asset("uploads/media/$comment") }}' alt=""></a></li>
									@endforeach
									@endif
							</ul>
							@endif
						</div>
						<!-- /.text -->
					</div>
					@endforeach
					<!-- /.review -->

				</div>
				<!-- /.review-wrapper -->
				@if($hidden == true)
				<div class="load-more-review text-uppercase w-100 border-15 tran3s">VIEW ALL {{ count($ratings) }} REVIEWS <i class="bi bi-arrow-up-right"></i></div>
				@endif
			</div>
		</div>
		<!-- /.review-panel-one -->
		@endif
		@if(empty(auth()->user()))
		<div class="review-form bg-white shadow4 border-20 p-40">
			<h4 class="mb-20">Leave A Review</h4>
			<p class="fs-20 lh-lg pb-15"><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="color-dark fw-500 text-decoration-underline">Sign in</a> to post your review or signup if you don't have any account.</p>
		</div>
		@elseif($property->user_id != auth()->user()->id)
		<div class="review-form bg-white shadow4 border-20 p-40">
			<h4 class="mb-20">Leave A Review</h4>
			@php
			$user_comments = \App\Models\Rating::where('property_id',$property->id)->where('user_id',auth()->user()->id)->count();
			@endphp
			@if($user_comments > 0)
			<p class="fs-20 lh-lg pb-15"> You have already shared your thoughts. Thank you.</p>
			@else
			<form method="post" enctype="multipart/form-data" action="{{ route('user.submit-review') }}">
				@csrf
				<input type="hidden" name="property" value="{{ $property->id }}">
				<div class="row">
					<div class="col-lg-12">
						<div class="input-box-two mb-30">
							<div class="label">Ratings*</div>
							<div class="star-rating d-flex flex-row-reverse justify-content-end">
								<input type="radio" id="star5" name="score" value="5" /><label for="star5" title="5 stars"><i class="fa-solid fa-star"></i></label>
								<input type="radio" id="star4" name="score" value="4" /><label for="star4" title="4 stars"><i class="fa-solid fa-star"></i></label>
								<input type="radio" id="star3" name="score" value="3" /><label for="star3" title="3 stars"><i class="fa-solid fa-star"></i></label>
								<input type="radio" id="star2" name="score" value="2" /><label for="star2" title="2 stars"><i class="fa-solid fa-star"></i></label>
								<input type="radio" id="star1" name="score" value="1" /><label for="star1" title="1 star"><i class="fa-solid fa-star"></i></label>
							</div>
						</div>
					</div>

					<input type="hidden" name="type" value="property">
					<br clear="all"><br><br>
					<div class="col-12">
						<div class="label">Comments*</div>
						<div class="input-box-two mb-30">
							<textarea name="comments" placeholder="Write your review here..." required></textarea>
						</div>
						<!-- /.input-box-two -->
					</div>
				</div>
				<button class="btn-five text-uppercase sm">Post Review</button>
			</form>
			@endif
		</div>
		@endif

		<!-- end -->


		<!-- /.property-video-tour -->
		@if(count($other_properties) > 0)
		<div class="similar-property">
			<h4 class="mb-40 mt-40">Similar Rentals You May Like</h4>
			<div class="similar-listing-slider-one">
				@foreach($other_properties as $op)
				@php
				$op->incrementImpression();
				$gallery = getMediaByType($op->id,'image');
				$info = json_decode($op->info);
				$OpType = \App\Models\Property_Type::findorfail($op->property_type);
				$village = " ";
				if(!empty($fp->village)){
				$village = \App\Models\Village::where('code',$op->village)->first();
				}
				$commune = \App\Models\Commune::where('code',$op->commune)->first();
				$district = \App\Models\District::where('code',$op->district)->first();
				$province = \App\Models\Province::where('code',$op->province)->first();
				@endphp
				<div class="item">
					<div class="listing-card-one shadow4 style-three border-30 mb-50">
						<div class="img-gallery p-15">
							<div class="position-relative border-20 overflow-hidden">
								<div class="tag bg-white text-dark fw-500 border-20">{{ $OpType->{'title_'.app()->getLocale()} }}</div>
								<img src='{{ asset("uploads/media/$gallery[0]") }}' height="220" class="w-100 border-20" alt="...">
								<a href="{{ route('main.view-property',$op->slug) }}" class="btn-four inverse rounded-circle position-absolute"><i class="bi bi-arrow-up-right"></i></a>
								<div class="img-slider-btn">
									{{ count($gallery) }} <i class="fa-regular fa-image"></i>
									@foreach($gallery as $g)
									<a href='{{ asset("uploads/media/$g") }}' class="d-block" data-fancybox="img1" data-caption="{{ $op->{'title_'.app()->getLocale() } }}"></a>
									@endforeach
								</div>
							</div>
						</div>
						<!-- /.img-gallery -->
						<div class="property-info pe-4 ps-4">
							<a href="{{ route('main.view-property',$op->slug) }}" class="title tran3s">{{ (strlen($op->{'title_'.app()->getLocale() } ) > 50)? substr($op->{'title_'.app()->getLocale() } , 0,50)."...":$op->{'title_'.app()->getLocale() } ; }}</a>
							<div class="address m0 pb-5">{{ $commune->{'name_'.app()->getLocale() }." , ".$district->{'name_'.app()->getLocale() }." ,".$province->{'name_'.app()->getLocale() }.", Cambodia" }}</div>
							<div class="pl-footer m0 d-flex align-items-center justify-content-between">
								<strong class="price fw-500 color-dark">
									{{ $settings->currency_symbol . ' ' . number_format($op->price, 0, '.', ',') . ' ' . $settings->currency_code }}
								</strong>
								<ul class="style-none d-flex action-icons">
									<li><a href="{{ route('main.add-wishlist',[$op->id,'property']) }}"><i class="fa-light fa-heart"></i></a></li>
								</ul>
							</div>
						</div>
						<!-- /.property-info -->
					</div>
					<!-- /.listing-card-one -->
				</div>
				@endforeach
			</div>
		</div>
		<!-- /.similar-property -->
		@endif


		<div class="property-location mb-50">
			<h4 class="mb-40">Location</h4>
			<div class="bg-white shadow4 border-20 p-30">
				<div class="map-banner overflow-hidden border-15">
					<div class="gmap_canvas h-100 w-100">
						<div class="google-map-home h-100" id="location-map" data-map-lat="{{ $property->latitude }}" data-map-lng="{{ $property->longitude }}" data-icon-path="{{ asset('main/images/map/map.svg') }}" data-map-title="{{ $property->{'title_'.app()->getLocale()} }} " data-map-zoom="28"></div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.property-location -->

	</div>
	<div class="col-xl-4 col-lg-8 me-auto ms-auto">
		<div class="theme-sidebar-one dot-bg p-30 ms-xxl-3 lg-mt-80">
			<div class="agent-info bg-white border-20 p-30 mb-40">
				<img src="{{ asset('main/images/lazy.png') }}" data-src='{{ (!empty($user->profile_picture))? asset("main/images/user/$user->profile_picture"): asset("main/images/user/user.png") }}' alt="" class="lazy-img rounded-circle ms-auto me-auto mt-3 avatar">
				<div class="text-center mt-25">
					<h6 class="name">{{ $user->name }}</h6>
					{{-- @if($user->role == 'agent')
							<p class="fs-16">Property Agent</p>
							@elseif($user->role == 'owner')
							<p class="fs-16">Property Owner</p>
							@elseif($user->role == 'renter')
							<p class="fs-16">Property Renter</p>
							@endif --}}
				</div>
				<div class="divider-line mt-40 mb-45 pt-20">
					<ul class="style-none">
						@if(!empty($user->email))
						<li>Email: <span><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></span></li>
						@endif
						@if(!empty($user->phone))
						<li>Phone: <span><a href="tel:{{ $user->phone }}">{{ $user->phone }}</a></span></li>
						@endif
					</ul>
				</div>
				<!-- /.divider-line -->
			</div>
			<!-- /.agent-info -->
			@if(!empty($settings->ad_image))
			<div class="ad mt-80 mb-80">
			</div>
			@endif
			@if(count($featured_properties) > 0)
			<div class="feature-listing bg-white border-20 p-30">
				<h5 class="mb-40">Featured Listing</h5>
				<div id="F-listing" class="carousel slide">
					<div class="carousel-indicators">
						@for($i=0; $i< count($featured_properties); $i++)
							<button type="button" data-bs-target="#F-listing" data-bs-slide-to="{{ $i }}" <?= ($i == 0) ? 'class="active"' : ''; ?> aria-current="true" aria-label="Slide {{ $i+1 }}"></button>
							@endfor
					</div>
					<div class="carousel-inner">
						@php $i =0; @endphp
						@foreach($featured_properties as $fp)
						@php $fp->incrementImpression(); $i++; $image = getMediaByType($fp->id,'image'); $Ptype = \App\Models\Property_type::findorfail($fp->property_type); @endphp
						<div class="carousel-item <?= ($i == 1) ? 'active' : ''; ?>">
							<div class="listing-card-one style-three border-10">
								<div class="img-gallery">
									<div class="position-relative border-10 overflow-hidden">
										<div class="tag bg-white text-dark fw-500 border-20">{{ $Ptype->{'title_'.app()->getLocale()} }}</div>
										<a href="{{ route('main.add-wishlist',[$Ptype->id,'property']) }}" class="fav-btn tran3s"><i class="fa-light fa-heart"></i></a>
										<img src='{{ asset("uploads/media/$image[0]") }}' class="w-100 border-10" alt="...">
										<div class="img-slider-btn">
											{{ count($image) }} <i class="fa-regular fa-image"></i>
											@foreach($image as $im)
											<a href='{{ asset("uploads/media/$im") }}' class="d-block" data-fancybox="imgA" data-caption="$fp->title"></a>
											@endforeach
										</div>
									</div>
								</div>
								<!-- /.img-gallery -->
								<div class="property-info mt-15">
									<div class="d-flex justify-content-between align-items-end">
										<div>
											<strong class="price fw-500 color-dark">{{ $settings->currency_symbol." ".$fp->price." ".$settings->currency_code }}</strong>
											@php
											$village = " ";
											if(!empty($fp->village)){
											$village = \App\Models\Village::where('code',$fp->village)->first();
											}
											$commune = \App\Models\Commune::where('code',$fp->commune)->first();
											$district = \App\Models\District::where('code',$fp->district)->first();
											$province = \App\Models\Province::where('code',$fp->province)->first();
											@endphp
											<div class="address m0 pt-5">{{ $commune->{'name_'.app()->getLocale() }." , ".$district->{'name_'.app()->getLocale() }." ,".$province->{'name_'.app()->getLocale() }.", Cambodia" }}</div>
										</div>
										<a href="{{ route('main.view-property',$fp->slug) }}" class="btn-four rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
									</div>
								</div>
								<!-- /.property-info -->
							</div>
							<!-- /.listing-card-one -->
						</div>
						@endforeach
					</div>
				</div>
			</div>
			<!-- /.feature-listing -->
			@endif
		</div>
		<!-- /.theme-sidebar-one -->
	</div>
</div>
</div>
</div>
<!-- /.listing-details-one -->
@endsection
@section('script')
<script>
	let existingUnits = @json($variationData); // this is an array

	function addUnit(data = {}) {
		const template = document.getElementById('unit-template');
		const clone = template.content.cloneNode(true);

		Object.entries(data).forEach(([key, value]) => {
			const el = clone.querySelector(`[data-field="${key}"]`);
			if (el) {
				if (key === 'Availability') {
					// Normalize value for comparison
					const val = (value || '').toString().toLowerCase();
					if (val === 'active') {
						el.innerHTML = `<span class="badge bg-success">Active</span>`;
					} else if (val === 'inactive') {
						el.innerHTML = `<span class="badge bg-danger">Inactive</span>`;
					} else {
						el.innerHTML = `<span class="badge bg-secondary">Unknown</span>`;
					}
				} else {
					el.textContent = value;
				}
			}
		});


		document.getElementById('units-wrapper').appendChild(clone);
	}

	// Loop through each unit in the array
	existingUnits.forEach(unit => addUnit(unit));
</script>

<script>
	document.getElementById('shareButton').addEventListener('click', async () => {
		const shareData = {
			title: 'Check out this Rental!',
			text: 'I found this amazing Property for Rent. Take a look!',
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
				var mapZoom = Self.data('map-zoom');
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
							},
							{
								lightness: 45
							}
						]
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
							},
							{
								visibility: "on"
							}
						]
					}
				];

				if (!mapZoom) {
					mapZoom = 28;
				}

				var map;
				map = new GMaps({
					div: '#' + mapName,
					scrollwheel: false,
					lat: mapLat,
					lng: mapLng,
					styles: styles,
					zoom: mapZoom
				});
				if (iconPath) {
					map.addMarker({
						icon: '{{ asset("main/images/map/map.svg") }}',
						lat: {
							{
								$property - > latitude
							}
						},
						lng: {
							{
								$property - > longitude
							}
						},
						title: '{{ $property->{"title_".app()->getLocale() } }}',
						infoWindow: {
							content: '<img src="{{ asset("uploads/media/$first_image") }}" width="280" class="border-20 mb-10" alt="..."> <h5>{{ $property->{"title_".app()->getLocale() } }}</h5> <p>{{ $property->city." ,".$property->state }}</p>'
						}
					});

				}
			});
		}
	}

	// Dom Ready Function
	$(document).ready(function() {
		gMapHome();
	});
</script>
<script src="https://vjs.zencdn.net/8.10.0/video.min.js"></script>
@endsection