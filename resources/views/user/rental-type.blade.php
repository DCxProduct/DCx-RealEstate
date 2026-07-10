@extends('layouts.user')
@section('title') {{ __('contents.newOtherRental') }}  @endsection
@section('style')
<style>
    .other-rental-create-shell {
        display: grid;
        gap: 24px;
    }

    .other-rental-create-hero {
        position: relative;
        overflow: hidden;
        padding: 32px;
        border-radius: 28px;
        background: linear-gradient(135deg, #1c4b89 0%, #2c7a9d 55%, #ecf6ff 100%);
        color: #ffffff;
    }

    .other-rental-create-hero::after {
        content: "";
        position: absolute;
        inset: auto -80px -90px auto;
        width: 240px;
        height: 240px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
    }

    .other-rental-create-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .other-rental-create-title {
        margin: 18px 0 10px;
        color: #ffffff;
        font-size: 38px;
        line-height: 1.05;
        font-weight: 800;
        max-width: 620px;
    }

    .other-rental-create-copy {
        max-width: 620px;
        margin: 0;
        color: rgba(255, 255, 255, 0.88);
        font-size: 16px;
        line-height: 1.7;
    }

    .other-rental-create-steps {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-top: 28px;
    }

    .other-rental-create-step {
        padding: 16px 18px;
        border-radius: 18px;
        background: rgba(11, 32, 58, 0.18);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .other-rental-create-step strong {
        display: block;
        margin-bottom: 6px;
        color: #ffffff;
        font-size: 15px;
        font-weight: 700;
    }

    .other-rental-create-step span {
        display: block;
        color: rgba(255, 255, 255, 0.82);
        font-size: 13px;
        line-height: 1.5;
    }

    .other-rental-type-panel {
        padding: 28px;
        border-radius: 28px;
        background: #ffffff;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
    }

    .other-rental-type-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .other-rental-type-head h4 {
        margin: 0;
        color: #111827;
        font-size: 28px;
        font-weight: 800;
    }

    .other-rental-type-head p {
        margin: 8px 0 0;
        color: #6b7280;
        font-size: 15px;
        line-height: 1.6;
    }

    .other-rental-type-hint {
        color: #1d4d8f;
        font-size: 13px;
        font-weight: 700;
    }

    .other-rental-type-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .other-rental-type-card input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .other-rental-type-card label {
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-height: 196px;
        padding: 22px;
        border: 1px solid #dbe3ef;
        border-radius: 24px;
        background: linear-gradient(180deg, #ffffff 0%, #f9fbff 100%);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .other-rental-type-card label:hover {
        transform: translateY(-4px);
        border-color: #9cb7dd;
        box-shadow: 0 18px 30px rgba(29, 77, 143, 0.1);
    }

    .other-rental-type-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 62px;
        height: 62px;
        border-radius: 20px;
        background: rgba(29, 77, 143, 0.1);
        color: #1d4d8f;
        font-size: 26px;
    }

    .other-rental-type-card strong {
        display: block;
        color: #111827;
        font-size: 20px;
        line-height: 1.2;
        font-weight: 800;
    }

    .other-rental-type-card span {
        display: block;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .other-rental-type-check {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: auto;
        color: #8a94a6;
        font-size: 13px;
        font-weight: 700;
    }

    .other-rental-type-card input:checked + label {
        border-color: #1d4d8f;
        background: linear-gradient(180deg, #f8fbff 0%, #edf5ff 100%);
        box-shadow: 0 20px 34px rgba(29, 77, 143, 0.16);
    }

    .other-rental-type-card input:checked + label .other-rental-type-icon {
        background: #1d4d8f;
        color: #ffffff;
    }

    .other-rental-type-card input:checked + label .other-rental-type-check {
        color: #1d4d8f;
    }

    .other-rental-type-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 24px;
    }

    .other-rental-type-next {
        min-width: 220px;
        min-height: 54px;
        border: 0;
        border-radius: 16px;
        background: #1d4d8f;
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        transition: background 0.2s ease, opacity 0.2s ease;
    }

    .other-rental-type-next:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .other-rental-type-next:not(:disabled):hover {
        background: #173d72;
    }

    @media (max-width: 991.98px) {
        .other-rental-create-title {
            font-size: 32px;
        }

        .other-rental-create-steps,
        .other-rental-type-grid {
            grid-template-columns: 1fr;
        }

        .other-rental-type-head {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 767.98px) {
        .other-rental-create-hero,
        .other-rental-type-panel {
            padding: 22px;
            border-radius: 22px;
        }

        .other-rental-create-title {
            font-size: 28px;
        }

        .other-rental-type-head h4 {
            font-size: 24px;
        }

        .other-rental-type-actions {
            justify-content: stretch;
        }

        .other-rental-type-next {
            width: 100%;
        }
    }
</style>
@endsection
@section('content')
<div class="other-rental-create-shell">
    <section class="other-rental-create-hero">
        <span class="other-rental-create-kicker">
            <i class="fa-regular fa-pen-to-square"></i>
            Create Listing
        </span>
        <h1 class="other-rental-create-title">Post your other rental from the user dashboard</h1>
        <p class="other-rental-create-copy">Choose the rental category first, then we will guide you through location, overview, photos, and the extra details needed for that type.</p>
        <div class="other-rental-create-steps">
            <div class="other-rental-create-step">
                <strong>1. Choose Type</strong>
                <span>Select the rental category you want to publish.</span>
            </div>
            <div class="other-rental-create-step">
                <strong>2. Add Details</strong>
                <span>Fill in address, title, contact, pricing, and photos.</span>
            </div>
            <div class="other-rental-create-step">
                <strong>3. Go Live</strong>
                <span>Submit the listing and manage it from your dashboard.</span>
            </div>
        </div>
    </section>

    <section class="other-rental-type-panel">
        <div class="other-rental-type-head">
            <div>
                <h4>{{ __('contents.selectRetnalType') }}</h4>
                <p>Pick the option that best matches what you want to rent out. The form will automatically adapt to that rental type.</p>
            </div>
            <span class="other-rental-type-hint">Step 1 of 2</span>
        </div>

        <input type="hidden" id="selected" value=" ">
        <div class="other-rental-type-grid">
            @php $i=0; @endphp
            @foreach($rental_types as $type)
            <div class="other-rental-type-card">
                <input type="radio" name="type" id="RentalType-{{ $i }}" value="{{ $type->id }}" class="RType">
                <label for="RentalType-{{ $i++ }}">
                    <span class="other-rental-type-icon">
                        <i class="{{ (!empty($type->icon)) ? $type->icon : 'fa-thin fa-city' }}"></i>
                    </span>
                    <strong>{{ $type->{'title_'.app()->getLocale()} }}</strong>
                    <span>Use this flow to create a public listing with location, photos, contact details, and rental-specific information.</span>
                    <span class="other-rental-type-check">
                        <i class="fa-regular fa-circle-check"></i>
                        Select this type
                    </span>
                </label>
            </div>
            @endforeach
        </div>

        <div class="other-rental-type-actions">
            <button id="next" class="other-rental-type-next" disabled>Continue to Listing Form</button>
        </div>
    </section>
</div>
@endsection
@section('script')
<script type="text/javascript">
	$(document).ready(function () {
		// Disable Next button by default
		$('#next').prop('disabled', true);

		// On radio button change
		$('.RType').change(function () {
			$('#next').prop('disabled', false);
		});

		// On click Next
		$('#next').click(function () {
			const selectedType = $('input[name="type"]:checked').val();
			if (!selectedType) {
				toastr.error("Oops! Please select a type to continue...");
				return;
			}
			const route = `{{ route("user.post-new-other-rental", [":dataId"]) }}`.replace(':dataId', selectedType);
			window.location.href = route;
		});
	});
</script>
@endsection

