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
								<img src='{{ asset("main/images/logo/logo_mark.svg") }}' alt="" style="width:56px;height:56px;object-fit:contain;display:block;">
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
									<li class="d-block d-lg-none"><div class="logo"><a href="{{ route('main.home') }}" class="d-block"><img src='{{ asset("main/images/logo/logo_mark.svg") }}' alt="" style="width:56px;height:56px;object-fit:contain;display:block;"></a></div></li>
									<li class="nav-item">
										<a class="nav-link" href="{{ route('main.home') }}">{{ __('contents.home') }}</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="{{ route('main.about') }}">{{ __('contents.about') }}</a>
									</li>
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
		
		<!--
		=====================================================
			Fancy Banner One
		=====================================================
		-->
		@if(count($limited_offers) > 0)
		<div class="fancy-banner-one position-relative z-1 pt-160 xl-pt-140 lg-pt-80 pb-140 xl-pb-120 lg-pb-100">
		    <div class="container">
		        <div class="row">
		            <div class="col-lg-6 wow fadeInLeft">
		                <div class="title-one mb-45 lg-mb-30">
		                    <h3 class="text-white">{{ __('contents.featuredHeading1') }} <span>{{ __('contents.featuredHeading2') }} <img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/title_shape_04.svg') }}" alt="" class="lazy-img"></span></h3>
		                    <p class="fs-24 text-white pe-xl-5 me-xxl-5">{{ __('contents.featuredText') }}</p>
		                </div>
		            </div>
		            <div class="col-lg-6 wow fadeInRight">
		                <!-- Swiper Slider -->
		                <div class="swiper mySwiper">
		                    <div class="swiper-wrapper">
		                        <!-- Repeatable Property Items -->
		                        @foreach($limited_offers as $offer)
		                        <?php
		                        $offer->incrementImpression();
		                        $others = json_decode($offer->others);
								if(!empty($others->contract_type)){
									$contract_type = \App\Models\Contract_Type::findorfail($others->contract_type);
								}
								$village = null;
								if(!empty($offer->village)){
									$village = \App\Models\Village::where('code',$offer->village)->first();
								}
								$commune = \App\Models\Commune::where('code',$offer->commune)->first();
								$district = \App\Models\District::where('code',$offer->district)->first();
								$province = \App\Models\Province::where('code',$offer->province)->first();
								$info = (!empty($offer->Info))?json_decode($offer->Info):[];
								$utilities = (!empty($offer->utilities))?json_decode($prop->utilities):[];
								$others = (!empty($offer->others))?json_decode($offer->others):[];
								$type = \App\Models\Property_Type::findorfail($offer->property_type);
		                        ?>
		                        <div class="swiper-slide">
		                            <div class="property-item md-mt-60 position-relative z-1">
		                                <div class="row gx-0">
		                                    <div class="col-md-5 d-flex">
		                                        <div class="gutter border-right w-100 h-100">
		                                            <div class="tag mb-20">{{ __('contents.forRent') }}</div>
		                                            <h4 class="mb-70 sm-mb-40">{{ $offer->{'title_'.app()->getLocale() } }}.</h4>
		                                            <ul class="style-none d-flex action-icons">
		                                                <li><a href="{{ route('main.add-wishlist',[$offer->id,'property']) }}"><i class="fa-light fa-heart"></i></a></li>
		                                                
		                                            </ul>
		                                        </div>
		                                    </div>
		                                    <div class="col-md-7 d-flex">
		                                        <div class="gutter w-100 h-100">
		                                            <p><?= (!empty($village))?$village." , " :''; ?>{{ $commune->{'name_'.app()->getLocale() }.",".$district->{'name_'.app()->getLocale() }." , ".$province->{'name_'.app()->getLocale() } }}</p>
		                                            <h2 class="price text-center">{{ $settings->currency_symbol." ".$offer->price." ".$settings->currency_code }}</h2>
		                                            @if(!empty($info->bedrooms) || !empty($info->car_parking) || !empty($info->motor_parking) || !empty($info->motor_parking) || !empty($info->building_area))
		                                            <ul class="style-none d-flex feature">
		                                                <li class="text-center">
		                                                    <strong class="d-block color-dark fw-500 fs-20">{{ $info->bedrooms }}</strong>
		                                                    <span class=" fa-regular fa-bed fs-16"></span>
		                                                </li>
		                                                <li class="text-center">
		                                                    <strong class="d-block color-dark fw-500 fs-20">{{ $info->car_parking }}</strong>
		                                                    <span class="fa-regular fa-car fs-16"></span>
		                                                </li>
		                                                <li class="text-center">
		                                                    <strong class="d-block color-dark fw-500 fs-20">{{ $info->motor_parking }}</strong>
		                                                    <span class="fa-regular fa-motorcycle fs-16"></span>
		                                                </li>
		                                            </ul>
		                                            @endif
		                                        </div>
		                                    </div>
		                                </div>
		                                <div class="button-group gutter d-flex justify-content-between align-items-center">
		                                    <a href="{{ route('main.view-property',$offer->slug) }}" class="btn-three"><span>{{ __('contents.checkDetails') }}</span></a>
		                                    <a href="{{ route('main.view-property',$offer->slug) }}" class="btn-four rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
		                                </div>
		                            </div>
		                        </div>
		                        @endforeach
		                    </div>
		                    <!-- Pagination -->
		                    <br>
		                    <div class="swiper-pagination"></div>
		                </div>
		            </div>
		        </div>
		    </div>
		</div>
		<!-- /.fancy-banner-one -->
		@endif

		<!--
		=====================================================
			Pricing Section One
		=====================================================
		-->
		<div class="pricing-section-one bg-blue pt-150 xl-pt-100">
			<div class="container">
                <div class="row">
                    <div class="col-lg-10 m-auto">
                        <div class="title-one text-center mb-40 lg-mb-30 wow fadeInUp">
                            <h3>{{ __('contents.planHeading') }}</h3>
                            <p class="fs-24">{{ __('contents.planText') }}</p>
                        </div>
                        <!-- /.title-one -->
                    </div>
                </div>

                <div class="pr-table-one">
                    <nav class="pricing-nav-one d-flex justify-content-center">
                        <div class="nav nav-tabs" role="tablist">
                            <button class="nav-link active" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly" type="button" role="tab" aria-controls="monthly" aria-selected="true">{{ __('contents.monthly') }}</button>
                            <button class="nav-link" id="yearly-tab" data-bs-toggle="tab" data-bs-target="#yearly" type="button" role="tab" aria-controls="yearly" aria-selected="false">{{ __('contents.yearly') }}</button>
                        </div>
                    </nav>
                    <div class="discount-text mt-15 text-center">{{ __('contents.planSave') }}</div>
                    <div class="dot-bg-wrapper mt-60 lg-mt-40">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="monthly" role="tabpanel" aria-labelledby="buy-tab" tabindex="0">
                                <div class="main-bg d-flex flex-wrap justify-content-end position-relative">
                                    <div class="left-panel d-none d-lg-block">
                                        <ul class="style-none">
                                            <li>{{ __('contents.planPropListing') }}</li>
                                            <li>{{ __('contents.planMarketPrice') }}</li>
                                            <li>{{ __('contents.planBoostListing') }}</li>
                                            <li>{{ __('contents.planDownloads') }}</li>
                                            <li>{{ __('contents.planAffiliates') }}</li>
                                        </ul>
                                    </div>
                                    <!-- /.left-panel -->
                                    @foreach($plans as $plan)
                                    <div class="pr-column-wrapper {{ $loop->iteration % 2 == 0 ? 'active' : '' }}">
                                        <div class="pr-header text-center">
                                            <div class="plan text-uppercase">{{ $plan->{"title_".app()->getLocale() } }}</div>
                                            <strong class="price fw-500">{{ $settings->currency_symbol." ".$plan->monthly_price." ".$settings->currency_code }}</strong>
                                            <p class="fs-16">{{ __('contents.monthly') }}</p>
                                        </div>
                                        <!-- /.pr-header -->
                                        <ul class="style-none text-center">
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planPropListing') }}</span>
                                                @if($plan->allowed_properties == -1)
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle available"><i class="fa-regular fa-infinity"></i></div>
                                                @else
                                                {{ $plan->allowed_properties }}
                                                @endif
                                            </li>
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planMarketPrice') }}</span>
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle <?= ($plan->get_market_price == 'yes')?'available':'';  ?>"><i class="fa-sharp fa-regular <?= ($plan->get_market_price == 'yes')?'fa-check':'fa-xmark';  ?>"></i></div>
                                            </li>
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planBoostListing') }}</span>
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle <?= ($plan->social_media_boost == 'yes')?'available':'';  ?>"><i class="fa-sharp fa-regular <?= ($plan->social_media_boost == 'yes')?'fa-check':'fa-xmark';  ?>"></i></div>
                                            </li>
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planDownloads') }}</span>
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle <?= ($plan->access_downloads == 'yes')?'available':'';  ?>"><i class="fa-sharp fa-regular <?= ($plan->access_downloads == 'yes')?'fa-check':'fa-xmark';  ?>"></i></div>
                                            </li>
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planAffiliates') }}</span>
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle <?= ($plan->access_affiliates == 'yes')?'available':'';  ?>"><i class="fa-sharp fa-regular <?= ($plan->access_affiliates == 'yes')?'fa-check':'fa-xmark';  ?>"></i></div>
                                            </li>
                                        </ul>
                                        <div class="pr-footer text-center">
                                        	@if(auth()->user())
                                            <a href="{{ route('user.subscribe-plan',[$plan->id,'monthly','subscription']) }}" class="btn-twelve sm">{{ __('contents.subscribe') }}</a>
                                            @else
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn-twelve sm">{{ __('contents.subscribe') }}</a>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                    <!-- /.pr-column-wrapper -->
                                </div>
                                <!-- /.main-bg -->
                            </div>
                            <div class="tab-pane" id="yearly" role="tabpanel" aria-labelledby="rent-tab" tabindex="0">
                                <div class="main-bg d-flex flex-wrap justify-content-end position-relative">
                                    <div class="left-panel d-none d-lg-block">
                                        <ul class="style-none">
                                            <li>{{ __('contents.planPropListing') }}</li>
                                            <li>{{ __('contents.planMarketPrice') }}</li>
                                            <li>{{ __('contents.planBoostListing') }}</li>
                                            <li>{{ __('contents.planDownloads') }}</li>
                                            <li>{{ __('contents.planAffiliates') }}</li>
                                        </ul>
                                    </div>
                                    <!-- /.left-panel -->
                                    @foreach($plans as $plan)
                                    <div class="pr-column-wrapper {{ $loop->iteration % 2 == 0 ? 'active' : '' }}">
                                        <div class="pr-header text-center">
                                            <div class="plan text-uppercase">{{ $plan->{"title_".app()->getLocale() } }}</div>
                                            <strong class="price fw-500">{{ $settings->currency_symbol." ".$plan->yearly_price." ".$settings->currency_code }}</strong>
                                            <p class="fs-16">{{ __('contents.yearly') }}</p>
                                        </div>
                                        <!-- /.pr-header -->
                                        <ul class="style-none text-center">
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planPropListing') }}</span>
                                                @if($plan->allowed_properties == -1)
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle available"><i class="fa-regular fa-infinity"></i></div>
                                                @else
                                                {{ $plan->allowed_properties }}
                                                @endif
                                            </li>
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planMarketPrice') }}</span>
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle <?= ($plan->get_market_price == 'yes')?'available':'';  ?>"><i class="fa-sharp fa-regular <?= ($plan->get_market_price == 'yes')?'fa-check':'fa-xmark';  ?>"></i></div>
                                            </li>
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planBoostListing') }}</span>
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle <?= ($plan->social_media_boost == 'yes')?'available':'';  ?>"><i class="fa-sharp fa-regular <?= ($plan->social_media_boost == 'yes')?'fa-check':'fa-xmark';  ?>"></i></div>
                                            </li>
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planDownloads') }}</span>
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle <?= ($plan->access_downloads == 'yes')?'available':'';  ?>"><i class="fa-sharp fa-regular <?= ($plan->access_downloads == 'yes')?'fa-check':'fa-xmark';  ?>"></i></div>
                                            </li>
                                            <li>
                                                <span class="fw-500 color-dark">{{ __('contents.planAffiliates') }}</span>
                                                <div class="icon d-flex align-items-center justify-content-center rounded-circle <?= ($plan->access_affiliates == 'yes')?'available':'';  ?>"><i class="fa-sharp fa-regular <?= ($plan->access_affiliates == 'yes')?'fa-check':'fa-xmark';  ?>"></i></div>
                                            </li>
                                        </ul>
                                        <div class="pr-footer text-center">
                                            @if(auth()->user())
                                            <a href="{{ route('user.subscribe-plan',[$plan->id,'yearly','subscription']) }}" class="btn-twelve sm">{{ __('contents.subscribe') }}</a>
                                            @else
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn-twelve sm">{{ __('contents.subscribe') }}</a>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <!-- /.main-bg -->
                            </div>
                        </div>
                        <!-- /.tab-content -->
                        
                    </div>
                </div>
                <!-- /.pr-table-one -->
			</div>
		</div>
		<!-- /.pricing-section-one -->

		<!--
		=====================================================
			Fancy Banner Three
		=====================================================
		-->
		<div class="fancy-banner-three position-relative text-center z-1 pt-200 xl-pt-150 lg-pt-100 pb-250 xl-pb-200 lg-pb-120">
			<div class="container">
				<div class="row">
					<div class="col-xl-7 col-md-8 m-auto">
						<div class="title-one mb-45 md-mb-30">
							<h2>{{ __('contents.inquiry') }} <span>{{ __('contents.inquiry2') }}<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/title_shape_08.svg') }}" alt="" class="lazy-img"></span> {{ __('contents.inquiry3') }}</h2>
						</div>
						<!-- /.title-one -->
						<a href="{{ route('main.contact') }}" class="btn-five text-uppercase">{{ __('contents.sendMessage') }}</a>
					</div>
				</div>
			</div>
			<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/assets/2.svg') }}" alt="" class="lazy-img shapes w-100 illustration">
		</div>
		<!-- /.fancy-banner-three -->



		<!--
		=====================================================
			BLock Feature Five
		=====================================================
		-->
		<div class="block-feature-five position-relative z-1 bg-blue pt-100 lg-pt-80 pb-130 xl-pb-100 lg-pb-80 ">
			<div class="container">
				<div class="row">
					<div class="col-xl-8 m-auto">
						<div class="title-one text-center mb-35 lg-mb-20">
							<h3>{!! __('contents.processHeading1') !!} <span>{{ __('contents.processHeading2') }}<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/title_shape_07.svg') }}" alt="" class="lazy-img"></span></h3>
							<p class="fs-24 color-dark">{{ __('contents.processText') }}</p>
						</div>
						<!-- /.title-one -->
					</div>
				</div>
				<div class="row justify-content-between">
					<div class="col-xxl-11 m-auto">
						<div class="row gx-xl-5 justify-content-center">
							<div class="col-lg-4 col-sm-6">
								<div class="card-style-one text-center wow fadeInUp mt-40">
									<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_07.svg') }}" alt="" class="lazy-img m-auto icon">
									<h5 class="mt-50 lg-mt-30 mb-15">{{ __('contents.process1H') }}</h5>
									<p class="pe-xxl-4 ps-xxl-4">{{ __('contents.process1T') }}</p>
								</div>
								<!-- /.card-style-one -->
							</div>
							<div class="col-lg-4 col-sm-6">
								<div class="card-style-one text-center wow fadeInUp mt-40 arrow position-relative" data-wow-delay="0.1s">
									<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_08.svg') }}" alt="" class="lazy-img m-auto icon">
									<h5 class="mt-50 lg-mt-30 mb-15">{{ __('contents.process2H') }}</h5>
									<p class="pe-xxl-4 ps-xxl-4">{{ __('contents.process2T') }}</p>
								</div>
								<!-- /.card-style-one -->
							</div>
							<div class="col-lg-4 col-sm-6">
								<div class="card-style-one text-center wow fadeInUp mt-40" data-wow-delay="0.2s">
									<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_09.svg') }}" alt="" class="lazy-img m-auto icon">
									<h5 class="mt-50 lg-mt-30 mb-15">{{ __('contents.process3H') }}</h5>
									<p class="pe-xxl-4 ps-xxl-4">{{ __('contents.process3T') }}</p>
								</div>
								<!-- /.card-style-one -->
							</div>
						</div>
					</div>
				</div>
			</div>
			<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/shape_07.svg') }}" alt="" class="lazy-img shapes shape_01">
			<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/shape_08.svg') }}" alt="" class="lazy-img shapes shape_02">
		</div>
		<!-- /.block-feature-five -->

		<!-- 
		=============================================
			Property Listing One
		============================================== 
		-->
		@if(count($featured_properties) > 0)
		<div class="property-listing-one bg-blue  pt-140 xl-pt-120 lg-pt-80 pb-180 xl-pb-120 lg-pb-100 ">
			<div class="container">
				<div class="position-relative">
					<div class="title-one text-center text-lg-start mb-45 xl-mb-30 lg-mb-20 wow fadeInUp">
						<h3>{{ __('contents.listings') }} <span>{{ __('contents.forYou') }} <img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/title_shape_03.svg') }}" alt="" class="lazy-img"></span></h3>
						<p class="fs-22 mt-xs">{{ __('contents.listingpara') }}</p>
					</div>
					<!-- /.title-one -->

					<div class="row justify-content-center gx-xxl-5">
						@php $j=0; @endphp
						@foreach($featured_properties as $prop)
						<?php
						$prop->incrementImpression();
						$gallery = getMediaByType($prop->id,'image'); 
						$i=0;
						$others = json_decode($prop->others);
						if(!empty($others->contract_type)){
							$contract_type = \App\Models\Contract_Type::findorfail($others->contract_type);
						}
						$village = null;
						if(!empty($prop->village)){

							$village = \App\Models\Village::where('code',$prop->village)->first();
						}
						$commune = \App\Models\Commune::where('code',$prop->commune)->first();
						$district = \App\Models\District::where('code',$prop->district)->first();
						$province = \App\Models\Province::where('code',$prop->province)->first();
						$info = (!empty($prop->Info))?json_decode($prop->Info):[];
						$utilities = (!empty($prop->utilities))?json_decode($prop->utilities):[];
						$others = (!empty($prop->others))?json_decode($prop->others):[];
						$type = \App\Models\Property_Type::findorfail($prop->property_type);
						?>
						<div class="col-lg-4 col-md-6 d-flex mt-40 wow fadeInUp" <?= ($j%2 == 0)?'data-wow-delay="0s"':''; ?> >
							<div class="listing-card-one border-25 h-100 w-100">
								<div class="img-gallery p-15">
									<div class="position-relative border-25 overflow-hidden">
										<div class="tag border-25" style="width: 115px;" ><i class="fa-solid fa-building"></i> {{ $type->{'title_'.app()->getLocale()} }}</div>

										<div class="tag border-25" style="width: 60px;right: 5px; bottom:17px; top: auto; left: auto;" ><i class="fa-solid fa-eye"></i> {{ formatViews($prop->views) }}</div>

										<div id="carousel{{ $j }}" class="carousel slide">
											<div class="carousel-indicators">
												@foreach($gallery as $g)
												<button type="button" data-bs-target="#carousel{{ $j }}" data-bs-slide-to="{{ $i }}" class="active" aria-current="true" aria-label="Slide {{ $i++ }}"></button>
												@endforeach
												
											</div>
											<div class="carousel-inner">
												<?php for($m=0; $m < count($gallery); $m++ ){ ?>
												<div class="carousel-item <?= ($m == 0)? 'active':''; ?>" data-bs-interval="1000000">
													<a href="{{ route('main.view-property',$prop->slug) }}" class="d-block"><img src='{{ asset("uploads/media/$gallery[$m]") }}' width="411" height="295" class="w-100" alt="...">
													</a>
												</div>
												<?php } ?>
											</div>
										</div>
									</div>
								</div>
								<!-- /.img-gallery -->
								<div class="property-info p-25">
									<a href="{{ route('main.view-property',$prop->slug) }}" class="title tran3s">{{ (strlen($prop->{'title_'.app()->getLocale() }) > 50) ? substr($prop->{'title_'.app()->getLocale() }, 0, 50)."..." : $prop->{'title_'.app()->getLocale() } }}</a>
									<div class="address"> {{ (!empty($village)) ? $village->{'name_'.app()->getLocale() }." , " :'' }} {{ $commune->{'name_'.app()->getLocale() }.",".$district->{'name_'.app()->getLocale() }." , ".$province->{'name_'.app()->getLocale() } }}</div>
									@if(!empty($info->bedrooms) || !empty($info->car_parking) || !empty($info->motor_parking) || !empty($info->motor_parking) || !empty($info->building_area))
									<ul class="style-none feature d-flex flex-wrap align-items-center justify-content-between">
										@if(!empty($info->bedrooms))
										<li class="d-flex align-items-center">
											<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_05.svg') }}" alt="" class="lazy-img icon me-2">
											<span class="fs-16">{{ $info->bedrooms }}</span>
										</li>
										@endif
										@if(!empty($info->car_parking))
										<li class="d-flex align-items-center">
											<i class="fa-regular fa-car me-2"></i>
											<span class="fs-16">{{ $info->car_parking }}</span>
										</li>
										@endif
										@if(!empty($info->motor_parking))
										<li class="d-flex align-items-center">
											<i class="fa-regular fa-motorcycle me-2"></i>
											<span class="fs-16">{{ $info->motor_parking }} </span>
										</li>
										@endif
										@if(!empty($info->land_area))
										<li class="d-flex align-items-center">
											<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_04.svg') }}" alt="" class="lazy-img icon me-2">
											<span class="fs-16">{{ $info->land_area }} m<sup>2</sup></span>
										</li>
										@endif
										@if(!empty($info->building_area))
										<li class="d-flex align-items-center">
											<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_04.svg') }}" alt="" class="lazy-img icon me-2">
											<span class="fs-16">{{ $info->building_area }} m<sup>2</sup></span>
										</li>
										@endif
									</ul>
									@else
									<ul class="style-none feature d-flex flex-wrap align-items-center justify-content-between">
										<li>&nbsp;</li>
								<!-- 
		=============================================
			Property Listing One
		============================================== 
		-->
		@if(count($featured_properties) > 0)
		<div class="property-listing-one bg-blue  pt-140 xl-pt-120 lg-pt-80 pb-180 xl-pb-120 lg-pb-100 ">
			<div class="container">
				<div class="position-relative">
					<div class="title-one text-center text-lg-start mb-45 xl-mb-30 lg-mb-20 wow fadeInUp">
						<h3>{{ __('contents.listings') }} <span>{{ __('contents.forYou') }} <img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/shape/title_shape_03.svg') }}" alt="" class="lazy-img"></span></h3>
						<p class="fs-22 mt-xs">{{ __('contents.listingpara') }}</p>
					</div>
					<!-- /.title-one -->

					<div class="row justify-content-center gx-xxl-5">
						@php $j=0; @endphp
						@foreach($featured_properties as $prop)
						<?php
						$prop->incrementImpression();
						$gallery = getMediaByType($prop->id,'image'); 
						$i=0;
						$others = json_decode($prop->others);
						if(!empty($others->contract_type)){
							$contract_type = \App\Models\Contract_Type::findorfail($others->contract_type);
						}
						$village = null;
						if(!empty($prop->village)){

							$village = \App\Models\Village::where('code',$prop->village)->first();
						}
						$commune = \App\Models\Commune::where('code',$prop->commune)->first();
						$district = \App\Models\District::where('code',$prop->district)->first();
						$province = \App\Models\Province::where('code',$prop->province)->first();
						$info = (!empty($prop->Info))?json_decode($prop->Info):[];
						$utilities = (!empty($prop->utilities))?json_decode($prop->utilities):[];
						$others = (!empty($prop->others))?json_decode($prop->others):[];
						$type = \App\Models\Property_Type::findorfail($prop->property_type);
						?>
						<div class="col-lg-4 col-md-6 d-flex mt-40 wow fadeInUp" <?= ($j%2 == 0)?'data-wow-delay="0s"':''; ?> >
							<div class="listing-card-one border-25 h-100 w-100">
								<div class="img-gallery p-15">
									<div class="position-relative border-25 overflow-hidden">
										<div class="tag border-25" style="width: 115px;" ><i class="fa-solid fa-building"></i> {{ $type->{'title_'.app()->getLocale()} }}</div>

										<div class="tag border-25" style="width: 60px;right: 5px; bottom:17px; top: auto; left: auto;" ><i class="fa-solid fa-eye"></i> {{ formatViews($prop->views) }}</div>

										<div id="carousel{{ $j }}" class="carousel slide">
											<div class="carousel-indicators">
												@foreach($gallery as $g)
												<button type="button" data-bs-target="#carousel{{ $j }}" data-bs-slide-to="{{ $i }}" class="active" aria-current="true" aria-label="Slide {{ $i++ }}"></button>
												@endforeach
												
											</div>
											<div class="carousel-inner">
												<?php for($m=0; $m < count($gallery); $m++ ){ ?>
												<div class="carousel-item <?= ($m == 0)? 'active':''; ?>" data-bs-interval="1000000">
													<a href="{{ route('main.view-property',$prop->slug) }}" class="d-block"><img src='{{ asset("uploads/media/$gallery[$m]") }}' width="411" height="295" class="w-100" alt="...">
													</a>
												</div>
												<?php } ?>
											</div>
										</div>
									</div>
								</div>
								<!-- /.img-gallery -->
								<div class="property-info p-25">
									<a href="{{ route('main.view-property',$prop->slug) }}" class="title tran3s">{{ (strlen($prop->{'title_'.app()->getLocale() }) > 50) ? substr($prop->{'title_'.app()->getLocale() }, 0, 50)."..." : $prop->{'title_'.app()->getLocale() } }}</a>
									<div class="address"> {{ (!empty($village)) ? $village->{'name_'.app()->getLocale() }." , " :'' }} {{ $commune->{'name_'.app()->getLocale() }.",".$district->{'name_'.app()->getLocale() }." , ".$province->{'name_'.app()->getLocale() } }}</div>
									@if(!empty($info->bedrooms) || !empty($info->car_parking) || !empty($info->motor_parking) || !empty($info->motor_parking) || !empty($info->building_area))
									<ul class="style-none feature d-flex flex-wrap align-items-center justify-content-between">
										@if(!empty($info->bedrooms))
										<li class="d-flex align-items-center">
											<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_05.svg') }}" alt="" class="lazy-img icon me-2">
											<span class="fs-16">{{ $info->bedrooms }}</span>
										</li>
										@endif
										@if(!empty($info->car_parking))
										<li class="d-flex align-items-center">
											<i class="fa-regular fa-car me-2"></i>
											<span class="fs-16">{{ $info->car_parking }}</span>
										</li>
										@endif
										@if(!empty($info->motor_parking))
										<li class="d-flex align-items-center">
											<i class="fa-regular fa-motorcycle me-2"></i>
											<span class="fs-16">{{ $info->motor_parking }} </span>
										</li>
										@endif
										@if(!empty($info->land_area))
										<li class="d-flex align-items-center">
											<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_04.svg') }}" alt="" class="lazy-img icon me-2">
											<span class="fs-16">{{ $info->land_area }} m<sup>2</sup></span>
										</li>
										@endif
										@if(!empty($info->building_area))
										<li class="d-flex align-items-center">
											<img src="{{ asset('main/images/lazy.svg') }}" data-src="{{ asset('main/images/icon/icon_04.svg') }}" alt="" class="lazy-img icon me-2">
											<span class="fs-16">{{ $info->building_area }} m<sup>2</sup></span>
										</li>
										@endif
									</ul>
									@else
									<ul class="style-none feature d-flex flex-wrap align-items-center justify-content-between">
										<li>&nbsp;</li>
									</ul>
									@endif
									<div class="pl-footer top-border d-flex align-items-center justify-content-between">
										<strong class="price fw-500 color-dark">{{$settings->currency_symbol." ".$prop->price." ".$settings->currency_code }} / <sub>Month</sub> </strong>
										<a href="{{ route('main.view-property',$prop->slug) }}" class="btn-four rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
									</div>
								</div>
								<!-- /.property-info -->
							</div>
							<!-- /.listing-card-one -->
						</div>
						@php $j++; @endphp
						@endforeach
					</div>

					<div class="section-btn text-center md-mt-60">
						<a href="{{ route('main.properties') }}" class="btn-five">{{ __('contents.explore') }}</a>
					</div>
				</div>
			</div>
		</div>
		@endif
		<!-- /.property-listing-one -->
	</ul>
									@endif
									<div class="pl-footer top-border d-flex align-items-center justify-content-between">
										<strong class="price fw-500 color-dark">{{$settings->currency_symbol." ".$prop->price." ".$settings->currency_code }} / <sub>Month</sub> </strong>
										<a href="{{ route('main.view-property',$prop->slug) }}" class="btn-four rounded-circle"><i class="bi bi-arrow-up-right"></i></a>
									</div>
								</div>
								<!-- /.property-info -->
							</div>
							<!-- /.listing-card-one -->
						</div>
						@php $j++; @endphp
						@endforeach
					</div>

					<div class="section-btn text-center md-mt-60">
						<a href="{{ route('main.properties') }}" class="btn-five">{{ __('contents.explore') }}</a>
					</div>
				</div>
			</div>
		</div>
		@endif
		<!-- /.property-listing-one -->


