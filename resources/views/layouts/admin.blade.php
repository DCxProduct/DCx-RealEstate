<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" translate="no">
<?php
$admin = Auth::guard('admin')->user();
$role = \App\Models\Role::findorfail($admin->role);
if(isset($role->permissions)){
  $permissions = json_decode($role->permissions);
  }else{
    $permissions = [];
  }
$settings= \App\Models\Setting::first();
?>
<head>
	<meta charset="UTF-8">
    <meta name="google" content="notranslate">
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
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/css/jquery.dataTables.min.css" integrity="sha512-1k7mWiTNoyx2XtmI96o+hdjP8nn0f3Z2N4oF/9ZZRgijyV4omsKOXEnqL1gKQNPy2MTSP9rIEWGcH/CInulptA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-fileinput@5.5.4/css/fileinput.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fontawesome-iconpicker@3.2.0/dist/css/fontawesome-iconpicker.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.3.2/build/css/intlTelInput.min.css" integrity="sha512-X3pJz9m4oT4uHCYS6UjxVdWk1yxSJJIJOJMIkf7TjPpb1BzugjiFyHu7WsXQvMMMZTnGUA9Q/GyxxCWNDZpdHA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<style>
		body {
		  top: 0px !important;
		  position: static !important;
		  min-height: auto !important;
		  overflow: auto !important;
		}
		.dashboard-brand-logo {
			width: 56px;
			height: 56px;
			object-fit: contain;
			display: block;
		}
	</style>

	@yield('style')
	<link rel="stylesheet" href="{{ asset('main/css/admin-ui.css') }}?v={{ filemtime(public_path('main/css/admin-ui.css')) }}">
    <link rel="stylesheet" href="{{ asset('main/css/table-pagination.css') }}?v={{ filemtime(public_path('main/css/table-pagination.css')) }}">
    <link rel="stylesheet" href="{{ asset('main/css/table-fit.css') }}?v={{ filemtime(public_path('main/css/table-fit.css')) }}">
    <link rel="stylesheet" href="{{ asset('main/css/dashboard-panels.css') }}?v={{ filemtime(public_path('main/css/dashboard-panels.css')) }}">
    <link rel="stylesheet" href="{{ asset('main/css/dashboard-forms.css') }}?v={{ filemtime(public_path('main/css/dashboard-forms.css')) }}">
	<!-- jQuery first, then Bootstrap JS -->
	<!-- jQuery -->
	<script src="{{ asset('main/vendor/jquery.min.js') }}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" ></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.2/dist/sweetalert2.all.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap-fileinput@5.5.4/js/fileinput.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/fontawesome-iconpicker@3.2.0/dist/js/fontawesome-iconpicker.min.js"></script>
	
@include('shared.ui-language')
@include('shared.khmer-typography')
</head>

<body class="dcx-admin">
	<a class="adm-skip-link" href="#admin-content">{{ __('Skip to content') }}</a>
	@if (session()->has('error'))
      <script type="text/javascript">toastr.error('{{ __(session("error")) }}');</script>
    @endif
    @if (session()->has('success'))
      <script type="text/javascript">toastr.success('{{ __(session("success")) }}');</script>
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
			Dashboard Aside Menu
		============================================== 
		-->
		<aside class="dash-aside-navbar" id="admin-sidebar" aria-label="{{ __('Administration navigation') }}">
			<div class="position-relative">
				<div class="logo d-md-block d-flex align-items-center justify-content-between plr bottom-line pb-30">
					<a href="{{ route('admin.dashboard') }}" class="adm-brand" aria-label="{{ __('Admin dashboard') }}">
						<img src='{{ asset("main/images/logo/logo_mark.svg") }}' alt="" class="dashboard-brand-logo">
						<span class="adm-brand-text">{{ __('Control center') }}<small>{{ __('ADMIN WORKSPACE') }}</small></span>
					</a>
					<button class="close-btn d-block d-md-none" type="button" aria-label="{{ __('Close navigation') }}"><i class="fa-light fa-circle-xmark"></i></button>
				</div>
				<div class="adm-nav-search"><i class="fa-regular fa-magnifying-glass" aria-hidden="true"></i><input id="admin-nav-filter" type="search" placeholder="{{ __('Find a menu…') }}" aria-label="{{ __('Filter admin navigation') }}" autocomplete="off"><kbd>/</kbd></div>
                <nav class="dasboard-main-nav pt-30 pb-30 bottom-line" aria-label="{{ __('Admin menu') }}">
					<ul class="style-none">
						<li class="plr"><a href="{{ route('admin.dashboard') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.dashboard']) ? 'active' : '' }}">
							<img src=" {{ Request::routeIs(['admin.dashboard']) ? asset('main/icon/icon_1_active.svg') : asset('main/icon/icon_1.svg') }}" alt="">
							<span>{{ __('contents.dashboard') }}</span>
						</a></li>

                        @foreach(config('admin_navigation') as $sidebarGroup => [$sidebarLabel, $sidebarMenus])
                        <li class="bottom-line pt-30 lg-pt-20 mb-40 lg-mb-30" aria-hidden="true"></li>
                        <li class="plr"><div class="nav-title">{{ strtoupper(__($sidebarLabel)) }}</div></li>
                            @foreach($sidebarMenus as $sidebarMenu)
                                @include('admin.partials.sidebar-menu', ['sidebarMenu' => $sidebarMenu])
                            @endforeach
                        @endforeach
                    </ul>
				</nav>
                <p class="adm-nav-empty" hidden role="status">{{ __('No matching menus') }}</p>

				<div class="plr pt-30 adm-sidebar-footer">
					<a href="{{ route('admin.logout') }}" class="d-flex w-100 align-items-center logout-btn">
						<div class="icon tran3s d-flex align-items-center justify-content-center rounded-circle"><img src=" {{ asset('main/icon/icon_41.svg') }}" alt=""></div>
						<span>{{ __('contents.logout') }}</span>
					</a>
				</div>
			</div>
		</aside>
		<!-- /.dash-aside-navbar -->

		<!-- 
		=============================================
			Dashboard Body
		============================================== 
		-->
		<div class="dashboard-body">
			<div class="position-relative">
				<!-- ************************ Header **************************** -->
				{{-- <header class="dashboard-header">
					<div class="d-flex align-items-center justify-content-end">
						<h4 class="m0 d-none d-lg-block">@yield('title')</h4> --}}
				<header class="dashboard-header">
  					<div class="d-flex align-items-center justify-content-between">
							<div class="adm-header-heading"><button class="adm-sidebar-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="true" aria-label="{{ __('Collapse navigation') }}"><i class="fa-regular fa-bars" aria-hidden="true"></i></button><div><div class="adm-header-path"><a href="{{ route('admin.dashboard') }}">{{ __('Workspace') }}</a><span aria-hidden="true">/</span><span>{{ __('Administration') }}</span></div><h4 class="m0">@yield('title')</h4></div></div>
							{{-- RIGHT: header actions --}}
							<div class="d-flex align-items-center adm-header-actions">
						<button class="dash-mobile-nav-toggler d-block d-md-none me-auto" type="button" aria-label="{{ __('Open navigation') }}" aria-controls="admin-sidebar" aria-expanded="false">
							<span></span>
						</button>
						 {{-- <div class="search-form ms-auto">
							<input id="route-search" type="text" placeholder="Search here..">
							<button><img src="{{ asset('main/images/lazy.svg')}}" data-src="{{ asset('main/icon/icon_43.svg')}}" alt="" class="lazy-img m-auto"></button>
						</div> --}}
						<span class="adm-role-chip" title="{{ in_array($role->role, ['Local Administrator', 'Super Admin'], true) ? __($role->role) : $role->role }}"><i class="fa-regular fa-shield-check" aria-hidden="true"></i><span>{{ in_array($role->role, ['Local Administrator', 'Super Admin'], true) ? __($role->role) : $role->role }}</span></span>
						<span class="adm-header-divider" aria-hidden="true"></span>
						@php
						  $unreadCount = auth('admin')->user()->unreadNotifications->count();
						@endphp
						<div class="profile-notification position-relative dropdown-center ms-3 ms-md-5 me-4">
							<button class="noti-btn dropdown-toggle" type="button" aria-label="{{ __('Notifications') }}" id="notification-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
								<img src="{{ asset('main/images/lazy.svg')}}" data-src="{{ asset('main/icon/icon_11.svg') }}" alt="" class="lazy-img">
								@if($unreadCount > 0)
								<div class="badge-pill"></div>
								@endif
							</button>
							<ul id="noti_panel" class="dropdown-menu" aria-labelledby="notification-dropdown">
							    <li>
							        <h4>{{ __('Notifications') }}</h4>

							        <ul class="style-none notify-list">
							            @forelse(auth('admin')->user()->notifications as $notification)
							                <li class="d-flex align-items-center {{ $notification->read_at ? '' : 'unread' }}">
							                    <img src="{{ asset('main/images/lazy.svg')}}" 
							                         data-src="{{ asset('main/images/icon/icon_36.svg') }}" 
							                         alt="" 
							                         class="lazy-img icon">

							                    <div class="flex-fill ps-2">
							                        <h6>
							                            <a href="{{ route('admin.notification', $notification->id) }}">
							                                {{ $notification->data['message'] }}
							                            </a>
							                        </h6>
							                        <span class="time">{{ $notification->created_at->diffForHumans() }}</span>
							                    </div>
							                </li>
							            @empty
							                <li class="text-center p-3">
							                    <em>{{ __('No notifications found') }}</em>
							                </li>
							            @endforelse
							        </ul>
							    </li>
							</ul>
						</div>
						@include('shared.dashboard-language-toggle')
						<div class="user-data position-relative">
							<button class="user-avatar online position-relative rounded-circle dropdown-toggle" type="button" aria-label="{{ __('Account menu') }}" id="profile-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
								<img src="{{ asset('main/images/lazy.svg')}}" data-src=' {{ (!empty($admin->profile_picture))? asset("main/images/admin/$admin->profile_picture"): asset("main/images/admin/admin.png") }}' alt="" class="lazy-img" width="55" height="55">
							</button>
							<!-- /.user-avatar -->
							<div class="user-name-data">
								<ul class="dropdown-menu" aria-labelledby="profile-dropdown">
									<li>
										<a class="dropdown-item d-flex align-items-center" href="{{ route('admin.edit-profile') }}"><img src="{{ asset('main/images/lazy.svg')}}" data-src=" {{ asset('main/icon/icon_23.svg') }}" alt="" class="lazy-img"><span class="ms-2 ps-1">{{ __('contents.myProfile') }}</span></a>
									</li>
									<li>
										<a class="dropdown-item d-flex align-items-center" href="{{ route('admin.logout') }}" ><img src="{{ asset('main/images/lazy.svg')}}" data-src=" {{ asset('main/icon/icon_44.svg') }}" alt="" class="lazy-img"><span class="ms-2 ps-1">{{ __('contents.logout') }}</span></a>
									</li>
								</ul>
							</div>
						</div>
						<!-- /.user-data -->
					</div>
                    </div>
				</header>
				<!-- End Header -->
                <main id="admin-content" tabindex="-1">
				@yield('content')
                </main>
			</div>
		</div>
		<!-- /.dashboard-body -->




		<button class="scroll-top" type="button" aria-label="{{ __('Back to top') }}" title="{{ __('Back to top') }}">
			<i class="bi bi-arrow-up-short" aria-hidden="true"></i>
		</button>




		<!-- Optional JavaScript _____________________________  -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/25.3.2/build/js/intlTelInput.min.js" integrity="sha512-O0P3kWy+DEU4z4P9saf3iWbEFSanP1YpMeI0tS39Mh/wz0yngU0tnaLnIWoPC45JUhaLNZNrpg0Hlh8216iyXQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
		<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/dist/bootstrap-switch-button.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js" integrity="sha512-BkpSL20WETFylMrcirBahHfSnY++H2O1W+UnEEO4yNIl+jI2+zowyoGJpbtk6bx97fBXf++WJHSSK2MV4ghPcg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    	<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    	<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    	<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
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
		<script src="https://maps.google.com/maps/api/js"></script>
		<script src="{{ asset('main/vendor/gmap.js') }}"></script>

		<!-- Theme js -->
		<script src="{{ asset('main/js/map-script.js') }}"></script>
		<script src="{{ asset('main/js/theme.js') }}"></script>
		<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.full.min.js" integrity="sha512-RtZU3AyMVArmHLiW0suEZ9McadTdegwbgtiQl5Qqo9kunkVg1ofwueXD8/8wv3Af8jkME3DDe3yLfR8HSJfT2g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
		<!-- Custom JS ()If any -->
		<script type="text/javascript">
			$(document).ready(function() {
				$(document).keydown(function(event) {
				    if ($('#route-search').length && (event.key === '/' || event.keyCode === 191)) {
				    		event.preventDefault();
				        $('#route-search').focus();
				    }
				});
			});
		</script>
		<script type="text/javascript">
			const suggestions = [
				{ label: @js(__('Manage Amenities')), url: "{{ route('admin.manage-aminities') }}" },
				{ label: @js(__('Manage Plans')), url: "{{ route('admin.manage-users') }}" },
				{ label: @js(__('Manage Users')), url: "{{ route('admin.manage-users') }}" },
			];

			if ($("#route-search").length) {
			$("#route-search").autocomplete({
				source: function (request, response) {
				  // Filter suggestions based on user input
				  const results = $.map(suggestions, function (item) {
				    if (item.label.toLowerCase().includes(request.term.toLowerCase())) {
				      return item;
				    }
				  });
				  response(results);
				},
				minLength: 1,
				focus: function (event, ui) {
				  // Prevent value update when navigating with keyboard
				  event.preventDefault();
				  $("#search-input").val(ui.item.label);
				},
				select: function (event, ui) {
				  // Redirect to the URL when a suggestion is selected
				  window.location.href = ui.item.url;
				  return false;
				}
			}).data("ui-autocomplete")._renderItem = function (ul, item) {
			// Render suggestions with links
			return $("<li>")
			  .append(
			    `<div><a href="${item.url}" target="_self">${item.label}</a></div>`
			  )
			  .appendTo(ul);
			};

            }
		</script>

		<script src="{{ asset('main/js/admin-ui.js') }}?v={{ filemtime(public_path('main/js/admin-ui.js')) }}" defer></script>
        <script src="{{ asset('main/js/admin-permissions.js') }}?v={{ filemtime(public_path('main/js/admin-permissions.js')) }}" defer></script>
        <script src="{{ asset('main/js/table-pagination.js') }}?v={{ filemtime(public_path('main/js/table-pagination.js')) }}" defer></script>
        <script src="{{ asset('main/js/table-fit.js') }}?v={{ filemtime(public_path('main/js/table-fit.js')) }}" defer></script>
        <script src="{{ asset('main/js/dashboard-panels.js') }}?v={{ filemtime(public_path('main/js/dashboard-panels.js')) }}" defer></script>
		@include('shared.table-language')
		@yield('script')
	</div> <!-- /.main-page-wrapper -->
</body>

</html>
