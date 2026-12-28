@extends('layouts.admin')
@section('title') {{ __('Testimonials') }} @endsection

@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><h4><i class="fa-regular fa-plus"></i>{{ __('Edit Testimonial') }}</h4></div></div>
<div class="dcx-form-content">
<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			
			<form enctype="multipart/form-data" method="post" action="{{ route('admin.update-testimonial') }}">
				@csrf
				<input type="hidden" name="id" value="{{ $testimonial->id }}">
				<div class="row">
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-10">
							<label>{{ __('Name:') }}</label>
							<input class="form-control" value="{{ $testimonial->name }}"  name="name" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-10">
							<label>{{ __('Title:') }}</label>
							<input class="form-control" value="{{ $testimonial->title }}"  name="title" required>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<div class="col-md-12">
								<div class="dash-input-wrapper mb-10">
									<label>{{ __('Image:') }}</label>
									<input style="padding:14px;" type="file" class="form-control" name="image">
								</div>
							</div>
							<div class="col-md-12">
								<div class="dash-input-wrapper">
									<label>{{ __('Description:') }}</label>
									<textarea name="description" class="size-lg">{{ $testimonial->description }}</textarea>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<img class="img-fluid" style="height: 200px;" src='{{ asset("uploads/media/$testimonial->image") }}'>
						</div>
					</div>
					<div class="col-md-12">
						<div class="dash-input-wrapper">
							<label>&nbsp;</label>
							<div class="d-grid">
                                @adminRoute('admin.update-testimonial')
                                    <button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> {{ __('Update Testimonial') }}</button>
                                @endadminRoute
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
	<div class="col-md-12 mt-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			<table id="dataTable" class="table property-list-table">
	            <thead>
				  <tr>
				    <th>#</th>
				    <th>{{ __('Name') }}</th>
				    <th>{{ __('Title') }}</th>
				    <th>{{ __('Message') }}</th>
				    <th>{{ __('Actions') }}</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($testimonials) > 0)
						<?php $i= 1; ?>
						@foreach($testimonials as $t)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $t->name }}</td>
						<td>{{ $t->title }}</td>
						<td>{!! $t->description !!}</td>
						<td>
							<div class="action-dots float-end">
	                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
	                            </button>
	                            <ul class="dropdown-menu dropdown-menu-end">
					                <li>@adminRoute('admin.edit-property-type')
<a class="dropdown-item " href="{{ route('admin.edit-property-type',$t->id) }}"><i class="fa-regular fa-pencil"></i> {{ __('Edit Review') }}</a>
@endadminRoute</li>
									<li>@adminRoute('admin.delete-testimonial')
<a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $t->id }}"><i class="fa-regular fa-trash"></i> {{ __('Delete Review') }}</a>
@endadminRoute</li>
	                            </ul>
	                        </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td></td>
						<td>{{ __('No Testimonials found') }}</td>
						<td></td>
						<td></td>
					</tr>
					@endif
				</tbody>
	        </table>
	        <!-- /.table property-list-table -->
		</div>
	</div>
</div>

</div>
</section>
@endsection
@section('script')
<script type="text/javascript">
	$('.icon').iconpicker();
	$('.select2').select2({
        width: '100%',
        allowClear: false,
        placeholder: "{{ __('contents.select') }}"
    });
</script>
<script type="text/javascript">
	$('#dataTable').DataTable({
		dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
           "<'row'<'col-12'tr>>" +
           "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
      autoWidth: true,
      responsive: true,
      buttons: [
        @adminCan('testimonials', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('testimonials', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('testimonials', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('testimonials', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('testimonials', 'print')
{ extend: 'print', className: 'btn btn-sm btn-primary btn-bg' }
@endadminCan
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
		  title: @js(__('Are you sure?')),
		  text: @js(__('Once you confirm, this action cannot be undone!')),
		  icon: "warning",
		  showCancelButton: true,
		  confirmButtonColor: "#3085d6",
		  cancelButtonColor: "#d33",
		  confirmButtonText: @js(__('Yes, delete!'))
		}).then((result) => {
		  if (result.isConfirmed) {
		    window.open(`{{ route("admin.delete-testimonial", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
		  }
		});
	});
</script>
@endsection
