@extends('layouts.user')
@section('title') {{ __('Pay with QR') }} @endsection

@section('content')

<style>
    .btn-custom-blue {
        background-color: #1d3a8c !important;
        border-color: #1d3a8c !important;
        color: white !important;
        padding-top: 5px !important;
        padding-bottom: 5px !important;
    }
    .btn-custom-blue:hover {
        opacity: 0.9;
        color: white !important;
    }
    .btn-outline-dark {
        padding-top: 5px !important;
        padding-bottom: 5px !important;
    }
    .btn-back-custom {
        color: #212529; /* Default Dark Color */
        transition: all 0.3s ease;
    }
    
    .btn-back-custom:hover {
        color: #1d3a8c; /* Your Custom Blue */
    }

    .btn-back-custom:hover .arrow-icon {
        transform: translateX(-4px); /* Moves the arrow left on hover */
    }

    .arrow-icon {
        display: inline-block;
        transition: transform 0.3s ease;
    }
</style>

        <div class="container text-center mt-5" style="padding-bottom: 50px;">
            <div class="card shadow p-4" style="max-width: 580px; margin: 0 auto; border-radius: 15px;">
                
                {{-- 1. TOP ROW: Only Back Button --}}
                <div class="d-flex align-items-center justify-content-start mb-3">
            <a href="{{ route('user.membership') }}" class="btn-back-custom text-decoration-none d-flex align-items-center gap-2" style="padding: 5px 0;">
                {{-- Arrow with animation class --}}
                <span class="arrow-icon" style="font-size: 1.5rem; line-height: 1;">&#8592;</span> 
                
                {{-- Text --}}
                <span style="font-size: 1.1rem; font-weight: 700;">{{ __('Back') }}</span>
            </a>
        </div>

        <hr>
        
        {{-- 2. CENTERED INFO: Scan to Pay + Price + Plan --}}
        <div class="text-center">
            <h3 class="mb-2 ">{{ __('Scan to Pay') }}</h3>
            <h2 class="text-success fw-bold" style="font-size: 2.5rem;">${{ $price }}</h2>
            <p class="text-muted">{{ __('Plan:') }} {{ $plan->{'title_'.app()->getLocale()} ?? $plan->title }}</p>
        </div>

        <hr>

        {{-- Bank Selection Buttons --}}
        <div class="d-flex justify-content-center mb-3 gap-2">
            <a href="javascript:void(0)" onclick="showQR('aba')" id="btn-aba" class="btn btn-custom-blue w-50 sm fw-bold">
                ABA Bank
            </a>
            <a href="javascript:void(0)" onclick="showQR('acleda')" id="btn-acleda" class="btn btn-outline-dark w-50 sm fw-bold">
                ACLEDA
            </a>
        </div>

        {{-- QR Code Areas --}}
        <div id="qr-aba" class="my-4 d-flex justify-content-center flex-column align-items-center">
            <img src="{{ asset('images/payment/aba_qr.jpg') }}" 
                 onclick="zoomImage(this.src)"
                 alt="ABA QR" 
                 style="width: 100%; max-width: 300px; border-radius: 10px; border: 1px solid #ddd; cursor: pointer;"
                 title="{{ __('Click to Zoom') }}">
        </div>

        <div id="qr-acleda" class="my-4 justify-content-center flex-column align-items-center" style="display: none;">
            <img src="{{ asset('images/payment/acleda_qr.jpg') }}" 
                 onclick="zoomImage(this.src)"
                 alt="ACLEDA QR" 
                 style="width: 100%; max-width: 300px; border-radius: 10px; border: 1px solid #ddd; cursor: pointer;"
                 title="{{ __('Click to Zoom') }}">
        </div>

        <div class="text-start bg-light p-3 rounded">
            <strong>{{ __('Instructions:') }}</strong>
            <ul class="mb-0 ps-3">
                <li>{{ __('Select the ABA / ACLEDA Bank above.') }}</li>
                <li>{{ __('Scan the QR code.') }}</li>
                <li>{{ __('Input Amount:') }} <strong>${{ $price }}</strong></li>
                <li>{{ __('After completing the payment, please upload the invoice as proof of confirmation.') }}</li>
            </ul>
        </div>

        <form action="{{ route('user.payment.manual.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="plan_id" value="{{ $plan->id ?? '' }}">
            <input type="hidden" name="amount" value="{{ $price }}">

            <div class="text-start mt-4">
                <label class="form-label fw-bold">{{ __('Upload Payment Invoice:') }}</label>
                <input type="file" class="form-control form-control-lg" name="payment_slip" accept="image/*" required>
            </div>

            <hr>
            <button type="submit" class="btn btn-custom-blue w-100 sm fw-bold mb-2">{{ __('Confirm Payment') }}</button>
        </form>
    </div>
</div>

{{-- Modal and Script remain same --}}
<div id="imageModal" onclick="closeZoom()" style="display:none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.8); align-items: center; justify-content: center;">
    <span style="position: absolute; top: 20px; right: 35px; color: #f1f1f1; font-size: 40px; font-weight: bold; cursor: pointer;">&times;</span>
    <img class="modal-content" id="zoomedImg" style="margin: auto; display: block; width: 80%; max-width: 500px; border-radius: 10px;">
</div>

<script>
    function showQR(bank) {
        document.getElementById('qr-aba').style.display = 'none';
        document.getElementById('qr-aba').classList.remove('d-flex');
        document.getElementById('qr-acleda').style.display = 'none';
        document.getElementById('qr-acleda').classList.remove('d-flex');
        
        document.getElementById('btn-aba').className = 'btn btn-outline-dark w-50 sm fw-bold';
        document.getElementById('btn-acleda').className = 'btn btn-outline-dark w-50 sm fw-bold';

        var selected = document.getElementById('qr-' + bank);
        selected.style.display = 'flex'; 
        selected.classList.add('d-flex'); 
        
        document.getElementById('btn-' + bank).className = 'btn btn-custom-blue w-50 sm fw-bold';
    }

    function zoomImage(src) {
        var modal = document.getElementById("imageModal");
        var modalImg = document.getElementById("zoomedImg");
        modal.style.display = "flex"; 
        modalImg.src = src; 
    }

    function closeZoom() {
        document.getElementById("imageModal").style.display = "none";
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            closeZoom();
        }
    });
</script>
@endsection