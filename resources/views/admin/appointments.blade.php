@extends('layouts.admin')
@section('title') Appointments @endsection

@section('content')
<div class="row">

    {{-- ====== TABLE 1 (KEEP CODE but HIDDEN + SAFE) ====== --}}
	<div class="col-md-12 mt-5 d-none">
		<div class="bg-white card-box table-responsive border-20">
			<table id="dataTable_hidden" class="table property-list-table">
				<thead>
					<tr>
						<th>Appointment With</th>
						<th>Appointment Maker</th>
						<th>Email</th>
						<th>Contact Number</th>
						<th>Date</th>
						<th>Time</th>
						<th>Message</th>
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
								{{ $appointment_with->name }} <b>({{ $property->user_type }})</b>
							@elseif($property && !$appointment_with)
								User Deleted <b>({{ $property->user_type }})</b>
							@else
								Property Deleted
							@endif
						</td>

						<td>{{ $a->first_name." ".$a->last_name }}</td>
						<td><a href="mailto:{{ $a->email }}">{{ $a->email }}</a></td>
						<td><a href="tel:{{ $a->contact }}">{{ $a->contact }}</a></td>
						<td>{{ $a->date }}</td>
						<td>{{ $a->time }}</td>
						<td>
							<i class="fa-solid fa-envelope fa-2x"
							   style="color:#1d3a8c;cursor:pointer;"
							   data-bs-toggle="tooltip"
							   data-bs-placement="top"
							   title="Show Message"
							   onclick="showMessage(this)"
							   data-message="{{ $a->message }}"></i>

							@if($property)
								<a href="{{ route('main.view-property',[$property->slug]) }}">
									<i class="fa-solid fa-eye fa-2x"
									   style="color:#1d3a8c;"
									   data-bs-toggle="tooltip"
									   data-bs-placement="top"
									   title="View Property"></i>
								</a>
							@else
								<i class="fa-solid fa-ban fa-2x ms-2 text-muted"
								   data-bs-toggle="tooltip"
								   title="Property Deleted"></i>
							@endif
						</td>
					</tr>
					@endforeach
					@else
					<tr>
						<td colspan="6">
							<center>No Appointments found</center>
						</td>
					</tr>
					@endif
				</tbody>
			</table>
			<!-- /.table property-list-table -->
		</div>
	</div>

    {{-- ====== TABLE 2 (VISIBLE / MAIN TABLE) ====== --}}
    <div class="col-md-12 mt-5">
        <div class="bg-white card-box table-responsive border-20">
            <table id="dataTable" class="table property-list-table">
                <thead>
                  <tr>
                    <th>Appointment With</th>
                    <th>Appointment Maker</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Message</th>
                  </tr>
                </thead>

                <tbody>
                    @if(count($appointments) > 0)
                        @foreach($appointments as $a)
                        <?php
                            // 1. USE find() instead of findorfail() to prevent crash
                            $property = \App\Models\Property::find($a->property_id);

                            $hostName = "Property Deleted";
                            $hostType = "";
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
                                    $hostType = "(" . $property->user_type . ")";
                                } else {
                                    $hostName = "User Deleted";
                                    $hostType = "(" . $property->user_type . ")";
                                }
                            }
                        ?>
                        <tr>
                            <td>{{ $hostName }} <b>{{ $hostType }}</b></td>
                            <td>{{ $a->first_name." ".$a->last_name }}</td>
                            <td><a href="mailto:{{ $a->email }}">{{ $a->email }}</a></td>
                            <td><a href="tel:{{ $a->contact }}">{{ $a->contact }}</a></td>
                            <td>{{ $a->date }}</td>
                            <td>{{ $a->time }}</td>
                            <td>
                                {{-- Message Icon --}}
                                <i class="fa-solid fa-envelope fa-2x"
                                   style="color:#1d3a8c;cursor:pointer;"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   title="Show Message"
                                   onclick="showMessage(this)"
                                   data-message="{{ $a->message }}"></i>

                                {{-- View Property Icon (Only show if property exists) --}}
                                @if($property)
                                    <a href="{{ route('main.view-property',[$property->slug]) }}">
                                        <i class="fa-solid fa-eye fa-2x ms-2"
                                           style="color:#1d3a8c;"
                                           data-bs-toggle="tooltip"
                                           data-bs-placement="top"
                                           title="View Property"></i>
                                    </a>
                                @else
                                    {{-- Optional: Show a generic icon if deleted --}}
                                    <i class="fa-solid fa-ban fa-2x ms-2 text-muted"
                                       data-bs-toggle="tooltip"
                                       title="Property Deleted"></i>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <tr>
                        <td colspan="7"><center>No Appointments found</center></td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@section('script')
<script type="text/javascript">
	function showMessage(el) {
		var message = $(el).data('message');
		Swal.fire({
			title: "Message",
			text: message,
			icon: "info"
		});
	}

	// FIRST init (keep your settings)
	if ($.fn.DataTable.isDataTable('#dataTable')) {
		$('#dataTable').DataTable().destroy();
	}
	$('#dataTable').DataTable({
		dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
			"<'row'<'col-12'tr>>" +
			"<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
		autoWidth: true,
		responsive: true,
		buttons: [{
				extend: 'copy',
				className: 'btn btn-sm btn-primary btn-bg'
			},
			{
				extend: 'excel',
				className: 'btn btn-sm btn-primary btn-bg'
			},
			{
				extend: 'csv',
				className: 'btn btn-sm btn-primary btn-bg'
			},
			{
				extend: 'pdf',
				className: 'btn btn-sm btn-primary btn-bg'
			},
			{
				extend: 'print',
				className: 'btn btn-sm btn-primary btn-bg'
			}
		],
		lengthMenu: [
			[20, 30, 40, 50, 100, -1],
			[20, 30, 40, 50, 100, "All"]
		],
		columnDefs: [{
			orderable: false,
			targets: [1, 2]
		}, ]
	});

    // KEEP your second function (no delete)
    function showMessage(el){
        var message = $(el).data('message');
        Swal.fire({
          title: "Message",
          text: message,
          icon: "info"
        });
    }

    // KEEP your second init but prevent re-init error
    if (!$.fn.DataTable.isDataTable('#dataTable')) {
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
            { orderable: false, targets: [1,2] },
          ]
        });
    }
</script>
@endsection
