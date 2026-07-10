    .property-rental-page {
        background: #f5f7fb;
        padding: 6px 0 56px;
    }

    .property-rental-page-shell {
        max-width: 1240px;
        margin: 0 auto;
    }

    .property-rental-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 312px;
        gap: 26px;
        align-items: start;
    }

    .property-rental-content {
        min-width: 0;
    }

    .property-rental-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .property-rental-results-copy {
        font-size: 13px;
        line-height: 1.45;
        font-weight: 500;
        color: #667085;
    }

    .property-rental-results-copy strong {
        color: #101828;
    }

    .property-rental-sort {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .property-rental-sort-label {
        font-size: 12px;
        line-height: 1.2;
        font-weight: 600;
        color: #475467;
    }

    .property-rental-sort-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .property-rental-sort-wrap::after {
        content: "\f282";
        font-family: bootstrap-icons !important;
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #98a2b3;
        font-size: 12px;
        pointer-events: none;
    }

    .property-rental-sort-select {
        min-width: 138px;
        height: 38px;
        border: 1px solid #d6ddeb;
        border-radius: 10px;
        padding: 0 34px 0 12px;
        background: #ffffff;
        color: #344054;
        font-size: 12px;
        font-weight: 600;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
    }

    .property-rental-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .property-rental-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        border: 1px solid #e5e8ef;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }

    .property-rental-card-media {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.74fr) 67px;
        gap: 4px;
        padding: 4px;
        background: #ffffff;
    }

    .property-rental-card-main-image,
    .property-rental-card-thumb {
        display: block;
        width: 100%;
        object-fit: cover;
        background: #eef2f7;
    }

    .property-rental-card-main-image {
        height: 142px;
        border-radius: 8px 0 0 8px;
    }

    .property-rental-card-thumbs {
        display: grid;
        grid-template-rows: repeat(3, 1fr);
        gap: 4px;
    }

    .property-rental-card-thumb {
        height: 42px;
    }

    .property-rental-card-thumbs .property-rental-card-thumb:first-child {
        border-top-right-radius: 8px;
    }

    .property-rental-card-thumbs .property-rental-card-thumb:last-child {
        border-bottom-right-radius: 8px;
    }

    .property-rental-card-badge {
        position: absolute;
        top: 7px;
        left: 7px;
        z-index: 2;
        min-width: 31px;
        padding: 3px 5px;
        border-radius: 3px;
        background: #2747a3;
        color: #ffffff;
        font-size: 7px;
        line-height: 1.05;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        text-align: center;
    }

    .property-rental-card-fav {
        position: absolute;
        top: 7px;
        right: 7px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.96);
        color: #7f8796;
        font-size: 10px;
        line-height: 1;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
    }

    .property-rental-card-fav:hover {
        color: #24459d;
    }

    .property-rental-card-price {
        position: absolute;
        left: 7px;
        bottom: 7px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        padding: 3px 8px;
        border-radius: 999px;
        background: rgba(98, 114, 141, 0.78);
        color: #ffffff;
        font-size: 10px;
        line-height: 1;
        font-weight: 600;
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
    }

    .property-rental-card-body {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        padding: 8px 10px 10px;
        height: 100%;
    }

    .property-rental-card-title {
        display: block;
        margin: 0 0 7px;
        color: #000000;
        font-size: 15px;
        line-height: 1.2;
        font-weight: 500;
    }

    .property-rental-card-title:hover {
        color: #24459d;
    }

    .property-rental-card-location {
        display: flex;
        align-items: flex-start;
        gap: 5px;
        margin: 0 0 8px;
        font-size: 12px;
        line-height: 1.3;
        font-weight: 500;
        color: #505c6d;
    }

    .property-rental-card-location i {
        margin-top: 1px;
        color: #7f8998;
        font-size: 11px;
        line-height: 1;
    }

    .property-rental-card-features {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 6px;
        padding: 10px 0 9px;
        border-top: 1px solid #edf1f6;
        border-bottom: 1px solid #edf1f6;
    }

    .property-rental-card-feature {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        gap: 5px;
        min-width: 0;
        text-align: center;
        color: #7c8797;
    }

    .property-rental-card-feature-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: auto;
        height: auto;
        min-height: 28px;
        color: #2f3744;
    }

    .property-rental-card-feature-copy {
        display: flex;
        min-width: 0;
        flex-direction: column;
        align-items: center;
        gap: 3px;
        max-width: 72px;
    }

    .property-rental-card-feature-copy strong {
        display: block;
        font-size: 11px;
        line-height: 1.1;
        font-weight: 700;
        color: #314057;
    }

    .property-rental-card-feature-copy span {
        display: block;
        font-size: 8px;
        line-height: 1.2;
        font-weight: 600;
        color: #718096;
        white-space: normal;
    }

    .property-rental-card-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 10px;
        margin-top: 14px;
    }

    .property-rental-card-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
        padding: 0 18px;
        border-radius: 12px;
        border: 1px solid #d9dfea;
        background: #ffffff;
        color: #2b3340;
        font-size: 12px;
        line-height: 1;
        font-weight: 600;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .property-rental-card-action:hover {
        border-color: #24459d;
        color: #24459d;
    }

    .property-rental-card-action.is-primary {
        border-color: #24459d;
        background: #24459d;
        color: #ffffff;
    }

    .property-rental-card-action.is-primary:hover {
        background: #1e3980;
        border-color: #1e3980;
        color: #ffffff;
    }

    .property-rental-sidebar {
        position: sticky;
        top: 108px;
    }

    .property-rental-filter-panel {
        display: grid;
        gap: 18px;
        padding: 22px;
        border: 1px solid #dde3ee;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    }

    .property-rental-filter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e8edf5;
    }

    .property-rental-filter-title {
        margin: 0;
        font-size: 18px;
        line-height: 1.2;
        font-weight: 700;
        color: #101828;
    }

    .property-rental-filter-reset {
        font-size: 13px;
        line-height: 1.2;
        font-weight: 600;
        color: #667085;
    }

    .property-rental-filter-reset:hover {
        color: #24459d;
    }

    .property-rental-filter-section {
        display: grid;
        gap: 10px;
    }

    .property-rental-filter-section-title {
        margin: 0;
        font-size: 12px;
        line-height: 1.2;
        font-weight: 700;
        color: #475467;
    }

    .property-rental-filter-select-wrap {
        position: relative;
    }

    .property-rental-filter-select-wrap::after {
        content: "\f282";
        font-family: bootstrap-icons !important;
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #98a2b3;
        font-size: 12px;
        pointer-events: none;
    }

    .property-rental-filter-select,
    .property-rental-filter-input {
        width: 100%;
        height: 40px;
        border: 1px solid #d6ddeb;
        border-radius: 10px;
        padding: 0 12px;
        background: #ffffff;
        color: #344054;
        font-size: 12px;
        font-weight: 500;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }

    .property-rental-filter-radio-list,
    .property-rental-filter-check-list {
        display: grid;
        gap: 8px;
    }

    .property-rental-filter-radio,
    .property-rental-filter-check {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        line-height: 1.3;
        font-weight: 500;
        color: #475467;
        cursor: pointer;
    }

    .property-rental-filter-radio input,
    .property-rental-filter-check input {
        margin: 0;
        accent-color: #24459d;
    }

    .property-rental-filter-chip-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .property-rental-filter-chip-input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .property-rental-filter-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        min-height: 28px;
        padding: 0 10px;
        border: 1px solid #d6ddeb;
        border-radius: 8px;
        background: #ffffff;
        color: #667085;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .property-rental-filter-chip-input:checked + .property-rental-filter-chip {
        border-color: #24459d;
        background: #24459d;
        color: #ffffff;
    }

    .property-rental-filter-size-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 10px;
    }

    .property-rental-filter-amenities {
        display: grid;
        gap: 8px;
        max-height: 184px;
        padding-right: 4px;
        overflow-y: auto;
    }

    .property-rental-filter-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 16px;
        border: 0;
        border-radius: 10px;
        background: #24459d;
        color: #ffffff;
        font-size: 14px;
        line-height: 1;
        font-weight: 600;
        transition: background 0.2s ease;
    }

    .property-rental-filter-submit:hover,
    .property-rental-filter-submit:focus {
        background: #1e3980;
        color: #ffffff;
    }

    .property-rental-empty {
        margin-bottom: 16px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e4e8ef;
        color: #475467;
        font-size: 14px;
        font-weight: 500;
    }

    .property-rental-pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
        margin: 42px 0 24px;
    }

    .property-rental-pagination-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 26px;
        height: 26px;
        padding: 0 7px;
        border: 1px solid #d9dfeb;
        border-radius: 5px;
        background: #ffffff;
        color: #6e7b8d;
        font-size: 12px;
        line-height: 1;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .property-rental-pagination-link:hover {
        border-color: #2647a3;
        color: #2647a3;
    }

    .property-rental-pagination-link.is-active {
        border-color: #2647a3;
        background: #2647a3;
        color: #ffffff;
    }

    .property-rental-pagination-link.is-disabled {
        opacity: 0.45;
        pointer-events: none;
    }

    .property-rental-promo-banner {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(260px, 0.95fr);
        align-items: stretch;
        margin-top: 26px;
        border-radius: 18px;
        overflow: hidden;
        background: linear-gradient(135deg, #0d3267 0%, #163c79 52%, #0d3267 100%);
        box-shadow: 0 18px 34px rgba(16, 24, 40, 0.12);
    }

    .property-rental-promo-copy {
        position: relative;
        padding: 26px 30px;
        color: #ffffff;
        z-index: 1;
    }

    .property-rental-promo-copy::after {
        content: "";
        position: absolute;
        top: 0;
        right: -52px;
        width: 120px;
        height: 100%;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0));
        clip-path: polygon(0 0, 100% 0, 48% 100%, 0 100%);
        z-index: -1;
    }

    .property-rental-promo-kicker {
        display: inline-flex;
        align-items: center;
        min-height: 22px;
        padding: 0 10px;
        border-radius: 999px;
        background: #ffbf1f;
        color: #17386d;
        font-size: 10px;
        line-height: 1;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .property-rental-promo-title {
        margin: 14px 0 10px;
        font-size: clamp(28px, 2.7vw, 40px);
        line-height: 1.08;
        font-weight: 700;
        color: #ffffff;
    }

    .property-rental-promo-title span {
        color: #ffbf1f;
    }

    .property-rental-promo-text {
        max-width: 420px;
        margin: 0;
        color: rgba(255, 255, 255, 0.82);
        font-size: 15px;
        line-height: 1.55;
        font-weight: 500;
    }

    .property-rental-footer-promo {
        padding: 0 0 42px;
        background: #f5f7fb;
    }

    .property-rental-promo-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-height: 46px;
        margin-top: 22px;
        padding: 0 18px;
        border-radius: 10px;
        background: #ffbf1f;
        color: #17386d;
        font-size: 14px;
        line-height: 1;
        font-weight: 700;
    }

    .property-rental-promo-btn:hover {
        background: #f2b000;
        color: #17386d;
    }

    .property-rental-promo-visual {
        min-height: 196px;
        background:
            linear-gradient(90deg, rgba(13, 50, 103, 0) 0%, rgba(13, 50, 103, 0.04) 100%),
            url('/main/images/listing/img_05.jpg') center center / cover no-repeat;
    }

    .property-rental-service-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-top: 16px;
    }

    .property-rental-service-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #f7f8fb;
    }

    .property-rental-service-card i {
        color: #2a2f38;
        font-size: 18px;
        line-height: 1;
    }

    .property-rental-service-card strong {
        display: block;
        color: #2a2f38;
        font-size: 14px;
        line-height: 1.15;
        font-weight: 700;
    }

    .property-rental-service-card span {
        display: block;
        margin-top: 2px;
        color: #8a93a2;
        font-size: 10px;
        line-height: 1.25;
        font-weight: 500;
    }

    @media (max-width: 1199.98px) {
        .property-rental-layout {
            grid-template-columns: minmax(0, 1fr) 286px;
            gap: 20px;
        }

        .property-rental-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .property-rental-service-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 991.98px) {
        .property-rental-page .container {
            padding-left: 20px;
            padding-right: 20px;
        }

        .property-rental-summary {
            padding-top: 18px;
        }

        .property-rental-layout {
            grid-template-columns: 1fr;
        }

        .property-rental-sidebar {
            position: static;
            order: -1;
        }

        .property-rental-promo-banner {
            grid-template-columns: 1fr;
        }

        .property-rental-promo-visual {
            min-height: 220px;
        }

        .property-rental-footer-promo {
            padding-bottom: 34px;
        }
    }

    @media (max-width: 767.98px) {
        .property-rental-page .container {
            padding-left: 16px;
            padding-right: 16px;
        }

        .property-rental-summary-title {
            font-size: 24px;
        }

        .property-rental-toolbar {
            flex-direction: column;
            align-items: flex-start;
        }

        .property-rental-grid {
            grid-template-columns: 1fr;
        }

        .property-rental-pagination {
            margin-top: 42px;
        }

        .property-rental-card-title {
            font-size: 15px;
        }

        .property-rental-card-main-image {
            height: 168px;
        }

        .property-rental-card-thumbs {
            display: none;
        }

        .property-rental-card-media {
            grid-template-columns: 1fr;
        }

        .property-rental-card-main-image {
            border-radius: 10px;
        }

        .property-rental-card-features {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            row-gap: 12px;
        }

        .property-rental-card-actions {
            grid-template-columns: 1fr;
        }

        .property-rental-filter-panel {
            padding: 18px;
        }

        .property-rental-promo-copy {
            padding: 22px 18px;
        }

        .property-rental-promo-title {
            font-size: 26px;
        }

        .property-rental-promo-text {
            font-size: 14px;
        }

        .property-rental-service-strip {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .property-rental-footer-promo {
            padding-bottom: 28px;
        }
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
