@extends('layouts.main')
@section('title') {{ __('contents.contact_page_title') }} @endsection
@section('content')
@php
    $hasSupportEmail = (bool) filter_var($settings->support_email, FILTER_VALIDATE_EMAIL);
    $hasWhatsapp = filter_var($settings->whatsapp_link, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $settings->whatsapp_link);
    $officeAddress = trim(strip_tags($settings->business_address ?? ''));
@endphp
<br>
<!--
		=====================================================
			Contact Us
		=====================================================
		-->
		<div class="contact-us border-top mt-130 xl-mt-100 pt-80 lg-pt-60">
			<div class="container">
                <div class="row">
                    <div class="col-xxl-9 col-xl-8 col-lg-10 m-auto">
                        <div class="title-one text-center wow fadeInUp">
                            <h3>{{ __('Questions? Feel Free to Reach Out Via Message.') }}</h3>
                        </div>
                        <!-- /.title-one -->
                    </div>
                </div>
			</div>
            <div class="address-banner wow fadeInUp mt-60 lg-mt-40">
                <div class="container">
                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-between">
                        @if($hasSupportEmail)
                        <div class="block position-relative z-1 mt-25"><div class="d-xl-flex align-items-center">
                            <div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="{{ asset('main/images/icon/gmail.svg') }}" alt=""></div>
                            <div class="text"><p class="fs-22">{{ __('contents.contact_email_label') }}</p><a href="mailto:{{ $settings->support_email }}" class="tran3s">{{ $settings->support_email }}</a></div>
                        </div></div>
                        @endif
                        @if($officeAddress !== '')
                        <div class="block position-relative skew-line z-1 mt-25"><div class="d-xl-flex align-items-center">
                            <div class="icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-geo-alt text-white fs-4" aria-hidden="true"></i></div>
                            <div class="text"><p class="fs-22">{{ __('contents.address') }}</p><span>{{ $officeAddress }}</span></div>
                        </div></div>
                        @endif
                        @if($hasWhatsapp)
                        <div class="block position-relative z-1 mt-25"><div class="d-xl-flex align-items-center">
                            <div class="icon rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-whatsapp text-white fs-4" aria-hidden="true"></i></div>
                            <div class="text"><p class="fs-22">WhatsApp</p><a href="{{ $settings->whatsapp_link }}" class="tran3s" target="_blank" rel="noopener noreferrer">{{ __('contents.frontend_contact_whatsapp') }}</a></div>
                        </div></div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- /.address-banner -->

            <div class="bg-blue mt-150 xl-mt-120 md-mt-80">
                <div class="row">
                    <div class="col-xl-7 col-lg-6">
                        <div class="form-style-one wow fadeInUp">
                            @if($hasSupportEmail)
                            <form method="post" action="{{ route('main.submit-contact') }}" >
                            	@csrf
                                <h3>{{ __('Send Message') }}</h3>
                                <div class="messages">@if($errors->any())<ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif</div>
                                <div class="row controls">
                                    <div class="col-12">
                                        <div class="input-group-meta form-group mb-30">
                                            <label for="contact-name">{{ __('Name*') }}</label>
                                            <input type="text" id="contact-name" placeholder="{{ __('Your Name*') }}" name="name" value="{{ old('name') }}" maxlength="255" autocomplete="name" required="required" data-error="Name is required.">
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group-meta form-group mb-40">
                                            <label for="contact-email">{{ __('Email*') }}</label>
                                            <input type="email" id="contact-email" placeholder="{{ __('Email Address*') }}" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required="required" data-error="Valid email is required.">
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-group-meta form-group mb-35">
                                            <textarea placeholder="{{ __('Your message*') }}" name="message" maxlength="10000" required="required" data-error="Please,leave us a message.">{{ old('message') }}</textarea>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                    <div class="col-12"><button class="btn-nine text-uppercase rounded-3 fw-normal w-100">{{ __('Send Message') }}</button></div>
                                </div>
                            </form>
                            @else
                            <p role="status">{{ __('contents.frontend_contact_unavailable') }}</p>
                            @endif
                        </div> <!-- /.form-style-one -->
                    </div>
                    <div class="col-xl-5 col-lg-6 d-flex order-lg-first">
                        <div class="contact-map-banner w-100">
                            <div class="gmap_canvas h-100 w-100">
                                @if($officeAddress !== '')<iframe class="gmap_iframe h-100 w-100" title="{{ __('contents.address') }}" loading="lazy" src="https://maps.google.com/maps?q={{ rawurlencode($officeAddress) }}&amp;output=embed"></iframe>@endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		</div>
		<!-- /.contact-us -->

@endsection
