@extends('layouts.user')
@section('title') Appointment Requests @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box table-responsive border-20">
			<table id="dataTable" class="table property-list-table">
	    		<thead>
				  <tr>
				    <th>Appointment With</th>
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
						<tr>
							<td>{{ $a->first_name." ".$a->last_name }}</td>
							<td><a href="mailto:{{ $a->email }}">{{ $a->email }}</a></td>
							<td><a href="tel:{{ $a->contact }}">{{ $a->contact }}</a></td>
							<td>{{ $a->date }}</td>
							<td>{{ $a->time }}</td>
							<td>
								<i class="fa-solid fa-envelope fa-2x" style="color:#1d3a8c;cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Show Message" onclick="showMessage(this)" data-message="{{ $a->message }}"></i>
								<?php $property = \App\Models\Property::findorfail($a->property_id); ?>
								<a href="{{ route('main.view-property',[$property->slug]) }}"><i class="fa-solid fa-eye fa-2x" style="color:#1d3a8c;" data-bs-toggle="tooltip" data-bs-placement="top" title="ViewProperty" ></i></a>
							</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td colspan="6"><center>No Appointments found</center></td>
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
	function showMessage(el){
		var message = $(el).data('message');
		Swal.fire({
		  title: "Message",
		  text: message,
		  icon: "info"
		});
	}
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
</script>
@endsection