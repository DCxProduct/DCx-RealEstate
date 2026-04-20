@extends('layouts.user')
@section('title') {{ __('contents.MRental') }} @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20">
			<table id="dataTable" class="table property-list-table">
	            <thead>
				  <tr>
				    <th>#</th>
				    <th>{{ __('contents.title') }}</th>
				    <th>{{ __('contents.price') }}</th>
				    <th>{{ __('contents.RentalType') }}</th>
				    <th>{{ __('contents.views') }}</th>
				    <th>{{ __('contents.impressions') }}</th>
				    @if($settings->verified_properties_only == 'yes')
				    <th>{{ __('contents.status') }}</th>
				    @endif
				    <th>{{ __('contents.actions') }}</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($rentals) > 0)
						<?php $i= 1; ?>
						@foreach($rentals as $r)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $r->{'title_'.app()->getLocale() } }}</td>
						<td>{{ $settings->currency_symbol." ".$r->price." ".$settings->currency_code }}</td>
						@php $r_type = \App\Models\Rental_Type::findorfail($r->type); @endphp
						<td>
							{{ $r_type->{'title_'.app()->getLocale() } }}
						</td>
						
						<td>
							{{ $r->views}}
						</td>
						<td>
							{{ $r->impressions}}
						</td>
						@if($settings->verified_properties_only == 'yes')
						<td>
							@if($r->status == 'verified')
								<div class="badge bg-success text-white">Verified</div>
							@elseif($r->status == 'pending')
								<div class="badge bg-warning text-white">Pending</div>
							@elseif($r->status == 'unverified')
								<div class="badge bg-danger text-white">Disaproved</div>
							@endif
						</td>
						@endif
						<td>
							<div class="action-dots float-end">
                <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
	                <li><a class="dropdown-item " href="{{ route('main.view-rental',$r->slug) }}"><i class="fa-regular fa-eye"></i> {{ __('contents.viewRental') }}</a></li>
	                <li><a class="dropdown-item " href="{{ route('user.edit-other-rental',$r->slug) }}"><i class="fa-regular fa-pencil"></i> {{ __('contents.editRental') }}</a></li>
	                <li><a class="dropdown-item " href="{{ route('user.share-on-telegram',[$r->id,'rental']) }}"><i class="fa-regular fa-share"></i> Share on Telegram <i class="fa-thin fa-crown"></i></a></li>
					<li><a class="dropdown-item" href="{{ route('user.share-on-facebook', [$r->id, 'rental']) }}"><i class="fa-brands fa-facebook"></i>Share on Facebook<i class="fa-thin fa-crown"></i></a></li>
									<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $r->id }}"><i class="fa-regular fa-trash"></i> {{ __('contents.deleteRental') }}</a></li>
	            </ul>
	            </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td></td>
						<td></td>
						<td>No Rentals Found</td>
						<td></td>
						@if($settings->verified_properties_only == 'yes')
						<td></td>
						@endif
						<td></td>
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
        { orderable: false, targets: 3 },
      ]
    });
    $('.delete').click(function(){
		var dataId = $(this).attr("data-id");
		Swal.fire({
		  title: "Are you sure?",
		  text: "Once you confirm, this action cannot be undone!",
		  icon: "warning",
		  showCancelButton: true,
		  confirmButtonColor: "#3085d6",
		  cancelButtonColor: "#d33",
		  confirmButtonText: "Yes, delete!"
		}).then((result) => {
		  if (result.isConfirmed) {
		    window.open(`{{ route("user.delete-other-rental", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection