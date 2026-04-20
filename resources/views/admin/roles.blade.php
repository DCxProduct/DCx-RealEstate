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
		<a class="btn-one float-end" href="{{ route('admin.add-role') }}"><i class="fa-regular fa-plus"></i> Add New Role</a>
	</div>
</div>
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20">
			<table id="dataTable" class="table property-list-table">
	      <thead>
				  <tr>
				    <th>#</th>
				    <th>Role</th>
				    <th>Actions</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($roles) > 0)
						<?php $i= 1; ?>
						@foreach($roles as $role)
						<tr>
							<td>{{ $i++ }}</td>
							<td>{{ $role->role }}</td>
							<td>
								<div class="action-dots float-end">
	                <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
	                    <span></span>
	                </button>
		              <ul class="dropdown-menu dropdown-menu-end">
		              	@if($role->id != 1)
						        <li><a class="dropdown-item " href="{{ route('admin.edit-role',$role->id) }}"><i class="fa-regular fa-pencil"></i> Edit Type</a></li>
										<li><a class="dropdown-item delete" href="javascript:void();" data-id="{{ $role->id }}"><i class="fa-regular fa-trash"></i> Delete Type</a></li>
										@endif
		              </ul>
		            </div>
							</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td>No Roles found</td>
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
		    window.open(`{{ route("admin.delete-role", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection