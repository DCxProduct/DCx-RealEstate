@extends('layouts.admin')
@section('title') Manage Pages @endsection
@section('content')

<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20">
			<table id="dataTable" class="table property-list-table">
	            <thead>
				  <tr>
				    <th>#</th>
				    <th>Title (EN)</th>
				    <th>Title (KM)</th>
				    <th>Status</th>
				    <th>In Header</th>
				    <th>In Footer</th>
				    <th>Actions</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($pages) > 0)
						<?php $i= 1; ?>
						@foreach($pages as $p)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $p->title_en }}</td>
						<td>{{ $p->title_km }}</td>
						
						<td>
							@if($p->status == 'active')
								<div class="badge bg-success text-white">Active</div>
							@elseif($aminity->status == 'inactive')
								<div class="badge bg-danger text-white">Inactive</div>
							@endif
						</td>

						<td>
							@if($p->in_header == 'yes')
								<div class="badge bg-success text-white">Yes</div>
							@elseif($p->in_header == 'no')
								<div class="badge bg-danger text-white">No</div>
							@endif
						</td>
						<td>
							@if($p->in_footer == 'yes')
								<div class="badge bg-success text-white">Yes</div>
							@elseif($p->in_footer == 'no')
								<div class="badge bg-danger text-white">No</div>
							@endif
						</td>
						
						<td>
							<div class="action-dots float-end">
                <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
	                <li><a class="dropdown-item " href="{{ route('main.view-page',$p->slug) }}"><i class="fa-regular fa-eye"></i> View Page</a></li>
	                <li><a class="dropdown-item " href="{{ route('admin.edit-page',$p->slug) }}"><i class="fa-regular fa-pencil"></i> Edit Page</a></li>
	                <li><a class="dropdown-item " href="{{ route('admin.edit-content',['en',$p->id]) }}"><i class="fa-regular fa-pencil"></i> Edit English Content</a></li>
	                <li><a class="dropdown-item " href="{{ route('admin.edit-content',['km',$p->id]) }}"><i class="fa-regular fa-pencil"></i> Edit KM Content</a></li>
	                {{--
	                @if($p->stauts == 'inactive')
	                <li><a class="dropdown-item " href="{{ route('admin.activate-page',$p->id) }}"><i class="fa-regular fa-certificate"></i> Activate Page</a></li>
	                @elseif($p->status == 'active')
	                <li><a class="dropdown-item " href="{{ route('admin.unfeature-rental',$p->id) }}"><i class="fa-regular fa-certificate"></i> Deactivate Page</a></li>
	                @endif
									<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $p->id }}"><i class="fa-regular fa-trash"></i> Delete Page</a></li>
									--}}
	              </ul>
	            </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td></td>
						<td></td>
						<td>No Pages found</td>
						<td></td>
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
		    window.open(`{{ route("admin.delete-rental", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection