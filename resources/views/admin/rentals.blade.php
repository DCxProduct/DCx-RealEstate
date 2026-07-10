@extends('layouts.admin')
@section('title') {{ __('contents.newOtherRental') }} @endsection
@section('content')
<div class="row">
	<div class="row justify-content-end mb-3">
		<div class="col-md-4">
			<a href="{{ route('admin.post-other-rental') }}" class="btn btn-two float-end"><i class="fa-regular fa-plus"></i>&nbsp;&nbsp; Add Rental</a>
		</div>
	</div>
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20">
			<table id="dataTable" class="table property-list-table">
	            <thead>
				  <tr>
				    <th>#</th>
				    <th>Title</th>
				    <th>Price</th>
				    <th>Type</th>
				    @if($settings->verified_properties_only == 'yes')
				    <th>Status</th>
				    @endif
				    <th>Featured</th>
				    <th>Actions</th>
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
            <td class="d-flex align-items-center">
                @if(!empty($displayImage))
                    <img class="img-fluid me-3" width="80" src='{{ asset("uploads/media/$displayImage") }}' alt="Property Image" style="height: 60px; object-fit: cover; border-radius: 4px;">
                @else
                    <div class="me-3 d-flex align-items-center justify-content-center bg-light text-muted border" style="width: 80px; height: 60px; border-radius: 4px;">
                        <small>No Img</small>
                    </div>
                @endif
                <span>{{ $p->{'title_' . app()->getLocale()} }}</span>
            </td>
                <td>{{ $settings->currency_symbol." ".number_format($p->price, 2)." ".$settings->currency_code }}</td>
                
                @php $p_type = \App\Models\Rental_Type::find($p->type); @endphp
                <td>{{ $p_type ? $p_type->{'title_' . app()->getLocale()} : 'N/A' }}</td>

                @if($settings->verified_properties_only == 'yes')
                <td>
                    @if($p->status == 'verified')
                        <div class="badge bg-success text-white">Verified</div>
                    @elseif($p->status == 'pending' || empty($p->status))
                        <div class="badge bg-warning text-white">Pending</div>
                    @elseif($p->status == 'unverified')
                        <div class="badge bg-danger text-white">Disapproved</div>
                    @endif
                </td>
                @endif

                <td>
                    @if($p->is_featured == 'yes')
                        <div class="badge bg-success text-white">Featured</div>
                    @else
                        <div class="badge bg-danger text-white">No</div>
                    @endif
                </td>
                
                <td>
                    <div class="action-dots float-end">
                        <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('main.view-rental',$p->slug) }}"><i class="fa-regular fa-eye"></i> View Property</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.edit-other-rental',$p->slug) }}"><i class="fa-regular fa-pencil"></i> Edit Property</a></li>
                            @if($p->is_featured == 'no')
                            <li><a class="dropdown-item" href="{{ route('admin.feature-other-rental',$p->id) }}"><i class="fa-regular fa-certificate"></i> Feature Property</a></li>
                            @elseif($p->is_featured == 'yes')
                            <li><a class="dropdown-item" href="{{ route('admin.unfeature-other-rental',$p->id) }}"><i class="fa-regular fa-certificate"></i> Unfeature Property</a></li>
                            @endif
                            @if($settings->verified_properties_only == 'yes')
                                @if($p->status == 'verified' || $p->status == 'pending' || empty($p->status))
                                <li><a class="dropdown-item" href="{{ route('admin.reject-other-rental',$p->id) }}"><i class="fa-regular fa-multiply"></i> Reject Property</a></li>
                                @endif
                                @if($p->status == 'unverified' || $p->status == 'pending' || empty($p->status))
                                <li><a class="dropdown-item" href="{{ route('admin.verify-other-rental',$p->id) }}"><i class="fa-regular fa-check"></i> Verify Property</a></li>
                                @endif
                            @endif
                            <li><a class="dropdown-item delete" href="javascript:void(0);" data-id="{{ $p->id }}"><i class="fa-regular fa-trash"></i> Delete Property</a></li>
                        </ul>
                    </div>
                </td>
            </tr>
        @endforeach
    @else
        <tr>
            <td colspan="{{ $settings->verified_properties_only == 'yes' ? 7 : 6 }}" class="text-center">No Properties found</td>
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
		    window.open(`{{ route("admin.delete-other-rental", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection
