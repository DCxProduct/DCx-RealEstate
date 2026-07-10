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
	<style type="text/css">
		nav.navbar.navbar-expand-lg.p0.order-lg-2{
			margin-left: -50px !important;
		}
		.skiptranslate{
			display: none !important;
		}
		body {
		  top: 0px !important;
		  position: static !important;
		  min-height: auto !important;
		  overflow: auto !important;
		}
		.public-mark-logo {
			width: 56px;
			height: 56px;
			object-fit: contain;
			display: block;
		}
	</style>

	@yield('style')
	<!-- jQuery first, then Bootstrap JS -->
	<!-- jQuery -->
	<script src="{{ asset('main/vendor/jquery.min.js') }}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" ></script>
</head>

<body>
	@if (session()->has('error'))
      <script type="text/javascript">toastr.error('{{ session("error") }}');</script>
    @endif
    @if (session()->has('success'))
      <script type="text/javascript">toastr.success('{{ session("success") }}');</script>
    @endif
    @if ($errors->any())
      @foreach ($errors->all() as $error)
        <script type="text/javascript">toastr.error('{{ $error }}');</script>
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


		
		<!-- 
		=============================================
			Theme Main Menu
		============================================== 
		-->
		<header class="theme-main-menu menu-overlay menu-style-one sticky-menu">
			<div class="alert-wrapper">
				<div class="d-flex align-items-center justify-content-end">
					<form method="POST" action="{{ route('switch.language') }}">
						@csrf
						<div class="short-filter d-flex align-items-center">
							<select class="nice-select" name="locale" onchange="this.form.submit()">
								<option value="en" <?= session('locale') === 'en' ? 'selected' : '' ?> >🇺🇸 English </option>
								<option value="km" <?= session('locale') === 'km' ? 'selected' : '' ?> > 🇰🇭 ខ្មែរ&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
							</select>
						</div>
					</form>
				</div>
			</div>
			<!-- /.alert-wrapper -->
			<div class="inner-content gap-one">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="{{ route('main.home') }}" class="d-flex align-items-center">
								<img src='{{ asset("main/images/logo/logo_mark.svg") }}' alt="" class="public-mark-logo">
							</a>
						</div>
						<!-- logo -->
						<div class="right-widget ms-auto ms-lg-0 me-3 me-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								@if(Auth::check())
								<li class="d-none d-md-inline-block ms-3">
                                    <a href="{{ route('user.dashboard') }}" class="btn-one" ><i class="fa-thin fa-user"></i> <span>{{ __('contents.dashboard') }}</span></a>
                                </li>
                                <li class="d-none d-md-inline-block ms-3">
                                    <a href="{{ route('user.post-rental') }}" class="btn-two"><span>{{ __('contents.post_rental') }}</span> <i class="fa-thin fa-arrow-up-right"></i></a>
                                </li>
								@else
								<li class="ms-1">
									<a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn-one"><i class="fa-regular fa-lock"></i> <span>{{ __('contents.login') }}</span></a>
                                </li>
                                <li class="ms-1">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn-two"><span>{{ __('contents.post_rental') }}</span> <i class="fa-thin fa-arrow-up-right"></i></a>
                                </li>
                                @endif
								
							</ul>
						</div>
						<nav class="navbar navbar-expand-lg p0 order-lg-2">
							<button class="navbar-toggler d-block d-lg-none" type="button" data-bs-toggle="collapse"
								data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
								aria-label="Toggle navigation">
								<span></span>
							</button>
							<div class="collapse navbar-collapse" id="navbarNav">
								<ul class="navbar-nav align-items-lg-center">
									<li class="d-block d-lg-none"><div class="logo"><a href="{{ route('main.home') }}" class="d-block"><img src='{{ asset("main/images/logo/logo_mark.svg") }}' alt="" class="public-mark-logo"></a></div></li>
									<li class="nav-item">
										<a class="nav-link" href="{{ route('main.home') }}">{{ __('contents.home') }}</a>
									</li>
									{{-- <li class="nav-item">
										<a class="nav-link" href="{{ route('main.about') }}">{{ __('contents.about') }}</a>
									</li> --}}
									<li class="nav-item">
										<a class="nav-link" href="{{ route('main.properties') }}"> {{ __('contents.properties') }}</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="{{ route('main.rentals') }}"> {{ __('contents.newOtherRental') }}</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="{{ route('main.contact') }}">{{ __('contents.contact') }}</a>
									</li>
									<li class="d-md-none ps-2 pe-2 mt-20">
										<a href="{{ route('user.post-rental') }}" class="btn-two w-100"><span>{{ __('contents.add_rental') }}</span> <i class="fa-thin fa-arrow-up-right"></i></a>
									</li>
								</ul>
							</div>
						</nav>
					</div>
				</div> <!--/.top-header-->
			</div> <!-- /.inner-content -->
		</header>
		<br>
		<!-- /.theme-main-menu -->

		@yield('content')
		<!-- 
		=============================================
			Error Page
		============================================== 
		-->
        <div class="error-section position-relative z-1 bg-blue">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-8 col-xl-6 col-lg-7 col-md-8 m-auto">
                        <div class="title-one text-center mb-75 lg-mb-20 wow fadeInUp">
                            <h3><span>Oops! <img src='{{ asset("main/images/lazy.svg") }}' data-src='{{ asset("main/images/shape/title_shape_02.svg") }}' alt="" class="lazy-img"></span>It looks like you're lost.</h3>
                            <p class="fs-20 pb-45">The page you're looking for isn't available. Try to search again or use the go to</p>
                            <a href="{{ route('main.home') }}" class="btn-five sm fw-normal text-uppercase">Back to home</a>
                        </div>
                        <!-- /.title-one -->
                    </div>
                </div>
            </div>
            <img src='{{ asset("main/images/lazy.svg") }}' data-src='{{ asset("main/images/assets/ils_01.svg") }}' alt="" class="lazy-img w-100 position-absolute bottom-0 start-0 z-n1">
        </div>
        <!-- /.error-section -->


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
													<label>{{  __('contents.email') }} *</label>
													<input name="username"  placeholder="Phone number / Email address">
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
													<a href="#">{{ __('contents.forgot') }}</a>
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
													<label>{{ __('contnets.name') }}*</label>
													<input name="name" type="text" placeholder="Enter Full Name">
												</div>
											</div>
											<div class="col-12">
												<div class="input-group-meta position-relative mb-25">
													<label>{{ __('contents.email') }}*</label>
													<input name="username" type="text" placeholder="Enter Username">
												</div>
											</div>
											{{-- <div class="col-12">
												<label>{{ __('contents.registerAs') }}*</label>
												<div class="row bring-top mb-25" >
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
							{{-- <div class="row">
								<div class="col-sm-6">
									<a href="#" class="social-use-btn d-flex align-items-center justify-content-center tran3s w-100 mt-10">
										<img src="{{ asset('main/images/icon/google.png') }}" alt="">
										<span class="ps-3">{{ __('contents.signupWith') }} Google</span>
									</a>
								</div>
								<div class="col-sm-6">
									<a href="#" class="social-use-btn d-flex align-items-center justify-content-center tran3s w-100 mt-10">
										<img src="{{ asset('main/images/icon/facebook.png') }}" alt="">
										<span class="ps-3">{{ __('contents.signupWith') }} Facebook</span>
									</a>
								</div> --}}
					
								{{-- Facebook --}}
								{{-- <div class="col-sm-6">
									<a href="{{ route('facebook.redirect') }}"
									class="social-use-btn d-flex align-items-center justify-content-center tran3s w-100 mt-10">
										<img src="{{ asset('main/images/icon/facebook.png') }}" alt="">
										<span class="ps-3">{{ __('contents.signupWith') }} Facebook</span>
									</a>
								</div> --}}
						 --}}

							</div>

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
		<script  src="{{ asset('main/vendor/isotope.pkgd.min.js') }}"></script>
		<!-- Google map js -->
		<script src="https://maps.google.com/maps/api/js?key={{ $settings->map_api_key }}"></script>
		<script src="{{ asset('main/vendor/gmap.js') }}"></script>

		<!-- Theme js -->
		<script src="{{ asset('main/js/theme.js') }}"></script>
		<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
		<!-- Custom JS ()If any -->
		<div id="google_translate_element" style="display:none;"></div>
		@if(session('locale') !== 'en')
		<script type="text/javascript">
		  function googleTranslateElementInit() {
		    new google.translate.TranslateElement(
		      { pageLanguage: "en", includedLanguages: "en,km" },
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

		  document.addEventListener("DOMContentLoaded", function () {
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
