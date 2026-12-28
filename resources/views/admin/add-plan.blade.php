@extends('layouts.admin')
@section('title') {{ __('Add Plan') }} @endsection
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><div class="adm-create-intro"><span class="adm-eyebrow">{{ __('MEMBERSHIP') }}</span><h1>{{ __('Add new plan') }}</h1><p>{{ __('Set the price, listing allowance and features for your members.') }}</p></div></div><a class="adm-back-link" href="{{ route('admin.manage-plans') }}"><i class="fa-regular fa-arrow-left" aria-hidden="true"></i> {{ __('Back to plans') }}</a></div>
<div class="dcx-form-content">
<div class="adm-plan-workspace">
    
    
    <form method="post" action="{{ route('admin.insert-plan') }}" class="adm-plan-form">
        @csrf
        <div class="adm-plan-form-grid">
            <div class="adm-plan-form-main">
                <section class="bg-white card-box adm-plan-section dcx-form-section" aria-labelledby="plan-details-title">
                    <div class="adm-plan-section-heading"><span class="adm-plan-section-icon"><i class="fa-regular fa-credit-card" aria-hidden="true"></i></span><div><h2 id="plan-details-title">{{ __('Plan details & pricing') }}</h2><p>{{ __('Name your plan in both languages and set the billing prices.') }}</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="dash-input-wrapper">
                                <label for="plan-title-en">{{ __('Title (English)') }} <span class="adm-plan-required">*</span></label>
                                <input id="plan-title-en" class="form-control" name="title_en" value="{{ old('title_en') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dash-input-wrapper">
                                <label for="plan-title-km">{{ __('Title (Khmer)') }} <span class="adm-plan-required">*</span></label>
                                <input id="plan-title-km" class="form-control" name="title_km" value="{{ old('title_km') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dash-input-wrapper">
                                <label for="plan-monthly">{{ __('Monthly price (') }}{{ $settings->currency_symbol }}) <span class="adm-plan-required">*</span></label>
                                <input id="plan-monthly" class="form-control" type="number" step="0.01" name="monthly_price" value="{{ old('monthly_price') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="dash-input-wrapper">
                                <label for="plan-yearly">{{ __('Yearly price (') }}{{ $settings->currency_symbol }}) <span class="adm-plan-required">*</span></label>
                                <input id="plan-yearly" class="form-control" type="number" step="0.01" name="yearly_price" value="{{ old('yearly_price') }}" required>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="bg-white card-box adm-plan-section dcx-form-section" aria-labelledby="plan-features-title">
                    <div class="adm-plan-section-heading"><span class="adm-plan-section-icon"><i class="fa-regular fa-sliders" aria-hidden="true"></i></span><div><h2 id="plan-features-title">{{ __('Listing access & features') }}</h2><p>{{ __('Choose what members can access with this plan.') }}</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="dash-input-wrapper">
                                <label for="allowedProperties">{{ __('Allowed property listings') }} <span class="adm-plan-required">*</span></label>
                                <input id="allowedProperties" class="form-control" type="number" min="-1" step="0.1" name="allowed_properties" value="{{ old('allowed_properties') }}" aria-describedby="plan-listing-help" required>
                                <small class="adm-plan-help" id="plan-listing-help">{{ __('Enter -1 for unlimited listings.') }}</small>
                            </div>
                        </div>
                        @foreach([
                            'get_market_price' => 'Suggested market price',
                            'social_media_boost' => 'Social media boost',
                        ] as $field => $label)
                        <div class="col-md-6">
                            <div class="dash-input-wrapper">
                                <label for="plan-{{ $field }}">{{ $label }}</label>
                                <select id="plan-{{ $field }}" name="{{ $field }}" class="form-control">
                                    <option value="yes" @selected(old($field, 'yes') === 'yes')>{{ __('Yes') }}</option>
                                    <option value="no" @selected(old($field, 'yes') === 'no')>{{ __('No') }}</option>
                                </select>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
            </div>
            <aside class="adm-plan-form-aside" aria-label="{{ __('Plan availability') }}">
                <section class="bg-white card-box adm-plan-section dcx-form-section" aria-labelledby="plan-availability-title">
                    <div class="adm-plan-section-heading"><span class="adm-plan-section-icon"><i class="fa-regular fa-globe" aria-hidden="true"></i></span><div><h2 id="plan-availability-title">{{ __('Availability') }}</h2><p>{{ __('Control visibility and trial access.') }}</p></div></div>
                    <div class="adm-plan-status">
                        <div><label for="plan-status">{{ __('Active plan') }}</label><p>{{ __('Active plans appear on the user Membership page.') }}</p></div>
                        <div class="form-check form-switch"><input id="plan-status" class="form-check-input" name="status" value="active" type="checkbox" role="switch" checked></div>
                    </div>
                    <div class="dash-input-wrapper">
                        <label for="plan-trial">{{ __('Enable trial') }}</label>
                        <select id="plan-trial" name="enable_trial" class="form-control">
                            <option value="yes" @selected(old('enable_trial', 'yes') === 'yes')>{{ __('Yes') }}</option>
                            <option value="no" @selected(old('enable_trial', 'yes') === 'no')>{{ __('No') }}</option>
                        </select>
                    </div>
                </section>
            </aside>
        </div>
        <div class="adm-plan-form-actions">
            <a class="btn btn-outline-secondary" href="{{ route('admin.manage-plans') }}">{{ __('Cancel') }}</a>
            @adminRoute('admin.insert-plan')
            <button type="submit" class="btn btn-two"><i class="fa-regular fa-plus" aria-hidden="true"></i> {{ __('Add New Plan') }}</button>
            @endadminRoute
        </div>
    </form>
</div>

</div>
</section>
@endsection
