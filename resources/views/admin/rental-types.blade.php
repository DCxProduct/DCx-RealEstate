@extends('layouts.admin')
@php
    $isCreatePage = request()->routeIs('admin.create-rental-type');
@endphp
@section('title') @if($isCreatePage) {{ __('Create rental type') }} @else {{ __('Rental Types') }} @endif @endsection
@section('style')
<style>
	.iconpicker-popover.popover.fade.in.bottom{
		opacity: 1 !important;
	}
</style>
@endsection
@section('content')
@if($isCreatePage)
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><div class="adm-create-intro"><span class="adm-eyebrow">{{ __('NEW RECORD') }}</span><h1>{{ __('Create rental type') }}</h1><p>{{ __('Set up a rental category and its available information fields.') }}</p></div></div><a class="adm-back-link" href="{{ route('admin.manage-rental-type') }}"><i class="fa-regular fa-arrow-left" aria-hidden="true"></i> {{ __('Back to other rental types') }}</a></div>
<div class="dcx-form-content">
<div class="adm-create-page">
    
    
    <div class="row"><div class="col-md-12 adm-create-form mb-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			
			<form method="post" action="{{ route('admin.add-rental-type') }}">
				@csrf
				<div class="row">
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>{{ __('Title (EN):') }}</label>
							<input class="form-control" value="{{ old('title') }}"  name="title" required>
						</div>
					</div>
					<div class="col-md-6 mt-5 mb-5">
						<div class="form-group">
							<label>{{ __('Icon:') }}</label>
							<input class="form-control icon"   value="{{ old('icon') }}"  name="icon" >
						</div>
					</div>
					<div class="col-md-3 mt-5 mb-5">
						<div class="form-group">
							<label>{{ __('Status:') }}</label><br>
							<center>
								<input name="status" data-size="lg" value="active" type="checkbox" data-toggle="switchbutton" checked data-onlabel="<i class='fa-regular fa-check text-white'></i> {{ __('Active') }}" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> {{ __('Inactive') }}">
							</center>
						</div>
					</div>
					<div class="col-md-3 mt-5 mb-5">
						<div class="form-group">
							<label>{{ __('In Menu:') }}</label><br>
							<center>
								<input name="in_menu" data-size="lg" value="active" type="checkbox" data-toggle="switchbutton" checked data-onlabel="<i class='fa-regular fa-check text-white'></i> {{ __('Yes') }}" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> {{ __('No') }}">
							</center>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>{{ __('Feilds for Property Information:') }}</label>
							<select name="info[]" id="info" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
								<option value="Body Type" >{{ __('contents.bodyType') }}</option>
								<option value="Brand" >{{ __('contents.brand') }}</option>
								<option value="Engine" >{{ __('Engine') }}</option>
								<option value="Seats" >{{ __('Seats') }}</option>
								<option value="Bedrooms" >{{ __('contents.bedrooms') }}</option>
								<option value="Bathrooms" >{{ __('contents.bathrooms') }}</option>
								<option value="Furnished" >{{ __('contents.furnished') }}</option>
								<option value="Car Parking" >{{ __('contents.carParking') }}</option>
								<option value="Motor Parking" >{{ __('contents.motorParking') }}</option>
								<option value="model">{{ __('contents.model') }}</option>
								<option value="Year of manufacture">{{ __('contents.year') }}</option>
								<option value="Fuel" >{{ __('contents.fuel') }}</option>
								<option value="Transmission" >{{ __('contents.Transmission') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="form-group">
							<label>{{ __('Feilds for Other Terms and Conditions:') }}</label>
							<select name="others[]" id="others" class="select2" multiple>
			         			<option value=" " disabled> {{ __('contents.select') }}</option>
								<option value="Minimum Deposit">{{ __('contents.minimumDeposit') }}</option>
								<option value="Minimal Rental Contract">{{ __('contents.minimumRentalContract') }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
                                @adminRoute('admin.add-rental-type')
                                    <button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> {{ __('Add Rental Type') }}</button>
                                @endadminRoute
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div></div>
</div>
</div>
</section>

@else

<div class="row"><div class="col-md-12 adm-list-panel mt-5">
		<div class="bg-white card-box dcx-list-panel border-20">
<div class="dcx-list-heading adm-page-toolbar"><div><span class="adm-eyebrow">{{ __('MANAGE') }}</span><h1>{{ __('Other rental types') }}</h1></div>@adminRoute('admin.create-rental-type')
<a class="btn-two adm-create-button" href="{{ route('admin.create-rental-type') }}"><i class="fa-regular fa-plus" aria-hidden="true"></i> {{ __('Create rental type') }}</a>
@endadminRoute</div>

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
					@endif
				</tbody>
	        </table>
	        <!-- /.table property-list-table -->
		</div>
	</div></div>
@endif
@endsection
@section('script')
@if($isCreatePage)
<script type="text/javascript">
	$('.icon').iconpicker();
	$('.select2').select2({
        width: '100%',
        allowClear: false,
        placeholder: "{{ __('contents.select') }}"
    });
</script>
@endif
@unless($isCreatePage)
<script type="text/javascript">
	$('#dataTable').DataTable({
        language: { emptyTable: @js(__('No Rental Type found')) },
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
@endunless
@endsection
