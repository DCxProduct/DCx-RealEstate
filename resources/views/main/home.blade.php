@extends('layouts.main')
@section('title') {{ __('Home') }} @endsection
@section('style')
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
<style type="text/css">
	.swiper-pagination-bullet-active {
		background-color: #1d3a8c;
	}

	.home-flow-banner {
		padding: 8px 0 18px;
		background: #ffffff;
	}

	.home-flow-banner-label {
		padding: 6px 18px 0 42px;
		background: #ffffff;
		color: #1d5f86;
		font-size: 25px;
		line-height: 1.2;
		font-weight: 500;
	}

	.popular-location-strip {
		background: #ffffff;
		padding: 8px 28px 30px;
	}

	.popular-location-strip .popular-location-shell {
		max-width: 100%;
		margin: 0 auto;
	}

	.popular-location-strip .popularLocationSwiper {
		padding-bottom: 6px;
	}

	.popular-location-strip .popular-location-top {
		display: flex;
		align-items: center;
		justify-content: flex-end;
		gap: 10px;
		margin-bottom: 16px;
	}

	.popular-location-strip .popular-location-viewall {
		font-size: 14px;
		font-weight: 600;
		color: #1d5f86;
	}

	.popular-location-strip .popular-location-nav {
		width: 34px;
		height: 34px;
		border: 0;
		border-radius: 50%;
		background: #eef2f7;
		color: #394a5f;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		transition: all 0.25s ease;
	}

	.popular-location-strip .popular-location-nav:hover {
		background: #dce7f5;
		color: #1d5f86;
	}

	.popular-location-strip .popular-location-card {
		position: relative;
		display: block;
		min-height: 258px;
		border-radius: 28px;
		overflow: hidden;
		background-size: cover;
		background-position: center;
		box-shadow: 0 16px 36px rgba(19, 35, 67, 0.12);
	}

	.popular-location-strip .swiper-slide {
		height: auto;
	}

	.popular-location-strip .popular-location-card::before {
		content: "";
		position: absolute;
		inset: 0;
		background: linear-gradient(180deg, rgba(10, 22, 42, 0.02) 0%, rgba(10, 22, 42, 0.18) 40%, rgba(10, 22, 42, 0.8) 100%);
	}

	.popular-location-strip .popular-location-card-content {
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		z-index: 1;
		padding: 14px 14px 12px;
		color: #ffffff;
	}

	.popular-location-strip .popular-location-card-title {
		display: block;
		font-size: 17px;
		font-weight: 700;
		line-height: 1.1;
		margin-bottom: 4px;
		text-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
	}

	.popular-location-strip .popular-location-card-meta {
		display: flex;
		align-items: center;
		gap: 6px;
		font-size: 13px;
		font-weight: 500;
		color: rgba(255, 255, 255, 0.92);
		text-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
	}

	.popular-location-strip .popular-location-card-meta i {
		font-size: 12px;
	}

	.feature-offer-section {
		background: #ffffff;
		padding: 16px 0 20px;
	}

	.feature-offer-section .feature-offer-shell {
		display: grid;
		grid-template-columns: minmax(0, 1.18fr) minmax(0, 1.42fr);
		gap: 14px;
		align-items: center;
		max-width: 1360px;
		margin: 0 auto;
	}

	.feature-offer-section .feature-offer-banner {
		position: relative;
		overflow: hidden;
		border-radius: 18px;
		min-height: 184px;
		padding: 18px 20px 18px 16px;
		background:
			linear-gradient(90deg, rgba(6, 23, 49, 0.96) 0%, rgba(8, 29, 58, 0.86) 45%, rgba(8, 29, 58, 0.18) 100%),
			url('{{ asset("main/images/banner/banner_01.png") }}') center/cover no-repeat;
		box-shadow: 0 14px 28px rgba(14, 41, 73, 0.1);
	}

	.feature-offer-section .feature-offer-banner::before,
	.feature-offer-section .feature-offer-banner::after {
		content: "";
		position: absolute;
		border-radius: 999px;
		background: rgba(39, 97, 176, 0.14);
	}

	.feature-offer-section .feature-offer-banner::before {
		width: 132px;
		height: 132px;
		top: -34px;
		right: 155px;
	}

	.feature-offer-section .feature-offer-banner::after {
		width: 154px;
		height: 154px;
		right: -36px;
		bottom: -58px;
	}

	.feature-offer-section .feature-offer-content {
		position: relative;
		z-index: 1;
		max-width: 48%;
		color: #ffffff;
	}

	.feature-offer-section .feature-offer-kicker {
		display: inline-block;
		font-size: 14px;
		font-weight: 700;
		color: #ffcc32;
		margin-bottom: 6px;
	}

	.feature-offer-section .feature-offer-kicker::after {
		content: "";
		display: block;
		width: 24px;
		height: 2px;
		margin-top: 5px;
		background: #ffcc32;
	}

	.feature-offer-section .feature-offer-title {
		font-size: 24px;
		line-height: 1.08;
		font-weight: 700;
		margin: 0 0 6px;
		color: #ffffff;
	}

	.feature-offer-section .feature-offer-title .highlight {
		color: #ffc530;
	}

	.feature-offer-section .feature-offer-text {
		font-size: 14px;
		line-height: 1.3;
		color: rgba(255, 255, 255, 0.95);
		margin-bottom: 14px;
	}

	.feature-offer-section .feature-offer-btn {
		display: inline-flex;
		align-items: center;
		gap: 7px;
		padding: 9px 16px;
		border-radius: 8px;
		background: #ffc530;
		color: #10223e;
		font-size: 14px;
		font-weight: 700;
	}

	.feature-offer-section .feature-offer-stats {
		display: grid;
		grid-template-columns: repeat(4, minmax(0, 1fr));
		gap: 8px;
	}

	.feature-offer-section .feature-offer-stat {
		border: 1px solid #bcc4cf;
		border-radius: 14px;
		background: #ffffff;
		min-height: 142px;
		padding: 14px 8px 12px;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		text-align: center;
	}

	.feature-offer-section .feature-offer-icon {
		width: 40px;
		height: 40px;
		border-radius: 50%;
		background: #98c5da;
		color: #245e7d;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 16px;
		margin-bottom: 8px;
	}

	.feature-offer-section .feature-offer-value {
		font-size: 15px;
		line-height: 1;
		font-weight: 700;
		color: #1d5f86;
		margin-bottom: 4px;
	}

	.feature-offer-section .feature-offer-label {
		font-size: 12px;
		line-height: 1.3;
		color: #6e655e;
	}

	.app-download-section {
		background: #ffffff;
		padding: 30px 0 0;
	}

	.app-download-section .container.container-large {
		max-width: 1320px;
		padding-left: 18px;
		padding-right: 18px;
	}

	.app-download-section .app-download-grid {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 34px;
		align-items: stretch;
		width: 100%;
		max-width: none;
		margin: 0 auto;
	}

	.app-download-section .app-download-shell {
		display: grid;
		grid-template-columns: minmax(220px, 290px) minmax(240px, 1fr);
		align-items: center;
		gap: 18px;
		min-height: 452px;
		padding: 34px 28px 18px;
		border-radius: 22px;
		border: 1px solid rgba(188, 205, 230, 0.45);
		background:
			radial-gradient(circle at top left, rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0) 42%),
			linear-gradient(135deg, #eef3fb 0%, #f7faff 100%);
		box-shadow: 0 18px 40px rgba(30, 62, 112, 0.07);
		overflow: hidden;
	}

	.app-download-section .app-download-copy {
		max-width: 285px;
		padding-bottom: 0;
	}

	.app-download-section .app-download-kicker {
		display: inline-block;
		margin-bottom: 18px;
		color: #204fd0;
		font-size: 16px;
		line-height: 1.25;
		font-weight: 700;
		letter-spacing: 0.03em;
		text-transform: uppercase;
	}

	.app-download-section .app-download-title {
		margin: 0 0 18px;
		color: #152033;
		font-size: 29px;
		line-height: 1.35;
		font-weight: 700;
	}

	.app-download-section .app-download-title .line {
		display: block;
	}

	.app-download-section .app-download-text {
		margin: 0 0 24px;
		color: #6f7d94;
		font-size: 14px;
		line-height: 1.6;
	}

	.app-download-section .app-download-badges {
		display: grid;
		gap: 16px;
		max-width: 218px;
	}

	.app-download-section .app-download-badge img {
		display: block;
		width: 100%;
		height: auto;
	}

	.app-download-section .app-download-visual {
		display: flex;
		justify-content: center;
		align-items: center;
		align-self: center;
		height: 100%;
		overflow: visible;
	}

	.app-download-section .app-download-phone {
		width: min(100%, 332px);
		height: auto;
		object-fit: contain;
		filter: drop-shadow(0 18px 32px rgba(32, 54, 102, 0.16));
		transform: none;
	}

	.app-download-section .app-feedback-card {
		display: flex;
		flex-direction: column;
		align-items: stretch;
		justify-content: flex-start;
		min-height: 452px;
		padding: 22px 28px 18px;
		border-radius: 22px;
		border: 1px solid rgba(188, 205, 230, 0.45);
		background:
			radial-gradient(circle at top center, rgba(255, 255, 255, 0.88), rgba(255, 255, 255, 0) 44%),
			linear-gradient(135deg, #eef3fb 0%, #f7faff 100%);
		box-shadow: 0 18px 40px rgba(30, 62, 112, 0.07);
		text-align: center;
		overflow: hidden;
	}

	.app-download-section .app-feedback-kicker {
		display: inline-block;
		margin-bottom: 18px;
		color: #204fd0;
		font-size: 16px;
		line-height: 1.25;
		font-weight: 700;
		letter-spacing: 0.03em;
		text-transform: uppercase;
		text-align: center;
	}

	.app-download-section .app-feedback-badge {
		display: flex;
		align-items: center;
		justify-content: center;
		width: 100%;
		flex: 1 1 auto;
		padding-top: 0;
	}

	.app-download-section .app-feedback-sticker {
		position: relative;
		display: inline-flex;
		flex-direction: column;
		align-items: center;
		gap: 8px;
		width: min(100%, 300px);
		padding: 0;
		transform: none;
		transform-origin: top center;
	}

	.app-download-section .app-feedback-sticker-main {
		position: relative;
		padding: 16px 18px 14px;
		border: 8px solid #ffffff;
		border-radius: 34px;
		background: #091834;
		box-shadow: 0 16px 30px rgba(8, 23, 49, 0.14);
		transform: none;
	}

	.app-download-section .app-feedback-sticker-main::before,
	.app-download-section .app-feedback-sticker-main::after,
	.app-download-section .app-feedback-sticker::before,
	.app-download-section .app-feedback-sticker::after {
		content: "";
		position: absolute;
		background: #ffc530;
	}

	.app-download-section .app-feedback-sticker-main::before {
		left: -12px;
		top: 54%;
		width: 18px;
		height: 5px;
		border-radius: 999px;
		transform: rotate(-28deg);
	}

	.app-download-section .app-feedback-sticker-main::after {
		left: -9px;
		top: 60%;
		width: 14px;
		height: 5px;
		border-radius: 999px;
		transform: rotate(18deg);
	}

	.app-download-section .app-feedback-sticker::before {
		right: -2px;
		top: 90px;
		width: 20px;
		height: 5px;
		border-radius: 999px;
		transform: rotate(32deg);
	}

	.app-download-section .app-feedback-sticker::after {
		right: -8px;
		top: 118px;
		width: 14px;
		height: 5px;
		border-radius: 999px;
		transform: rotate(-16deg);
	}

	.app-download-section .app-feedback-title {
		margin: 0;
		color: #ffffff;
		font-size: 30px;
		line-height: 0.98;
		font-weight: 800;
		letter-spacing: -0.03em;
	}

	.app-download-section .app-feedback-title .accent {
		color: #f5b423;
	}

	.app-download-section .app-feedback-review {
		position: relative;
		display: flex;
		align-items: center;
		justify-content: center;
		gap: 8px;
		width: 100%;
		margin-top: -2px;
		z-index: 1;
	}

	.app-download-section .app-feedback-chip {
		width: 50px;
		height: 50px;
		border: 6px solid #091834;
		border-radius: 50%;
		background: #ffc530;
		color: #091834;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-size: 22px;
		box-shadow: 0 10px 24px rgba(8, 23, 49, 0.12);
	}

	.app-download-section .app-feedback-review-card {
		flex: 0 1 232px;
		padding: 14px 16px 12px;
		border: 6px solid #091834;
		border-radius: 24px;
		background: #ffffff;
		box-shadow: 0 14px 26px rgba(8, 23, 49, 0.12);
	}

	.app-download-section .app-feedback-stars {
		color: #f5b423;
		font-size: 22px;
		letter-spacing: 0.12em;
		line-height: 1;
		margin-bottom: 8px;
	}

	.app-download-section .app-feedback-lines {
		display: grid;
		gap: 6px;
		margin: 0 auto 10px;
		width: 100%;
	}

	.app-download-section .app-feedback-lines span {
		display: block;
		height: 4px;
		border-radius: 999px;
		background: #8f9aaf;
	}

	.app-download-section .app-feedback-lines span:first-child {
		width: 100%;
	}

	.app-download-section .app-feedback-lines span:last-child {
		width: 72%;
	}

	.app-download-section .app-feedback-people {
		display: flex;
		align-items: flex-end;
		justify-content: center;
		gap: 7px;
	}

	.app-download-section .app-feedback-person {
		position: relative;
		display: block;
		width: 21px;
		height: 16px;
		border-radius: 14px 14px 10px 10px;
		background: #ffc530;
	}

	.app-download-section .app-feedback-person::before {
		content: "";
		position: absolute;
		left: 50%;
		bottom: 12px;
		width: 14px;
		height: 14px;
		border-radius: 50%;
		background: inherit;
		transform: translateX(-50%);
	}

	.app-download-section .app-feedback-person.is-main {
		width: 31px;
		height: 22px;
		background: #2f7af0;
	}

	.app-download-section .app-feedback-person.is-main::before {
		width: 18px;
		height: 18px;
		bottom: 15px;
	}

	.app-download-section .app-feedback-note {
		margin: 4px 0 0;
		color: #091834;
		font-size: 10px;
		line-height: 1.3;
		font-weight: 800;
		text-transform: uppercase;
		padding: 9px 16px 8px;
		border: 6px solid #ffffff;
		border-radius: 999px;
		background: #ffc530;
		box-shadow: 0 8px 18px rgba(245, 180, 35, 0.18);
		transform: rotate(-5deg);
	}

	.app-download-newsletter-wrap {
		padding: 44px 0 0;
	}

	.app-download-newsletter-wrap .container.container-large {
		max-width: none;
		padding-left: 0;
		padding-right: 0;
	}

	.app-download-newsletter {
		display: grid;
		grid-template-columns: minmax(260px, 340px) minmax(420px, 460px);
		align-items: center;
		justify-content: space-between;
		gap: 90px;
		padding: 12px 88px 12px 90px;
		border-top: 1px solid #73c8ef;
		border-bottom: 0;
		background: #37a8e0;
	}

	.app-download-newsletter-copy {
		display: flex;
		align-items: center;
		gap: 12px;
		min-width: 0;
	}

	.app-download-newsletter-icon {
		flex: 0 0 42px;
		width: 42px;
		height: 42px;
		border: 1px solid rgba(11, 77, 112, 0.7);
		border-radius: 50%;
		color: #15577a;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-size: 18px;
		background: transparent;
	}

	.app-download-newsletter-title {
		margin: 0 0 2px;
		color: #0f2740;
		font-size: 16px;
		line-height: 1.1;
		font-weight: 700;
	}

	.app-download-newsletter-text {
		margin: 0;
		color: rgba(15, 39, 64, 0.62);
		font-size: 12px;
		line-height: 1.35;
	}

	.app-download-newsletter-form {
		display: grid;
		grid-template-columns: minmax(0, 1fr) 122px;
		align-items: stretch;
		min-height: 34px;
		background: #ffffff;
		border-radius: 10px;
		overflow: hidden;
		max-width: 460px;
		width: 100%;
		justify-self: center;
	}

	.app-download-newsletter-form input {
		width: 100%;
		border: 0;
		background: transparent;
		padding: 0 26px;
		font-size: 15px;
		color: #525252;
	}

	.app-download-newsletter-form input::placeholder {
		color: #8e8e8e;
	}

	.app-download-newsletter-form button {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 100%;
		height: 100%;
		border: 0;
		background: #ffc53a;
		color: #171717;
		font-size: 14px;
		font-weight: 600;
		padding: 0 16px;
		transition: background 0.25s ease;
	}

	.app-download-newsletter-form button:hover {
		background: #f3b317;
	}

	.home-flow-banner-outer {
		width: 100%;
		padding: 0;
	}

	.home-flow-banner .home-flow-shell {
		position: relative;
		min-height: 640px;
		border-radius: 0;
		overflow: hidden;
		box-shadow: 0 25px 60px rgba(14, 41, 73, 0.18);
	}

	.home-flow-banner .home-flow-bg-swiper {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
	}

	.home-flow-banner .home-flow-bg-swiper .swiper-wrapper,
	.home-flow-banner .home-flow-bg-swiper .swiper-slide {
		width: 100%;
		height: 100%;
	}

	.home-flow-banner .home-flow-bg-image {
		width: 100%;
		height: 100%;
		object-fit: cover;
		opacity: 0;
		transition: opacity 0.9s ease;
		animation: slowBannerZoom 16s ease-in-out infinite alternate;
	}

	.home-flow-banner .home-flow-shell.is-ready .home-flow-bg-image {
		opacity: 1;
	}

	.home-flow-banner .home-flow-overlay {
		position: absolute;
		inset: 0;
		background:
			linear-gradient(90deg, rgba(8, 19, 42, 0.54) 0%, rgba(8, 19, 42, 0.12) 48%, rgba(8, 19, 42, 0.03) 100%),
			linear-gradient(180deg, rgba(10, 19, 37, 0.03) 0%, rgba(10, 19, 37, 0.18) 100%);
		z-index: 1;
	}

	.home-flow-banner .home-flow-content {
		position: absolute;
		inset: 0;
		z-index: 2;
		display: flex;
		align-items: flex-end;
		padding: 56px 38px 28px;
		opacity: 0;
		visibility: hidden;
		pointer-events: none;
		transition: opacity 0.35s ease, visibility 0.35s ease;
	}

	.home-flow-banner .home-flow-content.has-bg-layer {
		overflow: hidden;
	}

	.home-flow-banner .home-flow-content.has-bg-layer::before {
		content: "";
		position: absolute;
		inset: 0;
		background-image: var(--banner-image);
		background-repeat: no-repeat;
		background-position: center center;
		background-size: cover;
		animation: slowBannerZoom 16s ease-in-out infinite alternate;
		transform-origin: center center;
		z-index: 0;
	}

	.home-flow-banner .home-flow-content.has-bg-layer > .container-fluid {
		position: relative;
		z-index: 1;
	}

	.home-flow-banner .home-flow-content.is-visible {
		opacity: 1;
		visibility: visible;
		pointer-events: auto;
	}

	.home-flow-banner .home-flow-copy {
		color: #ffffff;
		padding: 0 12px 54px 0;
		max-width: 540px;
		text-shadow: 0 10px 28px rgba(0, 0, 0, 0.28);
	}

	.home-flow-banner .home-flow-copy .flow-mini {
		display: inline-block;
		padding: 7px 14px;
		margin-bottom: 18px;
		border-radius: 999px;
		background: rgba(255, 255, 255, 0.12);
		color: #f2f6fb;
		font-size: 12px;
		font-weight: 700;
		letter-spacing: 0.14em;
		text-transform: uppercase;
	}

	.home-flow-banner .home-flow-copy h1 {
		font-size: clamp(62px, 8vw, 96px);
		line-height: 0.96;
		font-weight: 600;
		letter-spacing: -0.04em;
		color: #f1dcab;
		margin: 0 0 16px;
	}

	.home-flow-banner .home-flow-copy h1.flow-muted {
		color: rgba(22, 25, 46, 0.82);
	}

	.home-flow-banner .home-flow-copy.copy-bright .flow-mini {
		background: rgba(9, 25, 56, 0.34);
	}

	.home-flow-banner .home-flow-copy.copy-bright h1,
	.home-flow-banner .home-flow-copy.copy-bright h1.flow-muted {
		color: #ffffff;
		text-shadow: 0 14px 32px rgba(0, 0, 0, 0.34);
	}

	.home-flow-banner .home-flow-search-wrap {
		display: flex;
		justify-content: center;
	}

	.home-flow-banner .home-flow-search-panel {
		position: absolute;
		inset: 0;
		z-index: 3;
		display: flex;
		align-items: flex-end;
		justify-content: flex-end;
		padding: 56px 38px 28px;
		pointer-events: none;
	}

	.home-flow-banner .home-flow-search-panel .home-flow-search-wrap {
		pointer-events: auto;
	}

	.home-flow-banner .home-flow-search-card {
		width: min(100%, 430px);
		border: 1px solid rgba(255, 255, 255, 0.16);
		background: rgba(80, 105, 140, 0.34);
		backdrop-filter: blur(10px);
		box-shadow: 0 20px 45px rgba(7, 26, 61, 0.24);
		padding: 18px 14px 14px;
	}

	.home-flow-banner .home-flow-search-title {
		text-align: center;
		color: #ffffff;
		font-size: clamp(34px, 3vw, 54px);
		line-height: 1.02;
		font-weight: 700;
		margin-bottom: 16px;
	}

	@if(session('locale', app()->getLocale()) === 'en')
	.home-flow-banner .home-flow-copy h1,
	.home-flow-banner .home-flow-search-title {
		font-family: "Roboto", sans-serif;
		font-optical-sizing: auto;
		font-style: normal;
		font-variation-settings: "wdth" 100;
	}
	@endif

	.home-flow-banner .home-flow-mode-tabs {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		margin-bottom: 10px;
		border: 1px solid rgba(255, 255, 255, 0.18);
	}

	.home-flow-banner .search-mode-btn {
		border: 0;
		background: rgba(65, 89, 121, 0.92);
		color: #f2f6fb;
		font-size: 14px;
		font-weight: 500;
		padding: 10px 8px;
		transition: 0.25s ease;
	}

	.home-flow-banner .search-mode-btn + .search-mode-btn {
		border-left: 1px solid rgba(255, 255, 255, 0.16);
	}

	.home-flow-banner .search-mode-btn.active {
		background: #2c78ea;
		color: #ffffff;
	}

	.home-flow-banner .home-flow-search-grid {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 10px;
		margin-bottom: 8px;
	}

	.home-flow-banner .flow-field {
		background: rgba(255, 255, 255, 0.98);
		padding: 7px 12px 9px;
	}

	.home-flow-banner .flow-field label {
		display: block;
		font-size: 11px;
		line-height: 1;
		color: #98a4b3;
		margin-bottom: 7px;
	}

	.home-flow-banner .flow-field .form-control,
	.home-flow-banner .flow-field .form-select {
		border: 0;
		border-radius: 0;
		box-shadow: none;
		padding: 0;
		height: auto;
		font-size: 14px;
		color: #445266;
		background: transparent;
	}

	.home-flow-banner .flow-field .form-control::placeholder {
		color: #a3aebb;
	}

	.home-flow-banner .home-flow-location-row {
		display: grid;
		grid-template-columns: 50px 1fr 58px;
		align-items: center;
		background: #ffffff;
		border: 3px solid #2f7af0;
	}

	.home-flow-banner .home-flow-location-row .flow-icon {
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 22px;
		color: #5b6270;
	}

	.home-flow-banner .home-flow-location-input {
		border: 0;
		box-shadow: none;
		height: 56px;
		padding: 0 10px;
		font-size: 14px;
		color: #4a5563;
		background: transparent;
	}

	.home-flow-banner .home-flow-location-input::placeholder {
		color: #95a1af;
	}

	.home-flow-banner .home-flow-search-submit {
		width: 100%;
		height: 56px;
		border: 0;
		background: #2f7af0;
		color: #ffffff;
		font-size: 26px;
		transition: background 0.25s ease;
	}

	.home-flow-banner .home-flow-search-submit:hover {
		background: #1762d7;
	}

	.home-flow-banner .home-flow-search-submit:focus {
		outline: none;
	}

	.home-flow-banner .home-flow-pagination {
		position: absolute;
		right: 24px;
		left: auto !important;
		bottom: 20px !important;
	}

	.home-flow-banner .home-flow-pagination .swiper-pagination-bullet {
		width: 12px;
		height: 12px;
		background: rgba(255, 255, 255, 0.5);
		opacity: 1;
		transition: all 0.35s ease;
	}

	.home-flow-banner .home-flow-pagination .swiper-pagination-bullet-active {
		width: 34px;
		border-radius: 999px;
		background: #ffffff;
	}

	.home-flow-banner .home-flow-loader {
		position: absolute;
		inset: 0;
		z-index: 4;
		display: flex;
		align-items: center;
		justify-content: center;
		background:
			radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.18), transparent 32%),
			linear-gradient(120deg, rgba(10, 27, 60, 0.92), rgba(24, 72, 138, 0.72), rgba(10, 27, 60, 0.92));
		transition: opacity 0.85s ease, visibility 0.85s ease;
	}

	.home-flow-banner .home-flow-shell.is-ready .home-flow-loader {
		opacity: 0;
		visibility: hidden;
	}

	.home-flow-banner .home-flow-loader-core {
		display: grid;
		justify-items: center;
		gap: 16px;
	}

	.home-flow-banner .home-flow-loader-ring {
		width: 86px;
		height: 86px;
		border-radius: 50%;
		border: 2px solid rgba(255, 255, 255, 0.18);
		border-top-color: rgba(255, 255, 255, 0.9);
		border-right-color: rgba(241, 220, 171, 0.85);
		animation: homeFlowLoaderSpin 3.6s linear infinite;
		box-shadow: 0 0 0 16px rgba(255, 255, 255, 0.04);
	}

	.home-flow-banner .home-flow-loader-label {
		color: rgba(255, 255, 255, 0.84);
		font-size: 13px;
		letter-spacing: 0.18em;
		text-transform: uppercase;
	}

	@keyframes slowBannerZoom {
		from {
			transform: scale(1.02);
		}
		to {
			transform: scale(1.1);
		}
	}

	@keyframes homeFlowLoaderSpin {
		from {
			transform: rotate(0deg);
		}
		to {
			transform: rotate(360deg);
		}
	}

	#star {
		animation: rotated 50s infinite linear;
		max-width: 12% !important;
	}

	.listing-card-one .feature li {
		margin-top: 0px;
	}

	@media (min-width: 992px) and (max-width: 1399px) {
		.feedback-block-three blockquote {
			font-size: 25px;
			margin-top: 20px;
			margin-bottom: 20px;
		}
	}

	@media (max-width: 767px) {
		.home-flow-banner .home-flow-shell {
			min-height: 640px;
		}

		.home-flow-banner .home-flow-content {
			padding: 26px 16px 18px;
			align-items: center;
		}

		.home-flow-banner .home-flow-search-panel {
			padding: 26px 16px 18px;
			align-items: flex-end;
		}

		.home-flow-banner .home-flow-copy {
			padding: 0 0 18px;
			text-align: left;
		}

		.home-flow-banner .home-flow-copy h1 {
			font-size: 52px;
			line-height: 0.98;
			margin-bottom: 10px;
		}

		.home-flow-banner .home-flow-search-grid {
			grid-template-columns: 1fr;
		}

		.home-flow-banner .home-flow-search-card {
			width: 100%;
		}

		.home-flow-banner .home-flow-search-title {
			font-size: 24px;
		}

		.home-flow-banner .home-flow-location-row {
			grid-template-columns: 42px 1fr 52px;
		}

		.popular-location-strip {
			padding: 8px 16px 20px;
		}

		.popular-location-strip .popular-location-card {
			min-height: 196px;
		}

		.feature-offer-section {
			padding: 24px 0 22px;
		}

		.feature-offer-section .feature-offer-shell {
			grid-template-columns: 1fr;
			gap: 14px;
		}

		.feature-offer-section .feature-offer-content {
			max-width: 68%;
		}

		.feature-offer-section .feature-offer-title {
			font-size: 32px;
		}

		.feature-offer-section .feature-offer-stats {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}

		.feature-offer-section .feature-offer-stat {
			min-height: 148px;
		}

		.app-download-section {
			padding: 18px 0 0;
		}

		.app-download-section .container.container-large {
			padding-left: 14px;
			padding-right: 14px;
		}

		.app-download-section .app-download-grid {
			grid-template-columns: 1fr;
			gap: 16px;
		}

		.app-download-section .app-download-shell {
			grid-template-columns: 1fr;
			gap: 16px;
			padding: 20px 18px;
			min-height: 0;
		}

		.app-download-section .app-download-copy {
			max-width: none;
			padding-bottom: 0;
		}

		.app-download-section .app-download-title {
			font-size: 18px;
			line-height: 1.4;
		}

		.app-download-section .app-download-badges {
			max-width: 170px;
		}

		.app-download-section .app-download-phone {
			width: min(100%, 260px);
			transform: none;
		}

		.app-download-section .app-feedback-card {
			padding: 20px 18px;
			min-height: 0;
		}

		.app-download-section .app-feedback-kicker {
			margin-bottom: 20px;
		}

		.app-download-section .app-feedback-title {
			font-size: 21px;
		}

		.app-download-section .app-feedback-sticker {
			transform: none;
		}

		.app-download-newsletter {
			grid-template-columns: 1fr;
			gap: 14px;
			padding: 16px 14px;
		}

		.app-download-newsletter-wrap {
			padding-top: 28px;
		}

		.app-download-newsletter-wrap .container.container-large {
			padding-left: 0;
			padding-right: 0;
		}

			.app-download-newsletter-copy {
				align-items: flex-start;
			}

			.app-download-newsletter-title {
				font-size: 14px;
			}

			.app-download-newsletter-text {
				font-size: 12px;
			}

		.app-download-newsletter-form {
			grid-template-columns: 1fr;
			gap: 10px;
			background: transparent;
			border-radius: 0;
			box-shadow: none;
			overflow: visible;
			min-height: 0;
		}

		.app-download-newsletter-form input {
			min-height: 44px;
			background: #ffffff;
			border-radius: 10px;
		}

		.app-download-newsletter-form button {
			min-height: 44px;
			border-radius: 10px;
		}

	}

	@media (max-width: 575.98px) {
	}

    .app-feedback-review-card{min-width:0}
    .app-feedback-testimonial blockquote{margin:0 0 10px;font-size:13px;line-height:1.6;max-height:120px;overflow-y:auto;overflow-wrap:anywhere;color:#091834}
    .app-feedback-testimonial .app-feedback-avatar{display:block;width:40px;height:40px;margin:0 auto 8px;border-radius:50%;object-fit:cover}
    .app-feedback-testimonial strong,.app-feedback-testimonial small{display:block;overflow-wrap:anywhere;color:#091834}
    .app-feedback-testimonial strong{font-size:13px;line-height:1.4}
    .app-feedback-testimonial small,.app-feedback-empty{font-size:11px;line-height:1.5}
    .app-feedback-review-card .feedback-pagination{margin-top:10px}

</style>
@endsection

@section('content')
@php
	$propertyTypeOptions = \App\Models\Property_Type::whereIn('id', collect($types)->filter()->values())
		->get()
		->map(function ($type) {
			return [
				'id' => $type->id,
				'label' => $type->{'title_'.app()->getLocale()} ?? $type->title_en ?? 'Property',
			];
		})
		->values();

	$rentalTypeOptions = \App\Models\Rental_Type::where('status', 'active')
		->get()
		->map(function ($type) {
			return [
				'id' => $type->id,
				'label' => $type->{'title_'.app()->getLocale()} ?? $type->title_en ?? 'Rental',
			];
		})
		->values();

	$bannerAsset = function (string $baseName): string {
		$pngPath = public_path("main/images/banner/{$baseName}.png");
		if (file_exists($pngPath)) {
			return asset("main/images/banner/{$baseName}.png") . '?v=' . filemtime($pngPath);
		}

		// Use an existing real banner photo when a specific PNG is missing.
		if ($baseName === 'banner_05') {
			$fallbackPhotoPath = public_path('main/images/banner/banner_04.png');
			if (file_exists($fallbackPhotoPath)) {
				return asset('main/images/banner/banner_04.png') . '?v=' . filemtime($fallbackPhotoPath);
			}
		}

		$svgPath = public_path("main/images/banner/{$baseName}.svg");
		if (file_exists($svgPath)) {
			return asset("main/images/banner/{$baseName}.svg") . '?v=' . filemtime($svgPath);
		}

		return asset('main/images/banner/banner_01.png');
	};

	$bannerSlides = [
		[
			'image' => $bannerAsset('banner_01'),
			'eyebrow' => 'All In One Place',
			'titleTop' => 'All You Need',
			'titleMiddle' => 'All in One',
			'titleBottom' => 'Place',
			'cardTitle' => 'Find your next address',
			'showCopy' => false,
			'useBackgroundLayer' => true,
		],
		[
			'image' => $bannerAsset('banner_02'),
			'eyebrow' => 'Rent KH',
			'titleTop' => 'Rent',
			'titleMiddle' => 'What You Need',
			'titleBottom' => 'Live Your Way',
			'cardTitle' => 'Find rental services in one place',
			'showCopy' => false,
			'useBackgroundLayer' => true,
		],
		[
			'image' => $bannerAsset('banner_03'),
			'eyebrow' => 'City Skyline',
			'titleTop' => 'Skyline',
			'titleMiddle' => 'Sunset',
			'titleBottom' => 'View',
			'cardTitle' => 'Explore premium city spaces',
			'showCopy' => false,
			'useBackgroundLayer' => true,
		],
		[
			'image' => $bannerAsset('banner_04'),
			'eyebrow' => 'New Building In Cambodia',
			'titleTop' => 'Modern Living',
			'titleMiddle' => 'Elevated',
			'titleBottom' => 'Live • Invest • Thrive',
			'cardTitle' => 'Discover prime Phnom Penh listings',
			'showCopy' => false,
			'useBackgroundLayer' => true,
		],
	];

	$homeFlowTypeOptions = [
		'buy' => $propertyTypeOptions,
		'sell' => $propertyTypeOptions,
		'rent' => $rentalTypeOptions,
	];
@endphp
<section class="home-flow-banner">
	<div class="container-fluid home-flow-banner-outer">
		<div class="home-flow-shell is-ready" id="homeFlowShell">
			<div class="home-flow-loader" aria-hidden="true">
				<div class="home-flow-loader-core">
					<div class="home-flow-loader-ring"></div>
					<div class="home-flow-loader-label">Loading banners slowly</div>
				</div>
			</div>

			<div class="swiper home-flow-bg-swiper" id="homeFlowBanner">
				<div class="swiper-wrapper">
					@foreach($bannerSlides as $slide)
					<div class="swiper-slide">
						<img src="{{ $slide['image'] }}" alt="{{ $slide['titleTop'] }} {{ $slide['titleMiddle'] }} {{ $slide['titleBottom'] }}" class="home-flow-bg-image">
					</div>
					@endforeach
				</div>
			</div>

			<div class="home-flow-overlay"></div>

			@foreach($bannerSlides as $index => $slide)
			<div
				class="home-flow-content {{ $index === 0 ? 'is-visible' : '' }} {{ !empty($slide['useBackgroundLayer']) ? 'has-bg-layer' : '' }}"
				data-banner-content="{{ $index }}"
				@if(!empty($slide['useBackgroundLayer']))
				style="--banner-image: url('{{ $slide['image'] }}');"
				@endif
			>
				<div class="container-fluid px-0">
					<div class="row align-items-end">
						@if($slide['showCopy'] ?? true)
						<div class="col-lg-7">
							<div class="home-flow-copy {{ $slide['copyClass'] ?? '' }}">
								<div class="flow-mini">{{ $slide['eyebrow'] }}</div>
								<h1>{{ $slide['titleTop'] }}</h1>
								<h1 class="flow-muted">{{ $slide['titleMiddle'] }}</h1>
								<h1>{{ $slide['titleBottom'] }}</h1>
							</div>
						</div>
						@endif
					</div>
				</div>
			</div>
			@endforeach

			<div class="home-flow-search-panel">
				<div class="home-flow-search-wrap">
					<div class="home-flow-search-card">
						<div class="home-flow-search-title">{{ __('Find anything, fast search here') }}</div>
						<form id="home-flow-search-form" action="{{ route('main.search-query') }}" method="get">
							<input type="hidden" name="sort" value="new">
							<input type="hidden" name="listing_mode" id="listing-mode" value="buy">
							<div class="home-flow-mode-tabs">
								<button type="button" class="search-mode-btn active" data-mode="buy" data-action="{{ route('main.search-query') }}">{{ __('Buy') }}</button>
								<button type="button" class="search-mode-btn" data-mode="rent" data-action="{{ route('main.search-rental') }}">{{ __('Rent') }}</button>
								<button type="button" class="search-mode-btn" data-mode="sell" data-action="{{ route('main.search-query') }}">{{ __('Sell') }}</button>
							</div>
							<div class="home-flow-search-grid">
								<div class="flow-field">
									<label for="home-flow-type">{{ __('Property Type') }}</label>
									<select name="type" id="home-flow-type" class="form-select">
										<option value="">{{ __('Any Type') }}</option>
										@foreach($propertyTypeOptions as $typeOption)
										<option value="{{ $typeOption['id'] }}">{{ $typeOption['label'] }}</option>
										@endforeach
									</select>
								</div>
								<div class="flow-field">
									<label for="home-flow-keyword">{{ __('Keyword') }}</label>
									<input type="text" name="keyword" id="home-flow-keyword" class="form-control" placeholder="{{ __('Enter a keyword') }}">
								</div>
							</div>
							<div class="home-flow-location-row">
								<div class="flow-icon"><i class="fa-regular fa-location-dot"></i></div>
								<input type="text" name="location" class="home-flow-location-input" list="home-flow-location-list" placeholder="{{ __('Location, project or area name') }}">
								<button type="submit" class="home-flow-search-submit" aria-label="{{ __('Search') }}">
									<i class="fa-regular fa-magnifying-glass"></i>
								</button>
							</div>
							<datalist id="home-flow-location-list">
								@foreach($districts_name as $districtName)
								<option value="{{ $districtName }}"></option>
								@endforeach
							</datalist>
						</form>
					</div>
				</div>
			</div>

			<div class="swiper-pagination home-flow-pagination"></div>
		</div>
	</div>
</section>
@php
	$popularLocations = collect($districts)->filter()->take(10)->values();
	if ($popularLocations->isEmpty()) {
		$popularLocations = \App\Models\Province::whereNotNull('code')->limit(10)->pluck('code');
	}
@endphp
<div class="home-flow-banner-label">{{ __('Popular Location') }}</div>
@if($popularLocations->count() > 0)
<section class="popular-location-strip">
	<div class="popular-location-shell">
		<div class="popular-location-top">
			<a href="{{ route('main.properties') }}" class="popular-location-viewall">{{ __('View all') }}</a>
			<button type="button" class="popular-location-nav popular-location-prev" aria-label="{{ __('Previous locations') }}">
				<i class="bi bi-chevron-left"></i>
			</button>
			<button type="button" class="popular-location-nav popular-location-next" aria-label="{{ __('Next locations') }}">
				<i class="bi bi-chevron-right"></i>
			</button>
		</div>
		<div class="swiper popularLocationSwiper">
			<div class="swiper-wrapper">
				@foreach($popularLocations as $d)
				@php
					$district = \App\Models\Province::where('code', $d)->first();
					$districtPropCount = \App\Models\Property::where('user_type', 'admin')->where('province', $d)->count();
					$districtImage = !empty($district->image) ? $district->image : 'default.png';
					$districtMetaText = $districtPropCount > 0
						? $districtPropCount . ' ' . ($districtPropCount === 1 ? 'Property' : 'Properties')
						: 'Explore area';
				@endphp
				<div class="swiper-slide">
					<a href="{{ route('main.search-query', ['province' => $d]) }}" class="popular-location-card"
						style="background-image: url('{{ asset("uploads/Province/$districtImage") }}');">
						<div class="popular-location-card-content">
							<span class="popular-location-card-title">{{ $district->{'name_'.app()->getLocale()} ?? __('Location') }}</span>
							<span class="popular-location-card-meta">
								<i class="fa-solid fa-location-dot"></i>
								{{ $districtMetaText }}
							</span>
						</div>
					</a>
				</div>
				@endforeach
			</div>
		</div>
	</div>
</section>
@endif
<div class="home-flow-banner-label">{{ __('Feature Villa') }}</div>
@if($featureVillas->count() > 0)
<section class="popular-location-strip">
	<div class="popular-location-shell">
		<div class="popular-location-top">
			<a href="{{ route('main.properties') }}" class="popular-location-viewall">{{ __('View all') }}</a>
			<button type="button" class="popular-location-nav feature-villa-prev" aria-label="{{ __('Previous villas') }}">
				<i class="bi bi-chevron-left"></i>
			</button>
			<button type="button" class="popular-location-nav feature-villa-next" aria-label="{{ __('Next villas') }}">
				<i class="bi bi-chevron-right"></i>
			</button>
		</div>
		<div class="swiper featureVillaSwiper">
			<div class="swiper-wrapper">
				@foreach($featureVillas as $featureVilla)
				@php
					$featureGallery = collect(getMediaByType($featureVilla->id, 'image'))->filter()->values();
					if (!empty($featureVilla->thumbnail)) {
						$featureGallery->prepend($featureVilla->thumbnail);
					}
					$featureGallery = $featureGallery->filter()->unique()->values();
					$featureImage = $featureGallery->first() ?? 'default.png';
					$featureTitle = $featureVilla->{'title_'.app()->getLocale()} ?? $featureVilla->title_en ?? 'Featured Property';
					$featureLocation = collect([
						optional($featureVilla->commune)->{'name_'.app()->getLocale()} ?? null,
						optional($featureVilla->district)->{'name_'.app()->getLocale()} ?? null,
						optional($featureVilla->province)->{'name_'.app()->getLocale()} ?? null,
					])->filter()->take(2)->implode(', ');
					$featureLocation = $featureLocation !== '' ? $featureLocation : trim($featureVilla->address ?? '');
				@endphp
				<div class="swiper-slide">
					<a href="{{ route('main.view-property', $featureVilla->slug) }}" class="popular-location-card"
						style="background-image: url('{{ asset("uploads/media/$featureImage") }}');">
						<div class="popular-location-card-content">
							<span class="popular-location-card-title">{{ $featureTitle }}</span>
							<span class="popular-location-card-meta">
								<i class="fa-solid fa-location-dot"></i>
								{{ $featureLocation }}
							</span>
						</div>
					</a>
				</div>
				@endforeach
			</div>
		</div>
	</div>
</section>
@endif
@php
	$listedCount = $featured_properties->total();
    $otherRentalCount = \App\Models\OtherRental::where('user_type', 'admin')
        ->when($settings->verified_properties_only === 'yes', fn ($query) => $query->where('status', 'verified'))->count();
    $happyClientCount = \App\Models\User::count();
    $offerStats = [
        ['icon'=>'bi bi-house-door', 'value'=>number_format($listedCount), 'label'=>__('contents.frontend_properties_listed')],
        ['icon'=>'bi bi-people', 'value'=>number_format($happyClientCount), 'label'=>__('contents.frontend_registered_members')],
        ['icon'=>'bi bi-building', 'value'=>number_format($otherRentalCount), 'label'=>__('contents.frontend_other_rentals')],
        ['icon'=>'bi bi-layers', 'value'=>number_format($plans->count()), 'label'=>__('contents.frontend_active_plans')],
    ];
    $appPromoImage = !empty($settings->app_image) ? asset('uploads/media/'.$settings->app_image) : asset('uploads/media/app.png');
    $appStoreUrl = trim(__('contents.frontend_app_store_url'));
    $playStoreUrl = trim(__('contents.frontend_play_store_url'));
@endphp
<section class="feature-offer-section">
	<div class="container container-large">
		<div class="feature-offer-shell">
			<div class="feature-offer-banner">
				<div class="feature-offer-content">
					<div class="feature-offer-kicker">{{ __('Special Offer!') }}</div>
					<h3 class="feature-offer-title">{{ __('Get up to') }} <span class="highlight">{{ __('20% OFF') }}</span></h3>
					<div class="feature-offer-text">{{ __('on selected properties') }}</div>
					<a href="{{ route('main.properties') }}" class="feature-offer-btn">
						<span>{{ __('View All Deals') }}</span>
						<i class="bi bi-chevron-right"></i>
					</a>
				</div>
			</div>
			<div class="feature-offer-stats">
				@foreach($offerStats as $stat)
				<div class="feature-offer-stat">
					<div class="feature-offer-icon">
						<i class="{{ $stat['icon'] }}"></i>
					</div>
					<div class="feature-offer-value">{{ $stat['value'] }}</div>
					<div class="feature-offer-label">{{ $stat['label'] }}</div>
				</div>
				@endforeach
			</div>
		</div>
	</div>
</section>
<!-- /.block-feature-ten -->
<section class="app-download-section">
	<div class="container container-large">
		<div class="app-download-grid">
			<div class="app-download-shell">
				<div class="app-download-copy">
					<div class="app-download-kicker">{{ __('Download Our App') }}</div>
					<h3 class="app-download-title"><span class="line">{{ __('Find Properties') }}</span><span class="line">{{ __('anytime, anywhere') }}</span></h3>
					<p class="app-download-text">{{ __('Get the RentalX app and search on the go.') }}</p>
					<div class="app-download-badges">
						<a href="{{ filter_var($appStoreUrl, FILTER_VALIDATE_URL) && str_starts_with($appStoreUrl, 'https://') ? $appStoreUrl : 'https://www.apple.com/app-store/' }}" target="_blank" rel="noopener noreferrer" class="app-download-badge">
							<img src="{{ asset('uploads/media/apple.webp') }}" alt="Download on the App Store">
						</a>
						<a href="{{ filter_var($playStoreUrl, FILTER_VALIDATE_URL) && str_starts_with($playStoreUrl, 'https://') ? $playStoreUrl : 'https://play.google.com/store/games?device=windows' }}" target="_blank" rel="noopener noreferrer" class="app-download-badge">
							<img src="{{ asset('uploads/media/android.png') }}" alt="Get it on Google Play">
						</a>
					</div>
				</div>
				<div class="app-download-visual">
					<img src="{{ $appPromoImage }}" alt="RentalX mobile app preview" class="app-download-phone">
				</div>
			</div>
			<div class="app-feedback-card" id="client-feedback">
				<div class="app-feedback-kicker">{{ __('Client Feedback') }}</div>
				<div class="app-feedback-badge">
					<div class="app-feedback-sticker">
						<div class="app-feedback-sticker-main">
							<h3 class="app-feedback-title">{{ __('Don\'t') }}<br><span class="accent">{{ __('Trust Us,') }}</span><br>{{ __('Trust') }}<br><span class="accent">{{ __('Our Client.') }}</span></h3>
						</div>
						<div class="app-feedback-review">
							<div class="app-feedback-chip" aria-hidden="true"><i class="bi bi-hand-thumbs-up-fill"></i></div>
							<div class="app-feedback-review-card">
                                @if($testimonials->isNotEmpty())
                                <div class="swiper feedbackSwiper" aria-label="{{ __('contents.frontend_client_feedback') }}">
                                    <div class="swiper-wrapper">
                                        @foreach($testimonials as $testimonial)
                                        <article class="swiper-slide app-feedback-testimonial">
                                            <blockquote>{{ strip_tags($testimonial->description ?? '') }}</blockquote>
                                            @if($testimonial->image)<img src="{{ asset('uploads/media/'.$testimonial->image) }}" alt="{{ $testimonial->name }}" class="app-feedback-avatar" loading="lazy">@endif
                                            <strong>{{ $testimonial->name }}</strong>
                                            <small>{{ $testimonial->title }}</small>
                                        </article>
                                        @endforeach
                                    </div>
                                    <div class="feedback-pagination"></div>
                                </div>
                                @else
                                <p class="app-feedback-empty">{{ __('contents.frontend_no_feedback') }}</p>
                                @endif
							</div>
							<div class="app-feedback-chip" aria-hidden="true"><i class="bi bi-emoji-smile-fill"></i></div>
						</div>
						<p class="app-feedback-note">{{ __('Real people. Real feedback. Real results.') }}</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="app-download-newsletter-wrap">
		<div class="container container-large">
			<div class="app-download-newsletter" aria-label="{{ __('Newsletter signup') }}">
				<div class="app-download-newsletter-copy">
					<span class="app-download-newsletter-icon">
						<i class="bi bi-envelope"></i>
					</span>
					<div>
						<h4 class="app-download-newsletter-title">{{ __('Subscribe to our newsletter') }}</h4>
						<p class="app-download-newsletter-text">{{ __('Get the latest properties and update delivery to your inbox.') }}</p>
					</div>
				</div>
				<div class="app-download-newsletter-form">
					<input type="email" placeholder="{{ __('Enter your email address') }}" aria-label="{{ __('Email address') }}">
					<button type="button">{{ __('Subscribe') }}</button>
				</div>
			</div>
		</div>
	</div>
</section>

@endsection
@section('script')
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
	document.addEventListener('DOMContentLoaded', function() {
		const bannerElement = document.getElementById('homeFlowBanner');
		const bannerShell = document.getElementById('homeFlowShell');
		const bannerContents = Array.from(document.querySelectorAll('[data-banner-content]'));
		const searchForm = document.getElementById('home-flow-search-form');
		const listingModeInput = document.getElementById('listing-mode');
		const typeSelect = document.getElementById('home-flow-type');
		const typeOptionsByMode = @json($homeFlowTypeOptions);

		function renderTypeOptions(mode) {
			if (!typeSelect) {
				return;
			}

			const optionSet = typeOptionsByMode[mode] || [];
			typeSelect.innerHTML = '<option value="">Any Type</option>';

			optionSet.forEach(function(option) {
				const optionElement = document.createElement('option');
				optionElement.value = option.id;
				optionElement.textContent = option.label;
				typeSelect.appendChild(optionElement);
			});
		}

		function syncBannerContent(activeIndex) {
			bannerContents.forEach(function(content) {
				content.classList.toggle('is-visible', Number(content.dataset.bannerContent) === activeIndex);
			});
		}

		function revealBanner() {
			if (bannerShell) {
				window.setTimeout(function() {
					bannerShell.classList.add('is-ready');
				}, 450);
			}
		}

		if (bannerElement) {
			const bannerImages = Array.from(bannerElement.querySelectorAll('.home-flow-bg-image'));
			const bannerAutoplayDelay = 6500;
			const bannerTransitionSpeed = 1400;
			let loadedImages = 0;
			let bannerShown = false;
			let bannerLastAdvanceAt = Date.now();
			let bannerAutoplayGuard = null;

			function touchBannerAdvance() {
				bannerLastAdvanceAt = Date.now();
			}

			function markImageLoaded() {
				loadedImages += 1;
				if (!bannerShown && loadedImages >= Math.min(2, bannerImages.length)) {
					bannerShown = true;
					revealBanner();
				}
			}

			bannerImages.forEach(function(image) {
				if (image.complete) {
					markImageLoaded();
					return;
				}

				image.addEventListener('load', markImageLoaded, {
					once: true
				});
				image.addEventListener('error', markImageLoaded, {
					once: true
				});
			});

			if (!bannerImages.length) {
				revealBanner();
			}

			window.setTimeout(function() {
				if (!bannerShown) {
					bannerShown = true;
					revealBanner();
				}
			}, 1800);

			const bannerSwiper = new Swiper(bannerElement, {
				loop: true,
				loopedSlides: bannerImages.length || 5,
				loopAdditionalSlides: bannerImages.length || 5,
				slidesPerView: 1,
				speed: bannerTransitionSpeed,
				allowTouchMove: true,
				preloadImages: true,
				watchSlidesProgress: true,
				observer: true,
				observeParents: true,
				updateOnWindowResize: true,
				autoplay: {
					delay: bannerAutoplayDelay,
					disableOnInteraction: false,
					pauseOnMouseEnter: false,
					waitForTransition: false
				},
				pagination: {
					el: '.home-flow-pagination',
					clickable: true
				},
				on: {
					init: function(swiper) {
						touchBannerAdvance();
						syncBannerContent(swiper.realIndex);
						if (swiper.autoplay && !swiper.autoplay.running) {
							swiper.autoplay.start();
						}
					},
					slideChangeTransitionStart: function(swiper) {
						touchBannerAdvance();
						if (swiper.autoplay && !swiper.autoplay.running) {
							swiper.autoplay.start();
						}
					},
					slideChangeTransitionEnd: function(swiper) {
						touchBannerAdvance();
						if (swiper.autoplay && !swiper.autoplay.running) {
							swiper.autoplay.start();
						}
						syncBannerContent(swiper.realIndex);
					}
				}
			});

			function keepBannerAutoplayAlive() {
				if (!bannerSwiper || bannerSwiper.destroyed) {
					return;
				}

				if (document.hidden) {
					return;
				}

				if (bannerSwiper.autoplay && !bannerSwiper.autoplay.running) {
					bannerSwiper.autoplay.start();
				}

				if (Date.now() - bannerLastAdvanceAt > (bannerAutoplayDelay + bannerTransitionSpeed + 1800)) {
					touchBannerAdvance();
					bannerSwiper.slideNext();
				}
			}

			document.addEventListener('visibilitychange', function() {
				if (document.hidden) {
					return;
				}

				window.setTimeout(keepBannerAutoplayAlive, 200);
			});

			window.addEventListener('focus', function() {
				window.setTimeout(keepBannerAutoplayAlive, 200);
			});

			window.addEventListener('pageshow', function() {
				window.setTimeout(keepBannerAutoplayAlive, 200);
			});

			bannerElement.addEventListener('mouseleave', function() {
				window.setTimeout(keepBannerAutoplayAlive, 100);
			});

			bannerAutoplayGuard = window.setInterval(keepBannerAutoplayAlive, 2500);
			touchBannerAdvance();
		}

		document.querySelectorAll('.search-mode-btn').forEach(function(button) {
			button.addEventListener('click', function() {
				document.querySelectorAll('.search-mode-btn').forEach(function(item) {
					item.classList.remove('active');
				});

				button.classList.add('active');

				if (listingModeInput) {
					listingModeInput.value = button.dataset.mode || 'buy';
				}

				if (searchForm && button.dataset.action) {
					searchForm.setAttribute('action', button.dataset.action);
				}

				renderTypeOptions(button.dataset.mode || 'buy');
			});
		});

		renderTypeOptions('buy');

		new Swiper('.popularLocationSwiper', {
			slidesPerView: 1.35,
			spaceBetween: 20,
			speed: 700,
			grabCursor: true,
			allowTouchMove: true,
			simulateTouch: true,
			watchOverflow: true,
			freeMode: {
				enabled: true,
				sticky: false,
				momentum: true,
				momentumRatio: 0.8,
				momentumVelocityRatio: 0.8,
			},
			mousewheel: {
				forceToAxis: true,
				sensitivity: 0.55,
				releaseOnEdges: true,
			},
			keyboard: {
				enabled: true,
			},
			navigation: {
				nextEl: '.popular-location-next',
				prevEl: '.popular-location-prev',
			},
			breakpoints: {
				576: {
					slidesPerView: 2.2,
					spaceBetween: 20
				},
				768: {
					slidesPerView: 3.25,
					spaceBetween: 22
				},
				992: {
					slidesPerView: 4.35,
					spaceBetween: 24
				},
				1400: {
					slidesPerView: 5.45,
					spaceBetween: 24
				},
			}
		});

		new Swiper('.featureVillaSwiper', {
			slidesPerView: 1.35,
			spaceBetween: 20,
			speed: 700,
			grabCursor: true,
			allowTouchMove: true,
			simulateTouch: true,
			watchOverflow: true,
			freeMode: {
				enabled: true,
				sticky: false,
				momentum: true,
				momentumRatio: 0.8,
				momentumVelocityRatio: 0.8,
			},
			mousewheel: {
				forceToAxis: true,
				sensitivity: 0.55,
				releaseOnEdges: true,
			},
			keyboard: {
				enabled: true,
			},
			navigation: {
				nextEl: '.feature-villa-next',
				prevEl: '.feature-villa-prev',
			},
			breakpoints: {
				576: {
					slidesPerView: 2.2,
					spaceBetween: 20
				},
				768: {
					slidesPerView: 3.25,
					spaceBetween: 22
				},
				992: {
					slidesPerView: 4.35,
					spaceBetween: 24
				},
				1400: {
					slidesPerView: 5.45,
					spaceBetween: 24
				},
			}
		});
	});
</script>

<!-- add animation -->
<script>
	document.addEventListener('DOMContentLoaded', function() {
		const feedback = document.querySelector('.feedbackSwiper');
		if (!feedback) return;
		const multipleTestimonials = feedback.querySelectorAll('.swiper-slide').length > 1;
		new Swiper(feedback, {
			slidesPerView: 1,
			loop: multipleTestimonials,
			speed: 600,

			// ✅ fade effect
			effect: 'fade',
            autoHeight: true,
            watchOverflow: true,
			fadeEffect: {
				crossFade: true
			},

			// ✅ autoplay 3s
			autoplay: multipleTestimonials ? {
				delay: 3000,
				disableOnInteraction: false,
			} : false,
			pagination: {
				el: '.feedback-pagination',
				clickable: true, // ✅ click dots
			},
		});
	});
</script>
<script>
	const suggestions = <?= json_encode($districts_name); ?>;
	$(document).ready(function() {
		if ($("#search-input").length) {
			$("#search-input").autocomplete({
				source: function(request, response) {
					const results = $.ui.autocomplete.filter(suggestions, request.term);
					response(results.slice(0, 8));
				},
				minLength: 1,
				select: function(event, ui) {
					$('#search-input').val(ui.item.value);
					$('#search-form').submit();
				}
			});
		}
	});
</script>
@endsection
