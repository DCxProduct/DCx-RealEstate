@extends('layouts.admin')
@section('title') Account Settings @endsection
@section('content')
<div class="bg-white card-box border-20">
    <h4 class="dash-title-three">My Profile</h4>
    <form method="post" enctype="multipart/form-data" action="{{ route('admin.update-profile') }}">
    	@csrf
        <div class="row">
        	<div class="col-xs-12 col-sm-12 col-md-6">
        		<label for="name">Profile Picture</label>
	        	<div class="user-avatar-setting d-flex align-items-center mb-30">
	                <img src="{{ asset('main/images/lazy.svg') }}" data-src='{{ (!empty($admin->profile_picture))? asset("main/images/admin/$admin->profile_picture"): asset("main/images/admin/admin.png") }}' alt="" class="lazy-img user-img">
	                <div class="upload-btn position-relative tran3s ms-4 me-3">
	                    Upload new photo
	                    <input type="file" id="uploadImg"  accept="image/*" name="profile_Pic" placeholder="Admin Profie Picture">
	                </div>
                    @if(!empty($admin->profile_picture))
                    <button type="button" class="delete-btn tran3s">Delete</button>
                    @endif
	            </div>
        	</div>
            <div class="col-xs-12 col-sm-12 col-md-6">
                <div class="dash-input-wrapper mb-20">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" value="{{ $admin->name }}" placeholder="Full Name" required>
                </div>
                <!-- /.dash-input-wrapper -->
            </div>
            <div class="col-xs-12 col-sm-12 col-md-6">
                <div class="dash-input-wrapper mb-20">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ $admin->email }}" placeholder="Email Address" required>
                </div>
                <!-- /.dash-input-wrapper -->
            </div>
            <div class="col-xs-12 col-sm-12 col-md-6">
                <div class="dash-input-wrapper mb-20">
                    <label for="phone">Phone Number</label>
                    <input id="phone" type="tel" name="phone" value="{{ $admin->phone }}" placeholder="Phone Number" required>
                </div>
                <!-- /.dash-input-wrapper -->
            </div>
            <div class="col-12">
                <div class="dash-input-wrapper mb-20">
                    <label for="password">Password <small>Leave empty if you do not want to change.</small></label>
                    <input type="password" id="password"  name="password" class="form-control" placeholder="Password">
                </div>
                <!-- /.dash-input-wrapper -->
            </div>
        </div>

        <div class="button-group d-inline-flex align-items-center mt-30">
            <button type="submit" class="dash-btn-two tran3s me-3">Save</button>
            <a href="{{ route('admin.dashboard') }}" class="dash-cancel-btn tran3s">Cancel</a>
        </div>	
    </form>
</div>
@endsection
@section('script')
<script>
    $('.delete-btn').click(function(){
        Swal.fire({
          title: "Are you sure?",
          text: "Once you confirm, this action cannot be undone!",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes, delete!"
        }).then((result) => {
          if (result.isConfirmed) {
            window.open(`{{ route("admin.delete-profile-pic") }}`,"_self");
          }
        });
    });
</script>
@endsection