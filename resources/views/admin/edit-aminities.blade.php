@extends('layouts.admin')
@section('title') {{ __('Edit Aminities') }} @endsection
@section('style')
<style>
	.iconpicker-popover.popover.fade.in.bottom{
		opacity: 1 !important;
	}
</style>
@endsection
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><h4><i class="fa-regular fa-plus"></i>{{ __('Edit Aminity') }}</h4></div><a class="btn btn-two" href="{{ route('admin.manage-aminities') }}"><i class="fa-regular fa-plus"></i> {{ __('Add New Aminity') }}</a></div>
<div class="dcx-form-content">
<div class="row">
	
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20 dcx-form-section">
			
			<form method="post" action="{{ route('admin.update-aminity') }}">
				<input type="hidden" name="id" value="{{ $aminty->id }}">
				@csrf
				<div class="row">
					<div class="col-md-4 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>{{ __('Title') }}</label>
							<input class="form-control" value="{{ $aminty->title_en }}"  name="title" required>
						</div>
					</div>
					<div class="col-md-4 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>{{ __('Icon:') }}</label>
							<input class="form-control icon"   value="{{ $aminty->icon }}"  name="icon" required>
						</div>
					</div>
					<div class="col-md-4 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>{{ __('Status:') }}</label>
							<center>
								<input data-size="lg" name="status" value="active" type="checkbox" data-toggle="switchbutton"  data-onlabel="<i class='fa-regular fa-check text-white'></i> {{ __('Active') }}" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> {{ __('Inactive') }}" {{ ($aminty->status == 'active') ? 'checked':'' }} >
							</center>
						</div>
					</div>
					<div class="col-md-12 mt-5 mb-5">
						<div class="dash-input-wrapper mb-30">
							<label>{{ __('Propety Type:') }}</label>
							<select name="property_type[]" id="property_type" class="select2" multiple>
			         	<option value=" " disabled> {{ __('contents.select') }}</option>
			         	@foreach($property_types as $t)
			         	<option value="{{ $t->id }}" <?= (in_array($t->id, $types))?'selected':''; ?> >{{ $t->title_en }}</option>
			         	@endforeach
							</select>
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group">
							<label>&nbsp;</label>
							<div class="d-grid">
                                @adminRoute('admin.update-aminity')
                                    <button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> {{ __('Update Aminity') }}</button>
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
				    <th>{{ __('Title') }}</th>
				    <th>{{ __('Icon') }}</th>
				    <th>{{ __('Status') }}</th>
				    <th>{{ __('Actions') }}</th>
				  </tr>
				</thead>
				<tbody>
					@if(count($aminites) > 0)
						<?php $i= 1; ?>
						@foreach($aminites as $aminity)
						<tr>
						<td>{{ $i++ }}</td>
						<td>{{ $aminity->title_en }}</td>
						<td><i class="{{ $aminity->icon }} fa-2x"></i></td>
						<td>
							@if($aminity->status == 'active')
								<div class="badge bg-success text-white">{{ __('Active') }}</div>
							@elseif($aminity->status == 'inactive')
								<div class="badge bg-danger text-white">{{ __('Inactive') }}</div>
							@endif
						</td>
						<td>
							<div class="action-dots float-end">
                <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
                </button>
	              <ul class="dropdown-menu dropdown-menu-end">
					        <li>@adminRoute('admin.edit-aminity')
<a class="dropdown-item " href="{{ route('admin.edit-aminity',$aminity->id) }}"><i class="fa-regular fa-pencil"></i> {{ __('Edit Aminity') }}</a>
@endadminRoute</li>
									<li>@adminRoute('admin.delete-aminity')
<a class="dropdown-item delete" href="javascript::void(0);" data-id="{{ $aminity->id }}"><i class="fa-regular fa-trash"></i> {{ __('Delete Aminity') }}</a>
@endadminRoute</li>
	              </ul>
	            </div>
						</td>
						</tr>
						@endforeach
					@else
					<tr>
						<td></td>
						<td>{{ __('No Aminity found') }}</td>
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
        @adminCan('amenities', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('amenities', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('amenities', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('amenities', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('amenities', 'print')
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
			    window.open(`{{ route("admin.delete-aminity", [":dataId"]) }}`.replace(':dataId', dataId),"_self");
			  }
			});
		});
</script>
@endsection
