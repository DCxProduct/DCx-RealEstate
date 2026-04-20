@extends('layouts.admin')
@section('title') Manage Plans @endsection
@section('content')
<div class="row justify-content-end">
	<div class="col-md-4">
		<a class="btn-one" href="{{ route('admin.add-plan') }}"><i class="fa-regular fa-plus"></i> Add New Plan</a>
	</div>
</div>
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20">
			<div class="table-responsive">
				<table id="dataTable" class="table property-list-table">
		            <thead>
					  <tr>
					    <th>#</th>
					    <th>Title (EN)</th>
					    <th>Title (KM)</th>
					    <th>Monthly Price ({{ $settings->currency_symbol}})</th>
					    <th>Yearly Price ({{ $settings->currency_symbol}})</th>
					    <th>Allowed Properties</th>
					    <th>Get Suggested Market Price</th>
					    <th>Social Media Boost</th>
					    <th>Access Downloads</th>
					    <th>Access Affiliates</th>
					    <th>Enable Trial</th>
					    <th>Status</th>
					    <th>Actions</th>
					  </tr>
					</thead>
					<tbody>
						@if(count($plans) > 0)
							<?php $i= 1; ?>
							@foreach($plans as $p)
							<tr>
							<td>{{ $i++ }}</td>
							<td>{{ $p->title_en }}</td>
							<td>{{ $p->title_km }}</td>
							<td>{{ $settings->currency_symbol." ".$p->monthly_price." ".$settings->currency_code }}</td>
							<td>{{ $settings->currency_symbol." ".$p->yearly_price." ".$settings->currency_code }}</td>
							<td>
								@if($p->allowed_properties == '-1')
									<div class="badge bg-success text-white">Unlimited</div>
								@else
									<div class="badge bg-primary text-white">{{ $p->allowed_properties }}</div>
								@endif
							</td>
							<td>{{ $p->get_market_price }}</td>
							<td>{{ $p->social_media_boost }}</td>
							<td>{{ $p->access_downloads }}</td>
							<td>{{ $p->access_affiliates }}</td>
							<td>{{ $p->enable_trial }}</td>
							<td>
								@if($p->status == 'active')
									<div class="badge bg-success text-white">Active</div>
								@elseif($p->status == 'inactive')
									<div class="badge bg-danger text-white">Inactive</div>
								@endif
							</td>
							<td>
								<div class="action-dots float-end">
		                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
		                                <span></span>
		                            </button>
		                            <ul class="dropdown-menu dropdown-menu-end">
		                            	@if($p->status == 'active')
						                <li><a class="dropdown-item " href="{{ route('admin.mark-inactive-plan',$p->id) }}"><i class="fa-regular fa-multiply"></i> Deactivate Plan</a></li>
						                @else
										<li><a class="dropdown-item " href="{{ route('admin.activate-plan',$p->id) }}"><i class="fa-regular fa-check"></i> Activate Plan</a></li>
										@endif
										<li><a class="dropdown-item " href="{{ route('admin.edit-plan',$p->id) }}"><i class="fa-regular fa-pencil"></i> Edit Plan</a></li>
										<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $p->id }}"><i class="fa-regular fa-trash"></i> Delete Plan</a></li>
		                            </ul>
		                        </div>
							</td>
							</tr>
							@endforeach
						@else
						<tr>
							<td colspan="12">No Plans found</td>
						</tr>
						@endif
					</tbody>
		        </table>
		        <!-- /.table property-list-table -->
			</div>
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