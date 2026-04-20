@extends('layouts.user')
@section('title') My Subscriptions @endsection
@section('style')
<style>
    /* --- Table Header Styling (Black & Compact) --- */
    #dataTable thead th {
        background-color: #000000 !important; /* Black background */
        color: #ffffff !important; /* White text */
        font-size: 12px !important; /* Small font size */
        text-transform: uppercase;
        font-weight: 600;
        padding: 12px 15px !important; /* Compact padding */
        border-bottom: none !important;
        white-space: nowrap;
        vertical-align: middle;
    }

    /* --- SPECIFIC FIX: Only make the Amount column (7th column) not wrap --- */
    #dataTable tbody td:nth-child(7) {
        white-space: nowrap !important;
    }

    
    {{-- #dataTable tbody td:nth-child(6),
    #dataTable tbody td:nth-child(7) {
        white-space: nowrap !important;
        vertical-align: middle;
    } --}}

    /* Makes sorting icons white */
    table.dataTable thead .sorting:before, table.dataTable thead .sorting_asc:before, table.dataTable thead .sorting_desc:before,
    table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after {
        color: #ffffff !important;
        opacity: 0.6;
    }


    .dataTables_wrapper .dataTables_paginate,
    .dataTables_wrapper .dataTables_info {
        border-top: 0 !important;
        padding-top: 15px;
    }
</style>
@endsection
@section('content')
<div class="row justify-content-start">
    <div class="col-md-4">
        {{-- <a class="btn-one mb-3" href="{{ route('admin.manage-roles') }}"><i class="fa-regular fa-plus"></i> Manage Roles</a> --}}
        <a class="btn-one mb-3 float-start" href="{{ route('user.membership') }}"><i class="fa-regular fa-arrow-left"></i>Back</a>
    </div>
</div>
<div class="row">
    <div class="col-md-12 mt-5">
        <div class="bg-white card-box border-20">
                <table id="dataTable" class="table property-list-table">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Hash</th>
                        <th>Subscribed At</th>
                        <th>Expiring At</th>
                        <th>Subscription Type</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Status</th>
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
                                    <div class="badge bg-primary text-white">Subscription</div>
                                @elseif($s->type == 'trial')
                                    <div class="badge bg-primary text-white">Trial</div>
                                @endif
                            </td>
                            <td>{{ $plan->{"title_".app()->getLocale()} }}</td>
                            <td>{{ $settings->currency_symbol." ".$s->amount." ".$settings->currency_code }}</td>
                            <td>
                                @if($s->status == 'active')
                                    <div class="badge bg-success text-white">Active</div>
								@elseif($s->status == 'pending')
                                    <div class="badge bg-secondary text-white">Pending</div>
                                @elseif($s->status == 'inactive')
                                    <div class="badge bg-warning text-white">Inactive</div>
                                @elseif($s->status == 'expired')
                                    <div class="badge bg-danger text-white">Expired</div>
                                @elseif($s->status == 'failed')
                                    <div class="badge bg-danger text-white">Failed</div>
                                @endif
                            </td>
                            </tr>
                            @endforeach
                        @else
                        <tr>
                            <td colspan="8">No Subscriptions found</td>
                        </tr>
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
                title: 'Thank you!',
                text: 'Your payment submitted! Please wait for Admin approval.', // The text you requested
                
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