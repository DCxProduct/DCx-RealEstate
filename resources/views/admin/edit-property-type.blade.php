@extends('layouts.admin')
@section('title') Edit Property Type @endsection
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
<div class="row">
	<div class="row mb-5 justify-content-end">
		<div class="col-md-4">
			<div class="d-grid">
				<a class="btn btn-two" href="{{ route('admin.manage-property-type') }}"><i class="fa-regular fa-plus"></i> Add Property Type</a>
			</div>
		</div>
	</div>
	<div class="col-md-12 mt-5 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-plus"></i>Edit Property Type</h4><hr>
			<form enctype="multipart/form-data" method="post" action="{{ route('admin.update-property-type') }}">
				@csrf
				<input type="hidden" name="id" value="{{ $type->id }}">
				<div class="row">
					<div class="col-md-12 mt-5 mb-5 ">
						<div class="form-group">
							<label>Title:</label>
							<input class="form-control" name="title" value="{{ $type->{'title_'.app()->getLocale()} }}" required>
						</div>
					</div>
					<div class="col-md-6 mt-5 mb-5 ">
						<div class="form-group">
							<label>Icon:</label>
							<input class="form-control icon"   value="{{ $type->icon }}"  name="icon" required>
						</div>
					</div>
					<div class="col-md-2 mt-5 mb-5 ">
						<div class="form-group">
							<label>Status:</label><br>
							<center>
								<input name="status" value="active" type="checkbox" data-toggle="switchbutton" data-onlabel="<i class='fa-regular fa-check text-white'></i> Active" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> Inactive" {{ ($type->status == 'active') ? 'checked':'' }} >
							</center>
						</div>
					</div>
					<div class="col-md-4 mt-5 mb-5">
						<div class="form-group">
							<label>Allow Amenities:</label><br>
							<select name="allow_amenities" class="select2">
                	<option value=" " disabled> {{ __('contents.select') }}</option>
                	<option value="yes" <?= ($type->allow_amenities == 'yes') ? 'selected':''; ?> >YES</option>
                	<option value="no" <?= ($type->allow_amenities == 'no') ? 'selected':''; ?> >NO</option>
							</select>
						</div>
					</div>
					<div class="col-md-6 mt-5 mb-5">
						<div class="form-group">
							<label>Image:</label>
							<input type="file" class="form-control" name="image">
						</div>
					</div>
					<div class="col-md-6">
						@php
						if(!empty($type->image)){
							$image = $type->image;
						}else{
							$image = "default.png";
						}
						@endphp
						<img src='{{ asset("uploads/Type/$image") }}' class="img-fluid">
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Feilds for Property Information:</label>
							<select name="info[]" id="info" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
			         	<option value="Container Truck Access" <?= (in_array("Container Truck Access", $info))?'selected':''; ?> >{{ __('contents.containerAccess') }}</option>
			         	<option value="Rooms" <?= (in_array("Rooms", $info))?'selected':''; ?> >{{ __('contents.rooms') }}</option>
								<option value="Number of Story" <?= (in_array("Number of Story", $info))?'selected':''; ?> >{{ __('contents.storyNumber') }}</option>
								<option value="Bedrooms" <?= (in_array("Bedrooms", $info))?'selected':''; ?> >{{ __('contents.bedrooms') }}</option>
								<option value="Bathrooms"  <?= (in_array("Bathrooms", $info))?'selected':''; ?> >{{ __('contents.bathrooms') }}</option>
								<option value="Living Rooms"  <?= (in_array("Living Rooms", $info))?'selected':''; ?> >{{ __('contents.livingrooms') }}</option>
								<option value="Kitchen" <?= (in_array("Kitchen", $info))?'selected':''; ?>  >{{ __('contents.kitchen') }}</option>
								<option value="Balcony"  <?= (in_array("Balcony", $info))?'selected':''; ?> >{{ __('contents.balcony') }}</option>
								<option value="Furnished" <?= (in_array("Furnished", $info))?'selected':''; ?>  >{{ __('contents.furnished') }}</option>
								<option value="Car Parking" <?= (in_array("Car Parking", $info))?'selected':''; ?>  >{{ __('contents.carParking') }}</option>
								<option value="Motor Parking" <?= (in_array("Motor Parking", $info))?'selected':''; ?>  >{{ __('contents.motorParking') }}</option>
								<option value="Buliding Width (m)" <?= (in_array("Buliding Width (m)", $info))?'selected':''; ?> >{{ __('contents.bulidingWidth') }}</option>
								<option value="Buliding Length (m)" <?= (in_array("Buliding Length (m)", $info))?'selected':''; ?> >{{ __('contents.bulidingLength') }}</option>
								<option value="Buliding Total Area (sqm)" <?= (in_array("Buliding Total Area (sqm)", $info))?'selected':''; ?> >{{ __('contents.bulidingArea') }}</option>
								<option value="Land Width (m)" <?= (in_array("Land Width (m)", $info))?'selected':''; ?>  >{{ __('contents.landWidth') }}</option>
								<option value="Land Length (m)" <?= (in_array("Land Length (m)", $info))?'selected':''; ?> >{{ __('contents.landLength') }}</option>
								<option value="Land Total Area (sqm)" <?= (in_array("Land Total Area (sqm)", $info))?'selected':''; ?>  >{{ __('contents.landArea') }}</option>
								<option value="Land Zone" <?= (in_array("Land Zone", $info))?'selected':''; ?> >{{ __('contents.landZone') }}</option>
								<option value="Access Road" <?= (in_array("Access Road", $info))?'selected':''; ?>  >{{ __('contents.accessRoad') }}</option>
								<option value="Space Width (m)" <?= (in_array("Space Width (m)", $info))?'selected':''; ?>  >{{ __('contents.spaceWidth') }}</option>
								<option value="Space Length (m)" <?= (in_array("Space Length (m)", $info))?'selected':''; ?>  >{{ __('contents.spaceLength') }}</option>
								<option value="Space Total Area (sqm)" <?= (in_array("Space Total Area (sqm)", $info))?'selected':''; ?>  >{{ __('contents.spaceArea') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Feilds for Utility Details:</label>
							<select name="utility[]" id="utility" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
								<option value="Electricity (phase / Amperes)" <?= (in_array("Electricity (phase / Amperes)", $utilities))?'selected':''; ?> >{{ __('contents.electricityPhase') }}</option>
								<option value="Electricity price (per kWh)" <?= (in_array("Water price (per month)", $utilities))?'selected':''; ?> >{{ __('contents.electricityPrice') }}</option>
								<option value="Garbage price (per month)" <?= (in_array("Water price (per month)", $utilities))?'selected':''; ?> >{{ __('contents.garbagePrice') }}</option>
								<option value="Water price (per month)" <?= (in_array("Water price (per month)", $utilities))?'selected':''; ?> >{{ __('contents.waterPrice') }}</option>
								<option value="Internet / Cable Price (per month)" <?= (in_array("Internet / Cable Price (per month)", $utilities))?'selected':''; ?> >{{ __('contents.cablePrice') }}</option>
								<option value="Cleaning (per month)" <?= (in_array("Cleaning (per month)", $utilities))?'selected':''; ?> >{{ __('contents.cleaningPrice') }}</option>
								<option value="Security (per month)" <?= (in_array("Security (per month)", $utilities))?'selected':''; ?> >{{ __('contents.securityPrice') }}</option>
								<option value="Car / Motor Parking (per month)" <?= (in_array("Car / Motor Parking (per month)", $utilities))?'selected':''; ?> >{{ __('contents.parkingPrice') }}</option>
								<option value="Management Fee (per month)" <?= (in_array("Management Fee (per month)", $utilities))?'selected':''; ?>  >{{ __('contents.managementFee') }}</option>
								<option value="Other" <?= (in_array("Other", $utilities))?'selected':''; ?>  >{{ __('contents.other') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Feilds for Other Terms and Conditions:</label>
							<select name="others[]" id="others" class="select2" multiple>
			         	<option value=" " disabled> {{ __('contents.select') }}</option>
								<option  value="Minimum Deposit" <?= (in_array("Minimum Deposit", $others))?'selected':''; ?> >{{ __('contents.minimumDeposit') }}</option>
								<option value="Minimal Rental Contract" <?= (in_array("Minimal Rental Contract", $others))?'selected':''; ?> >{{ __('contents.minimumRentalContract') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Feilds for Unit Details:</label>
							<select name="variation[]" id="variation" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
								<option value="ID" <?= (in_array("ID", $variations))?'selected':''; ?> >{{ __('contents.id') }}</option>
								<option value="Price" <?= (in_array("Price", $variations))?'selected':''; ?> >{{ __('contents.price') }}</option>
								<option value="Floor" <?= (in_array("Floor", $variations))?'selected':''; ?> >{{ __('contents.floor') }}</option>
								<option value="Width" <?= (in_array("Width", $variations))?'selected':''; ?> >{{ __('contents.width') }}</option>
								<option value="Length" <?= (in_array("Length", $variations))?'selected':''; ?> >{{ __('contents.length') }}</option>
								<option value="Area" <?= (in_array("Area", $variations))?'selected':''; ?> >{{ __('contents.area') }}</option>
								<option value="Bedroom" <?= (in_array("Bedroom", $variations))?'selected':''; ?> >{{ __('contents.bedroom') }}</option>
								<option value="Bathroom" <?= (in_array("Bathroom", $variations))?'selected':''; ?> >{{ __('contents.bathroom') }}</option>
								<option value="Car Parking" <?= (in_array("Car Parking", $variations))?'selected':''; ?> >{{ __('contents.carParking') }}</option>
								<option value="Motor Parking" <?= (in_array("Motor Parking", $variations))?'selected':''; ?> >{{ __('contents.motorParking') }}</option>
								<option value="Availability" <?= (in_array("Availability", $variations))?'selected':''; ?> >Availability</option>
							</select>
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-thin fa-save text-white"></i>&nbsp;&nbsp;Update Property Type</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20">
			<table id="dataTable" class="table property-list-table">
	            <thead>
				  <tr>
				    <th>#</th>
				    <th>Title (EN)</th>
				    <th>Title (KM)</th>
				    <th>Icon</th>
				    <th>Status</th>
				    <th>Actions</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($property_types) > 0)
						<?php $i= 1; ?>
						@foreach($property_types as $t)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $t->title_en }}</td>
						<td>{{ $t->title_km }}</td>
						<td><i class="{{ $t->icon }}"></i></td>
						<td>
							@if($t->status == 'active')
								<div class="badge bg-success text-white">Active</div>
							@elseif($t->status == 'inactive')
								<div class="badge bg-danger text-white">Inactive</div>
							@endif
						</td>
						<td>
							<div class="action-dots float-end">
	                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
	                                <span></span>
	                            </button>
	                            <ul class="dropdown-menu dropdown-menu-end">
					                <li><a class="dropdown-item " href="{{ route('admin.edit-property-type',$t->id) }}"><i class="fa-regular fa-pencil"></i> Edit Type</a></li>
									<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $t->id }}"><i class="fa-regular fa-trash"></i> Delete Type</a></li>
	                            </ul>
	                        </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td>No Property Type found</td>
						<td></td>
						<td></td>
					</tr>
					@endif
				</tbody>
	        </table>
	        <!-- /.table property-list-table -->
		</div>
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
	$('.icon').iconpicker();
	$('.select2').select2({
        width: '100%',
        allowClear: false,
        placeholder: "{{ __('contents.select') }}"
    });
</script>

<script type="text/javascript">
	$('#dataTable').DataTable({
		dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
           "<'row'<'col-12'tr>>" +
           "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
      autoWidth: true,
      responsive: true,
      buttons: [
        { extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
        { extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
        { extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
        { extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
        { extend: 'print', className: 'btn btn-sm btn-primary btn-bg' }
      ],
      lengthMenu: [
        [20, 30, 40,50,100, -1],
        [20, 30, 40,50,100, "All"]
      ],
      columnDefs: [
        { orderable: false, targets: 3 },
      ]
    });
    $('.delete').click(function(){
		var dataId = $(this).attr("data-id");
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
		    window.open(`{{ route("admin.delete-property-type", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection