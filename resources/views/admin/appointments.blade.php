@extends('layouts.admin')
@section('title') {{ __('Appointments') }} @endsection
@section('style')
<link rel="stylesheet" href="{{ asset('main/css/booking-confirmation.css') }}?v={{ filemtime(public_path('main/css/booking-confirmation.css')) }}">
<link rel="stylesheet" href="{{ asset('main/css/appointment-table.css') }}?v={{ filemtime(public_path('main/css/appointment-table.css')) }}">
@endsection

@section('content')
<div class="row">

    {{-- ====== TABLE 1 (KEEP CODE but HIDDEN + SAFE) ====== --}}
	<div class="col-md-12 mt-5 d-none">
		<div class="bg-white card-box table-responsive border-20">
			<table id="dataTable_hidden" class="table property-list-table">
				<thead>
					<tr>
						<th>{{ __('Appointment With') }}</th>
						<th>{{ __('Appointment Maker') }}</th>
						<th>{{ __('Email') }}</th>
						<th>{{ __('Contact Number') }}</th>
						<th>{{ __('Date') }}</th>
						<th>{{ __('Time') }}</th>
						<th>{{ __('Message') }}</th>
					</tr>
				</thead>

				<tbody>
					@if(count($appointments) > 0)
					@foreach($appointments as $a)
					<?php
						// FIX: use find() so hidden section won't crash
						$property = \App\Models\Property::find($a->property_id);

						$appointment_with = null;

						if ($property) {
							if ($property->user_type == 'admin') {
								$appointment_with = \App\Models\Admin::find($property->user_id);
							} else {
								$appointment_with = \App\Models\User::find($property->user_id);
							}
						}
					?>
					<tr>

						<td>
							@if($property && $appointment_with)
								{{ $appointment_with->name }}
							@elseif($property && !$appointment_with)
								{{ __('User Deleted') }}
							@else
								{{ __('Property Deleted') }}
							@endif
						</td>

						<td>{{ $a->first_name." ".$a->last_name }}</td>
						<td><a href="mailto:{{ $a->email }}">{{ $a->email }}</a></td>
						<td><a href="tel:{{ $a->contact }}">{{ $a->contact }}</a></td>
						<td>{{ \Carbon\Carbon::parse($a->date)->format('d M Y') }}</td>
						<td>{{ \Carbon\Carbon::parse($a->time)->format('g:i A') }}</td>
						<td>
							<i class="fa-solid fa-envelope fa-2x"
							   style="color:#1d3a8c;cursor:pointer;"
							   data-bs-toggle="tooltip"
							   data-bs-placement="top"
							   title="{{ __('Show Message') }}"
							   onclick="showMessage(this)"
							   data-message="{{ $a->message }}"></i>

							@if($property)
								<a href="{{ route('main.view-property',[$property->slug]) }}">
									<i class="fa-solid fa-eye fa-2x"
									   style="color:#1d3a8c;"
									   data-bs-toggle="tooltip"
									   data-bs-placement="top"
									   title="{{ __('View Property') }}"></i>
								</a>
							@else
								<i class="fa-solid fa-ban fa-2x ms-2 text-muted"
								   data-bs-toggle="tooltip"
								   title="{{ __('Property Deleted') }}"></i>
							@endif
						</td>
					</tr>
					@endforeach
					@endif
				</tbody>
			</table>
			<!-- /.table property-list-table -->
		</div>
	</div>

    {{-- ====== TABLE 2 (VISIBLE / MAIN TABLE) ====== --}}
    <div class="col-md-12 mt-5">
        <div class="bg-white card-box table-responsive border-20 appointments-panel dcx-list-panel">
            <div class="appointments-panel-heading dcx-list-heading">
                <div><h2>{{ __('Visit requests') }} <span class="appointments-count">{{ number_format($appointments->count()) }}</span></h2><p>{{ __('Review appointment details and messages.') }}</p></div>
                <span class="appointments-order-note">{{ __('Newest submissions first') }}</span>
            </div>
            <table id="dataTable" class="table property-list-table appointments-table appointments-table-admin">
                <colgroup><col style="width:4%"><col style="width:12%"><col style="width:12%"><col style="width:15%"><col style="width:14%"><col style="width:11%"><col style="width:9%"><col style="width:13%"><col style="width:10%"></colgroup>
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Host') }}</th>
                    <th>{{ __('Visitor') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Phone') }}</th>
                    <th>{{ __('Visit date') }}</th>
                    <th>{{ __('Visit time') }}</th>
                    <th>{{ __('Submitted on') }}</th>
                    <th>{{ __('Actions') }}</th>
                  </tr>
                </thead>

                <tbody>
                    @if(count($appointments) > 0)
                        @foreach($appointments as $a)
                        <?php
                            // 1. USE find() instead of findorfail() to prevent crash
                            $property = \App\Models\Property::find($a->property_id);

                            $hostName = "Property Deleted";
                            $appointment_with = null;

                            // 2. CHECK if property exists
                            if($property) {
                                if($property->user_type == 'admin'){
                                    $appointment_with = \App\Models\Admin::find($property->user_id);
                                } else {
                                    $appointment_with = \App\Models\User::find($property->user_id);
                                }

                                // 3. CHECK if the user/host exists
                                if($appointment_with) {
                                    $hostName = $appointment_with->name;
                                } else {
                                    $hostName = "User Deleted";
                                }
                            }
                        ?>
                        <tr>
                            <td class="appointment-row-number" data-label="#">{{ $loop->iteration }}</td>
                            <td class="appointment-person" data-label="Host"><span class="appointment-person-name">{{ $hostName }}</span></td>
                            <td class="appointment-person" data-label="Visitor"><span class="appointment-person-name">{{ $a->first_name." ".$a->last_name }}</span></td>
                            <td class="appointment-email-cell" data-label="Email"><a class="appointment-email" href="mailto:{{ $a->email }}">{{ $a->email }}</a></td>
                            <td class="appointment-contact" data-label="Phone"><a href="tel:{{ $a->contact }}">{{ $a->contact }}</a></td>
                            <td class="appointment-date" data-label="Visit date" data-order="{{ $a->date }}">{{ \Carbon\Carbon::parse($a->date)->format('d M Y') }}</td>
                            <td class="appointment-time" data-label="Visit time" data-order="{{ $a->time }}"><span>{{ \Carbon\Carbon::parse($a->time)->format('g:i A') }}</span></td>
                            <td class="appointment-submitted" data-label="Submitted on" data-order="{{ $a->created_at?->getTimestamp() ?? 0 }}">
                                @if($a->created_at)
                                <time datetime="{{ $a->created_at->toIso8601String() }}"><span>{{ $a->created_at->format('d M Y') }}</span><small>{{ $a->created_at->format('g:i A') }}</small></time>
                                @else
                                <span title="{{ __('Submission date not recorded') }}">—</span>
                                @endif
                            </td>
                            <td class="appointment-action-cell" data-label="Actions">@include('shared.appointment-actions', ['appointment' => $a, 'property' => $property])</td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@section('script')
@include('shared.appointment-message-script')
<script type="text/javascript">
	// FIRST init (keep your settings)
	if ($.fn.DataTable.isDataTable('#dataTable')) {
		$('#dataTable').DataTable().destroy();
	}
	$('#dataTable').DataTable({
        language: { emptyTable: @js(__('No Appointments found')) },
        order: [[0, 'asc']],
		dom: "<'row appointments-table-top'<'appointments-search'f><'appointments-export'B>>" +
            "<'appointments-table-content'tr>" +
            "<'appointments-table-footer'<'appointments-length'l><'appointments-info'i><'appointments-pagination'p>>",
		autoWidth: false,
		responsive: true,
		buttons: [@adminCan('appointments', 'copy')
{
				extend: 'copy',
				className: 'btn btn-sm btn-primary btn-bg'
			},
@endadminCan
			@adminCan('appointments', 'export_excel')
{
				extend: 'excel',
				className: 'btn btn-sm btn-primary btn-bg'
			},
@endadminCan
			@adminCan('appointments', 'export_csv')
{
				extend: 'csv',
				className: 'btn btn-sm btn-primary btn-bg'
			},
@endadminCan
			@adminCan('appointments', 'export_pdf')
{
				extend: 'pdf',
				className: 'btn btn-sm btn-primary btn-bg'
			},
@endadminCan
			@adminCan('appointments', 'print')
{
				extend: 'print',
				className: 'btn btn-sm btn-primary btn-bg'
			}
@endadminCan
		],
		lengthMenu: [
			[20, 30, 40, 50, 100, -1],
			[20, 30, 40, 50, 100, "All"]
		],
		columnDefs: [{
			orderable: false,
			targets: [2, 3]
		}, ]
	});

    // KEEP your second init but prevent re-init error
    if (!$.fn.DataTable.isDataTable('#dataTable')) {
        $('#dataTable').DataTable({
        language: { emptyTable: @js(__('No Appointments found')) },
            order: [[0, 'asc']],
            dom: "<'row appointments-table-top'<'appointments-search'f><'appointments-export'B>>" +
            "<'appointments-table-content'tr>" +
            "<'appointments-table-footer'<'appointments-length'l><'appointments-info'i><'appointments-pagination'p>>",
          autoWidth: false,
          responsive: true,
          buttons: [
            @adminCan('appointments', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
            @adminCan('appointments', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
            @adminCan('appointments', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
            @adminCan('appointments', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
            @adminCan('appointments', 'print')
{ extend: 'print', className: 'btn btn-sm btn-primary btn-bg' }
@endadminCan
          ],
          lengthMenu: [
            [20, 30, 40,50,100, -1],
            [20, 30, 40,50,100, "All"]
          ],
          columnDefs: [
            { orderable: false, targets: [2,3] },
          ]
        });
    }
</script>
@endsection
