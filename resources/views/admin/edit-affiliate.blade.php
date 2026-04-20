@extends('layouts.admin')
@section('title') Edit Affiliate Service @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-pencil"></i>Edit Affiliate Service</h4><hr>
			<form method="post" enctype="multipart/form-data" action="{{ route('admin.update-affiliate-service') }}">
				@csrf
				<input type="hidden" name="id" value="{{ $affiliate->id }}">
				<div class="row">
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (EN):</label>
							<input class="form-control" value="{{ $affiliate->title_en }}"  name="title_en" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (KM):</label>
							<input class="form-control" value="{{ $affiliate->title_km }}"  name="title_km" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Contact:</label>
							<input class="form-control" value="{{ $affiliate->contact }}"  name="contact" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Link:</label>
							<input style="font-family: arial;" class="form-control" value="{{ $affiliate->link }}"  name="link" required>
						</div>
					</div>
					<br><br>
					<div class="col-md-4">
						<div class="dash-input-wrapper mb-30">
							<label>Logo:</small></label>
								<input style="padding-top:14px;" type="file" name="logo" class="form-control">
						</div>
					</div>
					<div class="col-md-2">
						<label>Current Logo:</label><br>
						<center>
							<img class="img-fluid" width="100" src='{{ asset("uploads/Services/$affiliate->logo") }}'>
						</center>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-save text-white"></i> Edit Affiliate Service</button>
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
				    <th>Logo</th>
				    <th>Contact</th>
				    <th>Link</th>
				    <th>Actions</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($affiliates) > 0)
						<?php $i= 1; ?>
						@foreach($affiliates as $a)
						<tr>
							<td>{{ $i++ }}</td>
							<td>{{ $a->title_en }}</td>
							<td>{{ $a->title_km }}</td>
							<td>
								<img width="100" class="img-fluid" src='{{ asset("uploads/Services/$a->logo") }}'>
							</td>
							<td>{{ $a->contact }}</td>
							<td style="font-family: arial;" >{{ $a->link }}</td>
							<td>
								<div class="action-dots float-end">
			                        <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
			                            <span></span>
			                        </button>
			                        <ul class="dropdown-menu dropdown-menu-end">
					                <li><a class="dropdown-item " href="{{ route('admin.edit-affiliate-service',$a->id) }}"><i class="fa-regular fa-pencil"></i> Edit Service</a></li>
									<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $a->id }}"><i class="fa-regular fa-trash"></i> Delete Service</a></li>
			                        </ul>
			                    </div>
							</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td colspan="7"><center>No Affiliate Services found</center></td>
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