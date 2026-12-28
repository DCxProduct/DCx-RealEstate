@if($settings->verified_properties_only === 'yes' && $listing->status !== 'verified')
<div class="container mt-30"><p class="alert alert-warning" role="status">{{ __('rental_review.preview') }}</p></div>
@endif
