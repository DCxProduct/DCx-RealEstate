@extends('layouts.user')
@section('title') {{ __('contents.downloads2') }} @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20">
			<table id="dataTable" class="table property-list-table">
	    		<thead>
				  <tr>
				    <th>Title</th>
				    <th>File</th>
				    <th>&nbsp;</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($downloads) > 0)
						@foreach($downloads as $d)
						<tr>
							<td>{{ $d->{"title_".app()->getLocale()} }}</td>
							<td>
								<a class="btn btn-two" href='{{ asset("uploads/Documents/$d->file") }}' download><i class="fa-regular fa-download"></i> Download</a>
							</td>
							<td>&nbsp;</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td colspan="2"><center>No Downloads found</center></td>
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
        { orderable: false, targets: [1,2] },
      ]
    });
</script>
@endsection