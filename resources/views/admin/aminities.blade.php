@extends('layouts.admin')
@php
    $isCreatePage = request()->routeIs('admin.create-aminity');
@endphp
@section('title') @if($isCreatePage) {{ __('Create amenity') }} @else {{ __('Manage Aminities') }} @endif @endsection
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
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><div class="adm-create-intro"><span class="adm-eyebrow">{{ __('NEW RECORD') }}</span><h1>{{ __('Create amenity') }}</h1><p>{{ __('Define the amenity and select the property types it applies to.') }}</p></div></div><a class="adm-back-link" href="{{ route('admin.manage-aminities') }}"><i class="fa-regular fa-arrow-left" aria-hidden="true"></i> {{ __('Back to amenities') }}</a></div>
<div class="dcx-form-content">
<div class="adm-create-page">
    
    
    <div class="row"><div class="col-md-12 adm-create-form mb-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			
			<form method="post" action="{{ route('admin.add-aminity') }}">
				@csrf
				<div class="row">
					<div class="col-md-4 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>{{ __('Title') }}</label>
							<input class="form-control" value="{{ old('title') }}"  name="title" required>
						</div>
					</div>
					<div class="col-md-4 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>{{ __('Icon:') }}</label>
							<input class="form-control icon"   value="{{ old('icon') }}"  name="icon" required>
						</div>
					</div>
					<div class="col-md-4 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>{{ __('Status:') }}</label>
							<center>
								<input data-size="lg" name="status" value="active" type="checkbox" data-toggle="switchbutton" checked data-onlabel="<i class='fa-regular fa-check text-white'></i> {{ __('Active') }}" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> {{ __('Inactive') }}">
							</center>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>{{ __('Propety Type:') }}</label>
							<select name="property_type[]" id="property_type" class="select2" multiple>
			         	<option value=" " disabled> {{ __('contents.select') }}</option>
			         	@foreach($property_types as $t)
			         	<option value="{{ $t->id }}" >{{ $t->title_en }}</option>
			         	@endforeach
							</select>
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
                                @adminRoute('admin.add-aminity')
                                    <button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> {{ __('Add Aminity') }}</button>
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
<div class="dcx-list-heading adm-page-toolbar"><div><span class="adm-eyebrow">{{ __('MANAGE') }}</span><h1>{{ __('Amenities') }}</h1></div>@adminRoute('admin.create-aminity')
<a class="btn-two adm-create-button" href="{{ route('admin.create-aminity') }}"><i class="fa-regular fa-plus" aria-hidden="true"></i> {{ __('Create amenity') }}</a>
@endadminRoute</div>

			<table id="dataTable" class="table property-list-table">
	            <thead>
				  <tr>
				    <th>#</th>
				    <th>{{ __('Title (EN)') }}</th>
				    <th>{{ __('Title (KM)') }}</th>
				    <th>{{ __('Status') }}</th>
				    <th>{{ __('Actions') }}</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($aminites) > 0)
						<?php $i= 1; ?>
						@foreach($aminites as $aminity)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $aminity->title_en }}</td>
						<td>{{ $aminity->title_km }}</td>
						<td>
							@if($aminity->status == 'active')
								<div class="badge bg-success text-white">{{ __('Active') }}</div>
							@elseif($aminity->status == 'inactive')
								<div class="badge bg-danger text-white">{{ __('Inactive') }}</div>
							@endif
						</td>
						<td>
							<div class="action-dots float-end">
	                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
	                            </button>
	                            <ul class="dropdown-menu dropdown-menu-end">
					                <li>@adminRoute('admin.edit-aminity')
<a class="dropdown-item " href="{{ route('admin.edit-aminity',$aminity->id) }}"><i class="fa-regular fa-pencil"></i> {{ __('Edit Aminity') }}</a>
@endadminRoute</li>
									<li>@adminRoute('admin.delete-aminity')
<a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $aminity->id }}"><i class="fa-regular fa-trash"></i> {{ __('Delete Aminity') }}</a>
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
        language: { emptyTable: @js(__('No Aminity found')) },
		dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
           "<'row'<'col-12'tr>>" +
           "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
      autoWidth: true,
      responsive: true,
      buttons: [
        @adminCan('amenities', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('amenities', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('amenities', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('amenities', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('amenities', 'print')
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
		    window.open(`{{ route("admin.delete-aminity", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endunless
@endsection
