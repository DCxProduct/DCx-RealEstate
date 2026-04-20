@extends('layouts.admin')
@section('title') Edit Plan @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-pencil"></i>Edit Plan</h4><hr>
			<form method="post" action="{{ route('admin.update-plan') }}">
				@csrf
				<input type="hidden" name="plan" value="{{ $plan->id }}">
				<div class="row">
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (EN):</label>
							<input class="form-control" value="{{ $plan->title_en }}"  name="title_en" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (KM):</label>
							<input class="form-control" value="{{ $plan->title_km }}"  name="title_km" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Monthly Price: ({{ $settings->currency_symbol }})</label>
							<input class="form-control" type="number" step="0.01" value="{{ $plan->monthly_price }}"  name="monthly_price" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Yearly Price: ({{ $settings->currency_symbol }})</label>
							<input class="form-control" type="number" step="0.01" value="{{ $plan->yearly_price }}"  name="yearly_price" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Allowed Property Listing: (-1 for unlimmited)</label>
							<input class="form-control" type="number" min="-1" step="0.1" value="{{ $plan->allowed_properties }}" id="allowedProperties"  name="allowed_properties" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Get Suggested Market Price:</label>
							<select name="get_market_price" class="form-control">
								<option value="yes" <?= ($plan->get_market_price == 'yes')?'selected':''; ?> >Yes</option>
								<option value="no" <?= ($plan->get_market_price == 'no')?'selected':''; ?> >No</option>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Social Media Boost:</label>
							<select name="social_media_boost" class="form-control">
								<option value="yes" <?= ($plan->social_media_boost == 'yes')?'selected':''; ?> >Yes</option>
								<option <?= ($plan->social_media_boost == 'no')?'selected':''; ?> value="no">No</option>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Access Downloads:</label>
							<select name="access_downloads" class="form-control">
								<option value="yes" <?= ($plan->access_downloads == 'yes')?'selected':''; ?> >Yes</option>
								<option value="no" <?= ($plan->access_downloads == 'no')?'selected':''; ?> >No</option>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Access Affiliates:</label>
							<select name="access_affiliates" class="form-control">
								<option  <?= ($plan->access_affiliates == 'yes')?'selected':''; ?> value="yes">Yes</option>
								<option value="no" <?= ($plan->access_affiliates == 'no')?'selected':''; ?> >No</option>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Enable Trial:</label>
							<select name="enable_trial" class="form-control">
								<option  <?= ($plan->enable_trial == 'yes')?'selected':''; ?> value="yes">Yes</option>
								<option value="no" <?= ($plan->enable_trial == 'no')?'selected':''; ?> >No</option>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Status:</label>
								<input name="status" value="active" type="checkbox" data-toggle="switchbutton" @if($plan->status == 'active') checked @endif data-onlabel="<i class='fa-regular fa-check text-white'></i> Active" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> Inactive">
						</div>
					</div>
					<div class="col-md-12">
						<div class="dash-input-wrapper mb-30">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-save text-white"></i> Update Plan</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
