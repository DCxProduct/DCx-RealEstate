@extends('layouts.admin')
@php
    $isCreatePage = request()->routeIs('admin.create-contract-type');
@endphp
@section('title') @if($isCreatePage) {{ __('Create contract type') }} @else {{ __('Contract Types') }} @endif @endsection
@section('content')
@if($isCreatePage)
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><div class="adm-create-intro"><span class="adm-eyebrow">{{ __('NEW RECORD') }}</span><h1>{{ __('Create contract type') }}</h1><p>{{ __('Add a contract type and choose its availability.') }}</p></div></div><a class="adm-back-link" href="{{ route('admin.manage-contract-type') }}"><i class="fa-regular fa-arrow-left" aria-hidden="true"></i> {{ __('Back to contract types') }}</a></div>
<div class="dcx-form-content">
<div class="adm-create-page">
    
    
    <div class="row"><div class="col-md-12 adm-create-form mb-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			
			<form method="post" action="{{ route('admin.add-contract-type') }}">
				@csrf
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>{{ __('Title:') }}</label>
							<input class="form-control" value="{{ old('title') }}"  name="title" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>{{ __('Status:') }}</label><br>
							<center>
								<input name="status" value="active" type="checkbox" data-toggle="switchbutton" checked data-onlabel="<i class='fa-regular fa-check text-white'></i> {{ __('Active') }}" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> {{ __('Inactive') }}">
							</center>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
                                @adminRoute('admin.add-contract-type')
                                    <button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> {{ __('Add Contract Type') }}</button>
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
<div class="dcx-list-heading adm-page-toolbar"><div><span class="adm-eyebrow">{{ __('MANAGE') }}</span><h1>{{ __('Contract types') }}</h1></div>@adminRoute('admin.create-contract-type')
<a class="btn-two adm-create-button" href="{{ route('admin.create-contract-type') }}"><i class="fa-regular fa-plus" aria-hidden="true"></i> {{ __('Create contract type') }}</a>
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
					@if(count($contract_types) > 0)
						<?php $i= 1; ?>
						@foreach($contract_types as $t)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $t->title_en }}</td>
						<td>{{ $t->title_km }}</td>
						<td>
							@if($t->status == 'active')
								<div class="badge bg-success text-white">{{ __('Active') }}</div>
							@elseif($t->status == 'inactive')
								<div class="badge bg-danger text-white">{{ __('Inactive') }}</div>
							@endif
						</td>
						<td>
							<div class="action-dots float-end">
	                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
	                            </button>
	                            <ul class="dropdown-menu dropdown-menu-end">
					                <li>@adminRoute('admin.edit-contract-type')
<a class="dropdown-item " href="{{ route('admin.edit-contract-type',$t->id) }}"><i class="fa-regular fa-pencil"></i> {{ __('Edit Type') }}</a>
@endadminRoute</li>
									<li>@adminRoute('admin.delete-contract-type')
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
@unless($isCreatePage)
<script type="text/javascript">
	$('#dataTable').DataTable({
        language: { emptyTable: @js(__('No Contract Type found')) },
		dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
           "<'row'<'col-12'tr>>" +
           "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
      autoWidth: true,
      responsive: true,
      buttons: [
        @adminCan('contract_types', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('contract_types', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('contract_types', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('contract_types', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('contract_types', 'print')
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
		    window.open(`{{ route("admin.delete-contract-type", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endunless
@endsection
