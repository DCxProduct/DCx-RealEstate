@extends('layouts.user')
@section('title') {{ __('contents.newRental') }} @endsection
@section('style')
<style>
    #map { height: 400px; width: 100%; display: none; }
    .dash-btn-two.disabled {
        opacity: 0.6; /* Decreased opacity */
        pointer-events: none; /* Prevent interaction */
        cursor: no-drop;
    }
    .btn.icon-center {
	  display: inline-flex;
	  align-items: center;
	  justify-content: center;
	}

	.close-btn {
	  position: absolute;
	  top: -10px;
	  left: -10px;
	  background-color: #000;
	  color: #fff;
	  border: none;
	  border-radius: 50%;
	  width: 30px;
	  height: 30px;
	  font-size: 16px;
	  display: flex;
	  align-items: center;
	  justify-content: center;
	  cursor: pointer;
	  z-index: 10;
	  transition: background-color 0.3s ease;
	}

	.close-btn:hover {
	  background-color: #333;
	}


</style>
@endsection
@section('content')
<h2 class="main-title d-block d-lg-none">{{ __('contents.newRental') }}</h2>
<form method="post" enctype="multipart/form-data"  action="{{ route('user.submit-rental') }}">
	@csrf
	<div class="bg-white card-box border-20">
		<h4 class="dash-title-three">Address & Location</h4>
		<input type="hidden" name="latitude" id="latitude">
		<input type="hidden" name="longitude" id="longitude">
		<div class="row">
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.province') }}*</label>
	                <select name="province" id="province" class="select2" >
	                	<option value=" "selected disabled> {{ __('contents.selectProvince') }}</option>
	                	@foreach($provinces as $p)
						<option value="{{ $p->code }}">{{ $p->{'name_'.app()->getLocale() } }}</option>
						@endforeach
					</select>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30" id="district_div">
	                <label for="">{{ __('contents.district') }}*</label>
	                <select name="district" id="district" class="select2" disabled>
	                	<option value=" " hidden> {{ __('contents.select') }}</option>
					</select>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30" id="commune_div">
	                <label for="">{{ __('contents.commune') }}*</label>
	                <select name="commune" id="commune" class="select2" disabled>
	                	<option value=" " hidden> {{ __('contents.select') }}</option>
					</select>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30" id="village_div">
	                <label for="">{{ __('contents.village') }}</label>
	                <select name="village" id="village" class="select2" disabled>
	                	<option value=" " hidden> {{ __('contents.select') }}</option>
					</select>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
			<div class="col-12">
	            <div class="dash-input-wrapper mb-25">
	                <label for="">Address*</label>
	                <input type="text" name="address" value="{{ old('address') }}" id="address" placeholder="145/A, Ranchview">
	            </div>
	        </div>
		</div>
		<br>
		<label class="d-none" id="map-label" >Drag and Drop the Marker to Select the Location:</label>
		<div id="map"></div>
	</div>
	<!-- /.card-box -->

	<div class="bg-white card-box border-20 mt-40">
	    <h4 class="dash-title-three">{{ __('contents.overview') }}</h4>
	    <ul class="nav nav-tabs w-100" role="tablist">
			<li class="nav-item" role="presentation">
				<button type="button" class="nav-link active" data-bs-toggle="tab" data-bs-target="#fc1" role="tab">English</button>
			</li>
			<li class="nav-item" role="presentation">
				<button type="button" class="nav-link" data-bs-toggle="tab" data-bs-target="#fc2" role="tab">Khmer</button>
			</li>
		</ul>
		<div class="tab-content mt-30">
			<div class="tab-pane show active" role="tabpanel" id="fc1">
				<div class="dash-input-wrapper mb-30">
			        <label for="">{{ __('contents.propTitleEN') }}*</label>
			        <input type="text" name="title_en" value="{{ old('title_en') }}"  placeholder="Your Property Name" required>
			    </div>
			    <!-- /.dash-input-wrapper -->
			    <div class="dash-input-wrapper mb-30">
			        <label for="">{{ __('contents.descEN') }}</label>
			        <textarea name="description_en" class="size-lg" placeholder="Write about property...">{{ old('description_en') }}</textarea>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
			<!-- /.tab-pane -->
			<div class="tab-pane" role="tabpanel" id="fc2">
				<div class="dash-input-wrapper mb-30">
			        <label for="">{{ __('contents.propTitleKM') }}</label>
			        <input type="text" name="title_km" value="{{ old('title_km') }}"  placeholder="Your Property Name">
			    </div>
			    <!-- /.dash-input-wrapper -->
			    <div class="dash-input-wrapper mb-30">
			        <label for="">{{ __('contents.descKM') }}</label>
			        <textarea name="description_km" class="size-lg" placeholder="Write about property...">{{ old('description_km') }}</textarea>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
			<!-- /.tab-pane -->
		</div>
	    
	    <div class="row align-items-end">
	    	<input type="hidden" name="property_type" id="type" value="{{ $type->id }}">
	    	<?php $variations = json_decode($type->variations); ?>
	    	@if(empty($variations))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
					<label for="">Price*<span class="d-none" id="avrPrice"><br><small>{{ __('contents.avrPrice') }}</small></span></label>
	                <input  name="price" id="price" type="number" min="0.01" step="0.01" placeholder="Your Price" value="{{ old('price') }}" required>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
					<label for="">Contact No.*</label>
	                <input  name="contact" type="tel" value="{{ old('contact') }}" placeholder="Your Contact Number." required>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	    </div>
	</div>
	<!-- /.card-box -->
	<div class="bg-white card-box border-20 mt-40">
	    <h4 class="dash-title-three">Photo & Video Attachment</h4>
	    <!-- <div class="dash-input-wrapper mb-20">
	        <label for="">File Attachment*</label>
	        <div id="file-list"></div>
	    </div> -->
	    <!-- /.dash-input-wrapper -->
	    <input type="file" id="file-upload" name="gallery[]"  multiple />
	    <!-- <div class="dash-btn-one d-inline-block position-relative me-3">
	        <i class="bi bi-plus"></i>
	        Upload File
	        
	    </div> -->
	    <small>Upload file .jpg, .png, .mp4</small>
	</div>
	<!-- /.card-box -->

	
	@if(!empty($variations))
	 <template id="unit-template">
        <div class="bg-blue border-20 mt-20 position-relative unit-block">
            <button type="button" class="close-btn" style="position:absolute;top:10px;right:10px;">
                <i class="fa fa-times"></i>
            </button>
            <div class="row">
                <div class="col-12">
                    <div class="card-box">
                        <div class="row justify-content-center">
                            @if(in_array("ID", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>ID*</label>
                                    <input name="variations_id_%%INDEX%%" required>
                                </div>
                            </div>
                            @endif
                            @if(in_array("Price", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>Price*</label>
                                    <input type="number" min="0" name="variations_price_%%INDEX%%" required>
                                </div>
                            </div>
                            @endif
                            @if(in_array("Floor", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>Floor</label>
                                    <input type="number" min="0" name="variations_floor_%%INDEX%%">
                                </div>
                            </div>
                            @endif
                            @if(in_array("Width", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>Width</label>
                                    <input type="number" min="0" name="variations_width_%%INDEX%%">
                                </div>
                            </div>
                            @endif
                            @if(in_array("Length", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>Length</label>
                                    <input type="number" min="0" name="variations_length_%%INDEX%%">
                                </div>
                            </div>
                            @endif
                            @if(in_array("Area", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>Area</label>
                                    <input type="number" min="0" name="variations_area_%%INDEX%%">
                                </div>
                            </div>
                            @endif
                            @if(in_array("Bedroom", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>Bedroom #</label>
                                    <input type="number" min="0" name="variations_bedroom_%%INDEX%%">
                                </div>
                            </div>
                            @endif
                            @if(in_array("Bathroom", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>Bathroom #</label>
                                    <input type="number" min="0" name="variations_bathroom_%%INDEX%%">
                                </div>
                            </div>
                            @endif
                            @if(in_array("Car Parking", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>Car Parking</label>
                                    <input type="number" min="0" name="variations_carParking_%%INDEX%%">
                                </div>
                            </div>
                            @endif
                            @if(in_array("Motor Parking", $variations))
                            <div class="col-md-3">
                                <div class="dash-input-wrapper mb-30">
                                    <label>Motor Parking</label>
                                    <input type="number" min="0" name="variations_motorParking_%%INDEX%%">
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

	<div class="bg-white card-box border-20 mt-40">
		<h4 class="dash-title-three">{{ __('contents.variationHeading') }}</h4>
		<div class="price-div d-none" id="price-div">
			<p>{{ __('contents.startingFrom') }}</p>
			<h5> {{$settings->currency_symbol }} <span id="price-heading"></span> {{ $settings->currency_code }} </h5>
			{{ __('contents.avrPrice') }}
		</div>
		<div class="row align-items-end" id="varitaion_div">
			
	    </div>
	    <div class="d-grid mt-40">
	    	<div class="btn btn-dark btn-lg" id="add-unit" ><i class="fa-regular fa-plus me-2"></i>Add Unit</div>
	    </div>
	     <input type="hidden" name="variation_data" id="variation_data">
	</div>
	@endif
	<!-- /.card-box -->


	<?php $info = json_decode($type->info); ?>
	@if(!empty($info))
	<div class="bg-white card-box border-20 mt-40">
		<h4 class="dash-title-three">{{ __('contents.Pinfo') }}</h4>
		<div class="row align-items-end">
			@if(in_array("Container Truck Access",$info))
			<div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.containerAccess') }}</label>
	            	<input type="number"  min="0" name="info_container_access" value="{{ old('info_container_access') }}" placeholder="Enter the Number of Container">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Rooms",$info))
			<div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.rooms') }}</label>
	            	<input type="number"  min="0" name="info_rooms" value="{{ old('info_rooms') }}" placeholder="Number of Rooms">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Number of Story",$info))
			<div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.storyNumber') }}</label>
	            	<input type="number"  min="0" name="info_story_number" value="{{ old('info_story_number') }}" placeholder="Enter the Number of Story">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Bedrooms",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.bedrooms') }}</label>
	                <input type="number"  min="0" value="{{ old('info_bedrooms') }}" name="info_bedrooms" placeholder="Number of Bedrooms">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Bathrooms",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.bathrooms') }}</label>
	                <input type="number" min="0" value="{{ old('info_bathrooms') }}" name="info_bathrooms" placeholder="Number of Bathrooms">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Living Rooms",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.livingrooms') }}</label>
	                <input type="number" min="0" value="{{ old('info_livingrooms') }}" name="info_livingrooms" placeholder="Number of Living rooms">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Kitchen",$info))
	        <div class="col-md-4">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.kitchen') }}</label>
	                <select name="info_kitchen" class="nice-select">
	                	<option value=" "> {{ __('contents.select') }}</option>
	                	<option>YES</option>
	                	<option>NO</option>
					</select>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Balcony",$info))
	        <div class="col-md-4">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.balcony') }}</label>
	                <select name="info_balcony" class="nice-select">
	                	<option value=" "> {{ __('contents.select') }}</option>
	                	<option>YES</option>
	                	<option>NO</option>
					</select>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Furnished",$info))
	        <div class="col-md-4">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.furnished') }}</label>
	                <select name="info_furnished" class="nice-select">
	                	<option value=" "> {{ __('contents.select') }}</option>
	                	<option>Fully Furnished</option>
	                	<option>Semi Furnished</option>
	                	<option>Unfurnished</option>
					</select>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Car Parking",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.carParking') }}</label>
	                <input type="number" min="0" value="{{ old('info_car_parking') }}" name="info_car_parking" placeholder="Number of Cars">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Motor Parking",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.motorParking') }}</label>
	                <input type="number" min="0" value="{{ old('info_motor_parking') }}" name="info_motor_parking" placeholder="Number of Motors">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Buliding Width (m)",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.bulidingWidth') }}</label>
	                <input type="number" min="0" value="{{ old('info_building_width') }}" name="info_building_width" placeholder="Building Width in Meters">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Buliding Length (m)",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.bulidingLength') }}</label>
	                <input type="number" min="0" value="{{ old('info_building_length') }}" name="info_building_length" placeholder="Building Length in Meters">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Buliding Total Area (sqm)",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.bulidingArea') }}</label>
	                <input type="number" min="0" value="{{ old('info_building_area') }}" name="info_building_area" placeholder="Building Total Area in Meters">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Land Width (m)",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.landWidth') }}</label>
	                <input type="number" min="0" value="{{ old('info_land_width') }}" name="info_land_width" placeholder="Land Width in Meters">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Land Length (m)",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.landLength') }}</label>
	                <input type="number" min="0" value="{{ old('info_land_length') }}" name="info_land_length" placeholder="Land Length in Meters">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Land Total Area (sqm)",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.landArea') }}</label>
	                <input type="number" min="0" value="{{ old('info_land_area') }}" name="info_land_area" placeholder="Land Total Area in Meters">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Land Zone",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.landZone') }}</label>
	                <select name="info_land_zone" class="nice-select">
	                	<option value=" "> {{ __('contents.select') }}</option>
	                	<option>Residential</option>
	                	<option>Commercial</option>
	                	<option>Agriculture</option>
	                	<option>Development</option>
	                	<option>Industrial</option>
					</select>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Access Road",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.accessRoad') }}</label>
	                <select name="info_access_road" class="nice-select">
	                	<option value=" "> {{ __('contents.select') }}</option>
	                	<option>YES</option>
	                	<option>NO</option>
					</select>
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Space Width (m)",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.spaceWidth') }}</label>
	                <input type="number" min="0" value="{{ old('info_space_width') }}" name="info_space_width" placeholder="Space Width in Meters">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Space Length (m)",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.spaceLength') }}</label>
	                <input type="number" min="0" value="{{ old('info_space_length') }}" name="info_space_length" placeholder="Space Length in Meters">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	        @if(in_array("Space Total Area (sqm)",$info))
	        <div class="col-md-6">
	            <div class="dash-input-wrapper mb-30">
	                <label for="">{{ __('contents.spaceArea') }}</label>
	                <input type="number" min="0" value="{{ old('info_space_area') }}" name="info_space_area" placeholder="Space Area in SQM">
	            </div>
	            <!-- /.dash-input-wrapper -->
	        </div>
	        @endif
	    </div>
	</div>
	@endif
	<!-- /.card-box -->

	@if(count($aminites) > 0 && $type->allow_amenities == 'yes' )
	<div class="bg-white card-box border-20 mt-40">
		<h4 class="dash-title-three m0 pb-5">Select Amenities</h4>
		<ul class="style-none d-flex flex-wrap filter-input">
			@foreach($aminites as $aminity)
			<li>
				<input type="checkbox" name="amenities[]" value="{{ $aminity->id }}">
				<label>{{ $aminity->{'title_'.app()->getLocale()} }}</label>
			</li>
			@endforeach
		</ul>
	</div>
	@endif
	<!-- /.card-box -->

	<?php $utilities = json_decode($type->utilities); ?>
	@if(!empty($utilities))
	<div class="bg-white card-box border-20 mt-40">
		<h4 class="dash-title-three">{{ __('contents.PU') }}</h4>
		<div class="row align-items-end">
			@if(in_array("Electricity (phase / Amperes)",$utilities))
			<div class="col-md-12 mb-20">
				<div class="row" style="border: 1px solid #ccc; border-radius: 20px;">
					<div class="col-md-6 mb-10">
					    <div class="dash-input-wrapper ">
					        <label for="">{{ __('contents.Phase') }}</label>
					        <select name="utilities_phase" class="nice-select">
			                	<option value=" "> {{ __('contents.select') }}</option>
			                	<option>1 Ph</option>
			                	<option>3 Ph</option>
							</select>
					    </div>
					    <!-- /.dash-input-wrapper -->
					</div>
					<div class="col-md-6 mb-10">
					    <div class="dash-input-wrapper">
					        <label for="">{{ __('contents.Amperes') }}</label>
					        <div class="position-relative">
					            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">(A)</span>
					            <input
					            	type="number"
					            	step="0.01"
					            	min="0" 
					            	name="utilities_electricity_price"
					            	value="{{ old('utilities_amperes') }}"
					                class="form-control ps-4"
					                style="padding-left: 1.5rem;"
					            >
					        </div>
					    </div>
					    <!-- /.dash-input-wrapper -->
					</div>
				</div>
			</div>
	        @endif

	        @if(in_array("Electricity price (per kWh)",$utilities))
			<div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			        <label for="">{{ __('contents.electricityPrice') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input
			            	type="number"
			            	step="0.01"
			            	min="0" 
			            	name="utilities_electricity_price"
			            	value="{{ old('utilities_electricity_price') }}"
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif

	        @if(in_array("Garbage price (per month)",$utilities))
	        <div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			        <label for="">{{ __('contents.garbagePrice') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input
			            	type="number"
			            	step="0.01"
			            	min="0" 
			            	name="utilities_garbage_price"
			            	value="{{ old('utilities_garbage_price') }}"
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif

	        @if(in_array("Water price (per month)",$utilities))
	        <div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			         <label for="">{{ __('contents.waterPrice') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input
			            	type="number"
			            	step="0.01"
			            	min="0" 
			            	name="utilities_water_price" 
			            	value="{{ old('utilities_water_price') }}"
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif

	        @if(in_array("Internet / Cable Price (per month)",$utilities))
	        <div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			         <label for="">{{ __('contents.cablePrice') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input
			            	type="number"
			            	step="0.01"
			            	min="0" 
			            	name="utilities_cable_price" 
			            	value="{{ old('utilities_cable_price') }}"
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif

	        @if(in_array("Cleaning (per month)",$utilities))
	        <div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			         <label for="">{{ __('contents.cleaningPrice') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input
			            	type="number"
			            	step="0.01"
			            	min="0" 
			            	name="utilities_cleaning_price" 
			            	value="{{ old('utilities_cleaning_price') }}"
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif

	        @if(in_array("Security (per month)",$utilities))
	        <div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			         <label for="">{{ __('contents.securityPrice') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input
			            	type="number"
			            	step="0.01"
			            	min="0" 
			            	name="utilities_security_price" 
			            	value="{{ old('utilities_security_price') }}"
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif

	        @if(in_array("Car / Motor Parking (per month)",$utilities))
	        <div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			         <label for="">{{ __('contents.parkingPrice') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input
			            	type="number"
			            	step="0.01"
			            	min="0" 
			            	name="utilities_parking_price" 
			            	value="{{ old('utilities_parking_price') }}"
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif

	        @if(in_array("Management Fee (per month)",$utilities))
			<div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			        <label for="">{{ __('contents.managementFee') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input 
			                type="number" 
			                step="0.01" 
			                min="0" 
			                name="utilities_management_price" 
			                value="{{ old('utilities_management_price') }}" 
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif
	        @if(in_array("Other",$utilities))
			<div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			        <label for="">{{ __('contents.other') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input 
			                type="number" 
			                step="0.01" 
			                min="0" 
			                name="utilities_other_price" 
			                value="{{ old('utilities_other_price') }}" 
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif
	    </div>
	</div>
	@endif
	<!-- /.card-box -->

	<?php $others = json_decode($type->other_terms); ?>
	@if(!empty($others))
	<div class="bg-white card-box border-20 mt-40">
		<h4 class="dash-title-three">{{ __('contents.otherTerms') }}</h4>
		<div class="row align-items-end">
			@if(in_array("Minimum Deposit",$others))
			<div class="col-md-6">
			    <div class="dash-input-wrapper mb-30">
			        <label for="">{{ __('contents.minimumDeposit') }}</label>
			        <div class="position-relative">
			            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">{{ $settings->currency_symbol }}</span>
			            <input
			            	type="number"
			            	step="0.01"
			            	min="0" 
			            	name="others_minimum_deposit"
			            	value="{{ old('others_minimum_deposit') }}"
			                class="form-control ps-4"
			                style="padding-left: 1.5rem;"
			            >
			        </div>
			    </div>
			    <!-- /.dash-input-wrapper -->
			</div>
	        @endif
	        @if(in_array("Minimal Rental Contract",$others))
		        @if(count($contract_types) > 0)
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.minimumRentalContract') }}*</label>
		                <select name="others_contract_type" class="nice-select">
		                	<option value=" "> Select Contract Period</option>
		                	@foreach($contract_types as $cType)
							<option value="{{ $cType->id }}">{{ $cType->{'title_' . app()->getLocale()} }}</option>
							@endforeach
						</select>
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
	        @endif
	    </div>
	</div>
	@endif
	<!-- /.card-box -->
	
	<div class="button-group d-inline-flex align-items-center mt-30">
		<button type="submit" id="submit-btn" class="dash-btn-two tran3s me-3 disabled">Submit Property</button>
		<a href="{{ route('user.dashboard') }}" class="dash-cancel-btn tran3s">Cancel</a>
	</div>	
</form>
@endsection
@section('script')
<script>
	$(document).ready(function () {
	    let unitIndex = 0;

	    function addUnit() {
		    unitIndex++;
		    let template = $('#unit-template').html();
		    let rendered = template.replaceAll('%%INDEX%%', unitIndex);

		    const $rendered = $(rendered);

		    // Remove close button for the first unit only
		    if (unitIndex === 1) {
		        $rendered.find('.close-btn').remove();
		    }

		    $('#varitaion_div').append($rendered);
		}

	    // Add first unit by default
	    addUnit();

	    $('#add-unit').on('click', function () {
	        addUnit();
	    });

	    $(document).on('click', '.close-btn', function () {
	        $(this).closest('.unit-block').remove();
	    });

	    $('form').on('submit', function (e) {
		    const units = [];
		    let valid = true;

		    $('.unit-block').each(function () {
		        const unit = {};
		        $(this).find('input').each(function () {
		            const name = $(this).attr('name');
		            const value = $(this).val();
		            const key = name.split('_')[1];
		            unit[key] = value;

		            if ((key === 'id' || key === 'price') && !value) {
		                valid = false;
		                $(this).css('border', '1px solid red');
		            } else {
		                $(this).css('border', '');
		            }
		        });
		        units.push(unit);
		    });

		    if (!valid) {
		        e.preventDefault(); // prevent form submission
		        toastr.error("Please fill in all required fields in each unit.");
		        Swal.fire({
		            icon: 'error',
		            title: 'Validation Error',
		            text: 'Please fill in all required fields in each unit.',
		        });
		        return false;
		    }

		    $('#variation_data').val(JSON.stringify(units));
		});
	});
</script>
<script>
    $('.select2').select2({
        width: '100%',
        allowClear: true,
        placeholder: "{{ __('contents.select') }}"
    });

    $('#province').on('change', function () {
        let provinceCode = $(this).val();

        $('#district').empty().append('<option></option>').prop('disabled', true).trigger('change');
        $('#commune').empty().append('<option></option>').prop('disabled', true).trigger('change');
        $('#village').empty().append('<option></option>').prop('disabled', true).trigger('change');
        $('#address').val('');
        $('#latitude, #longitude').val('');

        if (provinceCode) {
            $.ajax({
                url: `{{ route('getDistricts', [':provinceCode']) }}`.replace(':provinceCode', provinceCode),
                type: "GET",
                success: function (res) {
                    $.each(res, function (key, item) {
                        $('#district').append('<option value="' + item.code + '">' + item.name + '</option>');
                    });
                    $('#district').prop('disabled', false).trigger('change');
                }
            });
        }
    });

    $('#district').on('change', function () {
        let districtCode = $(this).val();

        $('#commune').empty().append('<option></option>').prop('disabled', true).trigger('change');
        $('#village').empty().append('<option></option>').prop('disabled', true).trigger('change');
        $('#address').val('');
        $('#latitude, #longitude').val('');

        if (districtCode) {
            $.ajax({
                url: `{{ route('getCommunes', [':districtCode']) }}`.replace(':districtCode', districtCode),
                type: "GET",
                success: function (res) {
                    $.each(res, function (key, item) {
                        $('#commune').append('<option value="' + item.code + '">' + item.name + '</option>');
                    });
                    $('#commune').prop('disabled', false).trigger('change');
                }
            });
        }
    });

    
    $('#commune').on('change', function () {
    	let communeCode = $(this).val();
        const provinceText = $('#province option:selected').text().trim();
        const districtText = $('#district option:selected').text().trim();
        const communeText = $('#commune option:selected').text().trim();

        $('#village').empty().append('<option></option>').prop('disabled', true).trigger('change');

        if (provinceText && districtText && communeText) {
            const partialAddress = `${communeText}, ${districtText}, ${provinceText}, Cambodia`;
            geocodeIfCambodia(partialAddress);
        }
        if (communeCode) {
            $.ajax({
                url: `{{ route('getVillages', [':communeCode']) }}`.replace(':communeCode', communeCode),
                type: "GET",
                success: function (res) {
                    $.each(res, function (key, item) {
                        $('#village').append('<option value="' + item.code + '">' + item.name + '</option>');
                    });
                    $('#village').prop('disabled', false).trigger('change');
                    $('#map-label').removeClass('d-none').show();
                }
            });
        }
    });

    // Handle Village input
    $('#village').on('change', function () {
        const villageText = $('#village option:selected').text().trim();
        const communeText = $('#commune option:selected').text().trim();
        const districtText = $('#district option:selected').text().trim();
        const provinceText = $('#province option:selected').text().trim();
        $('#address').val('');

        if (villageText && communeText && districtText && provinceText) {
            const partialAddress = `${villageText}, ${communeText}, ${districtText}, ${provinceText}, Cambodia`;
            geocodeIfCambodia(partialAddress);
        }
    });

    // Handle Address input
    $('#address').on('blur', function () {
        const addressText = $('#address').val().trim();
        const villageText = $('#village option:selected').text().trim();
        const communeText = $('#commune option:selected').text().trim();
        const districtText = $('#district option:selected').text().trim();
        const provinceText = $('#province option:selected').text().trim();

        if (addressText && communeText && districtText && provinceText) {
            const fullAddress = `${addressText}, ${villageText}, ${communeText}, ${districtText}, ${provinceText}, Cambodia`;
            geocodeIfCambodia(fullAddress);
        }
        $.ajax({
	        url: '/get-average-price',
	        method: 'GET',
	        data: {
	            latitude: $('#latitude').val(),
	            longitude: $('#longitude').val(),
	            type: $('#type').val(),
	        },
	        success: function (response) {
	        	if(response.starting_from == false ){
	        		if(response.average_price > 0){
			        	$('#price').val(response.average_price.toFixed(2));
			        	$('#avrPrice').removeClass('d-none');
	        		}else{
			        	$('#avrPrice').addClass('d-none');
	        		}
	        	}
	        	if(response.starting_from == true ){
	        		if(response.average_price > 0){
			        	$('#price-div').removeClass('d-none');
			        	$('#price-heading').html(response.average_price.toFixed(2));
	        		}else{
	        			$('#price-div').addClass('d-none');
	        		}
	        	}
	        },
	        error: function (err) {
	            console.error(err);
	        }
	    });
        $('#submit-btn').removeClass('disabled').removeAttr('disabled');
    });
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=<?= $settings->map_api_key; ?>&callback=initMap" async defer></script>
<script>
	let map, marker;

	function initMap() {
	    map = new google.maps.Map(document.getElementById('map'), {
	        zoom: 16,
	        center: { lat: 12.533911, lng: 103.453864 }, // Default center
	    });
	        marker = new google.maps.Marker({
	        position: map.getCenter(),
	        map: map,
	        draggable: true
	    });

	    google.maps.event.addListener(marker, 'dragend', function() {
	        const position = marker.getPosition();
	        $('#latitude').val(position.lat());
	        $('#longitude').val(position.lng());
	    });
	}

	function geocodeIfCambodia(address) {
	    const geocoder = new google.maps.Geocoder();
	    geocoder.geocode({ address }, function (results, status) {
	        if (status === 'OK') {
	            const location = results[0].geometry.location;
	            const country = results[0].address_components.find(component => component.types.includes('country'));

	            if (!country || country.short_name !== 'KH') {
	                Swal.fire({
	                    icon: 'error',
	                    title: 'Invalid Location',
	                    text: 'Please select an address from Cambodia.'
	                });
	                return;
	            }

	            map.setZoom(26);
	            map.setCenter(location);
	            marker.setPosition(location);
	            $('#latitude').val(location.lat());
	            $('#longitude').val(location.lng());
	            $('#map').show();
	        } else {
	            Swal.fire({
	                icon: 'error',
	                title: 'Geocoding Error',
	                text: 'Geocoding failed: ' + status
	            });
	        }
	    });
	}
</script>
<script>
	$(document).ready(function () {
	    $("#file-upload").fileinput({
	        showUpload: false, // Disable upload button
	        showRemove: false, // Disable remove button (we handle it with custom theme)
	        showCaption: false, // Hide caption
	        overwriteInitial: false,
	        allowedFileExtensions: ['jpg', 'jpeg', 'png','gif', 'mp4'],
	        previewFileType: 'image',
	        browseClass: 'btn btn-primary w-100 dash-btn-two',
	        browseLabel: 'Upload File',
	    });
	});
</script>
@endsection