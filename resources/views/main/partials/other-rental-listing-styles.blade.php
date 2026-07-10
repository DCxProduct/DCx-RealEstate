    .other-rental-page {
        background: #ffffff;
        padding: 8px 0 56px;
    }

    .other-rental-page-shell {
        max-width: 1240px;
        margin: 0 auto;
    }

    .other-rental-toolbar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-bottom: 14px;
    }

    .other-rental-toolbar-label {
        font-size: 13px;
        line-height: 1.2;
        font-weight: 500;
        color: #1f2937;
    }

    .other-rental-sort-select {
        min-width: 92px;
        height: 30px;
        border: 1px solid #d8deea;
        border-radius: 999px;
        padding: 0 30px 0 12px;
        background: #ffffff;
        color: #374151;
        font-size: 12px;
        font-weight: 500;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
    }

    .other-rental-sort-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .other-rental-sort-wrap::after {
        content: "\f282";
        font-family: bootstrap-icons !important;
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #7a8798;
        font-size: 12px;
        pointer-events: none;
    }

    .other-rental-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .other-rental-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        border: 1px solid #e5e8ef;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }

    .other-rental-card-media {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.74fr) 67px;
        gap: 4px;
        padding: 4px;
        background: #ffffff;
    }

    .other-rental-card-main-image,
    .other-rental-card-thumb {
        display: block;
        width: 100%;
        object-fit: cover;
        background: #eef2f7;
    }

    .other-rental-card-main-image {
        height: 142px;
        border-radius: 8px 0 0 8px;
    }

    .other-rental-card-thumbs {
        display: grid;
        grid-template-rows: repeat(3, 1fr);
        gap: 4px;
    }

    .other-rental-card-thumb {
        height: 42px;
        border-radius: 0;
    }

    .other-rental-card-thumbs .other-rental-card-thumb:first-child {
        border-top-right-radius: 8px;
    }

    .other-rental-card-thumbs .other-rental-card-thumb:last-child {
        border-bottom-right-radius: 8px;
    }

    .other-rental-card-badge {
        position: absolute;
        top: 7px;
        left: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    .other-rental-card-fav {
        position: absolute;
        top: 7px;
        right: 7px;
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
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .other-rental-card-fav:hover {
        color: #24459d;
        transform: translateY(-1px);
    }

    .other-rental-card-price {
        position: absolute;
        left: 7px;
        bottom: 7px;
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

    .other-rental-card-body {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        padding: 8px 10px 10px;
    }

    .other-rental-card-title {
        display: block;
        margin: 0 0 7px;
        color: #000000;
        font-size: 15px;
        line-height: 1.2;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .other-rental-card-title:hover {
        color: #21439c;
    }

    .other-rental-card-location {
        display: flex;
        align-items: flex-start;
        gap: 5px;
        margin: 0 0 8px;
        color: #505c6d;
        font-size: 12px;
        line-height: 1.3;
        font-weight: 500;
    }

    .other-rental-card-location i {
        margin-top: 1px;
        color: #7f8998;
        font-size: 11px;
        line-height: 1;
    }

    .other-rental-card-features {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 6px;
        padding: 10px 0 9px;
        border-top: 1px solid #edf1f6;
        border-bottom: 1px solid #edf1f6;
    }

    .other-rental-card-feature {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        gap: 5px;
        text-align: center;
        color: #7c8797;
        min-width: 0;
    }

    .other-rental-card-feature-icon {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        color: #2f3744;
    }

    .other-rental-card-feature-icon i {
        flex: 0 0 auto;
        margin-top: 0;
        font-size: 22px;
        line-height: 1;
        color: currentColor;
    }

    .other-rental-card-feature-icon--parking {
        min-width: 30px;
    }

    .other-rental-card-feature-icon--parking .other-rental-card-feature-icon-car {
        font-size: 20px;
    }

    .other-rental-card-feature-icon--parking .other-rental-card-feature-icon-badge {
        position: absolute;
        top: -2px;
        right: -4px;
        font-size: 9px;
    }

    .other-rental-card-feature-copy {
        display: flex;
        min-width: 0;
        flex-direction: column;
        align-items: center;
        gap: 3px;
        max-width: 72px;
    }

    .other-rental-card-feature strong {
        display: block;
        color: #314057;
        font-size: 11px;
        line-height: 1.1;
        font-weight: 700;
    }

    .other-rental-card-feature span {
        display: block;
        color: #718096;
        font-size: 8px;
        line-height: 1.2;
        font-weight: 600;
        white-space: normal;
        word-break: keep-all;
        word-break: normal;
        overflow-wrap: normal;
        text-wrap: balance;
    }

    .other-rental-card-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 10px;
        margin-top: 14px;
    }

    .other-rental-card-action {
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

    .other-rental-card-action:hover {
        border-color: #24459d;
        color: #24459d;
    }

    .other-rental-card-action.is-primary {
        border-color: #24459d;
        background: #24459d;
        color: #ffffff;
    }

    .other-rental-card-action.is-primary:hover {
        background: #1e3980;
        border-color: #1e3980;
        color: #ffffff;
    }

    .other-rental-empty {
        padding: 28px 0 10px;
        color: #344054;
        font-size: 18px;
        font-weight: 600;
    }

    .other-rental-demo-note {
        display: none;
        margin: 0 0 18px;
        color: #546174;
        font-size: 13px;
        line-height: 1.6;
        font-weight: 500;
    }

    .other-rental-demo-note strong {
        color: #1f2937;
        font-weight: 700;
    }

    .other-rental-pagination {
        display: flex;
        justify-content: center;
        gap: 6px;
        margin: 42px 0 24px;
    }

    .other-rental-pagination-link {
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

    .other-rental-pagination-link:hover {
        border-color: #2647a3;
        color: #2647a3;
    }

    .other-rental-pagination-link.is-active {
        border-color: #2647a3;
        background: #2647a3;
        color: #ffffff;
    }

    .other-rental-pagination-link.is-disabled {
        opacity: 0.45;
        pointer-events: none;
    }

    .other-rental-service-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-top: 34px;
    }

    .other-rental-service-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 8px;
        background: #f7f8fb;
    }

    .other-rental-service-card i {
        color: #2a2f38;
        font-size: 18px;
        line-height: 1;
    }

    .other-rental-service-card strong {
        display: block;
        color: #2a2f38;
        font-size: 14px;
        line-height: 1.15;
        font-weight: 700;
    }

    .other-rental-service-card span {
        display: block;
        margin-top: 2px;
        color: #8a93a2;
        font-size: 10px;
        line-height: 1.25;
        font-weight: 500;
    }

    .other-rental-map-block {
        margin-bottom: 24px;
    }

    .other-rental-map-block .google-map-home {
        border-radius: 14px;
        overflow: hidden;
    }

    @media (max-width: 1399.98px) {
        .other-rental-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 991.98px) {
        .other-rental-page {
            padding-bottom: 42px;
        }

        .other-rental-toolbar {
            justify-content: flex-start;
            margin-bottom: 18px;
        }

        .other-rental-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .other-rental-service-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .other-rental-grid {
            grid-template-columns: 1fr;
        }

        .other-rental-card-title {
            font-size: 15px;
        }

        .other-rental-service-strip {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .other-rental-card-media {
            grid-template-columns: minmax(0, 1fr) 70px;
        }

        .other-rental-card-main-image {
            height: 168px;
        }

        .other-rental-card-thumb {
            height: 53px;
        }

        .other-rental-card-features {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 16px;
        }
    }
