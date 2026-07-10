@extends('layouts.main')
@section('title') Wishlist @endsection
@section('content')
<!-- 
		=============================================
			Inner Banner
		============================================== 
		-->
		<div class="inner-banner-one inner-banner bg-blue-two text-center z-1 pt-160 lg-pt-130 pb-160 xl-pb-120 md-pb-80 position-relative">
			<div class="container">
                <h3 class="mb-35 xl-mb-20 pt-15">Wishlist</h3>
                <ul class="theme-breadcrumb style-none d-inline-flex align-items-center justify-content-center position-relative z-1 bottom-line">
                    <li><a href="{{ route('main.home') }}">Home</a></li>
                    <li>/</li>
                    <li>Wishlist</li>
                </ul>
			</div>
			<img src='{{ asset("main/images/lazy.svg") }}' data-src='{{ asset("main/images/assets/ils_01.svg") }}' alt="" class="lazy-img shapes w-100 illustration">
		</div>
		<!-- /.inner-banner-one -->
		<div class="bg-blue pt-130 xl-pt-100 pb-150 xl-pb-100">
			<div class="container">
				<h2 class="main-title d-block">Wishlist</h2>
				<div class="row gx-xxl-5">
					@if(count($wishlists) > 0)
                    @php $j=0; @endphp
					@foreach($wishlists as $w)
					<?php
					if($w->type == 'property'){
						$prop = \App\Models\Property::findorfail($w->property_id);
						$type = \App\Models\Property_Type::findorfail($prop->property_type);
					}else{
						$prop = \App\Models\OtherRental::findorfail($w->property_id);
						$type = \App\Models\Rental_Type::findorfail($prop->type);
					}
					$gallery = getMediaByType($prop->id,'image',$w->type);
					$province = \App\Models\Province::where('code',$prop->province)->first();

                    $district = \App\Models\District::where('code',$prop->district)->first();

                    $commune = \App\Models\Commune::where('code',$prop->commune)->first();


                    $village = !empty(\App\Models\Commune::where('code',$prop->commune)->first()) ? \App\Models\Commune::where('code',$prop->commune)->first() : null;

                    $address = $prop->address;
                    if(!empty($village)){
                        $address = $address." ,".$village->{'name_'.app()->getLocale() };
                    }
                    $address = $address.", ".$commune->{'name_'.app()->getLocale() }.", ".$district->{'name_'.app()->getLocale() }.", ".$province->{'name_'.app()->getLocale() }.", Cambodia";

					$i=0;
					?>
					<div class="col-lg-4 col-md-6 d-flex mt-40 mb-40 wow fadeInUp" <?= ($j%2 == 0)?'data-wow-delay="0s"':''; ?> >
						<div class="listing-card-one border-25 h-100 w-100">
							<div class="img-gallery p-15">
								<div class="position-relative border-25 overflow-hidden">
									<div class="tag border-25">{{ $type->{'title_'.app()->getLocale() } }}</div>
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
								<a href="{{ ($w->type == 'property') ? route('main.view-property',$prop->slug) :  route('main.view-rental',$prop->slug) }}" class="title tran3s">{{ (strlen($prop->{'title_'.app()->getLocale()}) > 50) ? substr($prop->{'title_'.app()->getLocale()}, 0, 50)."..." : $prop->{'title_'.app()->getLocale()} }}</a>
								<div class="address">{{ $address }}</div>
							
								<ul class="style-none feature d-flex flex-wrap align-items-center justify-content-between">
									<li>&nbsp;</li>
								</ul>
								<div class="pl-footer top-border d-flex align-items-center justify-content-between">
									<strong class="price fw-500 color-dark">{{$settings->currency_symbol." ".$prop->price." ".$settings->currency_code }}</strong>
									<a href="{{ route('main.remove-wishlist',[$prop->id,$w->type]) }}" class="btn-four rounded-circle"><i class="fa-regular fa-trash"></i></a>
								</div>
							</div>
							<!-- /.property-info -->
						</div>
						<!-- /.listing-card-one -->
					</div>
					@php $j++; @endphp
					@endforeach
					@else
					<br><br><br>
					<center><p>No Rentals in the Wishlist Found.</p></center>
					<br><br><br>
					@endif
				</div>
			</div>
		</div>
@endsection
