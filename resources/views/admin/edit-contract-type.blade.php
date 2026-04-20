@extends('layouts.admin')
@section('title') Edit Contract Type @endsection
@section('content')
<div class="row">
	<div class="row mb-5 justify-content-end">
		<div class="col-md-4">
			<div class="d-grid">
				<a class="btn btn-two" href="{{ route('admin.manage-contract-type') }}"><i class="fa-regular fa-plus"></i> Add Contract Type</a>
			</div>
		</div>
	</div>
	<div class="col-md-12 mt-5 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-plus"></i>Edit Contract Type</h4><hr>
			<form method="post" action="{{ route('admin.update-contract-type') }}">
				@csrf
				<input type="hidden" name="id" value="{{ $type->id }}">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Title:</label>
							<input class="form-control" name="title" value="{{ $type->{'title_'.app()->getLocale()} }}" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Status:</label><br>
							<center>
								<input name="status" value="active" type="checkbox" data-toggle="switchbutton" data-onlabel="<i class='fa-regular fa-check text-white'></i> Active" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> Inactive" {{ ($type->status == 'active') ? 'checked':'' }} >
							</center>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-thin fa-save text-white"></i>&nbsp;&nbsp;Update Contract Type</button>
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
				    <th>Status</th>
				    <th>Actions</th>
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
					                <li><a class="dropdown-item " href="{{ route('admin.edit-contract-type',$t->id) }}"><i class="fa-regular fa-pencil"></i> Edit Type</a></li>
									<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $t->id }}"><i class="fa-regular fa-trash"></i> Delete Type</a></li>
	                            </ul>
	                        </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td>No Contract Type found</td>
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
		    window.open(`{{ route("admin.delete-contract-type", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection