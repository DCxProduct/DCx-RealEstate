@extends('layouts.user')
@section('title') {{ __('contents.affiliateServices') }} @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20">
			<table id="dataTable" class="table property-list-table">
	            <thead>
				  <tr>
				    <th>#</th>
				    <th>Title</th>
				    <th>Logo</th>
				    <th>Contact</th>
				    <th>Link</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($affiliates) > 0)
						<?php $i= 1; ?>
						@foreach($affiliates as $a)
						<tr>
							<td>{{ $i++ }}</td>
							<td>{{ $a->{"title_".app()->getLocale()} }}</td>
							<td>
								<img width="100" class="img-fluid" src='{{ asset("uploads/Services/$a->logo") }}'>
							</td>
							<td>{{ $a->contact }}</td>
							<td style="font-family: arial;" >{{ $a->link }}</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td colspan="5"><center>No Affiliate Services found</center></td>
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
    });
</script>
@endsection