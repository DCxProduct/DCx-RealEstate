@extends('layouts.admin')
@section('title') {{ __('Roles & Permissions') }} @endsection
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><h4><i class="fa-regular fa-plus"></i>{{ __('Add New Role') }}</h4></div><a class="btn-one mb-3 float-start" href="{{ route('admin.manage-roles') }}"><i class="fa-regular fa-arrow-left"></i>{{ __('Back') }}</a></div>
<div class="dcx-form-content">
{{-- <div class="row justify-content-end"> --}}

<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			
			<form method="post" action="{{ route('admin.insert-role') }}">
				@csrf
				<div class="row">
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>{{ __('Role:') }}</label>
							<input class="form-control" value="{{ old('role') }}"  name="role" required>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">

							@include('admin.partials.permission-matrix', ['selectedPermissions' => old('permissions', [])])
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
                                @adminRoute('admin.insert-role')
                                    <button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> {{ __('Add Role') }}</button>
                                @endadminRoute
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>

</div>
</section>
@endsection
