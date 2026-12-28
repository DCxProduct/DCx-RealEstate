<section class="property-rental-footer-promo">
    <div class="container">
        <div class="property-rental-page-shell">
            <div class="property-rental-promo-banner">
                <div class="property-rental-promo-copy">
                    <span class="property-rental-promo-kicker">{{ __('contents.frontend_offer_kicker') }}</span>
                    <h3 class="property-rental-promo-title">{{ __('contents.frontend_offer_title') }}</h3>
                    <p class="property-rental-promo-text">{{ __('contents.frontend_offer_text') }}</p>
                    <a href="{{ route('main.properties') }}" class="property-rental-promo-btn">
                        <span>{{ __('contents.frontend_offer_button') }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="property-rental-promo-visual" aria-hidden="true"></div>
            </div>

            <div class="property-rental-service-strip">
                <div class="property-rental-service-card">
                    <i class="bi bi-shield-check"></i>
                    <div>
                        <strong>{{ __('contents.frontend_service_properties') }}</strong>
                        <span>{{ __('contents.frontend_service_properties_text') }}</span>
                    </div>
                </div>
                <div class="property-rental-service-card">
                    <i class="bi bi-headset"></i>
                    <div>
                        <strong>{{ __('contents.frontend_service_agents') }}</strong>
                        <span>{{ __('contents.frontend_service_agents_text') }}</span>
                    </div>
                </div>
                <div class="property-rental-service-card">
                    <i class="bi bi-credit-card"></i>
                    <div>
                        <strong>{{ __('contents.frontend_service_payments') }}</strong>
                        <span>{{ __('contents.frontend_service_payments_text') }}</span>
                    </div>
                </div>
                <div class="property-rental-service-card">
                    <i class="bi bi-headphones"></i>
                    <div>
                        <strong>{{ __('contents.frontend_service_support') }}</strong>
                        <span>{{ __('contents.frontend_service_support_text') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
