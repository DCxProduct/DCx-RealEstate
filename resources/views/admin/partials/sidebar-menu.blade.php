@switch($sidebarMenu)
    @case('land_price_map')
@php
                            $valuationEntryRoute = collect(['admin.valuations.index', 'admin.valuation-boundaries.index', 'admin.valuation-imports.index', 'admin.valuation-review.index', 'admin.valuation-publication.index'])
                                ->first(fn($route) => \App\Support\AdminAccess::allowsRoute($admin, $route));
                        @endphp
@if($valuationEntryRoute)
                        <li class="plr"><a href="{{ route($valuationEntryRoute) }}" data-valuation-workspace class="d-flex w-100 align-items-center {{ request()->routeIs(['admin.valuations.*', 'admin.valuation-boundaries.*', 'admin.valuation-imports.*', 'admin.valuation-review.*', 'admin.valuation-publication.*']) ? 'active' : '' }}"><i class="fa-regular fa-map-location-dot" aria-hidden="true"></i><span>{{ __('Land Price Map') }}</span></a></li>
                        @endif
    @break

    @case('rentals')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'rentals'))
						<li class="plr"><a href="{{ route('admin.manage-rentals') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-rentals','admin.edit-rental',]) ? 'active' : ''  }}">
							<i class="fa-regular fa-home {{ Request::routeIs(['admin.manage-rentals','admin.edit-rental',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.MRental') }}</span>
						</a></li>
						@endif
    @break

    @case('other_rentals')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'other_rentals'))
						<li class="plr"><a href="{{ route('admin.manage-other-rentals') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-other-rentals','admin.edit-other-rental',]) ? 'active' : ''  }}">
							<i class="fa-regular fa-home {{ Request::routeIs(['admin.manage-other-rentals','admin.edit-other-rental',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.newOtherRentals') }}</span>
						</a></li>
						@endif
    @break

    @case('appointments')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'appointments'))
						<li class="plr"><a href="{{ route('admin.view-appointments') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.view-appointments']) ? 'active' : '' }}">
							<i class="fa-regular fa-clock {{ Request::routeIs(['admin.view-appointments']) ? 'text-white' : '' }}"></i>
							<span>{{ __('Appointments') }}</span>
						</a></li>
						@endif
    @break

    @case('subscriptions')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'subscriptions'))
						<li class="plr"><a href="{{ route('admin.manage-subscriptions') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-subscriptions']) ? 'active' : '' }}">
							<i class="fa-regular fa-dollar {{ Request::routeIs(['admin.manage-subscriptions',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.manageSubscriptions') }}</span>
						</a></li>
						@endif
    @break

    @case('payments')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'payments'))
							<li class="plr">
								{{-- UPDATED ROUTE NAME HERE --}}
								<a href="{{ route('admin.manage-payments') }}" 
								class="d-flex w-100 align-items-center {{ Request::routeIs('admin.manage-payments') ? 'active' : '' }}">
									
									<i class="fa-solid fa-money-bill-transfer {{ Request::routeIs('admin.manage-payments') ? 'text-white' : '' }}"></i>
									
									<span>{{ __('Manage Payments') }}</span>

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
    @break

    @case('property_types')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'property_types'))
						<li class="plr"><a href="{{ route('admin.manage-property-type') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-property-type','admin.create-property-type','admin.edit-property-type']) ? 'active' : ''  }}">
							<i class="fa-regular fa-city {{ Request::routeIs(['admin.manage-property-type','admin.create-property-type','admin.edit-property-type']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.adminRentalTypes') }}</span>
							</a></li>
						@endif
    @break

    @case('rental_types')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'rental_types'))
						<li class="plr"><a href="{{ route('admin.manage-rental-type') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-rental-type','admin.create-rental-type','admin.edit-rental-type']) ? 'active' : ''  }}">
							<i class="fa-regular fa-city {{ Request::routeIs(['admin.manage-rental-type','admin.create-rental-type','admin.edit-rental-type']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.otherRentalType') }}</span>
							</a>
						</li>
						@endif
    @break

    @case('amenities')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'amenities'))
						<li class="plr"><a href="{{ route('admin.manage-aminities') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-aminities','admin.create-aminity','admin.edit-aminity']) ? 'active' : ''  }}">
							<i class="fa-regular fa-clipboard-list {{ Request::routeIs(['admin.manage-aminities','admin.create-aminity','admin.edit-aminity']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.aminity') }}</span>
						</a></li>
						@endif
    @break

    @case('plans')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'plans'))
						<li class="plr"><a href="{{ route('admin.manage-plans') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-plans','admin.add-plan']) ? 'active' : '' }}">
							<i class="fa-regular fa-dollar {{ Request::routeIs(['admin.manage-plans','admin.add-plan',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.managePlans') }}</span>
						</a></li>
						@endif
    @break

    @case('contract_types')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'contract_types'))
						<li class="plr"><a href="{{ route('admin.manage-contract-type') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-contract-type','admin.create-contract-type','admin.edit-contract-type']) ? 'active' : ''  }}">
							<i class="fa-regular fa-file-signature {{ Request::routeIs(['admin.manage-contract-type','admin.create-contract-type','admin.edit-contract-type']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.contractType') }}</span>
						</a></li>
						@endif
    @break

    @case('geo_locations')
@if(app(\App\Services\GeoLocationDirectory::class)->allowedTypes())
						<li class="plr"><a data-geo-workspace href="{{ route('admin.geo-locations') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.geo-locations','admin.geo.*','admin.manage-province','admin.edit-province','admin.manage-districts','admin.manage-communes','admin.manage-villages']) ? 'active' : '' }}">
							<i class="fa-regular fa-map-location-dot" aria-hidden="true"></i>
							<span>{{ __('geo_locations.title') }}</span>
						</a></li>
						@endif
    @break

    @case('users')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'users'))
						<li class="plr"><a href="{{ route('admin.manage-users') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-users']) ? 'active' : '' }}">
							<i  class="fa-regular fa-users {{ Request::routeIs(['admin.manage-users']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.adminManageUser') }}</span>
						</a></li>
						@endif
    @break

    @case('admins')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'admins'))
						<li class="plr"><a href="{{ route('admin.manage-admins') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-admins','admin.create-admin']) ? 'active' : '' }}">
							<i  class="fa-regular fa-users {{ Request::routeIs(['admin.manage-admins','admin.create-admin']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.adminManageAdmin') }}</span>
						</a></li>
						@endif
    @break

    @case('roles')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'roles'))
						<li class="plr"><a href="{{ route('admin.manage-roles') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-roles','admin.add-role','admin.edit-role']) ? 'active' : ''  }}">
							<i class="fa-regular fa-lock {{ Request::routeIs(['admin.manage-roles','admin.add-role','admin.edit-role']) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.roleSettings') }}</span>
						</a></li>
						@endif
    @break

    @case('testimonials')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'testimonials'))
						<li class="plr"><a href="{{ route('admin.manage-testimonials') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.manage-testimonials','admin.create-testimonial','admin.edit-testimonial']) ? 'active' : ''  }}">
							<i class="fa-regular fa-face-smile {{ Request::routeIs(['admin.manage-testimonials','admin.create-testimonial','admin.edit-testimonial']) ? 'text-white' : '' }}"></i>
							<span>{{ __('Manage Testimonials') }}</span>
						</a></li>
						@endif
    @break

    @case('settings')
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'settings'))
						<li class="plr"><a href="{{ route('admin.edit-settings') }}" class="d-flex w-100 align-items-center {{ Request::routeIs(['admin.edit-settings']) ? 'active' : ''  }}">
							<i class="fa-regular fa-gears {{ Request::routeIs(['admin.edit-settings',]) ? 'text-white' : '' }}"></i>
							<span>{{ __('contents.settings') }}</span>
						</a></li>
						@endif
    @break

@endswitch
