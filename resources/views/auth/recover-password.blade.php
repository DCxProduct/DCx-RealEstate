@extends('layouts.main')
@section('title') {{ __('contents.recoverPass') }} @endsection
@section('content')
<div class="contact-us border-top mt-130">
    <div class="bg-blue">
        <div class="row">
            <div class="col-xl-7 col-lg-6">
                <div class="form-style-one wow fadeInUp">
                    <form method="post" action="{{ route('auth.recover-password') }}">
                    	@csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <h3>{{ __('contents.recoverPass') }}</h3>
                        <div class="messages"></div>
                        <div class="row controls">
                            <div class="col-12">
                                <div class="input-group-meta form-group mb-40">
                                    <label for="">{{ __('contents.newPass') }}*</label>
                                    <input type="password" value="{{ old('password') }}" placeholder="New Password*" name="password" required="required">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group-meta form-group mb-40">
                                    <label for="">{{ __('contents.confirmNewPass') }}*</label>
                                    <input type="password" value="{{ old('confirm_password') }}" placeholder="Confirm New Password*" name="password_confirmation" required="required">
                                </div>
                            </div>
                            <div class="col-12"><button class="btn-nine text-uppercase rounded-3 fw-normal w-100">{{ __('contents.update') }}</button></div>
                        </div>
                    </form>
                </div> <!-- /.form-style-one -->
            </div>
            <div class="col-xl-5 col-lg-6 d-flex order-lg-first">
                <div class="contact-map-banner w-100">
                    <div class="gmap_canvas h-100 w-100" style='background-image: url("{{ asset('main/images/media/img_59.jpg')  }}") ; background-size: cover; background-position: center center;'>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection