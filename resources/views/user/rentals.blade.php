@extends('layouts.user')
@section('title') {{ __('contents.MRental') }} @endsection
@section('style')
<style>
    .other-rental-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .other-rental-toolbar-copy h3 {
        margin: 0;
        color: #111827;
        font-size: 28px;
        font-weight: 700;
    }

    .other-rental-toolbar-copy p {
        margin: 6px 0 0;
        color: #6b7280;
        font-size: 14px;
    }

    .other-rental-create-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 20px;
        border-radius: 14px;
        background: #1d4d8f;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        line-height: 1;
    }

    .other-rental-create-btn:hover {
        background: #173d72;
        color: #ffffff;
    }

    .other-rental-empty {
        padding: 52px 28px;
        border: 1px dashed #cfd8e3;
        border-radius: 24px;
        background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
        text-align: center;
    }

    .other-rental-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 72px;
        height: 72px;
        margin-bottom: 18px;
        border-radius: 22px;
        background: rgba(29, 77, 143, 0.1);
        color: #1d4d8f;
        font-size: 28px;
    }

    .other-rental-empty h4 {
        margin-bottom: 10px;
        color: #111827;
        font-size: 26px;
        font-weight: 700;
    }

    .other-rental-empty p {
        max-width: 520px;
        margin: 0 auto 24px;
        color: #6b7280;
        font-size: 15px;
        line-height: 1.7;
    }

    @media (max-width: 767.98px) {
        .other-rental-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .other-rental-toolbar-copy h3 {
            font-size: 24px;
        }

        .other-rental-create-btn {
            width: 100%;
            justify-content: center;
        }

        .other-rental-empty {
            padding: 40px 20px;
        }
    }
</style>
@endsection
@section('content')
<div class="row">
	<div class="col-md-12 mt-5">


		<div class="bg-white card-box dcx-list-panel border-20">
<div class="dcx-list-heading other-rental-toolbar">
            <div class="other-rental-toolbar-copy">
                <h3>{{ __('Manage Other Rentals') }}</h3>
                <p>{{ __('Create and manage the rental listings that appear on your Other Rental page.') }}</p>
            </div>
            <a href="{{ route('user.post-other-rental') }}" class="other-rental-create-btn">
                <i class="fa-regular fa-plus"></i>
                <span>{{ __('contents.addOtherRentals') }}</span>
            </a>
        </div>

            @if(count($rentals) === 0)
            <div class="other-rental-empty">
                <div class="other-rental-empty-icon">
                    <i class="fa-regular fa-building"></i>
                </div>
                <h4>{{ __('Create your first Other Rental') }}</h4>
                <p>{{ __('Add your title, location, contact, price, and photos from the user dashboard. Once you submit it, the listing will appear here and on the public rentals page.') }}</p>
                <a href="{{ route('user.post-other-rental') }}" class="other-rental-create-btn">
                    <i class="fa-regular fa-plus"></i>
                    <span>{{ __('Create Other Rental') }}</span>
                </a>
            </div>
            @else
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
								<div class="badge bg-success text-white">{{ __('Verified') }}</div>
							@elseif($r->status == 'pending' || empty($r->status))
								<div class="badge bg-warning text-white">{{ __('Pending') }}</div>
							@elseif($r->status == 'unverified')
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
	                <li><a class="dropdown-item " href="{{ route('main.view-rental',$r->slug) }}"><i class="fa-regular fa-eye"></i> {{ __('contents.viewRental') }}</a></li>
	                <li><a class="dropdown-item " href="{{ route('user.edit-other-rental',$r->slug) }}"><i class="fa-regular fa-pencil"></i> {{ __('contents.editRental') }}</a></li>
	                <li><a class="dropdown-item " href="{{ route('user.share-on-telegram',[$r->id,'rental']) }}"><i class="fa-regular fa-share"></i> {{ __('Share on Telegram') }} <i class="fa-thin fa-crown"></i></a></li>
					<li><a class="dropdown-item" href="{{ route('user.share-on-facebook', [$r->id, 'rental']) }}"><i class="fa-brands fa-facebook"></i>{{ __('Share on Facebook') }}<i class="fa-thin fa-crown"></i></a></li>
									<li><a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $r->id }}"><i class="fa-regular fa-trash"></i> {{ __('contents.deleteRental') }}</a></li>
	            </ul>
	            </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td colspan="{{ $settings->verified_properties_only == 'yes' ? 8 : 7 }}" class="text-center">{{ __('No Rentals Found') }}</td>
					</tr>
					@endif
				</tbody>
	        </table>
	        <!-- /.table property-list-table -->
            @endif
		</div>
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
    if ($('#dataTable').length) {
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
    }
    $('.delete').click(function(){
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
		    window.open(`{{ route("user.delete-other-rental", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection
