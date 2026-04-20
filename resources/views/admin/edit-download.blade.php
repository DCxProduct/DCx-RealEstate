@extends('layouts.admin')
@section('title') Edit Downloads @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-pencil"></i>Edit Download</h4><hr>
			<form method="post" enctype="multipart/form-data" action="{{ route('admin.update-download') }}">
				@csrf
				<input type="hidden" name="id" value="{{ $download->id }}">
				<div class="row">
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (EN):</label>
							<input class="form-control" value="{{ $download->title_en }}"  name="title_en" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (KM):</label>
							<input class="form-control" value="{{ $download->title_km }}"  name="title_km" required>
						</div>
					</div>
					<br><br>
					<div class="col-md-4">
						<div class="dash-input-wrapper mb-30">
							<label>File:</small></label>
								<input style="padding-top:14px;" type="file" name="file" class="form-control">
						</div>
					</div>
					<div class="col-md-2">
						<label>Current File:</label><br>
						<center>
							<a class="btn btn-link" href='{{ asset("uploads/Documents/$download->file") }}' download><i class="fa-regular fa-download"></i> Download File</a>
						</center>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-save text-white"></i> Edit Download</button>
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
				    <th>File</th>
				    <th>Actions</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($downloads) > 0)
						<?php $i= 1; ?>
						@foreach($downloads as $d)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $d->title_en }}</td>
						<td>{{ $d->title_km }}</td>
						<td>
							<a class="btn btn-two" href='{{ asset("uploads/Documents/$d->file") }}' download><i class="fa-regular fa-download"></i> Download</a>
						</td>
						<td>
							<div class="action-dots float-end">
		                        <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
		                            <span></span>
		                        </button>
		                        <ul class="dropdown-menu dropdown-menu-end">
				                <li><a class="dropdown-item " href="{{ route('admin.edit-download',$d->id) }}"><i class="fa-regular fa-pencil"></i> Edit Download</a></li>
								<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $d->id }}"><i class="fa-regular fa-trash"></i> Delete Download</a></li>
		                        </ul>
		                    </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td>No Downloads found</td>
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
		    window.open(`{{ route("admin.delete-download", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection