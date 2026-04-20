@extends('layouts.admin')
@section('title') Provinces @endsection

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
				    <th>Actions</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($provinces) > 0)
						<?php $i= 1; ?>
						@foreach($provinces as $p)
						<tr>
							<td>{{ $i++ }}</td>
							<td><span class="notranslate">{{ $p->name_en }}</span></td>
							<td><span class="notranslate">{{ $p->name_km }}</span></td>
							<td>
								<div class="action-dots float-end">
		                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
		                                <span></span>
		                            </button>
		                            <ul class="dropdown-menu dropdown-menu-end">
						                <li><a class="dropdown-item " href="{{ route('admin.edit-province',$p->id) }}"><i class="fa-regular fa-pencil"></i> Edit</a></li>
		                    		</ul>
		                        </div>
							</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td>No Province found</td>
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
</script>
@endsection