    @php
        $otherRentalHeroImage = asset('main/images/media/header.png');
    @endphp

    .other-rental-hero {
        position: relative;
        min-height: 430px;
        padding: 118px 0 118px;
        background: url('{{ $otherRentalHeroImage }}') center center/cover no-repeat;
        overflow: visible;
    }

    .other-rental-hero::before {
        content: none;
    }

    .other-rental-hero::after {
        content: none;
    }

    .other-rental-hero .container {
        position: relative;
        z-index: 1;
        max-width: 100%;
        padding-left: 56px;
        padding-right: 56px;
    }

    .other-rental-hero-layout {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
        min-height: 220px;
    }

    .other-rental-hero-copy {
        max-width: 390px;
        color: #111827;
    }

    .other-rental-hero-title {
        margin: 0 0 10px;
        max-width: 390px;
        font-size: clamp(40px, 4.1vw, 56px);
        line-height: 1.04;
        font-weight: 700;
        letter-spacing: -0.03em;
        color: #111111;
    }

    .other-rental-hero-text {
        margin: 0;
        max-width: 330px;
        font-size: 16px;
        line-height: 1.18;
        font-weight: 400;
        color: rgba(17, 24, 39, 0.82);
    }

    .other-rental-search-card {
        position: absolute;
        left: 50%;
        bottom: -44px;
        transform: translateX(-50%);
        width: min(100%, 1040px);
        margin: 0;
        padding: 18px 20px;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
    }

    .other-rental-search-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr) 208px;
        gap: 18px 22px;
        align-items: end;
    }

    .other-rental-search-field {
        position: relative;
    }

    .other-rental-search-label {
        display: block;
        margin: 0 0 10px;
        font-size: 18px;
        line-height: 1.2;
        font-weight: 600;
        color: #1f2937;
    }

    .other-rental-search-control {
        width: 100%;
        height: 52px;
        border: 1px solid #d0d8e5;
        border-radius: 10px;
        background: #ffffff;
        color: #344054;
        font-size: 16px;
        line-height: 1.2;
        font-weight: 500;
        padding: 0 18px;
        box-shadow: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .other-rental-search-control:focus {
        border-color: #7ca7cf;
        box-shadow: 0 0 0 4px rgba(44, 114, 183, 0.12);
        outline: none;
    }

    .other-rental-search-select-wrap,
    .other-rental-search-input-wrap {
        position: relative;
    }

    .other-rental-search-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 46px;
        cursor: pointer;
    }

    .other-rental-search-select-icon,
    .other-rental-search-input-icon {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: #667085;
        pointer-events: none;
        font-size: 18px;
        line-height: 1;
    }

    .other-rental-search-select-icon {
        right: 18px;
    }

    .other-rental-search-input {
        padding-left: 50px;
    }

    .other-rental-search-input::placeholder {
        color: #667085;
        opacity: 1;
    }

    .other-rental-search-input-icon {
        left: 18px;
    }

    .other-rental-search-btn {
        height: 52px;
        border: 0;
        border-radius: 10px;
        background: #0d3f73;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-size: 16px;
        line-height: 1;
        font-weight: 600;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .other-rental-search-btn:hover {
        background: #0a335d;
        transform: translateY(-1px);
    }

    .other-rental-search-btn i {
        font-size: 17px;
        line-height: 1;
    }

    .property-listing-eight.other-rental-results {
        padding-top: 74px;
    }

    .other-rental-summary {
        padding: 40px 0 4px;
        background: #ffffff;
    }

    .other-rental-summary-shell {
        max-width: 1240px;
        margin: 0 auto;
    }

    .other-rental-summary-title {
        margin: 0 0 6px;
        font-size: clamp(24px, 2.1vw, 32px);
        line-height: 1.1;
        font-weight: 500;
        color: #000000;
    }

    .other-rental-summary-meta {
        margin: 0;
        font-size: 11px;
        line-height: 1.35;
        font-weight: 500;
        color: #8d8d8d;
    }

    @media (max-width: 991.98px) {
        .other-rental-hero {
            min-height: 0;
            padding: 110px 0 34px;
        }

        .other-rental-hero .container {
            padding-left: 24px;
            padding-right: 24px;
        }

        .other-rental-hero-layout {
            min-height: 0;
        }

        .other-rental-hero-copy {
            max-width: 100%;
        }

        .other-rental-search-card {
            position: relative;
            width: 100%;
            left: auto;
            bottom: auto;
            transform: none;
            margin-top: 0;
            margin-left: 0;
        }

        .other-rental-search-form {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .property-listing-eight.other-rental-results {
            padding-top: 34px;
        }

        .other-rental-summary {
            padding: 36px 0 4px;
        }
    }

    @media (max-width: 767.98px) {
        .other-rental-hero {
            padding: 96px 0 24px;
            min-height: 0;
            background-position: center center;
        }

        .other-rental-hero .container {
            padding-left: 16px;
            padding-right: 16px;
        }

        .other-rental-hero-title {
            font-size: 36px;
        }

        .other-rental-hero-text {
            font-size: 15px;
            max-width: 280px;
        }

        .other-rental-search-card {
            padding: 16px 14px;
            border-radius: 14px;
            margin-left: 0;
        }

        .other-rental-search-label {
            margin-bottom: 8px;
            font-size: 15px;
        }

        .other-rental-search-control,
        .other-rental-search-btn {
            height: 50px;
            font-size: 15px;
        }

        .other-rental-summary-title {
            font-size: 22px;
        }

        .other-rental-summary-meta {
            font-size: 14px;
        }
    }
