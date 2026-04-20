@extends('layouts.main')
@section('title') {{ $property->{'title_'.app()->getLocale()} }} @endsection
@section('style')
<style>
	.ad{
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
                            <h3>Make <span>Appointment<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/title_shape_02.svg') }}" alt="" class="lazy-img"></span></h3>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <p class="sub-heading">{{ __('contents.propertiesT') }}</p>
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
		<div class="property-listing-eight">
            <div class="row gx-0">
                <div class="col-md-12">
                    <div class="bg-light pl-40 pr-40 pt-35 pb-60">
                        <div class="row">
    <div class="col-md-9">
        @php
            $gallery = getMediaByType($property->id, 'image');

            // 🟢 THE FIX: Reorder gallery to prioritize the "Caught" cover image
            $cover = $property->thumbnail;
            if ($cover && in_array($cover, $gallery)) {
                $gallery = array_diff($gallery, [$cover]); // Remove from old spot
                array_unshift($gallery, $cover);           // Push to index 0
                $gallery = array_values($gallery);         // Re-index for safety
            }

            // Determine display image (Priority: Thumbnail -> First Gallery -> Default)
            $display_img = !empty($gallery[0]) 
                ? asset("uploads/media/$gallery[0]") 
                : asset('uploads/Type/default.png');

            $province = \App\Models\Province::where('code',$property->province)->first();
            $district = \App\Models\District::where('code',$property->district)->first();
            $commune = \App\Models\Commune::where('code',$property->commune)->first();
            $village = !empty($property->village) 
                ? \App\Models\Village::where('code',$property->village)->first() 
                : null;

            // Safe address building to prevent crashes
            $address = $property->address;
            if($village){
                $address .= " , " . ($village->{'name_'.app()->getLocale()} ?? '');
            }
            $address .= ", " . ($commune->{'name_'.app()->getLocale()} ?? '') . 
                        ", " . ($district->{'name_'.app()->getLocale()} ?? '') . 
                        ", " . ($province->{'name_'.app()->getLocale()} ?? '') . ", Cambodia";

            $type = \App\Models\Property_Type::find($property->property_type);
            $info = !empty($property->Info) ? json_decode($property->Info, true) : [];
        @endphp

        <div class="listing-card-seven border-20 p-20 mb-35 wow fadeInUp">
            <div class="d-flex flex-wrap layout-one">
                {{-- 🟢 Correctly displays the "caught" cover image --}}
                <div class="img-gallery position-relative border-20 overflow-hidden" style="background-image: url('{{ $display_img }}');">
                    <a href="{{ route('main.add-wishlist',[$property->id,'property']) }}" class="fav-btn tran3s"><i class="fa-light fa-heart"></i></a>
                    <div class="img-slider-btn">
                        {{ count($gallery) }} <i class="fa-regular fa-image"></i>
                        @foreach($gallery as $m)
                            <a href='{{ asset("uploads/media/$m") }}' class="d-block" data-fancybox="img-appointment-{{ $property->id }}" data-caption="{{ $property->{'title_'.app()->getLocale()} }}"></a>
                        @endforeach
                    </div>
                </div>
                
                <div class="property-info">
                    <div class="tag border-20 fw-500 sale">{{ $type->{'title_'.app()->getLocale()} ?? 'Property' }}</div>
                    <div class="address fs-16 mt-20"><i class="bi bi-geo-alt"></i> {{ $address }}</div>
                    <br>
                    <a href="{{ route('main.view-property',$property->slug) }}" class="title tran3s mb-15">
                        {{ (mb_strlen($property->{'title_'.app()->getLocale()}, 'UTF-8') > 50) 
                            ? mb_substr($property->{'title_'.app()->getLocale()}, 0, 50, 'UTF-8') . "..." 
                            : $property->{'title_'.app()->getLocale()} 
                        }}
                    </a>
                    
                    {{-- ... existing bedroom/bathroom info block ... --}}
                    <div class="feature2 fs-16 color-dark mt-20 mb-30 pb-5">
                        @if(!empty($info['bedrooms']) || !empty($info["bathrooms"]) || !empty($info["car_parking"]))
                            <ul class="style-none d-flex flex-wrap align-items-center justify-content-between">
                                @if(!empty($info['bedrooms']))
                                    <li class="d-flex align-items-center mt-15">
                                        <img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_05.svg') }}" alt="" class="lazy-img icon me-2">
                                        <span class="fs-16">{{ $info['bedrooms'] }} bed</span>
                                    </li>
                                @endif
                                @if(!empty($info['bathrooms']))
                                    <li class="d-flex align-items-center mt-15">
                                        <img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_06.svg') }}" alt="" class="lazy-img icon me-2">
                                        <span class="fs-16">{{ $info['bathrooms'] }} bath</span>
                                    </li>
                                @endif
                                @if(!empty($info['car_parking']))
                                    <li class="d-flex align-items-center mt-15">
                                        <i class="fa-regular fa-car icon me-2"></i>
                                        <span class="fs-16">{{ $info['car_parking'] }} Parking</span>
                                    </li>
                                @endif
                            </ul>
                        @endif
                    </div>

                    <div class="pl-footer d-flex align-items-center justify-content-between">
                        <strong class="price fw-500 color-dark sm w-auto m0">
                            {{ $settings->currency_symbol." ".number_format($property->price)." ".$settings->currency_code }}
                        </strong>
                        <a href="{{ route('main.view-property',$property->slug) }}" class="btn-four rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        {{-- ... rest of your Appointment Form code ... --}}
                                <div class="form-style-one wow fadeInUp">
		                            <form method="post" action="{{ route('main.make-appointment') }}">
		                            	@csrf
                                        <input type="hidden" name="property" value="{{ $property->id }}">
		                                <div class="row controls">
		                                	<h4>Make Appointment</h4>
		                                	<div class="col-md-6">
		                                        <div class="input-group-meta form-group mb-30">
		                                            <label for="">Date of Visit*</label>
		                                            <input id="date" type="text" placeholder="Date*" name="date" required="required">
		                                            <i  class="fa-regular fa-calendar fa-2x" id="date-icon" style="cursor:pointer; position: absolute; right:10px; top: 40px; "></i>
		                                        </div>
		                                    </div>
		                                    <div class="col-md-6">
		                                        <div class="input-group-meta form-group mb-30">
		                                            <label for="">Visit Time*</label>
		                                            <input id="time" type="text" placeholder="Time*" name="time" required="required">
		                                            <i class="fa-regular fa-clock fa-2x" id="time-icon" style="cursor:pointer; position: absolute; right:10px; top: 40px; "></i>
		                                        </div>
		                                    </div>
		                                    <div class="col-12">
		                                        <div class="input-group-meta form-group mb-35">
		                                        	<label for="">Your Message to Landlord*</label>
		                                            <textarea placeholder="Your message*" name="message" required="required" ></textarea>
		                                        </div>
		                                    </div>
                                            @if(!(auth()->user()))
		                                    <h4>How can they contact you?</h4>
		                                    <div class="col-md-6">
		                                        <div class="input-group-meta form-group mb-30">
		                                            <label for="">First Name*</label>
		                                            <input type="text" placeholder="First Name*" name="first_name" required="required" >
		                                        </div>
		                                    </div>
		                                    <div class="col-md-6">
		                                        <div class="input-group-meta form-group mb-30">
		                                            <label for="">Last Name*</label>
		                                            <input type="text" placeholder="Last Name*" name="last_name" required="required" >
		                                        </div>
		                                    </div>
		                                    <div class="col-md-6">
		                                        <div class="input-group-meta form-group mb-30">
		                                            <label for="">Contact Number*</label><br>
		                                            <input type="tel" placeholder="Phone Number*" id="tel" name="contact" required="required" style="width:100%;" >
		                                        </div>
		                                    </div>
		                                    <div class="col-md-6">
		                                        <div class="input-group-meta form-group mb-30">
		                                            <label for="">Email*</label>
		                                            <input type="text" placeholder="Email*" name="email" required="required" >
		                                        </div>
		                                    </div>
                                            @endif
		                                    <br><hr><br>
		                                    @php
                                            if($property->user_type == 'admin'){
                                                $prop_user = \App\Models\Admin::findorfail($property->user_id);
                                                $image = (!empty($prop_user->profile_picture))? asset("main/images/admin/$prop_user->profile_picture"): asset("main/images/admin/admin.png");
                                            }else{
    		                                    $prop_user = \App\Models\User::findorfail($property->user_id);
    		                                    $image = (!empty($prop_user->profile_picture))? asset("main/images/user/$prop_user->profile_picture"): asset("main/images/user/user.png");
                                            }
		                                    @endphp
		                                    <h4>Will be sent to:</h4>
                                            <div class="col-12 col-md-8 col-lg-6 mb-10">
                                                <div class="d-flex align-items-center p-3" style="border:2px solid black; border-radius: 20px;">
                                                    
                                                    <!-- Avatar -->
                                                    <div style='flex:0 0 80px; height:80px; width:80px; border-radius: 50%; background-image: url("{{ $image }}"); background-repeat: no-repeat; background-size: cover;'>
                                                    </div>
                                                    
                                                    <!-- User Info -->
                                                    <div class="ms-3 flex-grow-1 text-truncate">
                                                        <h5 class="mb-1 text-truncate" style="max-width: 100%;">{{ $prop_user->name }}</h5>
                                                        
                                                        @if(!empty($prop_user->email))
                                                        <div class="text-truncate" style="max-width: 100%;">
                                                            <a style="font-size: 16px;" href="mailto:{{ $prop_user->email }}">{{ $prop_user->email }}</a>
                                                        </div>
                                                        @endif
                                                        
                                                        @if(!empty($prop_user->phone))
                                                        <div class="text-truncate" style="max-width: 100%; font-size: 16px;">
                                                            <a href="tel:{{ $prop_user->phone }}">{{ $prop_user->phone }}</a>
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

		                                    {{-- <div class="col-10 col-md-6 col-lg-4 mx-md-5 mx-4 my-3">
		                                    	<div class="row" style="border:2px solid black; border-radius: 20px;">
		                                    		<div class="col-4" style='height:100px; width: 100px; border-radius: 50%; background-image: url("{{ $image  }}"); background-repeat: no-repeat; background-size: cover; '>
		                                    		</div>
		                                    		<div class="col-7">
		                                    			<h4>{{ $prop_user->name}}</h4>
		                                    			@if(!empty($prop_user->email))
		                                    			<a href="mailto:{{ $prop_user->email}}">{{ $prop_user->email}}</a>
		                                    			@endif
		                                    			@if(!empty($prop_user->phone))
		                                    			<a href="tel:{{ $prop_user->phone}}">{{ $prop_user->phone}}</a>
		                                    			@endif
		                                    		</div>
		                                    	</div>
		                                    </div> --}}
		                                    <br>
		                                    <div class="col-12"><button class="btn-nine text-uppercase rounded-3 fw-normal w-100">Submit</button></div>
                                            <br>
		                                </div>
		                            </form>
		                        </div>
                            </div>
                            <div class="mt-3 mt-md-0 col-md-3 service-details">
                                <div class="service-sidebar" style="margin-top: -44px;">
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
<script>
	$('#date').datetimepicker({
        format: 'd/m/Y', // only date format
        timepicker: false,
        minDate: (function(){
            let tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            return tomorrow;
        })()
    });

    //$('#time').datetimepicker({
    //    format: 'h:i A', // 12-hour format with AM/PM
    //    datepicker: false,
    //    ampm: true // enable AM/PM
    //});
    if ($('#time').data('xdsoft_datetimepicker')) {
    $('#time').datetimepicker('destroy');
    }

    $('#time').datetimepicker({
    datepicker: false,
    format: 'g:i A',     // ✅ correct 12-hour + AM/PM
    step: 60,
    validateOnBlur: false
    });

</script>
<script type="text/javascript">
    var input = document.querySelector("#tel");
    var iti = window.intlTelInput(input, {
        initialCountry: "kh",        // Cambodia
        onlyCountries: ["kh"],       // Restrict to Cambodia
        nationalMode: false,         // Always show +855
        formatOnDisplay: true,
        separateDialCode: false,
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/18.1.1/js/utils.js"
    });

    // Allowed total length for Cambodian numbers (including country code)
    const maxLength = 12; // e.g., +855xxxxxxxx

    // Restrict input as the user types
    input.addEventListener("input", function () {
        let value = input.value.replace(/\D/g, ""); // Remove non-digits
        if (value.startsWith("855")) {
            value = "+" + value;
        } else if (!value.startsWith("+855")) {
            value = "+855" + value; // Force +855
        }

        // Enforce max length
        if (value.length > maxLength + 1) { // + sign is extra
            value = value.slice(0, maxLength + 1);
        }

        input.value = value;
    });
</script>
@endsection