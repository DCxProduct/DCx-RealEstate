@extends('layouts.admin')
@section('title') {{ __('Roles & Permissions') }} @endsection
@section('style')
<link rel="stylesheet" href="{{ asset('main/css/roles.css') }}?v={{ filemtime(public_path('main/css/roles.css')) }}">
@endsection
@section('content')
<section class="adm-roles-page" aria-labelledby="roles-heading">
    <div class="bg-white card-box border-20 adm-roles-panel dcx-list-panel">
        <div class="adm-roles-heading dcx-list-heading">
            <div><h1 id="roles-heading">{{ __('Roles') }}</h1><p>{{ __('Manage administrator roles and access permissions.') }}</p></div>
        @adminRoute('admin.add-role')
            <a class="btn-one adm-roles-add" href="{{ route('admin.add-role') }}"><i class="fa-regular fa-plus" aria-hidden="true"></i> {{ __('Add New Role') }}</a>
        @endadminRoute
        </div>
			<table id="dataTable" class="table property-list-table">
	      <thead>
				  <tr>
				    <th>#</th>
				    <th>{{ __('Role') }}</th>
				    <th>{{ __('Actions') }}</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($roles) > 0)
						<?php $i= 1; ?>
						@foreach($roles as $role)
						<tr>
							<td>{{ $i++ }}</td>
							<td><strong class="adm-role-name">{{ $role->role }}</strong></td>
							<td>
								<div class="action-dots float-end">
	                <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
	                </button>
		              <ul class="dropdown-menu dropdown-menu-end">
		              	@if($role->id != 1)
						        <li>@adminRoute('admin.edit-role')
<a class="dropdown-item " href="{{ route('admin.edit-role',$role->id) }}"><i class="fa-regular fa-pencil"></i> {{ __('Edit Type') }}</a>
@endadminRoute</li>
										<li>@adminRoute('admin.delete-role')
<a class="dropdown-item delete" href="javascript:void();" data-id="{{ $role->id }}"><i class="fa-regular fa-trash"></i> {{ __('Delete Type') }}</a>
@endadminRoute</li>
										@endif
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
</section>
@endsection
@section('script')

<script type="text/javascript">
	$('#dataTable').DataTable({
        language: { emptyTable: @js(__('No Roles found')) },
		dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
           "<'row'<'col-12'tr>>" +
           "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
      autoWidth: true,
      responsive: true,
      buttons: [
        @adminCan('roles', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('roles', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('roles', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('roles', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('roles', 'print')
{ extend: 'print', className: 'btn btn-sm btn-primary btn-bg' }
@endadminCan
      ],
      lengthMenu: [
        [20, 30, 40,50,100, -1],
        [20, 30, 40,50,100, "All"]
      ],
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
		    window.open(`{{ route("admin.delete-role", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection
