@extends('layouts.user')
@section('title') {{ __('Appointment Requests') }} @endsection
@section('style')
<link rel="stylesheet" href="{{ asset('main/css/booking-confirmation.css') }}?v={{ filemtime(public_path('main/css/booking-confirmation.css')) }}">
<link rel="stylesheet" href="{{ asset('main/css/appointment-table.css') }}?v={{ filemtime(public_path('main/css/appointment-table.css')) }}">
@endsection
@section('content')
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box table-responsive border-20 appointments-panel dcx-list-panel">
            <div class="appointments-panel-heading dcx-list-heading">
                <div><h2>{{ __('Visit requests') }} <span class="appointments-count">{{ number_format($appointments->count()) }}</span></h2><p>{{ __('Review appointment details and messages.') }}</p></div>
                <span class="appointments-order-note">{{ __('Newest submissions first') }}</span>
            </div>
			<table id="dataTable" class="table property-list-table appointments-table appointments-table-member">
                <colgroup><col style="width:5%"><col style="width:16%"><col style="width:18%"><col style="width:14%"><col style="width:12%"><col style="width:10%"><col style="width:14%"><col style="width:11%"></colgroup>
	    		<thead>
				  <tr>
				    <th>#</th>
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
						<tr>
							<td class="appointment-row-number" data-label="#">{{ $loop->iteration }}</td>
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
							<td class="appointment-action-cell" data-label="Actions">
								<?php $property = \App\Models\Property::findorfail($a->property_id); ?>
                                @include('shared.appointment-actions', ['appointment' => $a, 'property' => $property])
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
@endsection
@section('script')
@include('shared.appointment-message-script')
<script type="text/javascript">
	$('#dataTable').DataTable({
        language: {emptyTable: @js(__('No Appointments found'))},
        order: [[0, 'asc']],
		dom: "<'row appointments-table-top'<'appointments-search'f><'appointments-export'B>>" +
            "<'appointments-table-content'tr>" +
            "<'appointments-table-footer'<'appointments-length'l><'appointments-info'i><'appointments-pagination'p>>",
      autoWidth: false,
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
        { orderable: false, targets: [2,3] },
      ]
    });
</script>
@endsection
