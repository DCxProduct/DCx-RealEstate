@extends('layouts.user')
@section('title') {{ __('My Subscriptions') }} @endsection
@section('style')
<style>
    /* --- SPECIFIC FIX: Only make the Amount column (7th column) not wrap --- */
    #dataTable tbody td:nth-child(7) {
        white-space: nowrap !important;
    }

    
    {{-- #dataTable tbody td:nth-child(6),
    #dataTable tbody td:nth-child(7) {
        white-space: nowrap !important;
        vertical-align: middle;
    } --}}

    .dataTables_wrapper .dataTables_paginate,
    .dataTables_wrapper .dataTables_info {
        border-top: 0 !important;
        padding-top: 15px;
    }
</style>
@endsection
@section('content')

<div class="row">
    <div class="col-md-12 mt-5">
        <div class="bg-white card-box dcx-list-panel border-20">
<div class="dcx-list-heading"><div><h1>@yield('title')</h1></div><a class="btn-one mb-3 float-start" href="{{ route('user.membership') }}"><i class="fa-regular fa-arrow-left"></i>{{ __('Back') }}</a></div>

                <table id="dataTable" class="table property-list-table">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>{{ __('Hash') }}</th>
                        <th>{{ __('Subscribed At') }}</th>
                        <th>{{ __('Expiring At') }}</th>
                        <th>{{ __('Subscription Type') }}</th>
                        <th>{{ __('Plan') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Status') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                        @if(count($subscriptions) > 0)
                            <?php $i= 1; ?>
                            @foreach($subscriptions as $s)
                            <?php
                                $user = \App\Models\User::findorfail($s->user_id);
                                $plan = \App\Models\Plan::findorfail($s->plan_id);
                            ?>
                            <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $s->hash }}</td>
                            <td>{{ date('d-m-Y h:i:s A', strtotime($s->subscribe_date) ) }}</td>
                            <td>{{ date('d-m-Y h:i:s A', strtotime($s->expiry_date) ) }}</td>
                            <td>
                                @if($s->type == 'subscription')
                                    <div class="badge bg-primary text-white">{{ __('Subscription') }}</div>
                                @elseif($s->type == 'trial')
                                    <div class="badge bg-primary text-white">{{ __('Trial') }}</div>
                                @endif
                            </td>
                            <td>{{ $plan->{"title_".app()->getLocale()} }}</td>
                            <td>{{ $settings->currency_symbol." ".$s->amount." ".$settings->currency_code }}</td>
                            <td>
                                @if($s->status == 'active')
                                    <div class="badge bg-success text-white">{{ __('Active') }}</div>
								@elseif($s->status == 'pending')
                                    <div class="badge bg-secondary text-white">{{ __('Pending') }}</div>
                                @elseif($s->status == 'inactive')
                                    <div class="badge bg-warning text-white">{{ __('Inactive') }}</div>
                                @elseif($s->status == 'expired')
                                    <div class="badge bg-danger text-white">{{ __('Expired') }}</div>
                                @elseif($s->status == 'failed')
                                    <div class="badge bg-danger text-white">{{ __('Failed') }}</div>
                                @endif
                            </td>
                            </tr>
                            @endforeach
                        @endif
				</tbody>
                </table>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
    $(document).ready(function() {
        
        // --- SWEETALERT POPUP LOGIC ---
        @if(session('show_payment_message'))
            Swal.fire({
                icon: 'success',
                title: @js(__('Thank you!')),
                text: @js(__('Your payment submitted! Please wait for Admin approval.')), // The text you requested
                
                confirmButtonText: 'OK',
                confirmButtonColor: '#6f42c1', // Purple
                
                // Big Size Settings
                width: '600px',
                padding: '3em',
                
                customClass: {
                    popup: 'rounded-5',
                    confirmButton: 'px-5 py-2 fs-5 fw-bold',
                    title: 'fs-1',
                    htmlContainer: 'fs-5'
                },
                backdrop: `rgba(0,0,0,0.4)`
            });
        @endif
        // -----------------------------

        // --- DATATABLE LOGIC ---
        $('#dataTable').DataTable({
        language: {emptyTable: @js(__('No Subscriptions found'))},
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
            ]
        });
    });
</script>
@endsection