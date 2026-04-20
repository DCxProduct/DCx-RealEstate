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
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css" integrity="sha512-f0tzWhCwVFS3WeYaofoLWkTP62ObhewQ1EZn65oSYDZUg1+CyywGKkWzm8BxaJj5HGKI72PnMH9jYyIFz+GH7g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.3.2/build/css/intlTelInput.min.css" integrity="sha512-X3pJz9m4oT4uHCYS6UjxVdWk1yxSJJIJOJMIkf7TjPpb1BzugjiFyHu7WsXQvMMMZTnGUA9Q/GyxxCWNDZpdHA==" crossorigin="anonymous" referrerpolicy="no-referrer" />


	@yield('style')
	<!-- jQuery first, then Bootstrap JS -->
	<!-- jQuery -->
	<script src="{{ asset('main/vendor/jquery.min.js') }}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
	<style type="text/css">
		nav.navbar.navbar-expand-lg.p0.order-lg-2 {
			margin-left: -10px !important;
		}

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


		<header class="theme-main-menu menu-overlay menu-style-one sticky-menu">
			<div class="container container-large">
				<nav class="navbar navbar-expand-lg py-2">

					{{-- LOGO --}}
					<a href="{{ route('main.home') }}" class="navbar-brand d-flex align-items-center">
						<img src="{{ asset("uploads/media/$settings->header_logo") }}" alt="Logo" style="max-height:48px;">
					</a>

					{{-- TOGGLER --}}
					<button class="navbar-toggler" type="button" data-bs-toggle="collapse"
						data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
						aria-label="Toggle navigation">
						<span class="navbar-toggler-icon"></span>
					</button>

					@php
					$oRental_types = \App\Models\Rental_Type::where('in_menu','yes')->get();
					@endphp

					<div class="collapse navbar-collapse" id="navbarNav">

						{{-- MAIN MENU (LEFT) --}}
						<ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center">
							<li class="nav-item">
								<a class="nav-link" href="{{ route('main.properties') }}">{{ __('contents.findRental') }}</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="{{ route('main.properties') }}">{{ __('contents.forAgent') }}</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="{{ route('main.properties') }}">{{ __('contents.forRenter') }}</a>
							</li>

							@if($oRental_types->count() > 0)
							<li class="nav-item dropdown">
								<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
									data-bs-auto-close="outside" aria-expanded="false">
									{{ __('contents.otherRentals') }}
								</a>
								<ul class="dropdown-menu">
									<li>
										<a href="{{ route('main.rentals') }}" class="dropdown-item">
											{{ __('contents.allOtherRentals') }}
										</a>
									</li>
									@foreach($oRental_types as $t)
									<li>
										<a href="{{ route('main.search-rental',['type' => $t->id ]) }}" class="dropdown-item">
											{{ $t->{'title_'.app()->getLocale()} }}
										</a>
									</li>
									@endforeach
								</ul>
							</li>
							@else
							<li class="nav-item">
								<a class="nav-link" href="{{ route('main.rentals') }}">{{ __('contents.otherRentals') }}</a>
							</li>
							@endif
						</ul>

						{{-- RIGHT SIDE (DESKTOP) --}}
						<div class="d-none d-lg-flex align-items-center gap-2">

							{{-- Language --}}
							<form method="POST" action="{{ route('switch.language') }}" class="m-0">
								@csrf
								<select class="form-select form-select-sm" name="locale" onchange="this.form.submit()">
									<option value="en" {{ session('locale') === 'en' ? 'selected' : '' }}>🇺🇸 English</option>
									<option value="km" {{ session('locale') === 'km' ? 'selected' : '' }}>🇰🇭 ខ្មែរ</option>
								</select>
							</form>

							@if(Auth::check())
							<a href="{{ route('user.dashboard') }}" class="btn btn-outline-primary btn-sm">
								<i class="fa-thin fa-user"></i> {{ __('contents.dashboard') }}
							</a>
							<a href="{{ route('user.post-rental') }}" class="btn btn-primary btn-sm">
								{{ __('contents.post_rental') }} <i class="fa-thin fa-arrow-up-right"></i>
							</a>
							@else
							<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#loginModal">
								<i class="fa-regular fa-lock"></i> {{ __('contents.login') }}
							</button>
							<button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#loginModal">
								{{ __('contents.post_rental') }} <i class="fa-thin fa-arrow-up-right"></i>
							</button>
							@endif
						</div>

						{{-- RIGHT SIDE (MOBILE INSIDE MENU) --}}
						<div class="d-lg-none pt-3 border-top mt-3">

							{{-- Language (mobile) --}}
							<form method="POST" action="{{ route('switch.language') }}" class="mb-3">
								@csrf
								<select class="form-select" name="locale" onchange="this.form.submit()">
									<option value="en" {{ session('locale') === 'en' ? 'selected' : '' }}>🇺🇸 English</option>
									<option value="km" {{ session('locale') === 'km' ? 'selected' : '' }}>🇰🇭 ខ្មែរ</option>
								</select>
							</form>

							@if(Auth::check())
							<a href="{{ route('user.dashboard') }}" class="btn btn-outline-primary w-100 mb-2">
								<i class="fa-thin fa-user"></i> {{ __('contents.dashboard') }}
							</a>
							<a href="{{ route('user.post-rental') }}" class="btn btn-primary w-100">
								{{ __('contents.add_rental') }} <i class="fa-thin fa-arrow-up-right"></i>
							</a>
							@else
							<button type="button" class="btn btn-outline-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#loginModal">
								<i class="fa-regular fa-lock"></i> {{ __('contents.login') }}
							</button>
							<button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#loginModal">
								{{ __('contents.add_rental') }} <i class="fa-thin fa-arrow-up-right"></i>
							</button>
							@endif

						</div>

					</div>
				</nav>
			</div>


		</header>
		
		<!-- /.theme-main-menu -->

		@yield('content')

		<!=====================================================
			Footer=====================================================-->
			<div class="footer-four dark-bg position-relative z-1" @if($settings->footer_type == 'footer1') style="background:#1d3a8c;" @endif>
				<div class="container container-large">
					<div class="bg-wrapper position-relative z-9">
						<div class="row">
							<div class="col-xl-3 col-lg-4 mb-60">
								<div class="footer-intro">
									<div class="logo mb-20">
										<a href="{{ route('main.home') }}">
											<img src='{{ asset("uploads/media/$settings->footer_logo") }}' alt="Logo">
										</a>
									</div>
									<!-- logo -->
									<p class="mb-45 md-mb-20">{!! $settings->business_address !!}</p>
									<ul class="style-none d-flex align-items-center social-icon">
										@if(!empty($settings->facebook_link))
										<li><a href="{{ $settings->facebook_link }}"><i class="fa-brands fa-facebook-f"></i></a></li>
										@endif
										@if(!empty($settings->twitter_link))
										<li><a href="{{ $settings->twitter_link }}"><i class="fa-brands fa-twitter"></i></a></li>
										@endif
										@if(!empty($settings->instagram_link))
										<li><a href="{{ $settings->instagram_link }}"><i class="fa-brands fa-instagram"></i></a></li>
										@endif
										@if(!empty($settings->whatsapp_link))
										<li><a href="{{ $settings->whatsapp_link }}"><i class="fa-brands fa-whatsapp"></i></a></li>
										@endif
									</ul>
								</div>
							</div>
							<div class="col-lg-3 col-md-4 ms-auto mb-30">
								<div class="footer-nav ps-xl-5">
									<h5 class="footer-title text-white">Links</h5>
									<ul class="footer-nav-link style-none">
										<li><a href="{{ route('main.home') }}">{{ __('contents.home') }}</a></li>
										{{-- <li><a href="{{ route('main.about') }}">{{ __('contents.about') }}</a></li> --}}
										<li><a href="{{ route('main.properties') }}">{{ __('contents.properties') }}</a></li>
										<li><a href="{{ route('main.contact') }}">{{ __('contents.contact') }}</a></li>
									</ul>
								</div>
							</div>
							<div class="col-lg-3 col-md-4 mb-30">
								<div class="footer-nav">
									<h5 class="footer-title text-white">Legal</h5>
									<ul class="footer-nav-link style-none">
										<li><a href="#">{{ __('contents.terms') }}</a></li>
										<li><a href="#">{{ __('contents.privacyPolicy') }}</a></li>
										<li><a href="{{ route('main.wishlist') }}">{{ __('contents.wishlist') }}</a></li>
									</ul>
								</div>
							</div>
						</div>
					</div>
					<!-- /.bg-wrapper -->
					<div class="bottom-footer">
						<p class="m0 text-center fs-16">Copyright &copy{{ date('Y')." ".config('app.name')}} .</p>
					</div>
				</div>
				<img src="{{ asset('main/images/lazy.svg') }}" data-src='{{ asset("uploads/media/$settings->footer_image") }}' alt="" class="lazy-img shapes shape_01">
			</div> <!-- /.footer -->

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