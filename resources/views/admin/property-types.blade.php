@extends('layouts.admin')
@section('title') Property Types @endsection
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
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-plus"></i>Add Property Type</h4><hr>
			<form enctype="multipart/form-data" method="post" action="{{ route('admin.add-property-type') }}">
				@csrf
				<div class="row">
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Title (EN):</label>
							<input class="form-control" value="{{ old('title') }}"  name="title" required>
						</div>
					</div>
					<div class="col-md-6 mt-5 mb-5">
						<div class="form-group">
							<label>Icon:</label>
							<input class="form-control icon"   value="{{ old('icon') }}"  name="icon" required>
						</div>
					</div>
					<div class="col-md-2 mt-5 mb-5">
						<div class="form-group">
							<label>Status:</label><br>
							<center>
								<input name="status" value="active" type="checkbox" data-toggle="switchbutton" checked data-onlabel="<i class='fa-regular fa-check text-white'></i> Active" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> Inactive">
							</center>
						</div>
					</div>
					<div class="col-md-4 mt-5 mb-5">
						<div class="form-group">
							<label>Allow Amenities:</label><br>
							<select name="allow_amenities" class="select2">
                	<option value=" " disabled> {{ __('contents.select') }}</option>
                	<option value="yes" >YES</option>
                	<option value="no" >NO</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Image:</label>
							<input type="file" class="form-control" name="image" required>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Feilds for Property Information:</label>
							<select name="info[]" id="info" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
			         	<option value="Container Truck Access" >{{ __('contents.containerAccess') }}</option>
								<option value="Rooms" >{{ __('contents.rooms') }}</option>
								<option value="Number of Story">{{ __('contents.storyNumber') }}</option>
								<option value="Bedrooms">{{ __('contents.bedrooms') }}</option>
								<option value="Bathrooms" >{{ __('contents.bathrooms') }}</option>
								<option value="Living Rooms" >{{ __('contents.livingrooms') }}</option>
								<option value="Kitchen" >{{ __('contents.kitchen') }}</option>
								<option value="Balcony" >{{ __('contents.balcony') }}</option>
								<option value="Furnished">{{ __('contents.furnished') }}</option>
								<option value="Car Parking" >{{ __('contents.carParking') }}</option>
								<option value="Motor Parking" >{{ __('contents.motorParking') }}</option>
								<option value="Buliding Width (m)" >{{ __('contents.bulidingWidth') }}</option>
								<option value="Buliding Length (m)" >{{ __('contents.bulidingLength') }}</option>
								<option value="Buliding Total Area (sqm)" >{{ __('contents.bulidingArea') }}</option>
								<option value="Land Width (m)" >{{ __('contents.landWidth') }}</option>
								<option value="Land Length (m)" >{{ __('contents.landLength') }}</option>
								<option value="Land Total Area (sqm)" >{{ __('contents.landArea') }}</option>
								<option value="Land Zone" >{{ __('contents.landZone') }}</option>
								<option value="Access Road" >{{ __('contents.accessRoad') }}</option>
								<option value="Space Width (m)" >{{ __('contents.spaceWidth') }}</option>
								<option value="Space Length (m)" >{{ __('contents.spaceLength') }}</option>
								<option value="Space Total Area (sqm)" >{{ __('contents.spaceArea') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Feilds for Utility Details:</label>
							<select name="utility[]" id="utility" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
								<option value="Electricity (phase / Amperes)" >{{ __('contents.electricityPhase') }}</option>
								<option value="Electricity price (per kWh)" >{{ __('contents.electricityPrice') }}</option>
								<option value="Garbage price (per month)" >{{ __('contents.garbagePrice') }}</option>
								<option value="Water price (per month)" >{{ __('contents.waterPrice') }}</option>
								<option value="Internet / Cable Price (per month)" >{{ __('contents.cablePrice') }}</option>
								<option value="Cleaning (per month)" >{{ __('contents.cleaningPrice') }}</option>
								<option value="Security (per month)" >{{ __('contents.securityPrice') }}</option>
								<option value="Car / Motor Parking (per month)" >{{ __('contents.parkingPrice') }}</option>
								<option value="Management Fee (per month)" >{{ __('contents.managementFee') }}</option>
								<option value="Other" >{{ __('contents.other') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Feilds for Other Terms and Conditions:</label>
							<select name="others[]" id="others" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
								<option value="Minimum Deposit">{{ __('contents.minimumDeposit') }}</option>
								<option value="Minimal Rental Contract">{{ __('contents.minimumRentalContract') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>Feilds for Unit Details:</label>
							<select name="variation[]" id="variation" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
								<option value="ID" >{{ __('contents.id') }}</option>
								<option value="Price" >{{ __('contents.price') }}</option>
								<option value="Floor" >{{ __('contents.floor') }}</option>
								<option value="Width" >{{ __('contents.width') }}</option>
								<option value="Length" >{{ __('contents.length') }}</option>
								<option value="Area" >{{ __('contents.area') }}</option>
								<option value="Bedroom" >{{ __('contents.bedroom') }}</option>
								<option value="Bathroom" >{{ __('contents.bathroom') }}</option>
								<option value="Car Parking" >{{ __('contents.carParking') }}</option>
								<option value="Motor Parking" >{{ __('contents.motorParking') }}</option>
								<option value="Availability">Availability</option>
							</select>
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> Add Property Type</button>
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