<!DOCTYPE html>
<html lang="en">
@php $settings = \App\Models\Setting::find(1); @endphp

<head>
	<meta charset="UTF-8">
	<meta name="keywords" content="Real estate, Property sale, Property buy">
	<meta name="description" content="Rental X | #1 Realestate Website Provider in Cambodia.">
	<meta property="og:site_name" content="{{ env('APP_NAME') }}">
	<meta property="og:url" content="{{ config('app.url') }}">
	<meta property="og:type" content="website">
	<meta property="og:title" content="{{ config('app.name') }}">
	<meta name='og:image' content="{{ asset('main/images/assets/ogg.png') }}">
	<!-- For IE -->
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<!-- For Resposive Device -->
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- For Window Tab Color -->
	<!-- Chrome, Firefox OS and Opera -->
	<meta name="theme-color" content="#0D1A1C">
	<!-- Windows Phone -->
	<meta name="msapplication-navbutton-color" content="#0D1A1C">
	<!-- iOS Safari -->
	<meta name="apple-mobile-web-app-status-bar-style" content="#0D1A1C">
	<title>@yield('title') | {{ config('app.name') }}</title>
	<!-- Favicon -->
	<link rel="icon" type="image/png" sizes="56x56" href="{{ asset('main/images/fav-icon/icon.png') }}">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" type="text/css" href="{{ asset('main/css/bootstrap.min.css') }}" media="all">
	<!-- Main style sheet -->
	<link rel="stylesheet" type="text/css" href="{{ asset('main/css/style.css') }}" media="all">
	<!-- responsive style sheet -->
	<link rel="stylesheet" type="text/css" href="{{ asset('main/css/responsive.css') }}" media="all">
	<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.2/dist/sweetalert2.min.css">
	<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/css/bootstrap-switch-button.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;1,400&display=swap">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css" integrity="sha512-f0tzWhCwVFS3WeYaofoLWkTP62ObhewQ1EZn65oSYDZUg1+CyywGKkWzm8BxaJj5HGKI72PnMH9jYyIFz+GH7g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.3.2/build/css/intlTelInput.min.css" integrity="sha512-X3pJz9m4oT4uHCYS6UjxVdWk1yxSJJIJOJMIkf7TjPpb1BzugjiFyHu7WsXQvMMMZTnGUA9Q/GyxxCWNDZpdHA==" crossorigin="anonymous" referrerpolicy="no-referrer" />


	@yield('style')
	<!-- jQuery first, then Bootstrap JS -->
	<!-- jQuery -->
	<script src="{{ asset('main/vendor/jquery.min.js') }}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
	<style type="text/css">
		.skiptranslate {
			display: none !important;
		}

		body {
			top: 0px !important;
			position: static !important;
			min-height: auto !important;
			overflow: auto !important;
		}

		@if($settings->footer_type =='footer1') .footer-four.dark-bg .footer-nav-link a:hover {
			color: #000;
		}

		@endif

		.custom-site-header {
			background: #ffffff;
			border-top: 2px solid #9ed6d9;
			box-shadow: none;
		}

		.custom-site-header-outer {
			width: 100%;
			padding: 0;
		}

		.custom-site-header.fixed {
			background: #ffffff;
			box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
		}

		.custom-site-header-shell {
			background: linear-gradient(90deg, #f5f6f8 0%, #d9dee6 48%, #eef1f5 100%);
			border: 1px solid #d3d9e2;
			border-radius: 0;
			padding: 8px 22px;
			box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
			overflow: visible;
		}

		.custom-site-header .dropdown-menu {
			z-index: 1200;
		}

		.custom-site-header .other-rental-menu {
			min-width: 240px;
			border: 1px solid #e4e8ef;
			border-radius: 0;
			padding: 12px 0;
			box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
			background: #ffffff;
		}

		.custom-site-header .other-rental-menu .dropdown-item {
			padding: 10px 20px;
			font-size: 13px;
			font-weight: 500;
			color: #243447;
		}

		.custom-site-header .other-rental-menu .dropdown-item:hover,
		.custom-site-header .other-rental-menu .dropdown-item:focus {
			background: #f3f7fc;
			color: #114f8e;
		}

		.custom-site-header .other-rental-menu.mega-menu {
			min-width: min(1180px, calc(100vw - 20px));
			padding: 18px 22px 16px;
			border-radius: 0;
		}

		.custom-site-header .other-rental-mega-grid {
			display: grid;
			grid-template-columns: minmax(0, 1.24fr) minmax(0, 1.24fr) minmax(220px, 0.78fr);
			gap: 0;
			align-items: start;
		}

		.custom-site-header .other-rental-mega-col {
			padding: 0 22px 0 0;
			min-height: 118px;
		}

		.custom-site-header .other-rental-mega-col + .other-rental-mega-col {
			position: relative;
			padding-left: 24px;
			border-left: 0;
		}

		.custom-site-header .other-rental-mega-col + .other-rental-mega-col::before {
			content: "";
			position: absolute;
			left: 0;
			top: 8px;
			bottom: 8px;
			width: 1px;
			background: #d7dde7;
		}

		.custom-site-header .other-rental-mega-title {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			margin: 0 0 12px;
			font-size: 14px;
			font-weight: 600;
			line-height: 1.2;
			color: #1d2736;
		}

		.custom-site-header .other-rental-mega-title i {
			font-size: 10px;
		}

		.custom-site-header .other-rental-link-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 6px 28px;
		}

		.custom-site-header .other-rental-link-columns {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 0 34px;
			align-items: start;
		}

		.custom-site-header .other-rental-link-list {
			display: grid;
			gap: 8px;
		}

		.custom-site-header .other-rental-link {
			display: inline-flex;
			align-items: center;
			width: 100%;
			font-size: 13px;
			line-height: 1.3;
			font-weight: 500;
			color: #2e3c50;
			transition: color 0.2s ease, transform 0.2s ease;
		}

		.custom-site-header .other-rental-link:hover {
			color: #114f8e;
			transform: translateX(2px);
		}

		.custom-site-header .other-rental-contact {
			display: grid;
			gap: 10px;
		}

		.custom-site-header .other-rental-contact-item {
			display: inline-flex;
			align-items: flex-start;
			gap: 8px;
			font-size: 13px;
			line-height: 1.4;
			color: #2e3c50;
		}

		.custom-site-header .other-rental-contact-item.is-plain {
			gap: 0;
		}

		.custom-site-header .other-rental-contact-item i {
			font-size: 13px;
			line-height: 1.5;
			color: #1d2736;
			margin-top: 1px;
		}

		.custom-site-header .navbar {
			padding-top: 2px;
			padding-bottom: 2px;
		}

		.custom-site-header .navbar-brand {
			margin-right: 10px;
			padding: 0;
		}

		.custom-site-header .site-header-logo {
			height: 56px;
			width: auto;
			max-width: 180px;
			max-height: none;
			object-fit: contain;
			display: block;
		}

		.custom-site-header .navbar-collapse {
			align-items: center;
		}

		.custom-site-header .custom-nav-links {
			gap: 12px;
		}

		.custom-site-header .nav-item {
			margin: 0;
		}

		.custom-site-header .nav-item .nav-link {
			margin: 0;
			padding: 10px 10px;
			font-size: 16px;
			font-weight: 600;
			color: #101828;
			white-space: nowrap;
		}

		@if(session('locale', app()->getLocale()) === 'en')
		body,
		.custom-site-header .nav-item .nav-link,
		.custom-site-header .dropdown-menu .dropdown-item,
		.custom-language-dropdown .language-label,
		.custom-language-dropdown .custom-language-trigger,
		.custom-language-dropdown .language-option-btn {
			font-family: "Roboto", sans-serif;
			font-optical-sizing: auto;
			font-style: normal;
			font-variation-settings: "wdth" 100;
			letter-spacing: 0.01em;
		}

		.custom-site-header .nav-item .nav-link {
			font-size: 16px;
			font-weight: 600;
		}
		@endif

		.custom-site-header .nav-item .nav-link:hover,
		.custom-site-header .nav-item .nav-link.active {
			color: #114f8e;
		}

		.custom-site-header .dropdown-toggle::after {
			margin-left: 6px;
		}

		.custom-site-header .other-rental-trigger {
			display: flex;
			align-items: center;
		}

		.custom-site-header .other-rental-page-link {
			padding-right: 4px;
		}

		.custom-site-header .other-rental-toggle {
			border: 0;
			background: transparent;
			padding-left: 4px;
			padding-right: 0;
			min-width: auto;
			box-shadow: none;
		}

		.custom-site-header .other-rental-toggle:focus {
			box-shadow: none;
		}

		.custom-site-header .other-rental-toggle::after {
			margin-left: 0;
		}

		.custom-header-actions {
			gap: 10px;
		}

		.custom-header-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			min-height: 38px;
			padding: 8px 16px;
			border-radius: 6px;
			font-size: 16px;
			font-weight: 600;
			line-height: 1;
			transition: all 0.2s ease;
		}

		.custom-language-btn {
			border: 1px solid transparent;
			background: transparent;
			color: #1d4f91;
		}

		.custom-language-btn:hover,
		.custom-language-btn:focus,
		.custom-language-btn:active {
			border-color: transparent !important;
			background: transparent !important;
			color: #114f8e !important;
		}

		.custom-login-btn {
			border: 1px solid #9fb2cf;
			background: #ffffff;
			color: #175f7a;
			gap: 10px;
			font-family: "Roboto", sans-serif;
			font-optical-sizing: auto;
			font-style: normal;
			font-variation-settings: "wdth" 100;
		}

		.custom-login-btn:hover,
		.custom-login-btn:focus,
		.custom-login-btn:active {
			background: #f5f9ff !important;
			color: #114f8e !important;
			border-color: #7d98bf !important;
		}

		.custom-login-btn i {
			font-size: 17px;
			line-height: 1;
		}

		.custom-post-btn {
			border: 1px solid #1d6f86;
			background: #1d6f86;
			color: #ffffff;
			font-family: "Roboto", sans-serif;
			font-optical-sizing: auto;
			font-style: normal;
			font-variation-settings: "wdth" 100;
			gap: 8px;
		}

		.custom-post-btn:hover,
		.custom-post-btn:focus,
		.custom-post-btn:active {
			border-color: #15586a !important;
			background: #15586a !important;
			color: #ffffff !important;
		}

		.custom-post-btn i {
			font-size: 17px;
			line-height: 1;
		}

		.custom-language-switch {
			display: inline-flex;
			align-items: center;
			gap: 0;
			padding: 0;
			border: 0;
			background: transparent;
			border-radius: 0;
		}

		.custom-language-switch.mobile-switch {
			width: fit-content;
		}

		.custom-language-switch .language-option-form {
			margin: 0;
		}

		.custom-language-switch .language-flag {
			width: 46px;
			height: 30px;
			border-radius: 0;
			object-fit: contain;
			background: transparent;
			flex-shrink: 0;
			display: block;
			box-shadow: none;
		}

		.custom-language-switch .language-label {
			display: none;
		}

		.custom-language-switch .language-switch-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 0;
			border: 0;
			background: transparent;
			color: #35527a;
			padding: 0;
			border-radius: 0;
			line-height: 1;
			transition: 0.2s ease;
		}

		.custom-language-switch .language-switch-btn:hover,
		.custom-language-switch .language-switch-btn:focus {
			background: transparent;
			transform: translateY(-1px);
		}

		.custom-language-switch .language-switch-btn.is-active {
			background: transparent;
			box-shadow: none;
		}

		.custom-header-desktop {
			gap: 18px;
		}

		.custom-site-header .navbar-nav.me-auto {
			margin-right: 85px;
		}

		.custom-mobile-actions {
			padding-top: 18px;
			margin-top: 18px;
			border-top: 1px solid #dbe2ea;
		}

		.custom-mobile-actions .custom-header-btn {
			width: 100%;
		}

		.custom-site-footer {
			position: relative;
			background: linear-gradient(180deg, #156f9f 0%, #116893 100%);
			color: rgba(255, 255, 255, 0.9);
			margin-top: 0;
			padding-top: 0;
			overflow: hidden;
		}

		.custom-site-footer .container.container-large {
			max-width: none;
			position: relative;
			z-index: 2;
			padding-left: 36px;
			padding-right: 36px;
		}

		.custom-site-footer .footer-top {
			display: grid;
			grid-template-columns: minmax(250px, 1.15fr) minmax(150px, 0.72fr) minmax(150px, 0.72fr) minmax(250px, 0.95fr);
			gap: 28px 52px;
			align-items: start;
			padding-top: 16px;
			padding-bottom: 0;
		}

		.custom-site-footer .footer-brand {
			max-width: 360px;
			justify-self: start;
		}

		.custom-site-footer .footer-brand-link {
			display: inline-flex;
			align-items: center;
			gap: 12px;
			margin-bottom: 12px;
		}

		.custom-site-footer .footer-brand-logo-wrap {
			width: 70px;
			height: 70px;
			border-radius: 50%;
			background: rgba(255, 255, 255, 0.05);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			box-shadow: inset 0 0 0 3px rgba(255, 255, 255, 0.2);
			overflow: hidden;
			flex-shrink: 0;
		}

		.custom-site-footer .footer-brand-logo {
			width: 58px;
			height: 58px;
			object-fit: contain;
			display: block;
		}

		.custom-site-footer .footer-brand-name {
			font-size: 28px;
			line-height: 1;
			font-weight: 500;
			font-family: Georgia, "Times New Roman", serif;
			color: #ffffff;
		}

		.custom-site-footer .footer-brand-text {
			margin: 0 0 14px;
			font-size: 14px;
			line-height: 1.55;
			color: rgba(255, 255, 255, 0.86);
		}

		.custom-site-footer .footer-socials {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
		}

		.custom-site-footer .footer-socials a {
			width: 30px;
			height: 30px;
			border-radius: 50%;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			border: 1px solid rgba(255, 255, 255, 0.18);
			color: rgba(255, 255, 255, 0.48);
			background: transparent;
			transition: 0.2s ease;
			font-size: 15px;
		}

		.custom-site-footer .footer-socials a:hover {
			color: #ffffff;
			border-color: rgba(255, 255, 255, 0.36);
			background: rgba(255, 255, 255, 0.08);
		}

		.custom-site-footer .footer-title {
			margin: 0 0 10px;
			font-size: 16px;
			line-height: 1.2;
			font-weight: 700;
			color: #ffffff;
		}

		.custom-site-footer .footer-links,
		.custom-site-footer .footer-contact-list {
			display: grid;
			gap: 4px;
			margin: 0;
		}

		.custom-site-footer .footer-links a,
		.custom-site-footer .footer-contact-item,
		.custom-site-footer .footer-contact-item a {
			font-size: 14px;
			line-height: 1.5;
			color: rgba(255, 255, 255, 0.87);
			transition: 0.2s ease;
		}

		.custom-site-footer .footer-links a:hover,
		.custom-site-footer .footer-contact-item a:hover {
			color: #ffffff;
			transform: translateX(2px);
		}

		.custom-site-footer .footer-contact-item {
			display: flex;
			align-items: flex-start;
			gap: 8px;
			max-width: 240px;
		}

		.custom-site-footer .footer-contact-item i {
			font-size: 13px;
			line-height: 1.5;
			color: #ffffff;
			width: 14px;
			flex-shrink: 0;
			margin-top: 1px;
		}

		.custom-site-footer .footer-skyline {
			position: relative;
			height: 158px;
			padding-top: 0;
			padding-left: 4px;
			padding-right: 4px;
			overflow: hidden;
			display: flex;
			align-items: flex-end;
			justify-content: center;
		}

		.custom-site-footer .footer-skyline img {
			display: block;
			width: min(100%, 1280px);
			height: auto;
			margin: 0;
			filter: brightness(0) invert(1);
			transform: translateY(18px);
		}

		.custom-site-footer .footer-bottom {
			position: relative;
			z-index: 2;
			margin-top: 0;
			padding: 10px 0 12px;
			border-top: 1px solid rgba(255, 255, 255, 0.4);
			text-align: center;
		}

		.custom-site-footer .footer-bottom p {
			margin: 0;
			font-size: 12px;
			line-height: 1.4;
			font-weight: 600;
			color: rgba(255, 255, 255, 0.94);
		}

		@media (max-width: 991.98px) {
			.custom-site-header-shell {
				border-radius: 0;
				padding: 8px 14px;
			}

			.custom-site-header .navbar {
				padding-top: 14px;
				padding-bottom: 14px;
			}

			.custom-site-header .navbar-brand {
				margin-right: 0;
			}

			.custom-site-header .site-header-logo {
				height: 48px;
				width: auto;
				max-width: 150px;
				max-height: none;
			}

			.custom-site-header .nav-item .nav-link {
				padding: 12px 0;
			}

			.custom-site-header .other-rental-trigger {
				display: inline-flex;
			}

			.custom-site-header .other-rental-page-link,
			.custom-site-header .other-rental-toggle {
				padding-top: 12px;
				padding-bottom: 12px;
			}

			.custom-site-header .other-rental-menu.mega-menu {
				min-width: 240px;
				padding: 12px 0;
				border-radius: 16px;
			}

			.custom-site-header .other-rental-mega-grid {
				display: block;
			}

			.custom-site-header .other-rental-mega-col,
			.custom-site-header .other-rental-mega-col + .other-rental-mega-col {
				padding: 0;
				border-left: 0;
				min-height: 0;
			}

			.custom-site-header .other-rental-mega-col + .other-rental-mega-col {
				margin-top: 14px;
				padding-top: 14px;
				border-top: 1px solid #e1e7ef;
			}

			.custom-site-header .other-rental-mega-title {
				padding: 0 20px;
				margin-bottom: 10px;
			}

			.custom-site-header .other-rental-link-grid {
				grid-template-columns: 1fr;
				gap: 0;
			}

			.custom-site-header .other-rental-link-columns {
				grid-template-columns: 1fr;
				gap: 0;
			}

			.custom-site-header .other-rental-link {
				padding: 10px 20px;
			}

			.custom-site-header .custom-nav-links {
				padding-top: 14px;
			}

			.custom-site-header .navbar-nav.me-auto {
				margin-left: 0;
			}

			.custom-language-switch .language-switch-btn {
				padding: 3px;
			}

			.custom-site-footer {
				padding-top: 0;
			}

			.custom-site-footer .footer-top {
				grid-template-columns: repeat(2, minmax(0, 1fr));
				gap: 24px 24px;
				padding-top: 14px;
			}

			.custom-site-footer .footer-brand {
				max-width: none;
				grid-column: 1 / -1;
			}

			.custom-site-footer .footer-skyline img {
				width: min(100%, 1080px);
			}
		}

		@media (max-width: 767.98px) {
			.custom-site-footer .container.container-large {
				padding-left: 18px;
				padding-right: 18px;
			}

			.custom-site-footer .footer-top {
				grid-template-columns: 1fr;
				gap: 20px;
				padding-top: 12px;
				padding-bottom: 8px;
			}

			.custom-site-footer .footer-brand-link {
				margin-bottom: 10px;
			}

			.custom-site-footer .footer-brand-name {
				font-size: 24px;
			}

			.custom-site-footer .footer-brand-logo-wrap {
				width: 62px;
				height: 62px;
			}

			.custom-site-footer .footer-brand-logo {
				width: 52px;
				height: 52px;
			}

			.custom-site-footer .footer-brand-text,
			.custom-site-footer .footer-links a,
			.custom-site-footer .footer-contact-item,
			.custom-site-footer .footer-contact-item a {
				font-size: 14px;
			}

			.custom-site-footer .footer-skyline {
				height: 86px;
				padding-left: 8px;
				padding-right: 8px;
			}

			.custom-site-footer .footer-skyline img {
				width: 100%;
				transform: translateY(8px);
			}

			.custom-site-footer .footer-bottom {
				margin-top: 0;
				padding-top: 6px;
			}
		}
	</style>
</head>

<body>
	@if (session()->has('error'))
	<script type="text/javascript">
		toastr.error('{{ session("error") }}');
	</script>
	@endif
	@if (session()->has('success'))
	<script type="text/javascript">
		toastr.success('{{ session("success") }}');
	</script>
	@endif
	@if ($errors->any())
	@foreach ($errors->all() as $error)
	<script type="text/javascript">
		toastr.error('{{ $error }}');
	</script>
	@endforeach
	@endif
	<div class="main-page-wrapper">
		<!-- ===================================================
			Loading Transition
		==================================================== -->
		<div id="preloader">
			<div id="ctn-preloader" class="ctn-preloader">
				<div class="icon"><img src="{{ asset('main/images/preloader.gif ') }}" alt="" class="m-auto d-block" width="250"></div>
			</div>
		</div>


		<header class="theme-main-menu menu-overlay menu-style-one sticky-menu custom-site-header">
			<div class="container-fluid custom-site-header-outer">
				<div class="custom-site-header-shell">
				<nav class="navbar navbar-expand-lg py-2">

					{{-- LOGO --}}
					@php
						$headerLogoPath = !empty($settings->header_logo)
							? asset('uploads/media/'.$settings->header_logo)
							: asset('main/images/logo/logo_01.svg');
					@endphp
					<a href="{{ route('main.home') }}" class="navbar-brand d-flex align-items-center">
						<img src="{{ $headerLogoPath }}" alt="{{ config('app.name') }}" class="site-header-logo">
					</a>

					{{-- TOGGLER --}}
					<button class="navbar-toggler" type="button" data-bs-toggle="collapse"
						data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
						aria-label="Toggle navigation">
						<span class="navbar-toggler-icon"></span>
					</button>

					@php
					$oRental_types = \App\Models\Rental_Type::where('in_menu','yes')->get();
					$menuRentalLocations = collect([
						['label' => 'Phnom Penh', 'keyword' => 'Phnom Penh'],
						['label' => 'Sihanoukville', 'keyword' => 'Sihanoukville'],
						['label' => 'Battambong', 'keyword' => 'Battambang'],
						['label' => 'Sieam Reap', 'keyword' => 'Siem Reap'],
						['label' => 'Kompong Thom', 'keyword' => 'Kampong Thom'],
						['label' => 'Kompong cham', 'keyword' => 'Kampong Cham'],
						['label' => 'Kompong chnag', 'keyword' => 'Kampong Chhnang'],
						['label' => 'Kosh Kong', 'keyword' => 'Koh Kong'],
						['label' => 'Kom Pot', 'keyword' => 'Kampot'],
						['label' => 'Kept', 'keyword' => 'Kep'],
					]);
					$menuRentalTypeColumns = $oRental_types->values()->chunk((int) ceil(max($oRental_types->count(), 1) / 2));
					$menuLocationColumns = $menuRentalLocations->values()->chunk((int) ceil(max($menuRentalLocations->count(), 1) / 2));
					$footerWhatsappMenu = trim($settings->whatsapp_link ?? '');
					$menuPhoneLabel = '';
					if ($footerWhatsappMenu !== '' && preg_match('/(\+?\d[\d\s\-()]{6,}\d)/', $footerWhatsappMenu, $menuPhoneMatch)) {
						$menuPhoneLabel = trim($menuPhoneMatch[1]);
					}
					$currentLocale = session('locale', app()->getLocale());
					$currentLocale = in_array($currentLocale, ['en', 'km']) ? $currentLocale : 'en';
					$nextLocale = $currentLocale === 'en' ? 'km' : 'en';
					$languageOptions = [
						'en' => [
							'label' => 'English',
							'flag' => asset('main/images/flags/english.png'),
						],
						'km' => [
							'label' => 'Khmer',
							'flag' => asset('main/images/flags/khmer.png'),
						],
					];
					@endphp

					<div class="collapse navbar-collapse" id="navbarNav">

						{{-- MAIN MENU (LEFT) --}}
						<ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center custom-nav-links">
							<li class="nav-item">
								<a class="nav-link" href="{{ route('main.home') }}">Home</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="{{ route('main.properties') }}">Properties rental</a>
							</li>

							@if($oRental_types->count() > 0)
							<li class="nav-item dropdown">
								<div class="other-rental-trigger">
									<a class="nav-link other-rental-page-link" href="{{ route('main.rentals') }}">
										Other Rental
									</a>
									<button class="nav-link dropdown-toggle other-rental-toggle" type="button" data-bs-toggle="dropdown"
										data-bs-auto-close="outside" aria-expanded="false" aria-label="Open Other Rental menu">
									</button>
								</div>
								<div class="dropdown-menu other-rental-menu mega-menu">
									<div class="d-none d-lg-block">
										<div class="other-rental-mega-grid">
											<div class="other-rental-mega-col">
												<a href="{{ route('main.rentals') }}" class="other-rental-mega-title">
													<span>{{ __('contents.allOtherRentals') }}</span>
													<i class="bi bi-chevron-right"></i>
												</a>
												<div class="other-rental-link-columns">
													@foreach($menuRentalTypeColumns as $typeColumn)
													<div class="other-rental-link-list">
														@foreach($typeColumn as $t)
														<a href="{{ route('main.search-rental',['type' => $t->id ]) }}" class="other-rental-link">
															{{ $t->{'title_'.app()->getLocale()} }}
														</a>
														@endforeach
													</div>
													@endforeach
												</div>
											</div>

											<div class="other-rental-mega-col">
												<div class="other-rental-mega-title">
													<span>Search by Location</span>
													<i class="bi bi-chevron-right"></i>
												</div>
												<div class="other-rental-link-columns">
													@foreach($menuLocationColumns as $locationColumn)
													<div class="other-rental-link-list">
														@foreach($locationColumn as $location)
														<a href="{{ route('main.search-rental', ['keyword' => $location['keyword']]) }}" class="other-rental-link">
															{{ $location['label'] }}
														</a>
														@endforeach
													</div>
													@endforeach
												</div>
											</div>

											<div class="other-rental-mega-col">
												<a href="{{ route('main.contact') }}" class="other-rental-mega-title">
													<span>Our Service</span>
													<i class="bi bi-chevron-right"></i>
												</a>
												<div class="other-rental-contact">
													<a href="{{ route('main.contact') }}" class="other-rental-contact-item is-plain">
														<span>Contact Us</span>
													</a>
													@if($footerWhatsappMenu !== '')
													<a href="{{ $footerWhatsappMenu }}" target="_blank" rel="noopener noreferrer" class="other-rental-contact-item">
														<i class="bi bi-telephone"></i>
														<span>{{ $menuPhoneLabel !== '' ? $menuPhoneLabel : 'Contact by WhatsApp' }}</span>
													</a>
													@endif
												</div>
											</div>
										</div>
									</div>

									<div class="d-lg-none">
										<a href="{{ route('main.rentals') }}" class="dropdown-item">
											{{ __('contents.allOtherRentals') }}
										</a>
										@foreach($oRental_types as $t)
										<a href="{{ route('main.search-rental',['type' => $t->id ]) }}" class="dropdown-item">
											{{ $t->{'title_'.app()->getLocale()} }}
										</a>
										@endforeach
									</div>
								</div>
							</li>
							@else
							<li class="nav-item">
								<a class="nav-link" href="{{ route('main.rentals') }}">Other Rental</a>
							</li>
							@endif
						</ul>

						{{-- RIGHT SIDE (DESKTOP) --}}
						<div class="d-none d-lg-flex align-items-center custom-header-desktop">

			{{-- Language --}}
							<div class="custom-language-switch" aria-label="Language switcher">
								<form method="POST" action="{{ route('switch.language') }}" class="language-option-form">
									@csrf
									<input type="hidden" name="locale" value="{{ $nextLocale }}">
									<button type="submit" class="language-switch-btn is-active" aria-label="Switch language to {{ $languageOptions[$nextLocale]['label'] }}">
										<img src="{{ $languageOptions[$nextLocale]['flag'] }}" alt="{{ $languageOptions[$nextLocale]['label'] }}" class="language-flag">
										<span class="language-label">{{ $languageOptions[$nextLocale]['label'] }}</span>
									</button>
								</form>
							</div>

							@if(Auth::check())
							<a href="{{ route('user.dashboard') }}" class="custom-header-btn custom-login-btn">
								<i class="bi bi-person"></i> {{ __('contents.dashboard') }}
							</a>
							<a href="{{ route('user.post-rental') }}" class="custom-header-btn custom-post-btn">
								{{ __('contents.post_rental') }} <i class="bi bi-arrow-up-right"></i>
							</a>
							@else
							<button type="button" class="custom-header-btn custom-login-btn" data-bs-toggle="modal" data-bs-target="#loginModal">
								<i class="bi bi-box-arrow-in-right"></i> {{ __('contents.login') }}
							</button>
							<button type="button" class="custom-header-btn custom-post-btn" data-bs-toggle="modal" data-bs-target="#loginModal">
								{{ __('contents.post_rental') }} <i class="bi bi-arrow-up-right"></i>
							</button>
							@endif
						</div>

						{{-- RIGHT SIDE (MOBILE INSIDE MENU) --}}
						<div class="d-lg-none pt-3 border-top mt-3">

							{{-- Language (mobile) --}}
							<div class="custom-language-switch mobile-switch mb-3" aria-label="Language switcher">
								<form method="POST" action="{{ route('switch.language') }}" class="language-option-form">
									@csrf
									<input type="hidden" name="locale" value="{{ $nextLocale }}">
									<button type="submit" class="language-switch-btn is-active" aria-label="Switch language to {{ $languageOptions[$nextLocale]['label'] }}">
										<img src="{{ $languageOptions[$nextLocale]['flag'] }}" alt="{{ $languageOptions[$nextLocale]['label'] }}" class="language-flag">
										<span class="language-label">{{ $languageOptions[$nextLocale]['label'] }}</span>
									</button>
								</form>
							</div>

							@if(Auth::check())
							<a href="{{ route('user.dashboard') }}" class="btn btn-outline-primary w-100 mb-2">
								<i class="fa-thin fa-user"></i> {{ __('contents.dashboard') }}
							</a>
							<a href="{{ route('user.post-rental') }}" class="btn btn-primary w-100">
								{{ __('contents.add_rental') }} <i class="fa-thin fa-arrow-up-right"></i>
							</a>
							@else
							<button type="button" class="btn btn-outline-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#loginModal">
								<i class="bi bi-box-arrow-in-right"></i> {{ __('contents.login') }}
							</button>
							<button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#loginModal">
								{{ __('contents.add_rental') }} <i class="fa-thin fa-arrow-up-right"></i>
							</button>
							@endif

						</div>

					</div>
				</nav>
				</div>
			</div>


		</header>

		<!-- /.theme-main-menu -->

		@yield('content')
		<!=====================================================
			Footer=====================================================-->
		@php
			$footerLogoPath = asset('main/images/logo/logo_mark.svg');
			$footerAddress = trim(strip_tags($settings->business_address ?? ''));
			$footerEmail = trim($settings->support_email ?? '');
			$footerWhatsapp = trim($settings->whatsapp_link ?? '');
			$footerBrandName = trim(config('app.name')) !== '' && trim(config('app.name')) !== 'Laravel'
				? trim(config('app.name'))
				: 'RentalX';
			$footerPhoneLabel = '';
			if ($footerWhatsapp !== '') {
				if (preg_match('/(\+?\d[\d\s\-()]{6,}\d)/', $footerWhatsapp, $matches)) {
					$footerPhoneLabel = trim($matches[1]);
				}
			}
		@endphp
			<footer class="custom-site-footer">
				<div class="container container-large">
					<div class="footer-top">
						<div class="footer-brand">
							<a href="{{ route('main.home') }}" class="footer-brand-link">
								<span class="footer-brand-logo-wrap">
									<img src="{{ $footerLogoPath }}" alt="{{ $footerBrandName }}" class="footer-brand-logo">
								</span>
								<span class="footer-brand-name">{{ $footerBrandName }}</span>
							</a>
							<p class="footer-brand-text">Your trusted partner for finding the perfect rental property.</p>
							<div class="footer-socials">
								@if(!empty($settings->facebook_link))
								<a href="{{ $settings->facebook_link }}" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
								@endif
								@if(!empty($settings->twitter_link))
								<a href="{{ $settings->twitter_link }}" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
								@endif
								@if(!empty($settings->instagram_link))
								<a href="{{ $settings->instagram_link }}" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
								@endif
								@if(!empty($settings->whatsapp_link))
								<a href="{{ $settings->whatsapp_link }}" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
								@endif
							</div>
						</div>

						<div>
							<h5 class="footer-title">Link</h5>
							<ul class="footer-links style-none">
								<li><a href="{{ route('main.home') }}">{{ __('contents.home') }}</a></li>
								<li><a href="{{ route('main.properties') }}">Properties Rental</a></li>
								<li><a href="{{ route('main.contact') }}">{{ __('contents.contact') }}</a></li>
							</ul>
						</div>

						<div>
							<h5 class="footer-title">Legal</h5>
							<ul class="footer-links style-none">
								<li><a href="#">{{ __('contents.terms') }}</a></li>
								<li><a href="#">{{ __('contents.privacyPolicy') }}</a></li>
								<li><a href="{{ route('main.wishlist') }}">{{ __('contents.wishlist') }}</a></li>
							</ul>
						</div>

						<div>
							<h5 class="footer-title">Contact Us</h5>
							<ul class="footer-contact-list style-none">
								@if($footerAddress !== '')
								<li class="footer-contact-item">
									<i class="bi bi-geo-alt"></i>
									<span>{{ $footerAddress }}</span>
								</li>
								@endif
								@if($footerEmail !== '')
								<li class="footer-contact-item">
									<i class="bi bi-envelope"></i>
									<a href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a>
								</li>
								@endif
								@if($footerWhatsapp !== '')
								<li class="footer-contact-item">
									<i class="bi bi-telephone"></i>
									<a href="{{ $footerWhatsapp }}" target="_blank" rel="noopener noreferrer">{{ $footerPhoneLabel !== '' ? $footerPhoneLabel : 'Connect with us on WhatsApp' }}</a>
								</li>
								@endif
							</ul>
						</div>
					</div>

					<div class="footer-skyline" aria-hidden="true">
						<img src="{{ asset('main/images/shape/Footer_White.svg') }}" alt="">
					</div>

					<div class="footer-bottom">
						<p>@ {{ date('Y') }} {{ $footerBrandName }}. All Rights Reserved.</p>
					</div>
				</div>
			</footer>

			<!-- ################### Login Modal ####################### -->
			<!-- Modal -->
			<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
				<div class="modal-dialog modal-fullscreen modal-dialog-centered">
					<div class="container">
						<div class="user-data-form modal-content">
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
							<div class="form-wrapper m-auto">
								<ul class="nav nav-tabs w-100" role="tablist">
									<li class="nav-item" role="presentation">
										<button class="nav-link active" data-bs-toggle="tab" data-bs-target="#fc1" role="tab">{{ __('contents.login') }}</button>
									</li>
									<li class="nav-item" role="presentation">
										<button class="nav-link" data-bs-toggle="tab" data-bs-target="#fc2" role="tab">{{ __('contents.signup') }}</button>
									</li>
								</ul>
								<div class="tab-content mt-30">
									<div class="tab-pane show active" role="tabpanel" id="fc1">
										<div class="text-center mb-20">
											<h2>{{ __('contents.welcome_back') }}</h2>
											<p class="fs-20 color-dark">{{ __('contents.noaccount') }} <a href="javascript::void(0);" onclick="switchTab('#fc2')">{{ __('contents.signup') }}</a></p>
										</div>
										<form method="post" action="{{ route('auth.login') }}">
											@csrf
											<div class="row">
												<div class="col-12">
													<div class="input-group-meta position-relative mb-25">
														<label>{{ __('contents.email') }} *</label>
														<input name="username" placeholder="Enter number / Email address">
													</div>
												</div>
												<div class="col-12">
													<div class="input-group-meta position-relative mb-20">
														<label>{{ __('contents.password') }} *</label>
														<input name="password" type="password" placeholder="Enter Password" class="pass_log_id">
														<span class="placeholder_icon"><span class="passVicon"><img src="{{ asset('main/images/icon/icon_68.svg') }}" alt=""></span></span>
													</div>
												</div>
												<div class="col-12">
													<div class="agreement-checkbox d-flex justify-content-between align-items-center">
														<div>
															<input name="remember" type="checkbox" value="remember" id="remember">
															<label for="remember">{{ __('contents.remember') }}</label>
														</div>
														<a href="{{ route('auth.forgot-password') }}">{{ __('contents.forgot') }}</a>
													</div> <!-- /.agreement-checkbox -->
												</div>
												<div class="col-12">
													<button type="submit" class="btn-two w-100 text-uppercase d-block mt-20">{{ __('contents.login') }}</button>
												</div>
											</div>
										</form>
									</div>
									<!-- /.tab-pane -->
									<div class="tab-pane" role="tabpanel" id="fc2">
										<div class="text-center mb-20">
											<h2>{{ __('contents.register') }}</h2>
											<p class="fs-20 color-dark">{{ __('contents.prev_account') }} <a href="javascript::void(0);" onclick="switchTab('#fc1')">{{ __('contents.login') }}</a></p>
										</div>
										<form method="post" action="{{ route('auth.register') }}">
											@csrf
											<div class="row">
												<div class="col-12">
													<div class="input-group-meta position-relative mb-25">
														<label>{{ __('contents.name') }}*</label>
														<input name="name" type="text" placeholder="Enter Full Name">
													</div>
												</div>
												<div class="col-12">
													<div class="input-group-meta position-relative mb-25">
														<label>{{ __('contents.email') }}*</label>
														<input name="username" type="text" placeholder="Enter Number / Email">
													</div>
												</div>
												{{-- <div class="col-12">
												<label>{{ __('contents.registerAs') }}*</label>
												<div class="row bring-top mb-25">
													<div class="col-4">
														<div class="radio-with-Icon">
															<p class="radioOption-Item float-right">
																<input type="radio" name="role" id="BannerType1" value="owner" class="ng-valid ng-dirty ng-touched ng-empty" aria-invalid="false" style="">
																<label for="BannerType1">
																	<i class="fa-thin fa-user-secret fa-2x"></i> <br> {{ __('contents.owner') }} <br>
																</label>
															</p>
														</div>
													</div>
													<div class="col-4">
														<div class="radio-with-Icon">
															<p class="radioOption-Item float-right">
																<input type="radio" name="role" id="BannerType2" value="renter" class="ng-valid ng-dirty ng-touched ng-empty" aria-invalid="false" style="">
																<label for="BannerType2">
																	<i class="fa-solid fa-credit-card fa-2x"></i> <br> {{ __('contents.renter') }}
																</label>
															</p>
														</div>
													</div>
													<div class="col-4">
														<div class="radio-with-Icon">
															<p class="radioOption-Item float-right">
																<input type="radio" name="role" id="BannerType3" value="agent" class="ng-valid ng-dirty ng-touched ng-empty" aria-invalid="false" style="">
																<label for="BannerType3">
																	<i class="fa-solid fa-credit-card fa-2x"></i> <br>{{ __('contents.agent') }}
																</label>
															</p>
														</div>
													</div>
												</div>
											</div> --}}
											<div class="col-12">
												<div class="input-group-meta position-relative mb-20">
													<label>{{ __('contents.password') }}*</label>
													<input name="password" type="password" placeholder="Enter Password" class="pass_log_id">
													<span class="placeholder_icon"><span class="passVicon"><img src="{{ asset('main/images/icon/icon_68.svg') }}" alt=""></span></span>
												</div>
											</div>
											<div class="col-12">
												<div class="input-group-meta position-relative mb-20">
													<label>{{ __('contents.confirmPassword') }}*</label>
													<input name="password_confirmation" type="password" placeholder="Re-enter Password" class="pass_log_id">
													<span class="placeholder_icon"><span class="passVicon"><img src="{{ asset('main/images/icon/icon_68.svg') }}" alt=""></span></span>
												</div>
											</div>
											<div class="col-12">
												<div class="agreement-checkbox d-flex justify-content-between align-items-center">
													<div>
														<input type="checkbox" id="remember2">
														<label for="remember2">{{ __('contents.agree') }}<a href="#">{{ __('contents.terms') }}</a> & <a href="#">{{ __('contents.privacyPolicy') }}</a></label>
													</div>
												</div> <!-- /.agreement-checkbox -->
											</div>
											<div class="col-12">
												<button class="btn-two w-100 text-uppercase d-block mt-20">{{ __('contents.signup') }}</button>
											</div>
									</div>
									</form>
								</div>
								<!-- /.tab-pane -->
							</div>

							<div class="d-flex align-items-center mt-30 mb-10">
								<div class="line"></div>
								<span class="pe-3 ps-3 fs-6">{{ __('contents.or') }}</span>
								<div class="line"></div>
							</div>
							{{-- <div class="row"> --}}
							<div class="row justify-content-center">
								<div class="col-sm-6">
									<a href="{{ route('auth.login-with','google') }}" class="social-use-btn d-flex align-items-center justify-content-center tran3s w-100 mt-10">
										<img src="{{ asset('main/images/icon/google.png') }}" alt="">
										<span class="ps-3">{{ __('contents.signupWith') }} Google</span>
									</a>
								</div>
								{{-- <div class="col-sm-6">
								<div class="col-sm-6">
									<a href="{{ route('auth.login-with','facebook') }}" class="social-use-btn d-flex align-items-center justify-content-center tran3s w-100 mt-10">
								<img src="{{ asset('main/images/icon/facebook.png') }}" alt="">
								<span class="ps-3">{{ __('contents.signupWith') }} Facebook</span>
								</a>
							</div> --}}
						</div>
					</div>
					<!-- /.form-wrapper -->
				</div>
				<!-- /.user-data-form -->
			</div>
	</div>
	</div>



	<button class="scroll-top">
		<i class="bi bi-arrow-up-short"></i>
	</button>




	<!-- Optional JavaScript _____________________________  -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.2/dist/sweetalert2.all.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.3.2/build/js/intlTelInput.min.js" integrity="sha512-O0P3kWy+DEU4z4P9saf3iWbEFSanP1YpMeI0tS39Mh/wz0yngU0tnaLnIWoPC45JUhaLNZNrpg0Hlh8216iyXQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/dist/bootstrap-switch-button.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js" integrity="sha512-AIOTidJAcHBH2G/oZv9viEGXRqDNmfdPVPYOYKGy3fti0xIplnlgMHUGfuNRzC6FkzIo0iIxgFnr9RikFxK+sw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<!-- Bootstrap JS -->
	<script src="{{ asset('main/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
	<!-- WOW js -->
	<script src="{{ asset('main/vendor/wow/wow.min.js') }}"></script>
	<!-- Slick Slider -->
	<script src="{{ asset('main/vendor/slick/slick.min.js') }}"></script>
	<!-- Fancybox -->
	<script src="{{ asset('main/vendor/fancybox/fancybox.umd.js') }}"></script>
	<!-- Lazy -->
	<script src="{{ asset('main/vendor/jquery.lazy.min.js') }}"></script>
	<!-- js Counter -->
	<script src="{{ asset('main/vendor/jquery.counterup.min.js') }}"></script>
	<script src="{{ asset('main/vendor/jquery.waypoints.min.js') }}"></script>
	<!-- Nice Select -->
	<script src="{{ asset('main/vendor/nice-select/jquery.nice-select.min.js') }}"></script>
	<!-- validator js -->
	<script src="{{ asset('main/vendor/validator.js') }}"></script>
	<!-- isotop -->
	<script src="{{ asset('main/vendor/isotope.pkgd.min.js') }}"></script>
	<!-- Google map js -->
	<script src="https://maps.google.com/maps/api/js?key={{ $settings->map_api_key }}"></script>
	<script src="{{ asset('main/vendor/gmap.js') }}"></script>

	<!-- Theme js -->
	<script src="{{ asset('main/js/theme.js') }}"></script>
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.full.min.js" integrity="sha512-RtZU3AyMVArmHLiW0suEZ9McadTdegwbgtiQl5Qqo9kunkVg1ofwueXD8/8wv3Af8jkME3DDe3yLfR8HSJfT2g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<!-- Custom JS ()If any -->
	@if (session()->has('thanks'))
	<script>
		Swal.fire({
			title: 'Thank you!',
			text: '{{ session("thanks") }}',
			icon: "success"
		});
	</script>
	@endif
	<div id="google_translate_element" style="display:none;"></div>
	@if(session('locale') !== 'en')
	<script type="text/javascript">
		function googleTranslateElementInit() {
			new google.translate.TranslateElement({
					pageLanguage: "en",
					includedLanguages: "en,km"
				},
				"google_translate_element"
			);
		}

		function setLanguage(lang) {
			var select = document.querySelector(".goog-te-combo");
			if (select) {
				select.value = lang;
				select.dispatchEvent(new Event("change"));
			}
		}

		document.addEventListener("DOMContentLoaded", function() {
			var lang = "{{ session('locale') }}";
			setTimeout(() => setLanguage(lang), 1000);
		});
	</script>

	<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
	@endif


	@yield('script')
	</div> <!-- /.main-page-wrapper -->
</body>

</html>
