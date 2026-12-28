@extends('layouts.admin')
@section('title') {{ __('Manage Subscriptions') }} @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box dcx-list-panel border-20">
<div class="dcx-list-heading"><div><h1>@yield('title')</h1></div></div>

			<div class="table-responsive">
				<table id="dataTable" class="table property-list-table">
		            <thead>
					  <tr>
					    <th>#</th>
					    <th>{{ __('User') }}</th>
					    <th>{{ __('Hash') }}</th>
					    <th>{{ __('Subscribed At') }}</th>
					    <th>{{ __('Expiring At') }}</th>
					    <th>{{ __('Subscription Type') }}</th>
					    <th>{{ __('Plan') }}</th>
					    <th>{{ __('Amount') }}</th>
					    <th>{{ __('Status') }}</th>
					    <th>{{ __('Actions') }}</th>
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
									<div class="badge bg-primary text-white">{{ __('Subscription') }}</div>
								@elseif($s->type == 'trial')
									<div class="badge bg-primary text-white">{{ __('Trial') }}</div>
								@endif
							</td>
							{{-- <td>{{ $plan->{"title_".app()->getLocale()} }}</td> --}}
							<td>{{ $plan?->{"title_".app()->getLocale()} ?? 'Plan not found' }}</td>
							<td>{{ $settings->currency_symbol." ".$s->amount." ".$settings->currency_code }}</td>
							<td>
								@if($s->status == 'active')
									<div class="badge bg-success text-white">{{ __('Active') }}</div>
								@elseif($s->status == 'pending')
                                    <div class="badge bg-secondary text-white">{{ __('Pending') }}</div>
								@elseif($s->status == 'inactive')
									<div class="badge bg-warning text-white">{{ __('Inactive') }}</div>
								@elseif($s->status == 'expired')
									<div class="badge bg-danger text-white">{{ __('Expired') }}</div>
								@elseif($s->status == 'failed')
									<div class="badge bg-danger text-white">{{ __('Failed') }}</div>
								@endif
							</td>
							<td>
								<div class="action-dots float-end">
		                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
		                            </button>
		                            <ul class="dropdown-menu dropdown-menu-end">
		                            	@if($s->status != 'active')
						                <li>@adminRoute('admin.activate-subscription')
<a class="dropdown-item " href="{{ route('admin.activate-subscription',$s->id) }}"><i class="fa-regular fa-power-off"></i> {{ __('Activate Subscription') }}</a>
@endadminRoute</li>
						                @endif
						                @if($s->status != 'inactive')
						                <li>@adminRoute('admin.deactivate-subscription')
<a class="dropdown-item " href="{{ route('admin.deactivate-subscription',$s->id) }}"><i class="fa-regular fa-power-off"></i> {{ __('Deactivate Subscription') }}</a>
@endadminRoute</li>
						                @endif
						                @if($s->status != 'expired')
						                <li>@adminRoute('admin.expire-subscription')
<a class="dropdown-item " href="{{ route('admin.expire-subscription',$s->id) }}"><i class="fa-regular fa-power-off"></i> {{ __('Expire Subscription') }}</a>
@endadminRoute</li>
						                @endif
						                @if($s->status != 'failed')
						                <li>@adminRoute('admin.fail-subscription')
<a class="dropdown-item " href="{{ route('admin.fail-subscription',$s->id) }}"><i class="fa-regular fa-power-off"></i> {{ __('Mark Subscription Failed') }}</a>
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
		</div>
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
	$('#dataTable').DataTable({
        language: { emptyTable: @js(__('No Subscriptions found')) },
		dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
           "<'row'<'col-12'tr>>" +
           "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
      autoWidth: true,
      responsive: true,
      buttons: [
        @adminCan('subscriptions', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('subscriptions', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('subscriptions', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('subscriptions', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('subscriptions', 'print')
{ extend: 'print', className: 'btn btn-sm btn-primary btn-bg' }
@endadminCan
      ],
      lengthMenu: [
        [20, 30, 40,50,100, -1],
        [20, 30, 40,50,100, "All"]
      ]
    });
</script>
@endsection
