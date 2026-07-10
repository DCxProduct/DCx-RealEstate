    .property-rental-page {
        background: #ffffff;
        padding: 10px 0 56px;
    }

    .property-rental-page-shell {
        max-width: 1240px;
        margin: 0 auto;
    }

    .property-rental-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .property-rental-results-copy {
        font-size: 14px;
        line-height: 1.5;
        font-weight: 500;
        color: #475467;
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
        font-size: 13px;
        line-height: 1.2;
        font-weight: 600;
        color: #1f2937;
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
        color: #7a8798;
        font-size: 12px;
        pointer-events: none;
    }

    .property-rental-sort-select {
        min-width: 112px;
        height: 38px;
        border: 1px solid #d8deea;
        border-radius: 999px;
        padding: 0 34px 0 14px;
        background: #ffffff;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
    }

    .property-rental-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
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
        gap: 5px;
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

    .property-rental-card-type {
        margin-bottom: 8px;
        font-size: 11px;
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #24459d;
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

    .property-rental-empty {
        padding: 32px 0 12px;
        text-align: center;
        color: #344054;
        font-size: 18px;
        font-weight: 600;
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

    @media (max-width: 1199.98px) {
        .property-rental-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 991.98px) {
        .property-rental-page .container {
            padding-left: 20px;
            padding-right: 20px;
        }

        .property-rental-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .property-rental-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .property-rental-page .container {
            padding-left: 16px;
            padding-right: 16px;
        }

        .property-rental-grid {
            grid-template-columns: 1fr;
        }

        .property-rental-card-title {
            font-size: 18px;
        }

        .property-rental-card-main-image {
            height: 188px;
        }

        .property-rental-card-thumbs {
            display: none;
        }

        .property-rental-card-media {
            grid-template-columns: 1fr;
        }

        .property-rental-card-main-image {
            border-radius: 14px;
        }

        .property-rental-card-features {
            grid-template-columns: 1fr 1fr;
        }

        .property-rental-card-actions {
            grid-template-columns: 1fr;
        }
    }
