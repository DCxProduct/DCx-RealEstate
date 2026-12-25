@extends('layouts.admin')
@section('title') {{ __('Dashboard') }} @endsection
@section('style')
<link rel="stylesheet" href="{{ asset('main/css/admin-listing-modal.css') }}?v={{ filemtime(public_path('main/css/admin-listing-modal.css')) }}">
@endsection
@section('content')
<section class="adm-welcome">
    <div class="adm-welcome-copy"><span class="adm-eyebrow">{{ __('YOUR WORKSPACE, AT A GLANCE') }}</span><h1>{{ __('Welcome back,') }} {{ $admin->name }}<span class="adm-welcome-dot">.</span></h1><p>{{ __('A clear view of your properties, people and subscriptions.') }}</p><span class="adm-welcome-note"><span></span>{{ __('Everything you need, in one place') }}</span></div>
@if(\App\Support\AdminAccess::allows(auth('admin')->user(), 'rentals', 'create') || \App\Support\AdminAccess::allows(auth('admin')->user(), 'other_rentals', 'create'))
    <div class="adm-welcome-action"><a class="btn-two" type="button" role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#listingModal"><i class="fa-regular fa-plus"></i>{{ __('  Create a new listing') }}</a><span>{{ __('Start with a rental or other listing') }}</span></div>
@endif
</section>
<div class="adm-section-heading"><div><span class="adm-eyebrow">{{ __('OVERVIEW') }}</span><h2>{{ __('Your business in numbers') }}</h2></div><span class="adm-period"><i class="fa-regular fa-chart-simple" aria-hidden="true"></i> {{ __('Current totals') }}</span></div>
<div class="row g-3 adm-stat-grid">
@adminCan('users')
    <div class="col-xl-3 col-sm-6"><div class="dash-card-one adm-stat-card adm-stat-teal"><div class="adm-stat-top"><span>{{ __('Total Users') }}</span><div class="icon"><img src='{{ asset("main/images/lazy.svg") }}' data-src="{{ asset('main/icon/icon_12.svg') }}" alt="" class="lazy-img"></div></div><div class="value fw-500">{{ $users->count() }}</div><p>{{ __('People on your platform') }}</p></div></div>
@endadminCan
@adminCan('rentals')
    <div class="col-xl-3 col-sm-6"><div class="dash-card-one adm-stat-card adm-stat-blue"><div class="adm-stat-top"><span>{{ __('Listed Rentals') }}</span><div class="icon"><i class="fa-regular fa-home" aria-hidden="true"></i></div></div><div class="value fw-500">{{ $rentals->count() }}</div><p>{{ __('Your rental portfolio') }}</p></div></div>
@endadminCan
@adminCan('subscriptions')
    <div class="col-xl-3 col-sm-6"><div class="dash-card-one adm-stat-card adm-stat-violet"><div class="adm-stat-top"><span>{{ __('Active Subscriptions') }}</span><div class="icon"><i class="fa-regular fa-dollar" aria-hidden="true"></i></div></div><div class="value fw-500">{{ $subscriptions->where('status','active')->count() }}</div><p>{{ __('Currently active memberships') }}</p></div></div>
@endadminCan
@adminCan('subscriptions')
    <div class="col-xl-3 col-sm-6"><div class="dash-card-one adm-stat-card adm-stat-amber"><div class="adm-stat-top"><span>{{ __('Total Subscriptions') }}</span><div class="icon"><i class="fa-regular fa-layer-group" aria-hidden="true"></i></div></div><div class="value fw-500">{{ $subscriptions->count() }}</div><p>{{ __('All subscription records') }}</p></div></div>
@endadminCan
</div>
<div class="adm-dashboard-grid">
@adminCan('subscriptions')
    <section class="user-activity-chart bg-white border-20 adm-revenue-panel"><div class="adm-panel-heading"><div><span class="adm-eyebrow">{{ __('PERFORMANCE') }}</span><h2 class="dash-title-two">{{ __('Revenue overview') }}</h2><p>{{ __('Subscription revenue for the current month.') }}</p></div><span class="adm-chart-legend"><i></i> {{ __('Revenue') }}</span></div><div class="chart-wrapper"><canvas id="revenueChart" aria-label="{{ __('Revenue chart') }}" role="img"></canvas><div class="adm-chart-empty" id="admin-revenue-empty" hidden><i class="fa-regular fa-chart-column" aria-hidden="true"></i><strong>{{ __('No revenue to display yet') }}</strong><span>{{ __('Revenue will appear here when subscriptions are recorded this month.') }}</span></div></div></section>
@endadminCan
    <section class="adm-workspace-panel"><span class="adm-eyebrow">{{ __('QUICK ACCESS') }}</span><h2>{{ __('Your daily essentials') }}</h2><p>{{ __('Go straight to the tools available to your account.') }}</p><div class="adm-quick-links" id="admin-quick-links"></div><div class="adm-workspace-note"><i class="fa-regular fa-compass" aria-hidden="true"></i><span>{{ __('Looking for something else?') }}<small>{{ __('Find every tool in the sidebar.') }}</small></span></div></section>
</div>
@endsection
@section('script')
<div class="modal fade" id="listingModal" tabindex="-1" aria-labelledby="propertyTypeModalLabel" aria-describedby="listingModalIntro" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title" id="propertyTypeModalLabel">{{ __('Create a new Listing') }}</h5>
          <p id="listingModalIntro">{{ __('Choose the type of listing you want to create.') }}</p>
        </div>
        <button type="button" class="listing-modal-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M6 18 18 6"/></svg></button>
      </div>
      <div class="modal-body">
        <div class="listing-modal-options" role="radiogroup" aria-labelledby="propertyTypeModalLabel">
          @adminCan('rentals', 'create')
          <div class="listing-modal-option">
            <input type="radio" name="type" id="post-rental" value="post-rental" class="PType" aria-describedby="listing-rental-description">
            <label for="post-rental">
              <span class="listing-option-icon"><i class="fa-regular fa-house" aria-hidden="true"></i></span>
              <span class="listing-option-copy"><strong>{{ __('Post Rental') }}</strong><span id="listing-rental-description">{{ __('Property rentals and real estate listings.') }}</span></span>
              <span class="listing-option-check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
            </label>
          </div>
          @endadminCan
          @adminCan('other_rentals', 'create')
          <div class="listing-modal-option">
            <input type="radio" name="type" id="post-other-rental" value="post-other-rental" class="PType" aria-describedby="listing-other-description">
            <label for="post-other-rental">
              <span class="listing-option-icon"><i class="fa-regular fa-car-side" aria-hidden="true"></i></span>
              <span class="listing-option-copy"><strong>{{ __('Post Other Rental') }}</strong><span id="listing-other-description">{{ __('Vehicles, equipment and other rental categories.') }}</span></span>
              <span class="listing-option-check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
            </label>
          </div>
          @endadminCan
        </div>
      </div>
      <div class="modal-footer">
        <button id="next" type="button" class="btn btn-two" disabled>{{ __('Get Started') }} <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></button>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript" src="{{ asset('main/vendor/chart.js') }}"></script>
@adminCan('subscriptions')
<script>
document.addEventListener("DOMContentLoaded", function () {
    fetch("{{ route('main.revenue-chart') }}")
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById("revenueChart").getContext("2d");
            document.getElementById("admin-revenue-empty").hidden = Boolean(data.data && data.data.length);
            new Chart(ctx, {
                type: "bar",
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: @js(__('Revenue')),
                        data: data.data,
                        backgroundColor: "#188b86",
                        hoverBackgroundColor: "#126d69",
                        borderRadius: 6,
                        maxBarThickness: 28,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {x: {grid: {display: false}, border: {display: false}, ticks: {color: "#738594", font: {size: 11}}}, y: {beginAtZero: true, border: {display: false}, grid: {color: "#edf1f4"}, ticks: {color: "#738594", padding: 10}}},
                    plugins: {
                        legend: {display: false},
                        tooltip: {
                            callbacks: {
                                label: function (tooltipItem) {
                                    return data.hoverData[tooltipItem.dataIndex];
                                }
                            }
                        }
                    }
                }
            });
        });
});
</script>
@endadminCan
<script type="text/javascript">
	$(document).ready(function () {
		// Disable Next button by default
		$('#next').prop('disabled', true);

		// On radio button change
		$('.PType').change(function () {
			$('#next').prop('disabled', false);
		});

		// On click Next
		$('#next').click(function () {
			const selectedType = $('input[name="type"]:checked').val();
			if (!selectedType) {
				toastr.error("Oops! Please select a type to continue...");
				return;
			}
			else if(selectedType == 'post-rental'){
				const route = `{{ route("admin.post-rental") }}`;
				window.location.href = route;
			}else if(selectedType == 'post-other-rental'){
				const route = `{{ route("admin.post-other-rental") }}`;
				window.location.href = route;
			}
			
		});
	});
</script>
@endsection
