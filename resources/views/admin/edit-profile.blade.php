@extends('layouts.admin')
@section('title') {{ __('Account Settings') }} @endsection
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><h4 class="dash-title-three">{{ __('My Profile') }}</h4>
    </div></div>
<div class="dcx-form-content">
<div class="bg-white card-box border-20 dcx-form-section">
    <form method="post" enctype="multipart/form-data" action="{{ route('admin.update-profile') }}">
    	@csrf
        <div class="row">
        	<div class="col-xs-12 col-sm-12 col-md-6">
        		<label for="name">{{ __('Profile Picture') }}</label>
	        	<div class="user-avatar-setting d-flex align-items-center mb-30">
	                <img src="{{ asset('main/images/lazy.svg') }}" data-src='{{ (!empty($admin->profile_picture))? asset("main/images/admin/$admin->profile_picture"): asset("main/images/admin/admin.png") }}' alt="" class="lazy-img user-img">
	                <div class="upload-btn position-relative tran3s ms-4 me-3">
	                    {{ __('Upload new photo') }}
	                    <input type="file" id="uploadImg"  accept="image/*" name="profile_Pic" placeholder="{{ __('Admin Profie Picture') }}">
	                </div>
                    @if(!empty($admin->profile_picture))
                    <button type="button" class="delete-btn tran3s">{{ __('Delete') }}</button>
                    @endif
	            </div>
        	</div>
            <div class="col-xs-12 col-sm-12 col-md-6">
                <div class="dash-input-wrapper mb-20">
                    <label for="name">{{ __('Name') }}</label>
                    <input id="name" type="text" name="name" value="{{ $admin->name }}" placeholder="{{ __('Full Name') }}" required>
                </div>
                <!-- /.dash-input-wrapper -->
            </div>
            <div class="col-xs-12 col-sm-12 col-md-6">
                <div class="dash-input-wrapper mb-20">
                    <label for="email">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" value="{{ $admin->email }}" placeholder="{{ __('Email Address') }}" required>
                </div>
                <!-- /.dash-input-wrapper -->
            </div>
            <div class="col-xs-12 col-sm-12 col-md-6">
                <div class="dash-input-wrapper mb-20">
                    <label for="phone">{{ __('Phone Number') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ $admin->phone }}" placeholder="{{ __('Phone Number') }}" required>
                </div>
                <!-- /.dash-input-wrapper -->
            </div>
            <div class="col-12">
                <div class="dash-input-wrapper mb-20">
                    <label for="password">{{ __('Password') }} <small>{{ __('Leave empty if you do not want to change.') }}</small></label>
                    <input type="password" id="password"  name="password" class="form-control" placeholder="{{ __('Password') }}">
                </div>
                <!-- /.dash-input-wrapper -->
            </div>
        </div>

        <div class="button-group d-inline-flex align-items-center mt-30">
            <button type="submit" class="dash-btn-two tran3s me-3">{{ __('Save') }}</button>
            <a href="{{ route('admin.dashboard') }}" class="dash-cancel-btn tran3s">{{ __('Cancel') }}</a>
        </div>	
    </form>
</div>

</div>
</section>
@endsection
@section('script')
<script>
    $('.delete-btn').click(function(){
        Swal.fire({
          title: @js(__('Are you sure?')),
          text: @js(__('Once you confirm, this action cannot be undone!')),
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: @js(__('Yes, delete!'))
        }).then((result) => {
          if (result.isConfirmed) {
            window.open(`{{ route("admin.delete-profile-pic") }}`,"_self");
          }
        });
    });
</script>
@endsection