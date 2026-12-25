@extends('layouts.admin')
@section('title') {{ __('Manage Plans') }} @endsection
@section('content')
<div class="adm-plan-workspace">
    
    @if($plans->isEmpty())
    <section class="bg-white card-box dcx-list-panel adm-plan-empty" aria-labelledby="plans-empty-title">


        <span class="adm-plan-empty-icon"><i class="fa-regular fa-layer-group" aria-hidden="true"></i></span>
        <h2 id="plans-empty-title">{{ __('No plans yet') }}</h2>
        <p>{{ __('Create your first membership plan to set pricing and listing access. Active plans will appear on the user Membership page.') }}</p>
    </section>
    @else
    <div class="bg-white card-box dcx-list-panel adm-list-panel">
<div class="dcx-list-heading adm-page-toolbar">
        <div><span class="adm-eyebrow">{{ __('MEMBERSHIP') }}</span><h1>{{ __('Manage plans') }}</h1><p class="adm-plan-intro">{{ __('Manage pricing, listing limits and membership features.') }}</p></div>
        @adminRoute('admin.add-plan')
        <a class="btn btn-two adm-create-button" href="{{ route('admin.add-plan') }}"><i class="fa-regular fa-plus" aria-hidden="true"></i> {{ __('Add New Plan') }}</a>
        @endadminRoute
    </div>
        <div class="table-responsive">
				<table id="dataTable" class="table property-list-table">
		            <thead>
					  <tr>
					    <th>#</th>
					    <th>{{ __('Title (EN)') }}</th>
					    <th>{{ __('Title (KM)') }}</th>
					    <th>{{ __('Monthly Price (') }}{{ $settings->currency_symbol}})</th>
					    <th>{{ __('Yearly Price (') }}{{ $settings->currency_symbol}})</th>
					    <th>{{ __('Allowed Properties') }}</th>
					    <th>{{ __('Get Suggested Market Price') }}</th>
					    <th>{{ __('Social Media Boost') }}</th>
					    <th>{{ __('Enable Trial') }}</th>
					    <th>{{ __('Status') }}</th>
					    <th>{{ __('Actions') }}</th>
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
									<div class="badge bg-success text-white">{{ __('Unlimited') }}</div>
								@else
									<div class="badge bg-primary text-white">{{ $p->allowed_properties }}</div>
								@endif
							</td>
							<td>{{ $p->get_market_price }}</td>
							<td>{{ $p->social_media_boost }}</td>
							<td>{{ $p->enable_trial }}</td>
							<td>
								@if($p->status == 'active')
									<div class="badge bg-success text-white">{{ __('Active') }}</div>
								@elseif($p->status == 'inactive')
									<div class="badge bg-danger text-white">{{ __('Inactive') }}</div>
								@endif
							</td>
							<td>
								<div class="action-dots float-end">
		                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
		                            </button>
		                            <ul class="dropdown-menu dropdown-menu-end">
		                            	@if($p->status == 'active')
						                <li>@adminRoute('admin.mark-inactive-plan')
<a class="dropdown-item " href="{{ route('admin.mark-inactive-plan',$p->id) }}"><i class="fa-regular fa-multiply"></i> {{ __('Deactivate Plan') }}</a>
@endadminRoute</li>
						                @else
										<li>@adminRoute('admin.activate-plan')
<a class="dropdown-item " href="{{ route('admin.activate-plan',$p->id) }}"><i class="fa-regular fa-check"></i> {{ __('Activate Plan') }}</a>
@endadminRoute</li>
										@endif
										<li>@adminRoute('admin.edit-plan')
<a class="dropdown-item " href="{{ route('admin.edit-plan',$p->id) }}"><i class="fa-regular fa-pencil"></i> {{ __('Edit Plan') }}</a>
@endadminRoute</li>
										<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $p->id }}"><i class="fa-regular fa-trash"></i> {{ __('Delete Plan') }}</a></li>
		                            </ul>
		                        </div>
							</td>
							</tr>
							@endforeach
						@endif
					</tbody>
		        </table>

        </div>
    </div>
    @endif
</div>
@endsection
@section('script')
<script type="text/javascript">
    if ($('#dataTable').length) {
	$('#dataTable').DataTable({
        language: { emptyTable: @js(__('No Plans found')) },
		dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
           "<'row'<'col-12'tr>>" +
           "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
      autoWidth: true,
      responsive: true,
      buttons: [
        @adminCan('plans', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('plans', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('plans', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('plans', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('plans', 'print')
{ extend: 'print', className: 'btn btn-sm btn-primary btn-bg' }
@endadminCan
      ],
      lengthMenu: [
        [20, 30, 40,50,100, -1],
        [20, 30, 40,50,100, "All"]
      ],
      columnDefs: [
        { orderable: false, targets: 3 },
      ]
    });
    }
</script>
@endsection
