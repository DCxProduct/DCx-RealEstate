@extends('layouts.admin')
@section('title') {{ __('Edit Rental Type') }} @endsection
@section('style')
<style>
	.iconpicker-popover.popover.fade.in.bottom{
		opacity: 1 !important;
	}
</style>
@endsection
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><h4><i class="fa-regular fa-plus"></i>{{ __('Edit Rental Type') }}</h4></div><a class="btn btn-two" href="{{ route('admin.manage-rental-type') }}"><i class="fa-regular fa-plus"></i> {{ __('Add Rental Type') }}</a></div>
<div class="dcx-form-content">
<div class="row">
	
	<div class="col-md-12 mt-5 mb-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			
			<form method="post" action="{{ route('admin.update-rental-type') }}">
				@csrf
				<input type="hidden" name="id" value="{{ $type->id }}">
				<div class="row">
					<div class="col-md-12 mt-5 mb-5 ">
						<div class="form-group">
							<label>{{ __('Title:') }}</label>
							<input class="form-control" name="title" value="{{ $type->title }}" required>
						</div>
					</div>
					<div class="col-md-6 mt-5 mb-5 ">
						<div class="form-group">
							<label>{{ __('Icon:') }}</label>
							<input class="form-control icon"   value="{{ $type->icon }}"  name="icon">
						</div>
					</div>
					<div class="col-md-3 mt-5 mb-5 ">
						<div class="form-group">
							<label>{{ __('Status:') }}</label><br>
								<input name="status" data-size="lg" value="active" type="checkbox" data-toggle="switchbutton" data-onlabel="<i class='fa-regular fa-check text-white'></i> {{ __('Active') }}" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> {{ __('Inactive') }}" {{ ($type->status == 'active') ? 'checked':'' }} >
						</div>
					</div>
					<div class="col-md-3 mt-5 mb-5 ">
						<div class="form-group">
							<label>{{ __('Menu:') }}</label><br>
							<input name="in_menu" data-size="lg" value="yes" type="checkbox" data-toggle="switchbutton" data-onlabel="<i class='fa-regular fa-check text-white'></i> {{ __('Yes') }}" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> {{ __('No') }}" {{ ($type->in_menu == 'yes') ? 'checked':'' }} >
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>{{ __('Feilds for Property Information:') }}</label>
							<select name="info[]" id="info" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
								<option value="Body Type" <?= (in_array("Body Type", $info))?'selected':''; ?> >{{ __('contents.bodyType') }}</option>
								<option value="Brand" <?= (in_array("Brand", $info))?'selected':''; ?> >{{ __('contents.brand') }}</option>
								<option value="Engine" <?= (in_array("Engine", $info))?'selected':''; ?> >Engine</option>
								<option value="Seats" <?= (in_array("Seats", $info))?'selected':''; ?> >Seats</option>
								<option value="Bedrooms" <?= (in_array("Bedrooms", $info))?'selected':''; ?> >{{ __('contents.bedrooms') }}</option>
								<option value="Bathrooms" <?= (in_array("Bathrooms", $info))?'selected':''; ?> >{{ __('contents.bathrooms') }}</option>
								<option value="Furnished" <?= (in_array("Furnished", $info))?'selected':''; ?> >{{ __('contents.furnished') }}</option>
								<option value="Car Parking" <?= (in_array("Car Parking", $info))?'selected':''; ?> >{{ __('contents.carParking') }}</option>
								<option value="Motor Parking" <?= (in_array("Motor Parking", $info))?'selected':''; ?> >{{ __('contents.motorParking') }}</option>
								<option value="model"<?= (in_array("model", $info))?'selected':''; ?> >{{ __('contents.model') }}</option>
								<option value="Year of manufacture"<?= (in_array("Year of manufacture", $info))?'selected':''; ?> >{{ __('contents.year') }}</option>
								<option value="Fuel" <?= (in_array("Fuel", $info))?'selected':''; ?> >{{ __('contents.fuel') }}</option>
								<option value="Transmission" <?= (in_array("Transmission", $info))?'selected':''; ?> >{{ __('contents.Transmission') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>{{ __('Feilds for Other Terms and Conditions:') }}</label>
							<select name="others[]" id="others" class="select2" multiple>
			         	<option value=" " disabled> {{ __('contents.select') }}</option>
								<option  value="Minimum Deposit" <?= (in_array("Minimum Deposit", $others))?'selected':''; ?> >{{ __('contents.minimumDeposit') }}</option>
								<option value="Minimal Rental Contract" <?= (in_array("Minimal Rental Contract", $others))?'selected':''; ?> >{{ __('contents.minimumRentalContract') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
                                @adminRoute('admin.update-rental-type')
                                    <button type="submit" class="btn btn-two btn-block"><i class="fa-thin fa-save text-white"></i>&nbsp;&nbsp;Update Property Type</button>
                                @endadminRoute
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			<table id="dataTable" class="table property-list-table">
	            <thead>
				  <tr>
				    <th>#</th>
				    <th>{{ __('Title (EN)') }}</th>
				    <th>{{ __('Title (KM)') }}</th>
				    <th>{{ __('Icon') }}</th>
				    <th>{{ __('Status') }}</th>
				    <th>{{ __('In Menu') }}</th>
				    <th>{{ __('Actions') }}</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($rental_types) > 0)
						<?php $i= 1; ?>
						@foreach($rental_types as $t)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $t->title_en }}</td>
						<td>{{ $t->title_km }}</td>
						<td><i class="{{ $t->icon }}"></i></td>
						<td>
							@if($t->status == 'active')
								<div class="badge bg-success text-white">{{ __('Active') }}</div>
							@elseif($t->status == 'inactive')
								<div class="badge bg-danger text-white">{{ __('Inactive') }}</div>
							@endif
						</td>
						<td>
							@if($t->in_menu == 'yes')
								<div class="badge bg-success text-white">{{ __('Yes') }}</div>
							@elseif($t->in_menu == 'no')
								<div class="badge bg-danger text-white">{{ __('No') }}</div>
							@endif
						</td>
						<td>
							<div class="action-dots float-end">
	                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
	                            </button>
	                            <ul class="dropdown-menu dropdown-menu-end">
					                <li>@adminRoute('admin.edit-rental-type')
<a class="dropdown-item " href="{{ route('admin.edit-rental-type',$t->id) }}"><i class="fa-regular fa-pencil"></i> {{ __('Edit Type') }}</a>
@endadminRoute</li>
									<li>@adminRoute('admin.delete-rental-type')
<a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $t->id }}"><i class="fa-regular fa-trash"></i> {{ __('Delete Type') }}</a>
@endadminRoute</li>
	                            </ul>
	                        </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td>{{ __('No Rental Type found') }}</td>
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

</div>
</section>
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
        @adminCan('rental_types', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('rental_types', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('rental_types', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('rental_types', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('rental_types', 'print')
{ extend: 'print', className: 'btn btn-sm btn-primary btn-bg' }
@endadminCan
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
		  title: @js(__('Are you sure?')),
		  text: @js(__('Once you confirm, this action cannot be undone!')),
		  icon: "warning",
		  showCancelButton: true,
		  confirmButtonColor: "#3085d6",
		  cancelButtonColor: "#d33",
		  confirmButtonText: @js(__('Yes, delete!'))
		}).then((result) => {
		  if (result.isConfirmed) {
		    window.open(`{{ route("admin.delete-rental-type", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection
