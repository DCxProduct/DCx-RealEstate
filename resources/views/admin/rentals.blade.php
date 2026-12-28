@extends('layouts.admin')
@section('title') {{ __('contents.newOtherRental') }} @endsection
@section('content')
<div class="row">
	
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box dcx-list-panel border-20">
<div class="dcx-list-heading"><div><h1>@yield('title')</h1></div>@adminRoute('admin.post-other-rental')
                <a href="{{ route('admin.post-other-rental') }}" class="btn btn-two float-end"><i class="fa-regular fa-plus"></i>{{ __('   Add Rental') }}</a>
            @endadminRoute</div>

			<table id="dataTable" class="table property-list-table">
	            <thead>
				  <tr>
				    <th>#</th>
				    <th class="dcx-table-image-column">{{ __('Image') }}</th>
                    <th data-table-primary>{{ __('Title') }}</th>
				    <th>{{ __('Price') }}</th>
				    <th>{{ __('Type') }}</th>
				    @if($settings->verified_properties_only == 'yes')
				    <th>{{ __('Status') }}</th>
				    @endif
				    <th>{{ __('Featured') }}</th>
				    <th>{{ __('Actions') }}</th>
				  </tr>
				</thead>
	<tbody>
    @if(count($properties) > 0)
    <?php $i = 1; ?>
    @foreach($properties as $p)
        <?php 
            // 1. Determine the image to display (checking thumbnail first)
            $displayImage = !empty($p->thumbnail) ? $p->thumbnail : $p->cover_image; 

            // 2. Fallback: If no cover image, get the first image from the 'property' gallery
            if (empty($displayImage)) {
                // 🟢 ADDED 'property' keyword here
                $gallery = getMediaByType($p->id, 'image', 'property');
                if (!empty($gallery) && isset($gallery[0])) {
                    $displayImage = $gallery[0];
                }
            }
        ?>
        <tr>
            <td>{{ $i++ }}</td>
            <td class="dcx-rental-image-cell">
                @if(!empty($displayImage))
                    <img class="img-fluid" width="80" src='{{ asset("uploads/media/$displayImage") }}' alt="Property Image" style="height: 60px; object-fit: cover; border-radius: 4px;">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-light text-muted border" style="width: 80px; height: 60px; border-radius: 4px;">
                        <small>{{ __('No Img') }}</small>
                    </div>
                @endif
            </td>
            <td><span>{{ $p->{'title_' . app()->getLocale()} }}</span>
            </td>
                <td>{{ $settings->currency_symbol." ".number_format($p->price, 2)." ".$settings->currency_code }}</td>
                
                @php $p_type = \App\Models\Rental_Type::find($p->type); @endphp
                <td>{{ $p_type ? $p_type->{'title_' . app()->getLocale()} : 'N/A' }}</td>

                @if($settings->verified_properties_only == 'yes')
                <td>
                    @if($p->status == 'verified')
                        <div class="badge bg-success text-white">{{ __('Verified') }}</div>
                    @elseif($p->status == 'pending' || empty($p->status))
                        <div class="badge bg-warning text-white">{{ __('Pending') }}</div>
                    @elseif($p->status == 'unverified')
                        <div class="badge bg-danger text-white">{{ __('Disapproved') }}</div>
                    @endif
                </td>
                @endif

                <td>
                    @if($p->is_featured == 'yes')
                        <div class="badge bg-success text-white">{{ __('Featured') }}</div>
                    @else
                        <div class="badge bg-danger text-white">{{ __('No') }}</div>
                    @endif
                </td>
                
                <td>
                    <div class="action-dots float-end">
                        <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('main.view-rental',$p->slug) }}"><i class="fa-regular fa-eye"></i> {{ __('View Property') }}</a></li>
                            <li>@adminRoute('admin.edit-other-rental')
<a class="dropdown-item" href="{{ route('admin.edit-other-rental',$p->slug) }}"><i class="fa-regular fa-pencil"></i> {{ __('Edit Property') }}</a>
@endadminRoute</li>
                            @if($p->is_featured == 'no')
                            <li>@adminRoute('admin.feature-other-rental')
<a class="dropdown-item" href="{{ route('admin.feature-other-rental',$p->id) }}"><i class="fa-regular fa-certificate"></i> {{ __('Feature Property') }}</a>
@endadminRoute</li>
                            @elseif($p->is_featured == 'yes')
                            <li>@adminRoute('admin.unfeature-other-rental')
<a class="dropdown-item" href="{{ route('admin.unfeature-other-rental',$p->id) }}"><i class="fa-regular fa-certificate"></i> {{ __('Unfeature Property') }}</a>
@endadminRoute</li>
                            @endif
                            @if($settings->verified_properties_only == 'yes')
                                @if($p->status == 'verified' || $p->status == 'pending' || empty($p->status))
                                <li>@adminRoute('admin.reject-other-rental')
<a class="dropdown-item" href="{{ route('admin.reject-other-rental',$p->id) }}"><i class="fa-regular fa-multiply"></i> {{ __('Reject Property') }}</a>
@endadminRoute</li>
                                @endif
                                @if($p->status == 'unverified' || $p->status == 'pending' || empty($p->status))
                                <li>@adminRoute('admin.verify-other-rental')
<a class="dropdown-item" href="{{ route('admin.verify-other-rental',$p->id) }}"><i class="fa-regular fa-check"></i> {{ __('Verify Property') }}</a>
@endadminRoute</li>
                                @endif
                            @endif
                            <li>@adminRoute('admin.delete-other-rental')
<a class="dropdown-item delete" href="javascript:void(0);" data-id="{{ $p->id }}"><i class="fa-regular fa-trash"></i> {{ __('Delete Property') }}</a>
@endadminRoute</li>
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
        language: { emptyTable: @js(__('No Properties found')) },
		dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
           "<'row'<'col-12'tr>>" +
           "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
      autoWidth: true,
      responsive: true,
      buttons: [
        @adminCan('other_rentals', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('other_rentals', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('other_rentals', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('other_rentals', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('other_rentals', 'print')
{ extend: 'print', className: 'btn btn-sm btn-primary btn-bg' }
@endadminCan
      ],
      lengthMenu: [
        [20, 30, 40,50,100, -1],
        [20, 30, 40,50,100, "All"]
      ],
      columnDefs: [
        { orderable: false, targets: [1, 4] },
        { searchable: false, targets: 1 },
      ]
    });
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
		    window.open(`{{ route("admin.delete-other-rental", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection
