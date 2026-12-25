@extends('layouts.user')
@section('title') {{ __('contents.dashboard') }} @endsection
@section('style')
<link rel="stylesheet" href="{{ asset('main/css/admin-listing-modal.css') }}?v={{ filemtime(public_path('main/css/admin-listing-modal.css')) }}">
@endsection
@section('content')
<section class="adm-welcome">
    <div class="adm-welcome-copy">
        <span class="adm-eyebrow">{{ __('contents.workspace_member') }}</span>
        <h1>{{ __('contents.workspace_welcome') }}, {{ auth()->user()->name }}<span class="adm-welcome-dot">.</span></h1>
        <p>{{ __('contents.workspace_intro') }}</p>
    </div>
    <div class="adm-welcome-action">
        <button class="btn-two" type="button" data-bs-toggle="modal" data-bs-target="#listingModal"><i class="fa-regular fa-plus" aria-hidden="true"></i> {{ __('contents.workspace_create') }}</button>
    </div>
</section>
<div class="row member-stat-grid">
    @foreach([
        ['label' => __('contents.myRentals'), 'value' => $properties->count(), 'icon' => 'fa-house', 'tone' => ''],
        ['label' => __('contents.impressions'), 'value' => $properties->sum('impressions'), 'icon' => 'fa-chart-line', 'tone' => 'adm-stat-blue'],
        ['label' => __('contents.totalViews'), 'value' => $properties->sum('views'), 'icon' => 'fa-eye', 'tone' => 'adm-stat-violet'],
        ['label' => __('contents.wishlistItems'), 'value' => $wishlists->count(), 'icon' => 'fa-heart', 'tone' => 'adm-stat-amber'],
    ] as $stat)
    <div class="col-lg-3 col-6">
        <div class="dash-card-one adm-stat-card {{ $stat['tone'] }}">
            <div class="adm-stat-top"><span>{{ $stat['label'] }}</span><div class="icon"><i class="fa-regular {{ $stat['icon'] }}" aria-hidden="true"></i></div></div>
            <div class="value">{{ number_format($stat['value']) }}</div>
        </div>
    </div>
    @endforeach
</div>
<div class="user-activity-chart bg-white border-20 member-chart">
    <div class="plr"><h5 class="dash-title-two">{{ __('contents.propertyStats') }}</h5></div>
    <div class="chart-wrapper"><canvas id="user-chart"></canvas></div>
</div>
@endsection
@section('script')
<div class="modal fade" id="listingModal" tabindex="-1" aria-labelledby="propertyTypeModalLabel" aria-describedby="listingModalIntro" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title" id="propertyTypeModalLabel">{{ __('contents.workspace_create') }}</h5>
          <p id="listingModalIntro">{{ __('Choose the type of listing you want to create.') }}</p>
        </div>
        <button type="button" class="listing-modal-close" data-bs-dismiss="modal" aria-label="{{ __('contents.close') }}"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M6 18 18 6"/></svg></button>
      </div>
      <div class="modal-body">
        <div class="listing-modal-options" role="radiogroup" aria-labelledby="propertyTypeModalLabel">
          <div class="listing-modal-option">
            <input type="radio" name="type" id="post-rental" value="post-rental" class="PType" aria-describedby="listing-rental-description">
            <label for="post-rental">
              <span class="listing-option-icon"><i class="fa-regular fa-house" aria-hidden="true"></i></span>
              <span class="listing-option-copy"><strong>{{ __('Post Rental') }}</strong><span id="listing-rental-description">{{ __('Property rentals and real estate listings.') }}</span></span>
              <span class="listing-option-check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
            </label>
          </div>
          <div class="listing-modal-option">
            <input type="radio" name="type" id="post-other-rental" value="post-other-rental" class="PType" aria-describedby="listing-other-description">
            <label for="post-other-rental">
              <span class="listing-option-icon"><i class="fa-regular fa-car-side" aria-hidden="true"></i></span>
              <span class="listing-option-copy"><strong>{{ __('Post Other Rental') }}</strong><span id="listing-other-description">{{ __('Vehicles, equipment and other rental categories.') }}</span></span>
              <span class="listing-option-check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
            </label>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button id="next" type="button" class="btn btn-two" disabled>{{ __('Get Started') }} <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></button>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript" src="{{ asset('main/vendor/chart.js') }}"></script>
<script>
    const apiUrl = @json(route('main.user-stats'));

    document.addEventListener("DOMContentLoaded", function () {
        fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                const labels = data.map(item => item.title_en);
                const views = data.map(item => item.views);
                const impressions = data.map(item => item.impressions);

                const ctx = document.getElementById("user-chart").getContext("2d");

                new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: @js(__('Views')),
                                data: views,
                                backgroundColor: "#0f766e",
                                borderWidth: 1,
                                borderRadius: 5,
                                maxBarThickness: 20
                            },
                            {
                                label: @js(__('Impressions')),
                                data: impressions,
                                backgroundColor: "#7b9eaf",
                                borderWidth: 1,
                                borderRadius: 5,
                                maxBarThickness: 20
                            }
                        ],
                    },
                    options: {
                        animation: true,
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    display: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: true, 
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 14
                                    }
                                }
                            }
                        }
                    }
                });
            });
    });
</script>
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
                if(typeof toastr !== 'undefined') {
                    toastr.error("Oops! Please select a type to continue...");
                } else {
                    alert("Oops! Please select a type to continue...");
                }
                return;
            }
            
            // Redirect Logic - Points to USER routes now
            if(selectedType == 'post-rental'){
                // Updated to user route
                window.location.href = "{{ route('user.post-rental') }}"; 
            } else if(selectedType == 'post-other-rental'){
                // Updated to user route
                window.location.href = "{{ route('user.post-other-rental') }}";
            }
        });
    });
</script>
@endsection