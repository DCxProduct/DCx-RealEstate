@extends('layouts.admin')
@section('title') {{ __('Manage Payments') }} @endsection
@section('style')
<link rel="stylesheet" href="{{ asset('main/css/payment-table.css') }}?v={{ filemtime(public_path('main/css/payment-table.css')) }}">
@endsection

@section('content')
<div class="row"><div class="col-md-12 mt-5">
    <div class="bg-white card-box dcx-list-panel border-20 payments-panel">
        <div class="dcx-list-heading">
            <div><h1>@yield('title')</h1></div>
            <span class="payment-pending-count"><span aria-hidden="true"></span>{{ number_format($payments->count()) }} {{ __('pending') }}</span>
        </div>
        <table id="dataTable" class="table property-list-table payments-table">
            <thead><tr>
                <th>#</th><th>{{ __('Date Submitted') }}</th><th data-table-primary>{{ __('User Details') }}</th><th>{{ __('Plan') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Proof') }}</th><th class="text-end">{{ __('Actions') }}</th>
            </tr></thead>
            <tbody>
            @foreach($payments as $pay)
                <tr>
                    <td class="payment-index">{{ $loop->iteration }}</td>
                    <td><time class="payment-date" datetime="{{ \Carbon\Carbon::parse($pay->created_at)->toIso8601String() }}"><span>{{ \Carbon\Carbon::parse($pay->created_at)->format('d M Y') }}</span><small>{{ \Carbon\Carbon::parse($pay->created_at)->format('h:i A') }}</small></time></td>
                    <td><div class="payment-person"><span class="payment-avatar" aria-hidden="true">{{ strtoupper(substr($pay->user_name, 0, 1)) }}</span><div><span class="payment-name">{{ $pay->user_name }}</span><span class="payment-email">{{ $pay->email }}</span></div></div></td>
                    <td>
                        @php $isYearly = $pay->amount > 20; @endphp
                        <span class="payment-period" data-period="{{ $isYearly ? 'yearly' : 'monthly' }}"><i class="fa-regular {{ $isYearly ? 'fa-calendar-check' : 'fa-calendar' }}" aria-hidden="true"></i>{{ $isYearly ? __('Yearly') : __('Monthly') }}</span>
                    </td>
                    <td><span class="payment-amount">${{ number_format($pay->amount, 2) }}</span></td>
                    <td>
                        @if(!empty($pay->payment_proof))
                        <button type="button" class="payment-proof" data-bs-toggle="modal" data-bs-target="#slipModal" onclick="showSlip(this.querySelector('img').src)" aria-label="{{ __('View payment proof for :name', ['name' => $pay->user_name]) }}">
                            <img src="{{ asset('uploads/payment_slips/'.$pay->payment_proof) }}" alt="" loading="lazy"><span>{{ __('View proof') }}</span><i class="fa-regular fa-arrow-up-right" aria-hidden="true"></i>
                        </button>
                        @else<span class="payment-no-proof">{{ __('No proof') }}</span>@endif
                    </td>
                    <td><div class="payment-actions">
                        @adminRoute('admin.payment.approve')
                        <a href="{{ route('admin.payment.approve', $pay->id) }}" class="payment-action payment-approve" onclick="return confirm({{ json_encode(__('Approve this payment?')) }})"><i class="fa-solid fa-check" aria-hidden="true"></i><span>{{ __('Approve') }}</span></a>
                        @endadminRoute
                        @adminRoute('admin.payment.reject')
                        <a href="{{ route('admin.payment.reject', $pay->id) }}" class="payment-action payment-reject" onclick="return confirm({{ json_encode(__('Reject this payment?')) }})"><i class="fa-solid fa-xmark" aria-hidden="true"></i><span>{{ __('Reject') }}</span></a>
                        @endadminRoute
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div></div>

<div class="modal fade payment-proof-modal" id="slipModal" tabindex="-1" aria-labelledby="payment-proof-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header"><div class="payment-proof-heading"><span aria-hidden="true"><i class="fa-regular fa-file-lines"></i></span><h5 class="modal-title" id="payment-proof-title">{{ __('Payment proof') }}</h5></div><button type="button" class="payment-proof-close" data-bs-dismiss="modal" aria-label="{{ __('Close payment proof') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
            <div class="modal-body"><img src="" id="modalImage" alt="Payment proof"></div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            dom: "<'row'<'col-md-4 col-sm-12'f><'col-md-5 col-sm-12 text-center'B><'col-md-3 col-sm-12'l>>" +
                 "<'row'<'col-12'tr>>" +
                 "<'row'<'col-md-5 col-sm-12'i><'col-md-7 col-sm-12'p>>",
            buttons: [
                @adminCan('payments', 'copy')
{ extend: 'copy', className: 'btn btn-sm btn-primary' },
@endadminCan
                @adminCan('payments', 'export_excel')
{ extend: 'excel', className: 'btn btn-sm btn-primary' },
@endadminCan
                @adminCan('payments', 'export_pdf')
{ extend: 'pdf', className: 'btn btn-sm btn-primary' },
@endadminCan
                @adminCan('payments', 'print')
{ extend: 'print', className: 'btn btn-sm btn-primary' }
@endadminCan
            ],
            columnDefs: [
                { orderable: false, targets: [5, 6] }, 
            ],
            order: [[ 1, "desc" ]] 
        });
    });

    function showSlip(imageUrl) {
        document.getElementById('modalImage').src = imageUrl;
    }
</script>
@endsection
