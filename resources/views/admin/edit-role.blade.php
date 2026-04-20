@extends('layouts.admin')
@section('title') Roles & Permissions @endsection
@section('style')
<style>
	.iconpicker-popover.popover.fade.in.bottom{
		opacity: 1 !important;
	}
	.select2-selection.select2-selection--multiple{
		height: 150px !important;
	}
	.select2-selection--multiple .select2-selection__rendered{
		height: 150px !important;
		overflow-y: auto !important;
	}
</style>
@endsection
@section('content')
<div class="row justify-content-end">
	<div class="col-md-4">
		<a class="btn-one float-end mb-3" href="{{ route('admin.manage-roles') }}"><i class="fa-regular fa-plus"></i> Manage Roles</a>
	</div>
</div>
<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-plus"></i>Edit Role</h4><hr>
			<form method="post" action="{{ route('admin.update-role') }}">
				@csrf
				<input type="hidden" name="id" value="{{ $role->id }}">
				<div class="row">
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Role:</label>
							<input class="form-control" value="{{ $role->role }}"  name="role" required>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Permissions:</label>
							<select name="permissions[]" id="permissions" class="select2" multiple>
							    <option value=" " disabled> {{ __('contents.select') }}</option>
							    <option value="Manage Users" <?= (in_array("Manage Users", $permissions))?'selected':''; ?>>Manage Users</option>
							    <option value="Manage Subscriptions" <?= (in_array("Manage Subscriptions", $permissions))?'selected':''; ?>>Manage Subscriptions</option>
							    <option value="Manage Plans" <?= (in_array("Manage Plans", $permissions))?'selected':''; ?>>Manage Plans</option>
							    <option value="Manage Rentals" <?= (in_array("Manage Rentals", $permissions))?'selected':''; ?>>Manage Rentals</option>
							    <option value="Manage Other Rentals" <?= (in_array("Manage Other Rentals", $permissions))?'selected':''; ?>>Manage Other Rentals</option>
							    <option value="Manage Aminities" <?= (in_array("Manage Aminities", $permissions))?'selected':''; ?>>Manage Aminities</option>
							    <option value="Manage Property Types" <?= (in_array("Manage Property Types", $permissions))?'selected':''; ?>>Manage Proeprty Types</option>
							    <option value="Manage Rental Type" <?= (in_array("Manage Rental Type", $permissions))?'selected':''; ?>>Manage Rental Type</option>
							    <option value="Manage Contract Types" <?= (in_array("Manage Contract Types", $permissions))?'selected':''; ?>>Manage Contract Types</option>
							    <option value="Manage Downloads" <?= (in_array("Manage Downloads", $permissions))?'selected':''; ?>>Manage Downloads</option>
							    <option value="Manage Affiliates" <?= (in_array("Manage Affiliates", $permissions))?'selected':''; ?>>Manage Affiliates</option>
							    <option value="Manage Settings" <?= (in_array("Manage Settings", $permissions))?'selected':''; ?>>Manage Settings</option>
							    <option value="Manage Localization" <?= (in_array("Manage Localization", $permissions))?'selected':''; ?>>Manage Localization</option>
							    <option value="Manage Roles & Permissions" <?= (in_array("Manage Roles & Permissions", $permissions))?'selected':''; ?>>Manage Roles & Permissions</option>
							    {{-- <option value="Manage Pages" <?= (in_array("Manage Pages", $permissions))?'selected':''; ?>>Manage Pages</option> --}}
								<option value="Manage Payments" <?= (in_array("Manage Payments", $permissions)) ? 'selected' : ''; ?>>Manage Payments</option>
							    <option value="Manage Provinces" <?= (in_array("Manage Provinces", $permissions))?'selected':''; ?>>Manage Provinces</option>
							    <option value="Manage Districts" <?= (in_array("Manage Districts", $permissions))?'selected':''; ?>>Manage Districts</option>
							    <option value="Manage Communes" <?= (in_array("Manage Communes", $permissions))?'selected':''; ?>>Manage Communes</option>
							    <option value="Manage Villages" <?= (in_array("Manage Villages", $permissions))?'selected':''; ?>>Manage Villages</option>
							    <option value="Manage Testimonials" <?= (in_array("Manage Testimonials", $permissions))?'selected':''; ?>>Manage Testimonials</option>
							    <option value="Manage Admins" <?= (in_array("Manage Admins", $permissions))?'selected':''; ?>>Manage Admins</option>
							</select>

						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> Update Role</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
	$('.select2').select2({
        width: '100%',
        allowClear: false,
        placeholder: "{{ __('contents.select') }}"
    });
</script>
@endsection