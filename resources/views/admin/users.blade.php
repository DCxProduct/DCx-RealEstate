@extends('layouts.admin')
@section('title') {{ __('Manage Users') }} @endsection
@section('content')
<div class="bg-white card-box dcx-list-panel p0 border-20">
<div class="dcx-list-heading"><div><h1>@yield('title')</h1></div></div>

    <div class="table-responsive pt-25 pb-25 pe-4 ps-4">
        <table id="dataTable" class="table property-list-table">
            <thead>
			  <tr>
			    <th>#</th>
			    <th>{{ __('Ful Name') }}</th>
			    <th>{{ __('Email') }}</th>
			    <th>{{ __('Contact Number') }}</th>
			    {{-- <th>Type</th> --}}
			    <th>{{ __('Status') }}</th>
			    <th>{{ __('Actions') }}</th>
			  </tr>
			</thead>
			<tbody>
				@if(count($users) > 0)
					<?php $i= 1; ?>
					@foreach($users as $user)
					<tr>
					<td>{{ $i++ }}</td>
					<td>{{ $user->name }}</td>
					<td>{{ $user->email }}</td>
					<td>{{ $user->phone }}</td>
					{{-- <td>
						@if($user->role == 'owner')
							<div class="badge btn-bg text-white">Owner</div>
						@elseif($user->role == 'agent')
							<div class="badge btn-bg text-white">Agent</div>
						@elseif($user->role == 'renter')
							<div class="badge btn-bg text-white">Renter</div>
						@endif
					</td> --}}
					<td>
						@if(empty($user->status))
							<div class="badge bg-success text-white">{{ __('Active') }}</div>
						@elseif($user->status == 'ban')
							<div class="badge bg-danger text-white">{{ __('Blocked') }}</div>
						@endif
					</td>
					<td>
						<div class="action-dots float-end">
                            <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="adm-action-label">{{ __('Actions') }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                              <li>@adminRoute('admin.change-user-password')
<a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#passModal-{{ $user->id }}"><i class="fa-regular fa-key"></i> {{ __('Change Password') }}</a>
@endadminRoute</li>
                              @if($user->status == 'ban')
				               <li> @adminRoute('admin.unban-user')
<a class="dropdown-item " href="{{ route('admin.unban-user',$user->id) }}"><i class="fa-regular fa-ban"></i> {{ __('Unblock User') }}</a>
@endadminRoute</li>
				              @else
								<li>@adminRoute('admin.ban-user')
<a class="dropdown-item " href="{{ route('admin.ban-user',$user->id) }}"><i class="fa-regular fa-ban"></i> {{ __('Block User') }}</a>
@endadminRoute</li>
			                  @endif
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
@endsection
@section('script')
@if(count($users) > 0)
@foreach($users as $user)
<div class="modal fade" id="passModal-{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="container">
            <div class="remove-account-popup text-center modal-content">
                <button type="button" class="btn btn-sm btn-outline-secondary adm-dismiss-btn" data-bs-dismiss="modal" aria-label="{{ __('Close') }}">{{ __('Close') }}</button>
                <center>
	                <div class="p-2 rounded-circle btn-bg" style="width:70px; height:70px;">
	                	<i class="fa-regular fa-fingerprint fa-3x text-white"></i>
	                </div>
                </center>
                <br>
                <form method="post" action="{{ route('admin.change-user-password') }}">
		      		@csrf
		      		<input type="hidden" name="user" value="{{ $user->id }}">
		      		<div class="row justify-content-center">
		      			<div class="col-2">
		      				<label>{{ __('New Password:') }}</label>
		      			</div>
		      			<div class="col-6">
		      				<input type="password" class="form-control" name="password" required><br>
		      			</div>
		      		</div>
	                <div class="button-group d-inline-flex justify-content-center align-items-center pt-15">
                        @adminRoute('admin.change-user-password')
                            <button type="submit" class="btn btn-one"><i class="fa-regular fa-key"></i> {{ __('Update Password') }}</button>
                        @endadminRoute
	                    <button type="button" class="btn btn-outline-secondary fw-500 ms-3" data-bs-dismiss="modal" aria-label="{{ __('Close') }}">{{ __('Cancel') }}</button>
	                </div>
                </form>
            </div>
            <!-- /.remove-account-popup -->
        </div>
    </div>
</div>
@endforeach
@endif
<script type="text/javascript">
	$('#dataTable').DataTable({
        language: { emptyTable: @js(__('No User found')) },
      dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
           "<'row'<'col-12'tr>>" +
           "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
      autoWidth: true,
      responsive: true,
      buttons: [
        @adminCan('users', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('users', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('users', 'export_csv')
{ extend: 'csv', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('users', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary btn-bg' },
@endadminCan
        @adminCan('users', 'print')
{ extend: 'print', className: 'btn btn-sm btn-primary btn-bg' }
@endadminCan
      ],
      lengthMenu: [
        [20, 30, 40,50,100, -1],
        [20, 30, 40,50,100, "All"]
      ],
      columnDefs: [
        { orderable: false, targets: 5 },
      ]
    });
</script>
@endsection
