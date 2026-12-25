@extends('layouts.user')
@section('title') {{ __('contents.myRentals') }} @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box dcx-list-panel border-20">
<div class="dcx-list-heading">
    <div><h1>@yield('title')</h1></div>
    <a href="{{ route('user.post-rental') }}" class="member-rental-create-btn"><i class="fa-regular fa-plus" aria-hidden="true"></i><span>{{ __('Add New Rental') }}</span></a>
</div>

			<table id="dataTable" class="table property-list-table">
				<thead>
					<tr>
						<th>#</th>
						<th>{{ __('contents.title') }}</th>
						<th>{{ __('contents.price') }}</th>
						<th>{{ __('contents.propertyType') }}</th>
						<th>{{ __('contents.views') }}</th>
						<th>{{ __('contents.impressions') }}</th>
						@if($settings->verified_properties_only == 'yes')
						<th>{{ __('contents.status') }}</th>
						@endif
						<th>{{ __('contents.actions') }}</th>
					</tr>
				</thead>
				<tbody>
					@if(count($properties) > 0)
					<?php $i = 1; ?>
					@foreach($properties as $p)
					<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $p->{'title_'.app()->getLocale() } }}</td>
						<td>{{ $settings->currency_symbol." ".$p->price." ".$settings->currency_code }}</td>
						@php $p_type = \App\Models\Property_Type::findorfail($p->property_type); @endphp
						<td>
							{{ $p_type->{'title_'.app()->getLocale() } }}
						</td>

						<td>
							{{ $p->views}}
						</td>
						<td>
							{{ $p->impressions}}
						</td>
						@if($settings->verified_properties_only == 'yes')
						<td>
							@if($p->status == 'verified')
							<div class="badge bg-success text-white">{{ __('Verified') }}</div>
							@elseif($p->status == 'pending' || empty($p->status))
							<div class="badge bg-warning text-white">{{ __('Pending') }}</div>
							@elseif($p->status == 'unverified')
							<div class="badge bg-danger text-white">{{ __('Disaproved') }}</div>
							@endif
						</td>
						@endif
						<td>
							<div class="action-dots float-end">
								<button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
									<span></span>
								</button>
								<ul class="dropdown-menu dropdown-menu-end">
									<li><a class="dropdown-item " href="{{ route('main.view-property',$p->slug) }}"><i class="fa-regular fa-eye"></i> {{ __('contents.viewRental') }}</a></li>
									<li><a class="dropdown-item " href="{{ route('user.edit-rental',$p->slug) }}"><i class="fa-regular fa-pencil"></i> {{ __('contents.editRental') }}</a></li>
									<li><a class="dropdown-item " href="{{ route('user.share-on-telegram',[$p->id,'property']) }}"><i class="fa-regular fa-share"></i> {{ __('Share on Telegram') }} <i class="fa-thin fa-crown"></i></a></li>
									<li><a class="dropdown-item" href="{{ route('user.share-on-facebook', [$p->id, 'property']) }}"><i class="fa-brands fa-facebook"></i> {{ __('Share on Facebook') }} <i class="fa-thin fa-crown"></i></a></li>
									<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $p->id }}"><i class="fa-regular fa-trash"></i> {{ __('contents.deleteRental') }}</a></li>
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
@endsection
@section('script')
<script type="text/javascript">
	$('#dataTable').DataTable({
        language: {emptyTable: @json(__('contents.noPropertyFound'))},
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
			targets: 3
		}, ]
	});
	$('.delete').click(function() {
		var dataId = $(this).attr("data-id");
		Swal.fire({
			title: @js(__('Are you sure?')),
			text: @js(__('Once you confirm, this action cannot be undone!')),
			icon: "warning",
			showCancelButton: true,
			confirmButtonColor: "#3085d6",
			cancelButtonColor: "#d33",
			confirmButtonText: @js(__('Yes, delete!'))
		}).then((result) => {
			if (result.isConfirmed) {
				window.open(`{{ route("user.delete-rental", [":dataId"]) }}`.replace(':dataId', dataId), "_self");
			}
		});
	});
</script>
@endsection
