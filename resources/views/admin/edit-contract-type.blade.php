@extends('layouts.admin')
@section('title') {{ __('Edit Contract Type') }} @endsection
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><h4><i class="fa-regular fa-plus"></i>{{ __('Edit Contract Type') }}</h4></div><a class="btn btn-two" href="{{ route('admin.manage-contract-type') }}"><i class="fa-regular fa-plus"></i> {{ __('Add Contract Type') }}</a></div>
<div class="dcx-form-content">
<div class="row">
	
	<div class="col-md-12 mt-5 mb-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			
			<form method="post" action="{{ route('admin.update-contract-type') }}">
				@csrf
				<input type="hidden" name="id" value="{{ $type->id }}">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>{{ __('Title:') }}</label>
							<input class="form-control" name="title" value="{{ $type->{'title_'.app()->getLocale()} }}" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>{{ __('Status:') }}</label><br>
							<center>
								<input name="status" value="active" type="checkbox" data-toggle="switchbutton" data-onlabel="<i class='fa-regular fa-check text-white'></i> {{ __('Active') }}" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> {{ __('Inactive') }}" {{ ($type->status == 'active') ? 'checked':'' }} >
							</center>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
                                @adminRoute('admin.update-contract-type')
                                    <button type="submit" class="btn btn-two btn-block"><i class="fa-thin fa-save text-white"></i>&nbsp;&nbsp;Update Contract Type</button>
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
					@else
					<tr>
						<td></td>
						<td>{{ __('No Contract Type found') }}</td>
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
	$('#dataTable').DataTable({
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
@endsection
