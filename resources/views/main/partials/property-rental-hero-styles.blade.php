    .property-rental-hero {
        position: relative;
        padding: 122px 0 112px;
        background-image: url('{{ !empty($settings->banner_image) ? asset("uploads/media/$settings->banner_image") : asset('main/images/listing/img_12.jpg') }}');
        background-position: center center;
        background-repeat: no-repeat;
        background-size: 115%;
        overflow: hidden;
    }

    .property-rental-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: transparent;
    }

    .property-rental-hero > .container {
        position: relative;
        z-index: 1;
    }

    .property-rental-hero-inner {
        max-width: 1240px;
        margin: 0 auto;
        text-align: center;
    }

    .property-rental-hero-title {
        margin: 0;
        font-size: clamp(40px, 4vw, 58px);
        line-height: 1.04;
        font-weight: 700;
        letter-spacing: -0.03em;
        color: #101828;
    }

    .property-rental-hero-text {
        max-width: 720px;
        margin: 16px auto 0;
        font-size: 20px;
        line-height: 1.6;
        font-weight: 500;
        color: #475467;
    }

    .property-rental-search-card {
        max-width: 1240px;
        margin: 40px auto -62px;
        padding: 12px;
        border: 1px solid rgba(255, 255, 255, 0.75);
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 30px 70px rgba(15, 23, 42, 0.18);
    }

    .property-rental-search-form {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr) minmax(0, 1fr) minmax(0, 0.9fr) auto;
        gap: 0;
        align-items: center;
    }

    .property-rental-search-field {
        position: relative;
        display: grid;
        grid-template-columns: auto minmax(0, 1fr);
        gap: 12px;
        align-items: center;
        min-height: 68px;
        padding: 0 18px;
    }

    .property-rental-search-field + .property-rental-search-field {
        border-left: 1px solid #dbe2ea;
    }

    .property-rental-search-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #f4f7fb;
        color: #1d4f91;
        font-size: 14px;
    }

    .property-rental-search-copy {
        min-width: 0;
    }

    .property-rental-search-label {
        display: block;
        margin-bottom: 2px;
        font-size: 13px;
        line-height: 1.2;
        font-weight: 700;
        color: #101828;
    }

    .property-rental-search-control {
        width: 100%;
        border: 0;
        background: transparent;
        padding: 0;
        font-size: 13px;
        line-height: 1.4;
        font-weight: 500;
        color: #475467;
        box-shadow: none;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
    }

    .property-rental-search-control:focus {
        outline: none;
        box-shadow: none;
    }

    .property-rental-search-select-wrap {
        position: relative;
    }

    .property-rental-search-select-wrap::after {
        content: "\f282";
        font-family: bootstrap-icons !important;
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        font-size: 12px;
        color: #667085;
        pointer-events: none;
    }

    .property-rental-search-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-width: 132px;
        min-height: 56px;
        margin-left: 12px;
        padding: 0 22px;
        border: 0;
        border-radius: 16px;
        background: #103f74;
        color: #ffffff;
        font-size: 16px;
        line-height: 1;
        font-weight: 600;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .property-rental-search-submit:hover,
    .property-rental-search-submit:focus {
        background: #0b3158;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .property-rental-summary {
        padding: 22px 0 10px;
        background: #f5f7fb;
    }

    .property-rental-summary-shell {
        max-width: 1240px;
        margin: 0 auto;
    }

    .property-rental-summary-title {
        margin: 0 0 4px;
        font-size: clamp(26px, 2.2vw, 36px);
        line-height: 1.14;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #101828;
    }

    .property-rental-summary-meta {
        margin: 0;
        font-size: 12px;
        line-height: 1.4;
        font-weight: 500;
        color: #667085;
    }

    @media (max-width: 1199.98px) {
        .property-rental-search-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .property-rental-search-field,
        .property-rental-search-field + .property-rental-search-field {
            min-height: 76px;
            border-left: 0;
            border: 1px solid #dbe2ea;
            border-radius: 18px;
        }

        .property-rental-search-submit {
            width: 100%;
            min-height: 64px;
            margin-left: 0;
        }
    }

    @media (max-width: 991.98px) {
        .property-rental-hero {
            padding: 108px 0 94px;
            background-size: 140%;
        }

        .property-rental-hero .container {
            padding-left: 20px;
            padding-right: 20px;
        }

        .property-rental-search-card {
            margin-bottom: -52px;
            border-radius: 20px;
            padding: 14px;
        }

        .property-rental-summary {
            padding-top: 18px;
        }
    }

    @media (max-width: 767.98px) {
        .property-rental-hero {
            padding: 94px 0 84px;
            background-size: 185%;
        }

        .property-rental-hero .container {
            padding-left: 16px;
            padding-right: 16px;
        }

        .property-rental-hero-title {
            font-size: 32px;
        }

        .property-rental-hero-text {
            margin-top: 10px;
            font-size: 16px;
        }

        .property-rental-search-form {
            grid-template-columns: 1fr;
        }

        .property-rental-search-field {
            min-height: 72px;
            padding: 0 18px;
        }

        .property-rental-search-submit {
            min-height: 58px;
            font-size: 18px;
            border-radius: 16px;
        }

        .property-rental-summary-title {
            font-size: 24px;
        }
    }
