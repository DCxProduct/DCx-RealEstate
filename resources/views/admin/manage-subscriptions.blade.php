@extends('layouts.admin')
@section('title') Manage Subscriptions @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20">
			<div class="table-responsive">
				<table id="dataTable" class="table property-list-table">
		            <thead>
					  <tr>
					    <th>#</th>
					    <th>User</th>
					    <th>Hash</th>
					    <th>Subscribed At</th>
					    <th>Expiring At</th>
					    <th>Subscription Type</th>
					    <th>Plan</th>
					    <th>Amount</th>
					    <th>Status</th>
					    <th>Actions</th>
					  </tr>
					</thead>
					<tbody>
						@if(count($subscriptions) > 0)
							<?php $i= 1; ?>
							@foreach($subscriptions as $s)
							<?php
								//$user = \App\Models\User::findorfail($s->user_id);
								//$plan = \App\Models\Plan::findorfail($s->plan_id);
								$user = \App\Models\User::find($s->user_id);
								$plan = \App\Models\Plan::find($s->plan_id);
							?>
							<tr>
							<td>{{ $i++ }}</td>
							{{-- <td>{{ $user->name }}</td> --}}
							<td>{{ $user?->name ?? 'User not found' }}</td>
							<td>{{ $s->hash }}</td>
							<td>{{ date('d-m-Y h:i:s A', strtotime($s->subscribe_date) ) }}</td>
							<td>{{ date('d-m-Y h:i:s A', strtotime($s->expiry_date) ) }}</td>
							<td>
								@if($s->type == 'subscription')
									<div class="badge bg-primary text-white">Subscription</div>
								@elseif($s->type == 'trial')
									<div class="badge bg-primary text-white">Trial</div>
								@endif
							</td>
							{{-- <td>{{ $plan->{"title_".app()->getLocale()} }}</td> --}}
							<td>{{ $plan?->{"title_".app()->getLocale()} ?? 'Plan not found' }}</td>
							<td>{{ $settings->currency_symbol." ".$s->amount." ".$settings->currency_code }}</td>
							<td>
								@if($s->status == 'active')
									<div class="badge bg-success text-white">Active</div>
								@elseif($s->status == 'pending')
                                    <div class="badge bg-secondary text-white">Pending</div>
								@elseif($s->status == 'inactive')
									<div class="badge bg-warning text-white">Inactive</div>
								@elseif($s->status == 'expired')
									<div class="badge bg-danger text-white">Expired</div>
								@elseif($s->status == 'failed')
									<div class="badge bg-danger text-white">Failed</div>
								@endif
							</td>
							<td>
								<div class="action-dots float-end">
		                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
		                                <span></span>
		                            </button>
		                            <ul class="dropdown-menu dropdown-menu-end">
		                            	@if($s->status != 'active')
						                <li><a class="dropdown-item " href="{{ route('admin.activate-subscription',$s->id) }}"><i class="fa-regular fa-power-off"></i> Activate Subscription</a></li>
						                @endif
						                @if($s->status != 'inactive')
						                <li><a class="dropdown-item " href="{{ route('admin.deactivate-subscription',$s->id) }}"><i class="fa-regular fa-power-off"></i> Deactivate Subscription</a></li>
						                @endif
						                @if($s->status != 'expired')
						                <li><a class="dropdown-item " href="{{ route('admin.expire-subscription',$s->id) }}"><i class="fa-regular fa-power-off"></i> Expire Subscription</a></li>
						                @endif
						                @if($s->status != 'failed')
						                <li><a class="dropdown-item " href="{{ route('admin.fail-subscription',$s->id) }}"><i class="fa-regular fa-power-off"></i> Mark Subscription Failed</a></li>
						                @endif
		                            </ul>
		                        </div>
							</td>
							</tr>
							@endforeach
						@else
						<tr>
							<td colspan="10">No Subscriptions found</td>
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
      ]
    });
</script>
@endsection