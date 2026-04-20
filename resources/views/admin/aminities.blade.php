@extends('layouts.admin')
@section('title') Manage Aminities @endsection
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
<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-plus"></i>Add Aminity</h4><hr>
			<form method="post" action="{{ route('admin.add-aminity') }}">
				@csrf
				<div class="row">
					<div class="col-md-4 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>Title</label>
							<input class="form-control" value="{{ old('title') }}"  name="title" required>
						</div>
					</div>
					<div class="col-md-4 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>Icon:</label>
							<input class="form-control icon"   value="{{ old('icon') }}"  name="icon" required>
						</div>
					</div>
					<div class="col-md-4 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>Status:</label>
							<center>
								<input data-size="lg" name="status" value="active" type="checkbox" data-toggle="switchbutton" checked data-onlabel="<i class='fa-regular fa-check text-white'></i> Active" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> Inactive">
							</center>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>Propety Type:</label>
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
								<button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> Add Aminity</button>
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
					@if(count($aminites) > 0)
						<?php $i= 1; ?>
						@foreach($aminites as $aminity)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $aminity->title_en }}</td>
						<td>{{ $aminity->title_km }}</td>
						<td>
							@if($aminity->status == 'active')
								<div class="badge bg-success text-white">Active</div>
							@elseif($aminity->status == 'inactive')
								<div class="badge bg-danger text-white">Inactive</div>
							@endif
						</td>
						<td>
							<div class="action-dots float-end">
	                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
	                                <span></span>
	                            </button>
	                            <ul class="dropdown-menu dropdown-menu-end">
					                <li><a class="dropdown-item " href="{{ route('admin.edit-aminity',$aminity->id) }}"><i class="fa-regular fa-pencil"></i> Edit Aminity</a></li>
									<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $aminity->id }}"><i class="fa-regular fa-trash"></i> Delete Aminity</a></li>
	                            </ul>
	                        </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td>No Aminity found</td>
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
		    window.open(`{{ route("admin.delete-aminity", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection