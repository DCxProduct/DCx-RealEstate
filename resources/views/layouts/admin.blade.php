<!DOCTYPE html>
<html lang="en">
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
		.skiptranslate{
			display: none !important;
		}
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
	<!-- jQuery first, then Bootstrap JS -->
	<!-- jQuery -->
	<script src="{{ asset('main/vendor/jquery.min.js') }}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" ></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.2/dist/sweetalert2.all.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap-fileinput@5.5.4/js/fileinput.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/fontawesome-iconpicker@3.2.0/dist/js/fontawesome-iconpicker.min.js"></script>
	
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
			Dashboard Aside Menu
		============================================== 
		-->
		<aside class="dash-aside-navbar">
			<div class="position-relative">
				<div class="logo d-md-block d-flex align-items-center justify-content-between plr bottom-line pb-30">
					<a href="{{ route('admin.dashboard') }}">
						<img src='{{ asset("main/images/logo/logo_mark.svg") }}' alt="" class="dashboard-brand-logo">
					</a>
					<button class="close-btn d-block d-md-none"><i class="fa-light fa-circle-xmark"></i></button>
				</div>
				<nav class="dasboard-main-nav pt-30 pb-30 bottom-line">
					<ul class="style-none">
						<li class="plr"><a href="{{ route('admin.dashboard') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.dashboard']) ? 'active' : '' }}">
							<img src=" {{ Request::routeIs(['admin.dashboard']) ? asset('main/icon/icon_1_active.svg') : asset('main/icon/icon_1.svg') }}" alt="">
							<span>{{ __('contents.dashboard') }}</span>
						</a></li>
						@if( in_array("Manage Users",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-users') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-users']) ? 'active' : '' }}">
							<i  class="fa-regular fa-users {{ Request::routeIs(['admin.manage-users']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.manageUsers') }}</span>
						</a></li>
						@endif
						@if( in_array("Manage Admins",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-admins') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-admins']) ? 'active' : '' }}">
							<i  class="fa-regular fa-users {{ Request::routeIs(['admin.manage-admins']) ? 'text-white' : '' }}"></i>
							<span>Manage Admins</span>
						</a></li>
						@endif
						<li class="plr"><a href="{{ route('admin.edit-profile') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.edit-profile']) ? 'active' : '' }}">
							<img src=" {{ Request::routeIs(['admin.edit-profile']) ? asset('main/icon/icon_4_active.svg') : asset('main/icon/icon_4.svg') }}" alt="">
							<span>{{ __('contents.accountSettings') }}</span>
						</a></li>
						@if( in_array("Manage Subscriptions",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-subscriptions') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-subscriptions']) ? 'active' : '' }}">
							<i class="fa-regular fa-dollar {{ Request::routeIs(['admin.manage-subscriptions',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.manageSubscriptions') }}</span>
						</a></li>
						@endif
						@if( in_array("Manage Payments", $permissions) )
							<li class="plr">
								{{-- UPDATED ROUTE NAME HERE --}}
								<a href="{{ route('admin.manage-payments') }}" 
								class="d-flex w-100 align-items-center {{ Request::routeIs('admin.manage-payments') ? 'active' : '' }}">
									
									<i class="fa-solid fa-money-bill-transfer {{ Request::routeIs('admin.manage-payments') ? 'text-white' : '' }}"></i>
									
									<span>Manage Payments</span>

									@php
										$pendingCount = \Illuminate\Support\Facades\DB::table('payments')->where('status', 'pending')->count();
									@endphp

									@if($pendingCount > 0)
										<span class="ms-auto fw-bold text-white d-flex align-items-center justify-content-center shadow-sm" 
											style="
												background: linear-gradient(135deg, #FF416C 0%, #FF4B2B 100%); 
												box-shadow: 0 4px 10px rgba(255, 75, 43, 0.4); 
												font-size: 0.75rem; 
												padding: 2px 8px; 
												border-radius: 20px; 
												min-width: 22px; 
												height: 22px;
												border: 1px solid rgba(255,255,255,0.2);
											">
											{{ $pendingCount }}
										</span>
									@endif
								</a>
							</li>
						@endif
						@if( in_array("Manage Plans",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-plans') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-plans','admin.add-plan']) ? 'active' : '' }}">
							<i class="fa-regular fa-dollar {{ Request::routeIs(['admin.manage-plans','admin.add-plan',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.managePlans') }}</span>
						</a></li>
						@endif
						{{-- @if( in_array("Manage Pages",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-pages') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-pages','admin.edit-page','admin.edit-content']) ? 'active' : '' }}">
							<i class="fa-regular fa-file {{ Request::routeIs(['admin.manage-plans','admin.add-plan',]) ? 'text-white' : '' }}"></i>
							<span>Manage Pages</span>
						</a></li>
						@endif --}}
						@if( in_array("Manage Appointments",$permissions)  )
						<li class="plr"><a href="{{ route('admin.view-appointments') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.view-appointments']) ? 'active' : '' }}">
							<i class="fa-regular fa-clock {{ Request::routeIs(['admin.view-appointments']) ? 'text-white' : '' }}"></i>
							<span>Appointments</span>
						</a></li>
						@endif
						
						<li class="bottom-line pt-30 lg-pt-20 mb-40 lg-mb-30"></li>
						<li><div class="nav-title">Property Settings</div></li>
						@if( in_array("Manage Rentals",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-rentals') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-rentals','admin.edit-rental',]) ? 'active' : ''  }}">
							<i class="fa-regular fa-home {{ Request::routeIs(['admin.manage-rentals','admin.edit-rental',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.MRental') }}</span>
						</a></li>
						@endif
						@if( in_array("Manage Other Rentals",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-other-rentals') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-other-rentals','admin.edit-other-rental',]) ? 'active' : ''  }}">
							<i class="fa-regular fa-home {{ Request::routeIs(['admin.manage-other-rentals','admin.edit-other-rental',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.newOtherRentals') }}</span>
						</a></li>
						@endif
						@if( in_array("Manage Aminities",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-aminities') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-aminities','admin.edit-aminity']) ? 'active' : ''  }}">
							<i class="fa-regular fa-clipboard-list {{ Request::routeIs(['admin.manage-aminities','admin.edit-aminity']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.aminity') }}</span>
						</a></li>
						@endif
						@if( in_array("Manage Property Types",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-property-type') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-property-type','admin.edit-property-type']) ? 'active' : ''  }}">
							<i class="fa-regular fa-city {{ Request::routeIs(['admin.manage-property-type','admin.edit-property-type']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.propertyTypes') }}</span>
							</a></li>
						@endif
						@if( in_array("Manage Rental Type",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-rental-type') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-rental-type','admin.edit-rental-type']) ? 'active' : ''  }}">
							<i class="fa-regular fa-city {{ Request::routeIs(['admin.manage-rental-type','admin.edit-rental-type']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.otherRentalType') }}</span>
							</a>
						</li>
						@endif
						@if( in_array("Manage Contract Types",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-contract-type') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-contract-type','admin.edit-contract-type']) ? 'active' : ''  }}">
							<i class="fa-regular fa-file-signature {{ Request::routeIs(['admin.manage-contract-type','admin.edit-contract-type']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.contractType') }}</span>
						</a></li>
						@endif
						@if( in_array("Manage Provinces",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-province') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-province','admin.edit-province']) ? 'active' : ''  }}">
							<i class="fa-regular fa-map-location-dot {{ Request::routeIs(['admin.manage-province','admin.edit-province']) ? 'text-white' : '' }}"></i>
							<span>Manage Provinces</span>
						</a></li>
						@endif

						@if( in_array("Manage Districts",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-districts') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-districts']) ? 'active' : ''  }}">
							<i class="fa-regular fa-map-location-dot {{ Request::routeIs(['admin.manage-districts']) ? 'text-white' : '' }}"></i>
							<span>Manage Districts</span>
						</a></li>
						@endif
						@if( in_array("Manage Communes",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-communes') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-communes']) ? 'active' : ''  }}">
							<i class="fa-regular fa-map-location-dot {{ Request::routeIs(['admin.manage-communes']) ? 'text-white' : '' }}"></i>
							<span>Manage Communes</span>
						</a></li>
						@endif
						@if( in_array("Manage Villages",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-villages') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-villages']) ? 'active' : ''  }}">
							<i class="fa-regular fa-map-location-dot {{ Request::routeIs(['admin.manage-villages']) ? 'text-white' : '' }}"></i>
							<span>Manage Villages</span>
						</a></li>
						@endif

						
						<li class="bottom-line pt-30 lg-pt-20 mb-40 lg-mb-30"></li>
						<li><div class="nav-title">Others</div></li>
						@if( in_array("Manage Downloads",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-downloads') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-downloads','admin.edit-download',]) ? 'active' : ''  }}">
							<i class="fa-regular fa-download {{ Request::routeIs(['admin.manage-downloads','admin.edit-download',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.downloads2') }}</span>
						</a></li>
						@endif
						{{-- @if( in_array("Manage Affiliates",$permissions)  )
						<li class="plr"><a href="{{ route('admin.affiliate-services') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.affiliate-services','admin.edit-affiliate-service',]) ? 'active' : ''  }}">
							<i class="fa-regular fa-download {{ Request::routeIs(['admin.affiliate-services','admin.edit-affiliate-service',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.affiliates2') }}</span>
						</a></li>
						@endif --}}

						<li class="bottom-line pt-30 lg-pt-20 mb-40 lg-mb-30"></li>
						<li><div class="nav-title">Settings</div></li>
						@if( in_array("Manage Settings",$permissions)  )
						<li class="plr"><a href="{{ route('admin.edit-settings') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.edit-settings']) ? 'active' : ''  }}">
							<i class="fa-regular fa-gears {{ Request::routeIs(['admin.edit-settings',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.settings') }}</span>
						</a></li>
						@endif
						@if( in_array("Manage Localization",$permissions)  )
						<li class="plr"><a href="{{ route('admin.edit-localization-settings') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.edit-localization-settings']) ? 'active' : ''  }}">
							<i class="fa-regular fa-language {{ Request::routeIs(['admin.edit-localization-settings',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.localeSettings') }}</span>
						</a></li>
						@endif
						@if( in_array("Manage Roles & Permissions",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-roles') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-roles','admin.add-role','admin.edit-role']) ? 'active' : ''  }}">
							<i class="fa-regular fa-lock {{ Request::routeIs(['admin.manage-roles','admin.add-role','admin.edit-role']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.roleSettings') }}</span>
						</a></li>
						@endif
						@if( in_array("Manage Testimonials",$permissions)  )
						<li class="plr"><a href="{{ route('admin.manage-testimonials') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-testimonials','admin.edit-testimonial']) ? 'active' : ''  }}">
							<i class="fa-regular fa-face-smile {{ Request::routeIs(['admin.manage-testimonials','admin.edit-testimonial']) ? 'text-white' : '' }}"></i>
							<span>Manage Testimonials</span>
						</a></li>
						@endif
						
						
					</ul>
				</nav>

				<div class="plr pt-30">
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
							{{-- LEFT: page title --}}
							<h4 class="m0 d-none d-lg-block">@yield('title')</h4>
							{{-- RIGHT: header actions --}}
							<div class="d-flex align-items-center">
						<button class="dash-mobile-nav-toggler d-block d-md-none me-auto">
							<span></span>
						</button>
						 {{-- <div class="search-form ms-auto">
							<input id="route-search" type="text" placeholder="Search here..">
							<button><img src="{{ asset('main/images/lazy.svg')}}" data-src="{{ asset('main/icon/icon_43.svg')}}" alt="" class="lazy-img m-auto"></button>
						</div> --}}
						<div class="px-5"></div>
						@php
						  $unreadCount = auth('admin')->user()->unreadNotifications->count();
						@endphp
						<div class="profile-notification position-relative dropdown-center ms-3 ms-md-5 me-4">
							<button class="noti-btn dropdown-toggle" type="button" id="notification-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
								<img src="{{ asset('main/images/lazy.svg')}}" data-src="{{ asset('main/icon/icon_11.svg') }}" alt="" class="lazy-img">
								@if($unreadCount > 0)
								<div class="badge-pill"></div>
								@endif
							</button>
							<ul id="noti_panel" class="dropdown-menu" aria-labelledby="notification-dropdown">
							    <li>
							        <h4>Notifications</h4>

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
							                    <em>No notifications found</em>
							                </li>
							            @endforelse
							        </ul>
							    </li>
							</ul>
						</div>
						<div class="d-none d-md-block me-3">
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
						<div class="user-data position-relative">
							<button class="user-avatar online position-relative rounded-circle dropdown-toggle" type="button" id="profile-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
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
				</header>
				<!-- End Header -->
				@yield('content')
			</div>
		</div>
		<!-- /.dashboard-body -->




		<button class="scroll-top">
			<i class="bi bi-arrow-up-short"></i>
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
				    if (event.key === '/' || event.keyCode === 191) {
				    		event.preventDefault();
				        $('#route-search').focus();
				    }
				});
			});
		</script>
		<script type="text/javascript">
			const suggestions = [
				{ label: "Manage Amenities", url: "{{ route('admin.manage-aminities') }}" },
				{ label: "Manage Plans", url: "{{ route('admin.manage-users') }}" },
				{ label: "Manage Users", url: "{{ route('admin.manage-users') }}" },
			];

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

		</script>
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
