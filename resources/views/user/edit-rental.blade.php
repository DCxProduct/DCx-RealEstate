@extends('layouts.user')
@section('title') {{ __('contents.editRental') }} @endsection
@section('style')
<style>
    #map { height: 400px; width: 100%; display: none; }
    .dash-btn-two.disabled {
        opacity: 0.6;
        pointer-events: none;
        cursor: no-drop;
    }
    .btn.icon-center {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .form-step { display: none; }
    .form-step.active { display: block; }
    #formProgress { background-color: #1d3a8c !important; }
    .switch.btn-lg { min-width: 100% !important; }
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
    .close-btn:hover { background-color: #333; }
    .file-preview-frame {
		box-sizing: border-box;
		border: 1px solid #ddd;
		border-radius: 12px; /* Rounded Corners */
		box-shadow: 0 2px 5px rgba(0,0,0,0.05); /* Soft Shadow */
		transition: all 0.3s ease;
		margin: 8px;
		padding: 0;
		overflow: hidden;
		background: #fff;
	}
	.file-preview-frame:hover {
		box-shadow: 0 5px 15px rgba(0,0,0,0.1);
		transform: translateY(-2px); /* Lift up slightly */
	}
	.file-preview-frame.cover-is-selected {
		border: 2px solid #28a745 !important;
		background-color: #f0fff4;
	}
	.file-thumbnail-footer {
		background: #fff;
		padding: 10px;
		border-top: 1px solid #f8f9fa;
	}
	.file-detail-caption {
		font-size: 11px;
		color: #999;
		margin-bottom: 6px;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	.cover-selector-btn {
		cursor: pointer;
		display: block;
		width: 100%;
		padding: 6px 10px;
		margin-bottom: 8px;
		border-radius: 50px; 
		border: 1px solid #e0e0e0;
		background-color: #f8f9fa;
		color: #666;
		font-size: 12px;
		font-weight: 600;
		text-align: center;
		transition: all 0.2s ease;
	}
	.cover-selector-btn:hover {
		background-color: #e2e6ea;
		border-color: #ccc;
	}
	.cover-selector-btn i { margin-right: 5px; }
	.cover-selector-btn.active {
		background-color: #28a745;
		border-color: #28a745;
		color: white;
		box-shadow: 0 2px 6px rgba(40, 167, 69, 0.4);
	}
	.file-preview-thumbnails {
		display: flex !important;
		flex-wrap: wrap !important;
		justify-content: flex-start !important; 
		align-items: flex-start !important;
	}
	.file-preview {
		text-align: left !important;
	}
	.file-preview-frame {
		width: 260px; 
	}
</style>
@endsection
@section('content')
@php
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

$varitaions = json_decode($type->variations);
$info = json_decode($type->info);
$utilities = json_decode($type->utilities);
$others = json_decode($type->other_terms);
@endphp
<h2 class="main-title d-block d-lg-none">{{ __('contents.newRental') }}</h2>
<form method="post" enctype="multipart/form-data"  action="{{ route('user.update-rental') }}">
	@csrf
	<!-- Progress Bar -->
    <div class="progress mb-4">
        <div class="progress-bar" id="formProgress" role="progressbar" 
             style="width: 0%;" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
	<input type="hidden" name="rental" value="{{ $property->id }}">

	<!-- STEP 1: Address & Location -->
    <div class="form-step active">
		<div class="bg-white card-box border-20">
			<h4 class="dash-title-three">Address & Location</h4>
			<input type="hidden" name="latitude" id="latitude" value="{{ $property->latitude }}">
			<input type="hidden" name="longitude" id="longitude" value="{{$property->longitude}}" >
			<div class="row">
		        <div class="col-md-6 notranslate">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.province') }}*</label>
		                <select name="province" id="province" class="select2" required data-erorr="{{ __('contents.province') }} is required">
		                	<option value=" "disabled> {{ __('contents.selectProvince') }}</option>
		                	@foreach($provinces as $p)
							<option value="{{ $p->code }}" <?= ($property->province == $p->code)?'selected':''; ?> ><span class="notranslate">{{ $p->{'name_'.app()->getLocale() } }}</span></option>
							@endforeach
						</select>
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        <div class="col-md-6 notranslate">
		            <div class="dash-input-wrapper mb-30" id="district_div">
		                <label for="">{{ __('contents.district') }}*</label>
		                <select name="district" id="district" class="select2" required data-erorr="{{ __('contents.district') }} is required">
		                	<option value=" " disabled> {{ __('contents.select') }}</option>
		                	@foreach($districts as $d)
							<option value="{{ $d->code }}" <?= ($property->district == $d->code)?'selected':''; ?> ><span class="notranslate">{{ $d->{'name_'.app()->getLocale() } }}</span></option>
							@endforeach
						</select>
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        <div class="col-md-6 notranslate">
		            <div class="dash-input-wrapper mb-30" id="commune_div">
		                <label for="">{{ __('contents.commune') }}*</label>
		                <select name="commune" id="commune" class="select2" required data-erorr="{{ __('contents.commune') }} is required">
		                	<option value=" " disabled> {{ __('contents.select') }}</option>
		                	@foreach($communes as $c)
							<option value="{{ $c->code }}" <?= ($property->commune == $c->code)?'selected':''; ?> ><span class="notranslate">{{ $c->{'name_'.app()->getLocale() } }}</span></option>
							@endforeach
						</select>
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        <div class="col-md-6 notranslate">
		            <div class="dash-input-wrapper mb-30" id="village_div">
		                <label for="">{{ __('contents.village') }}</label>
		                <select name="village" id="village" class="select2">
		                	<option value=" " disabled> {{ __('contents.select') }}</option>
		                	@foreach($villages as $v)
							<option value="{{ $v->code }}" <?= ($property->village == $v->code)?'selected':''; ?> ><span class="notranslate">{{ $v->{'name_'.app()->getLocale() } }}</span></option>
							@endforeach
						</select>
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
				<div class="col-md-6 notranslate">
					<div class="dash-input-wrapper mb-25">
						<label for="street">Street</label>
						<input type="text" name="street" value="{{ old('street', $property->street) }}" id="street" placeholder="145/A, Ranchview">
					</div>
				</div>

				<div class="col-md-6 notranslate">
					<div class="dash-input-wrapper mb-25">
						<label for="home">Home</label>
						<input type="text" name="home" value="{{ old('home', $property->home) }}" id="home" placeholder="145/A, Ranchview">
					</div>
				</div>
				<div class="col-12">
		            <div class="dash-input-wrapper mb-25">
		                <label for="">Address*</label>
		                <input type="text" name="address" value="{{ $property->address }}" id="address" placeholder="145/A, Ranchview" required data-error="Address is Required">
		            </div>
		        </div>
			</div>
			<br>
			<label id="map-label" >Drag and Drop the Marker to Select the Location:</label>
			<div id="map"></div>
			<div class="grid">
                <button type="button" class="btn-two btn-block w-100 next-step mt-3">Next</button>
            </div>
		</div>
		<!-- /.card-box -->
	</div>

	<!-- STEP 2: Overview -->
    <div class="form-step">
		<div class="bg-white card-box border-20 mt-40">
		    <h4 class="dash-title-three">{{ __('contents.overview') }}</h4>
		    <div class="dash-input-wrapper mb-30">
		        <label for="">{{ __('contents.propTitleEN') }}*</label>
		        <input type="text" name="title" value="{{ $property->title_en }}"  placeholder="Your Property Name" required>
		    </div>
		    <!-- /.dash-input-wrapper -->
		    <div class="dash-input-wrapper mb-30">
		        <label for="">{{ __('contents.descEN') }}</label>
		        <textarea name="description" class="size-lg" placeholder="Write about property...">{!! $property->description_en !!}</textarea>
		    </div>
		    <!-- /.dash-input-wrapper -->
		    <div class="row align-items-end">
		    	<input type="hidden" name="property_type" id="type" value="{{ $type->id }}">
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
						<label for="">Price*<span class="d-none" id="avrPrice"><br><small>{{ __('contents.avrPrice') }}</small></span></label>
		                <input  name="price" id="price" type="number" min="0.01" step="0.01" placeholder="Your Price" value="{{ $property->price }}" required>
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
						<label for="">Contact No.*</label>
		                <input  name="contact" type="tel" value="{{ $property->contact }}" placeholder="Your Contact Number." required>
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		    </div>
		    <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-two w-100 next-step mt-3">Next</button>
                </div>
            </div>
		</div>
	</div>

	<!-- /.card-box -->
	<div class="form-step">
		@if(!empty($property->gallery))
			@php
			$gallery = json_decode($property->gallery);
			$imgs = getMediaByType($property->id,'image');
			$videos = getMediaByType($property->id,'video');
			@endphp
		@endif
		<div class="bg-white card-box border-20 mt-40">
			<h4 class="dash-title-three">Photo</h4>
			@php
				$previewFiles = [];
				$previewConfig = [];
				$currentCover = '';
				if(isset($property)) {
					$existingImgs = getMediaByType($property->id, 'image'); 
					$currentCover = $property->cover_image ?? $property->thumbnail ?? ($existingImgs[0] ?? '');
					if (!empty($existingImgs)) {
						foreach ($existingImgs as $img) {
							$previewFiles[] = asset("uploads/media/$img");
							$previewConfig[] = [
								'caption' => $img,
								'key'     => $img, 
								'downloadUrl' => asset("uploads/media/$img"),
							];
						}
					}
				}
			@endphp

			{{-- 2. HIDDEN INPUTS --}}
			{{-- This input holds the filename of the selected cover image --}}
			<input type="hidden" name="cover_image" id="cover_image_input" value="{{ $currentCover }}">

			{{-- 3. FILE INPUT --}}
			<input type="file" id="file-upload" name="gallery[]" multiple />

			<small>Upload file .jpg, .png</small>

			{{-- 4. ERROR MESSAGE --}}
			<p id="file-error-msg" class="text-danger mt-2 fw-500" style="font-size: 0.9rem;">
				* Please select at least 5 images to continue.
			</p>

			{{-- 5. NAVIGATION BUTTONS --}}
			@if(!empty($variations) || !empty($info) || (isset($aminites) && count($aminites) > 0 && isset($type) && $type->allow_amenities == 'yes') || !empty($utilities) || !empty($others) )
			<div class="row">
				<div class="col-md-6">
					<button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
				</div>
				<div class="col-md-6">
					{{-- ADDED ID HERE: btn-next-photo --}}
					<button type="button" id="btn-next-photo" class="btn btn-two w-100 next-step mt-3" disabled>Next</button>
				</div>
			</div>
			@else
			<div class="row">
				<div class="col-md-6">
					<button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
				</div>
				<div class="col-md-6">
					{{-- ADDED ID HERE TOO --}}
					<button type="submit" id="btn-submit-photo" class="btn btn-two w-100 mt-3" disabled>Submit</button>
				</div>
			</div>
			@endif
		</div>
		<!-- /.card-box -->
	</div>

	@if(!empty($varitaions))
	<div class="form-step">
		 <template id="unit-template">
	        <div class="bg-blue border-20 mt-20 position-relative unit-block">
	            <button type="button" class="close-btn" style="position:absolute;top:10px;right:10px;">
	                <i class="fa fa-times"></i>
	            </button>
	            <div class="row">
	                <div class="col-12">
	                    <div class="card-box">
	                        <div class="row justify-content-center">
	                            @if(in_array("ID", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>ID*</label>
	                                    <input name="variations_id_%%INDEX%%" required>
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Price", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Price*</label>
	                                    <input type="number" min="0" name="variations_price_%%INDEX%%" required>
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Floor", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Floor</label>
	                                    <input type="number" min="0" name="variations_floor_%%INDEX%%">
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Width", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Width</label>
	                                    <input type="number" min="0" name="variations_width_%%INDEX%%">
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Length", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Length</label>
	                                    <input type="number" min="0" name="variations_length_%%INDEX%%">
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Area", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Area</label>
	                                    <input type="number" min="0" name="variations_area_%%INDEX%%">
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Bedroom", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Bedroom #</label>
	                                    <input type="number" min="0" name="variations_bedroom_%%INDEX%%">
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Bathroom", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Bathroom #</label>
	                                    <input type="number" min="0" name="variations_bathroom_%%INDEX%%">
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Car Parking", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Car Parking</label>
	                                    <input type="number" min="0" name="variations_carParking_%%INDEX%%">
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Motor Parking", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Motor Parking</label>
	                                    <input type="number" min="0" name="variations_motorParking_%%INDEX%%">
	                                </div>
	                            </div>
	                            @endif
	                            @if(in_array("Availability", $varitaions))
	                            <div class="col-md-3">
	                                <div class="dash-input-wrapper mb-30">
	                                    <label>Availability</label>
										<center>
											<input data-size="lg" name="variations_Availability_%%INDEX%%" value="active" type="checkbox" data-toggle="switchbutton" data-onlabel="<i class='fa-regular fa-check text-white'></i> Yes" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> No">
										</center>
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
		    @if(!empty($info) || (count($aminites) > 0 && $type->allow_amenities == 'yes') || !empty($utilities) || !empty($others) )
            <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-two w-100 next-step mt-3">Next</button>
                </div>
            </div>
            @else
            <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-two w-100 mt-3">Submit</button>
                </div>
            </div>
            @endif
		</div>
	</div>
	@endif

	@if(!empty($info))
	<div class="form-step">
		<div class="bg-white card-box border-20 mt-40">
			<h4 class="dash-title-three">{{ __('contents.Pinfo') }}</h4>
			<div class="row align-items-end">
				@if(in_array("Container Truck Access",$info))
				<div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.containerAccess') }}</label>
		            	<input type="number"  min="0" name="info_container_access" value="{{ !empty($prop_info->container_access)?$prop_info->container_access:'' }}" placeholder="Enter the Number of Container">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		        @if(in_array("Rooms",$info))
				<div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.rooms') }}</label>
		            	<input type="number"  min="0" name="info_rooms" value="{{ !empty($prop_info->rooms)?$prop_info->rooms:'' }}" placeholder="Number of Rooms">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
				@if(in_array("Number of Story",$info))
				<div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.storyNumber') }}</label>
		            	<input type="number"  min="0" name="info_story_number" value="{{ !empty($prop_info->story_number)?$prop_info->story_number:'' }}" placeholder="Enter the Number of Story">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		        @if(in_array("Bedrooms",$info))
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.bedrooms') }}</label>
		                <input type="number"  min="0" value="{{ !empty($prop_info->bedrooms)?$prop_info->bedrooms:'' }}" name="info_bedrooms" placeholder="Number of Bedrooms">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		        @if(in_array("Bathrooms",$info))
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.bathrooms') }}</label>
		                <input type="number" min="0" value="{{ !empty($prop_info->bathrooms)?$prop_info->bathrooms:'' }}" name="info_bathrooms" placeholder="Number of Bathrooms">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		        @if(in_array("Living Rooms",$info))
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.livingrooms') }}</label>
		                <input type="number" min="0" value="{{ !empty($prop_info->livingrooms)?$prop_info->livingrooms:'' }}"  name="info_livingrooms" placeholder="Number of Living rooms">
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
		                	<option <?= (!empty($prop_info->kitchen) && $prop_info->kitchen == 'YES')?'selected':'';?> >YES</option>
		                	<option <?= (!empty($prop_info->kitchen) && $prop_info->kitchen == 'NO')?'selected':'';?> >NO</option>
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
		                	<option <?= (!empty($prop_info->balcony) && $prop_info->balcony == 'YES')?'selected':'';?> >YES</option>
		                	<option <?= (!empty($prop_info->balcony) && $prop_info->balcony == 'NO')?'selected':'';?> >NO</option>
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
		                	<option <?= (!empty($prop_info->furnished) && $prop_info->furnished == 'Fully Furnished')?'selected':'';?> >Fully Furnished</option>
		                	<option <?= (!empty($prop_info->furnished) && $prop_info->furnished == 'Semi Furnished')?'selected':'';?> >Semi Furnished</option>
		                	<option <?= (!empty($prop_info->furnished) && $prop_info->furnished == 'Unfurnished')?'selected':'';?> >Unfurnished</option>
						</select>
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		        @if(in_array("Car Parking",$info))
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.carParking') }}</label>
		                <input type="number" min="0" value="{{ !empty($prop_info->car_parking)?$prop_info->car_parking:'' }}" name="info_car_parking" placeholder="Number of Cars">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		        @if(in_array("Motor Parking",$info))
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.motorParking') }}</label>
		                <input type="number" min="0" value="{{ !empty($prop_info->motor_parking)?$prop_info->motor_parking:'' }}" name="info_motor_parking" placeholder="Number of Motors">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		      	@if(in_array("Buliding Width (m)",$info))
				<div class="col-md-6">
					<div class="dash-input-wrapper mb-30">
						<label for="edit_building_width">{{ __('contents.bulidingWidth') }}</label>
						<input type="number" min="0" step="0.01" 
							id="edit_building_width" 
							value="{{ !empty($prop_info->building_width) ? $prop_info->building_width : '' }}" 
							name="info_building_width" 
							placeholder="Building Width in Meters">
					</div>
				</div>
				@endif

				@if(in_array("Buliding Length (m)",$info))
				<div class="col-md-6">
					<div class="dash-input-wrapper mb-30">
						<label for="edit_building_length">{{ __('contents.bulidingLength') }}</label>
						<input type="number" min="0" step="0.01" 
							id="edit_building_length" 
							value="{{ !empty($prop_info->building_length) ? $prop_info->building_length : '' }}" 
							name="info_building_length" 
							placeholder="Building Length in Meters">
					</div>
				</div>
				@endif

				@if(in_array("Buliding Total Area (sqm)",$info))
				<div class="col-md-6">
					<div class="dash-input-wrapper mb-30">
						<label for="edit_building_area">{{ __('contents.bulidingArea') }}</label>
						<input type="number" min="0" step="0.01" 
							id="edit_building_area" 
							value="{{ !empty($prop_info->building_area) ? $prop_info->building_area : '' }}" 
							name="info_building_area" 
							placeholder="Building Total Area in Meters">
					</div>
				</div>
				@endif
		       	@if(in_array("Land Width (m)",$info))
				<div class="col-md-6">
					<div class="dash-input-wrapper mb-30">
						<label for="edit_land_width">{{ __('contents.landWidth') }}</label>
						<input type="number" min="0" step="0.01" 
							id="edit_land_width" 
							value="{{ !empty($prop_info->land_width) ? $prop_info->land_width : '' }}" 
							name="info_land_width" 
							placeholder="Land Width in Meters">
					</div>
					</div>
				@endif

				@if(in_array("Land Length (m)",$info))
				<div class="col-md-6">
					<div class="dash-input-wrapper mb-30">
						<label for="edit_land_length">{{ __('contents.landLength') }}</label>
						<input type="number" min="0" step="0.01" 
							id="edit_land_length" 
							value="{{ !empty($prop_info->land_length) ? $prop_info->land_length : '' }}" 
							name="info_land_length" 
							placeholder="Land Length in Meters">
					</div>
					</div>
				@endif

				@if(in_array("Land Total Area (sqm)",$info))
				<div class="col-md-6">
					<div class="dash-input-wrapper mb-30">
						<label for="edit_land_area">{{ __('contents.landArea') }}</label>
						<input type="number" min="0" step="0.01" 
							id="edit_land_area" 
							value="{{ !empty($prop_info->land_area) ? $prop_info->land_area : '' }}" 
							name="info_land_area" 
							placeholder="Land Total Area in Meters">
					</div>
					</div>
				@endif
		        @if(in_array("Land Zone",$info))
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.landZone') }}</label>
		                <select name="info_land_zone" class="nice-select">
		                	<option value=" "> {{ __('contents.select') }}</option>
		                	<option <?= (!empty($prop_info->land_zone) && $prop_info->land_zone == 'Residential')?'selected':'';?> >Residential</option>
		                	<option <?= (!empty($prop_info->land_zone) && $prop_info->land_zone == 'Commercial')?'selected':'';?> >Commercial</option>
		                	<option <?= (!empty($prop_info->land_zone) && $prop_info->land_zone == 'Agriculture')?'selected':'';?> >Agriculture</option>
		                	<option <?= (!empty($prop_info->land_zone) && $prop_info->land_zone == 'Development')?'selected':'';?> >Development</option>
		                	<option <?= (!empty($prop_info->land_zone) && $prop_info->land_zone == 'Industrial')?'selected':'';?> >Industrial</option>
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
		                	<option <?= (!empty($prop_info->access_road) &&  $prop_info->access_road == 'YES')?'selected':'';?> >YES</option>
		                	<option <?= (!empty($prop_info->access_road) &&  $prop_info->access_road == 'NO')?'selected':'';?> >NO</option>
						</select>
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		        @if(in_array("Space Width (m)",$info))
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.spaceWidth') }}</label>
		                <input type="number" min="0" value="{{ !empty($prop_info->space_width)?$prop_info->space_width:'' }}" name="info_space_width" placeholder="Space Width in Meters">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		        @if(in_array("Space Length (m)",$info))
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.spaceLength') }}</label>
		                <input type="number" min="0" value="{{ !empty($prop_info->space_length)?$prop_info->space_length:'' }}" name="info_space_length" placeholder="Space Length in Meters">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		        @if(in_array("Space Total Area (sqm)",$info))
		        <div class="col-md-6">
		            <div class="dash-input-wrapper mb-30">
		                <label for="">{{ __('contents.spaceArea') }}</label>
		                <input type="number" min="0" value="{{ !empty($prop_info->space_area)?$prop_info->space_area:'' }}" name="info_space_area" placeholder="Space Area in SQM">
		            </div>
		            <!-- /.dash-input-wrapper -->
		        </div>
		        @endif
		    </div>
		    @if((count($aminites) > 0 && $type->allow_amenities == 'yes') || !empty($utilities) || !empty($others) )
            <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-two w-100 next-step mt-3">Next</button>
                </div>
            </div>
            @else
            <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-two w-100 mt-3">Submit</button>
                </div>
            </div>
            @endif
		</div>
	</div>
	@endif
	<!-- /.card-box -->

	@if(count($aminites) > 0 && $type->allow_amenities == 'yes' )
	<div class="form-step">
		<div class="bg-white card-box border-20 mt-40">
			<h4 class="dash-title-three m0 pb-5">Select Amenities</h4>
			<ul class="style-none d-flex flex-wrap filter-input">
				@php 
				if(!empty($property->amenities)){
					$as = json_decode($property->amenities);
				}else{
					$as = [];
				}
				@endphp
				@foreach($aminites as $aminity)
				<li>
					<input type="checkbox" name="amenities[]" value="{{ $aminity->id }}" <?= (in_array($aminity->id, $as))?'checked':''; ?>  >
					<label>{{ $aminity->{'title_'.app()->getLocale()} }}</label>
				</li>
				@endforeach
			</ul>
			@if(!empty($utilities) || !empty($others) )
            <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-two w-100 next-step mt-3">Next</button>
                </div>
            </div>
            @else
            <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-two w-100 mt-3">Submit</button>
                </div>
            </div>
            @endif
		</div>
	</div>
	@endif
	<!-- /.card-box -->

	@if(!empty($utilities))
	<div class="form-step">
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
				                	<option <?= (!empty($prop_utilites->phase) && $prop_utilites->phase == '1 Ph' )?'selected':''; ?> >1 Ph</option>
				                	<option <?= (!empty($prop_utilites->phase) && $prop_utilites->phase == '3 Ph' )?'selected':''; ?> >3 Ph</option>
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
						            	name="utilities_amperes"
						            	value="{{ !empty($prop_utilites->amperes)?$prop_utilites->amperes:'' }}"
						                class="form-control ps-1"
						                style="padding-left: 3rem !important;"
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
				            	value="{{ !empty($prop_utilites->electricity_price)?$prop_utilites->electricity_price:'' }}"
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
				            	value="{{ !empty($prop_utilites->garbage_price)?$prop_utilites->garbage_price:'' }}"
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
				            	value="{{ !empty($prop_utilites->water_price) ? $prop_utilites->water_price : '' }}"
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
				            	value="{{ !empty($prop_utilites->cable_price)?$prop_utilites->cable_price:'' }}"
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
				            	value="{{ !empty($prop_utilites->cleaning_price)?$prop_utilites->cleaning_price:'' }}"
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
				            	value="{{ !empty($prop_utilites->security_price)?$prop_utilites->security_price:'' }}"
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
				            	value="{{ !empty($prop_utilites->parking_price)?$prop_utilites->parking_price:'' }}"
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
				                value="{{ !empty($prop_utilites->management_price)?$prop_utilites->management_price:'' }}" 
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
				                value="{{ !empty($prop_utilites->other_price)?$prop_utilites->other_price:'' }}" 
				                class="form-control ps-4"
				                style="padding-left: 1.5rem;"
				            >
				        </div>
				    </div>
				    <!-- /.dash-input-wrapper -->
				</div>
		        @endif
		    </div>
		    @if(!empty($others) )
            <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-two w-100 next-step mt-3">Next</button>
                </div>
            </div>
            @else
            <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-two w-100 mt-3">Submit</button>
                </div>
            </div>
            @endif
		</div>
	</div>
	@endif
	<!-- /.card-box -->

	@if(!empty($others))
	<div class="form-step">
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
				            	value="{{ !empty($prop_others->minimum_deposit)?$prop_others->minimum_deposit:'' }}"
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
			                <label for="">{{ __('contents.minimumRentalContract') }}</label>
			                <select name="others_contract_type" class="nice-select">
			                	<option value=" "> Select Contract Period</option>
			                	@foreach($contract_types as $cType)
								<option value="{{ $cType->id }}" <?= (!empty($prop_others->contract_type) && $prop_others->contract_type == $cType->id)?'selected':''; ?> >{{ $cType->{'title_' . app()->getLocale()} }}</option>
								@endforeach
							</select>
			            </div>
			            <!-- /.dash-input-wrapper -->
			        </div>
			        @endif
		        @endif
		    </div>
		    <div class="row">
                <div class="col-md-6">
                    <button type="button" class="btn btn-one w-100 prev-step mt-3">Previous</button>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-two w-100 mt-3">Submit</button>
                </div>
            </div>
		</div>
	</div>
	@endif
	<!-- /.card-box -->
	
</form>
@endsection
@section('script')
<script>
	document.addEventListener("DOMContentLoaded", function() {
        let steps = document.querySelectorAll(".form-step");
        let nextBtns = document.querySelectorAll(".next-step");
        let prevBtns = document.querySelectorAll(".prev-step");
        let progressBar = document.getElementById("formProgress");
        let currentStep = 0;

        function showStep(step) {
            steps.forEach((s, index) => {
                s.classList.toggle("active", index === step);
            });
            if(progressBar) {
                progressBar.style.width = ((step+1) / steps.length) * 100 + "%";
            }
        }

        nextBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                let currentFormStep = steps[currentStep];
                let requiredFields = currentFormStep.querySelectorAll("[required]");
                let allValid = true;

                requiredFields.forEach(field => {
                    let value = field.value;
                    if (!value || value.trim() === "") {
                        // get custom error if defined
                        let message = field.getAttribute("data-error");

                        if (!message) {
                            // fallback: get the label text for this field
                            let label = currentFormStep.querySelector(`label[for="${field.id}"]`);
                            let labelText = label ? label.innerText : "This field";
                            message = `${labelText} &nbsp;is required`;
                        }

                        toastr.error(message);

                        // if it's a select2, auto-open so user sees it
                        if ($(field).hasClass("select2")) {
                            $(field).select2("open");
                        }

                        allValid = false;
                    }
                });

                if (allValid && currentStep < steps.length - 1) {
                    currentStep++;
                    showStep(currentStep);
                }
            });
        });



        prevBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                if(currentStep > 0) {
                    currentStep--;
                    showStep(currentStep);
                }
            });
        });

        showStep(currentStep);
    });
</script>
<script>
	let existingUnits = @json($variationData);
    let unitIndex = 0;

    function addUnit(data = {}) {
        unitIndex++;
        let template = $('#unit-template').html();
        let rendered = template.replaceAll('%%INDEX%%', unitIndex);
        let $unit = $(rendered);
        // Pre-fill inputs if data is passed
        if (unitIndex === 1) {
		   $unit.find('.close-btn').remove();
		}
		Object.keys(data).forEach(function (key) {
		    let $input = $unit.find(`[name="variations_${key}_${unitIndex}"]`);
		    
		    if ($input.attr('type') === 'checkbox') {
		        if (data[key] === 'active' || data[key] === true || data[key] === 1) {
		            $input.prop('checked', true);
		        } else {
		            $input.prop('checked', false);
		        }
		    } else {
		        $input.val(data[key]);
		    }
		});

        $('#varitaion_div').append($unit);
    }

    $(document).ready(function () {
        // Load existing units
        if (typeof existingUnits !== 'undefined' && existingUnits.length) {
            existingUnits.forEach(function (unit) {
                addUnit(unit);
            });
        } else {
            addUnit(); // Add empty unit by default
        }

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
				    const key = name.split('_')[1];

				    if ($(this).attr('type') === 'checkbox') {
				        unit[key] = $(this).is(':checked') ? 'active' : 'inactive';
				    } else {
				        unit[key] = $(this).val();
				    }

				    // Required validation
				    if ((key.toLowerCase() === 'id' || key.toLowerCase() === 'price') && !unit[key]) {
				        valid = false;
				        $(this).css('border', '1px solid red');
				    } else {
				        $(this).css('border', '');
				    }
				});

                units.push(unit);
            });

            if (!valid) {
                e.preventDefault();
                Swal.fire({
                    title: "Missing Info",
                    text: "Please fill in all required fields (ID and Price).",
                    icon: "error"
                });
                return false;
            }

            $('#variation_data').val(JSON.stringify(units));
        });
    });
</script>

<script>
    /*$('.select2').select2({
        width: '100%',
        allowClear: true,
        placeholder: "{{ __('contents.select') }}"
    });*/
    $('.select2').select2({
        width: '100%',
        allowClear: true,
        placeholder: "{{ __('contents.select') }}"
    }).each(function() {
        // 1. Add 'translate="no"' to the Select2 container on the page
        $(this).next('.select2-container').attr('translate', 'no');
        
        // 2. Add 'translate="no"' to the actual dropdown menu when it opens
        // This is the most critical step for the options list
    }).on('select2:open', function() {
        $('.select2-dropdown').attr('translate', 'no');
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
                         $('#district').append('<option value="' + item.code + '"><span class="notranslate">' + item.name + '</span></option>');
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
                        $('#commune').append('<option value="' + item.code + '"><span class="notranslate">' + item.name + '</span></option>');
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
                        $('#village').append('<option value="' + item.code + '"><span class="notranslate">' + item.name + '</span></option>');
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
	    const lat = parseFloat($('#latitude').val()) || 12.533911;
	    const lng = parseFloat($('#longitude').val()) || 103.453864;
	    const center = { lat, lng };

	    map = new google.maps.Map(document.getElementById('map'), {
	        zoom: 28,
	        center: center
	    });

	    marker = new google.maps.Marker({
	        position: center,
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

	/*$('#refresh-map').click(function() {
		$('#map-label').removeClass('d-none').show();
		$('#submit-btn').removeClass('disabled').removeAttr('disabled');
	    const address = $('#address').val().trim();
	    const city = $('#city').val().trim();
	    const state = $('#state').val().trim();

	    if (!address) {
	        Swal.fire({
	            icon: 'error',
	            title: 'Validation Error',
	            text: 'Address is empty'
	        });
	        return;
	    }
	    if (!city) {
	        Swal.fire({
	            icon: 'error',
	            title: 'Validation Error',
	            text: 'City is empty'
	        });
	        return;
	    }
	    if (!state) {
	        Swal.fire({
	            icon: 'error',
	            title: 'Validation Error',
	            text: 'State is empty'
	        });
	        return;
	    }

	    const fullAddress = `${address}, ${city}, ${state}`;
	    geocodeAddress(fullAddress);
	});*/
</script>
<script>
    $(document).ready(function() {
        $("#file-upload").fileinput({
            theme: 'fa5', 
            showUpload: false,
            showRemove: false,
            showCaption: false,
            overwriteInitial: false, 
            allowedFileExtensions: ['jpg', 'jpeg', 'png', 'gif'],
            previewFileType: 'image',
            browseClass: 'btn btn-primary w-100 dash-btn-two',
            browseLabel: 'Upload File',
            layoutTemplates: {
                footer: '<div class="file-thumbnail-footer">\n' +
                        '    <div class="file-detail-caption" title="{caption}">{caption}</div>\n' +
                        '    <div class="text-center mt-2">\n' +
                        '       <input type="radio" name="cover_radio" class="d-none cover-radio-input" value="{caption}">\n' +
                        '       <div class="cover-selector-btn" onclick="selectCover(this)">\n' +
                        '           <i class="fa-regular fa-image"></i> Set as Cover\n' +
                        '       </div>\n' +
                        '    </div>\n' +
                        '    {actions}\n' +
                        '</div>'
            },
            initialPreview: [
                <?php
                if(!empty($property->gallery)){
                    foreach($gallery as $g){ 
                ?>
                "<?= asset("uploads/media/$g"); ?>",
                <?php }  } ?>
            ],
            initialPreviewAsData: true,
            initialPreviewFileType: 'image',
            initialPreviewConfig: [
                <?php
                if(!empty($property->gallery)){
                    foreach($imgs as $img){
                ?>
                {
                    caption: "<?= basename($img); ?>",
                    key: "<?= basename($img); ?>", 
                    url: "<?= route('user.deleteFile'); ?>", // Server Delete Route
                    extra: { 
                        _token:'<?= csrf_token(); ?>',
                        property_id: <?= $property->id; ?>,
                        file_name: "<?= basename($img); ?>"
                    }
                },
                <?php } } ?>
            ],
            deleteUrl: "<?= route('user.deleteFile'); ?>",
        });
        window.selectCover = function(element) {
            $('.cover-selector-btn').removeClass('active').html('<i class="fa-regular fa-image"></i> Set as Cover');
            $('.file-preview-frame').removeClass('cover-is-selected');
            var $btn = $(element);
            $btn.addClass('active').html('<i class="fa-solid fa-check-circle"></i> Cover Image');
            var $frame = $btn.closest('.file-preview-frame');
            $frame.addClass('cover-is-selected');
            var $radio = $frame.find('.cover-radio-input');
            $radio.prop('checked', true);
            $('#cover_image_input').val($radio.val());
        };
        function validateImageCount() {
			let unique = new Set();
			$('.file-preview-frame').each(function () {
				const cap = $(this).find('.file-detail-caption').attr('title')
						|| $(this).find('.file-detail-caption').text();
				if ($(this).hasClass('file-preview-deleted')) return;
				if (cap && cap.trim() !== '') unique.add(cap.trim());
			});
			const totalCount = unique.size;
			const $nextBtn = $('#btn-next-photo');
			const $submitBtn = $('#btn-submit-photo');
			const $errorMsg = $('#file-error-msg');
			const MIN = 5;
			if (totalCount >= MIN) {
				$nextBtn.prop('disabled', false).removeClass('disabled');
				$submitBtn.prop('disabled', false).removeClass('disabled');
				$errorMsg
					.removeClass('text-danger')
					.addClass('text-success')
					.html('<i class="fa fa-check"></i> ' + totalCount + ' images ready.');
			} else {
				$nextBtn.prop('disabled', true).addClass('disabled');
				$submitBtn.prop('disabled', true).addClass('disabled');
				const need = MIN - totalCount;
				$errorMsg
					.removeClass('text-success')
					.addClass('text-danger')
					.html('* Please upload ' + need + ' more image' + (need > 1 ? 's' : '') +
						'. (Current: ' + totalCount + ')');
			}
		}
        setTimeout(function(){
            validateImageCount(); 
            var currentCover = $('#cover_image_input').val();
            if(currentCover){
                $('.cover-radio-input').each(function(){
                    if($(this).val() == currentCover){
                        window.selectCover($(this).siblings('.cover-selector-btn')[0]);
                    }
                });
            } else {
                var $firstBtn = $('.cover-selector-btn').first();
                if ($firstBtn.length) { window.selectCover($firstBtn[0]); }
            }
        }, 500);
        $('#file-upload').on('fileloaded filebatchselected fileuploaded filedeleted filesuccessremove', function () {
			setTimeout(validateImageCount, 200);
		});
        $('#file-upload').on('filedeleted', function(event, key, jqXHR, data) {
            toastr.success("File deleted from gallery");
            setTimeout(validateImageCount, 100); 
        });
        $('#file-upload').on('filepredelete', function(event, key, jqXHR, data) {
            const remainingFiles = $('.file-preview-frame').length;
            if (remainingFiles <= 1) { 
                toastr.error("The gallery must contain at least one file.");
                return new Promise((resolve, reject) => { reject(); });
            }
        });
    });
</script>

<script>
    // --- AREA CALCULATOR (Preserved from your code) ---
    $(document).ready(function() {
        const $bWidth = $('#edit_building_width');
        const $bLength = $('#edit_building_length');
        const $bArea = $('#edit_building_area');

        const $lWidth = $('#edit_land_width');
        const $lLength = $('#edit_land_length');
        const $lArea = $('#edit_land_area');

        function calculateAreas() {
            let bw = parseFloat($bWidth.val()) || 0;
            let bl = parseFloat($bLength.val()) || 0;
            if (bw > 0 && bl > 0) {
                $bArea.val((bw * bl).toFixed(2));
            } else {
                $bArea.val(''); 
            }

            let lw = parseFloat($lWidth.val()) || 0;
            let ll = parseFloat($lLength.val()) || 0;
            if (lw > 0 && ll > 0) {
                $lArea.val((lw * ll).toFixed(2));
            } else {
                $lArea.val('');
            }
        }

        function validateDimensions() {
            let bw = parseFloat($bWidth.val()) || 0;
            let bl = parseFloat($bLength.val()) || 0;
            let lw = parseFloat($lWidth.val()) || 0;
            let ll = parseFloat($lLength.val()) || 0;

            if (lw > 0 && bw > 0 && lw < bw) {
                toastr.error("Land Width cannot be smaller than Building Width!");
                $lWidth.val(''); 
                $lArea.val('');  
            }

            if (ll > 0 && bl > 0 && ll < bl) {
                toastr.error("Land Length cannot be smaller than Building Length!");
                $lLength.val(''); 
                $lArea.val('');  
            }
        }

        $('#edit_building_width, #edit_building_length, #edit_land_width, #edit_land_length').on('input', function() {
            calculateAreas();
        });

        $('#edit_land_width, #edit_land_length, #edit_building_width, #edit_building_length').on('change', function() {
            validateDimensions();
            calculateAreas();
        });
    });
</script>
<script>
    $(document).ready(function() {
        // --- 1. SELECT ELEMENTS (Using 'edit_' IDs) ---
        const $bWidth = $('#edit_building_width');
        const $bLength = $('#edit_building_length');
        const $bArea = $('#edit_building_area');

        const $lWidth = $('#edit_land_width');
        const $lLength = $('#edit_land_length');
        const $lArea = $('#edit_land_area');
        function calculateAreas() {
            let bw = parseFloat($bWidth.val()) || 0;
            let bl = parseFloat($bLength.val()) || 0;
            if (bw > 0 && bl > 0) {
                $bArea.val((bw * bl).toFixed(2));
            } else {
                $bArea.val(''); 
            }

            // Land Area
            let lw = parseFloat($lWidth.val()) || 0;
            let ll = parseFloat($lLength.val()) || 0;
            if (lw > 0 && ll > 0) {
                $lArea.val((lw * ll).toFixed(2));
            } else {
                $lArea.val('');
            }
        }

        function validateDimensions() {
            let bw = parseFloat($bWidth.val()) || 0;
            let bl = parseFloat($bLength.val()) || 0;
            let lw = parseFloat($lWidth.val()) || 0;
            let ll = parseFloat($lLength.val()) || 0;

            if (lw > 0 && bw > 0) {
                if (lw < bw) {
                    toastr.error("Land Width cannot be smaller than Building Width!");
                    $lWidth.val(''); 
                    $lArea.val('');  
                }
            }

            if (ll > 0 && bl > 0) {
                if (ll < bl) {
                    toastr.error("Land Length cannot be smaller than Building Length!");
                    $lLength.val(''); 
                    $lArea.val('');  
                }
            }
        }
        $('#edit_building_width, #edit_building_length, #edit_land_width, #edit_land_length').on('input', function() {
            calculateAreas();
        });
        $('#edit_land_width, #edit_land_length, #edit_building_width, #edit_building_length').on('change', function() {
            validateDimensions();
            calculateAreas();
        });
    });
</script>
@endsection