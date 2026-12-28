<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="auth-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="user-data-form modal-content auth-panel">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            <div class="auth-brand">
                <img src="{{ asset('main/images/logo/logo_mark.svg') }}" alt="" width="36" height="36">
                <div><strong>{{ $footerBrandName }}</strong><span id="auth-modal-title">{{ __('Your account') }}</span></div>
            </div>
            <div class="form-wrapper">
                <ul class="nav nav-tabs w-100" role="tablist">
                    <li class="nav-item" role="presentation"><button type="button" class="nav-link active" id="auth-login-tab" data-bs-toggle="tab" data-bs-target="#fc1" role="tab" aria-controls="fc1" aria-selected="true">{{ __('contents.login') }}</button></li>
                    <li class="nav-item" role="presentation"><button type="button" class="nav-link" id="auth-signup-tab" data-bs-toggle="tab" data-bs-target="#fc2" role="tab" aria-controls="fc2" aria-selected="false">{{ __('contents.signup') }}</button></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane show active" role="tabpanel" id="fc1" aria-labelledby="auth-login-tab">
                        <div class="auth-heading">
                            <h2>{{ __('contents.welcome_back') }}</h2>
                            <p>{{ __('contents.noaccount') }} <button type="button" class="auth-tab-link" onclick="document.getElementById('auth-signup-tab').click()">{{ __('contents.signup') }}</button></p>
                        </div>
                        <form method="post" action="{{ route('auth.login') }}">
                            @csrf
                            <div class="input-group-meta position-relative">
                                <label for="auth-login-username">{{ __('contents.email') }} <span aria-hidden="true">*</span></label>
                                <input id="auth-login-username" name="username" autocomplete="username" placeholder="{{ __('Enter number / Email address') }}">
                            </div>
                            <div class="input-group-meta position-relative">
                                <label for="auth-login-password">{{ __('contents.password') }} <span aria-hidden="true">*</span></label>
                                <input id="auth-login-password" name="password" type="password" autocomplete="current-password" placeholder="{{ __('Enter Password') }}" class="pass_log_id">
                                <span class="placeholder_icon"><button type="button" class="passVicon" aria-label="{{ __('Show or hide password') }}"><img src="{{ asset('main/images/icon/icon_68.svg') }}" alt=""></button></span>
                            </div>
                            <div class="agreement-checkbox auth-login-options">
                                <div><input name="remember" type="checkbox" value="remember" id="remember"><label for="remember">{{ __('contents.remember') }}</label></div>
                                <a href="{{ route('auth.forgot-password') }}">{{ __('contents.forgot') }}</a>
                            </div>
                            <button type="submit" class="btn-two auth-submit">{{ __('contents.login') }}</button>
                        </form>
                    </div>
                    <div class="tab-pane" role="tabpanel" id="fc2" aria-labelledby="auth-signup-tab">
                        <div class="auth-heading">
                            <h2>{{ __('contents.register') }}</h2>
                            <p>{{ __('contents.prev_account') }} <button type="button" class="auth-tab-link" onclick="document.getElementById('auth-login-tab').click()">{{ __('contents.login') }}</button></p>
                        </div>
                        <form method="post" action="{{ route('auth.register') }}">
                            @csrf
                            <div class="input-group-meta position-relative">
                                <label for="auth-signup-name">{{ __('contents.name') }} <span aria-hidden="true">*</span></label>
                                <input id="auth-signup-name" name="name" type="text" autocomplete="name" placeholder="{{ __('Enter Full Name') }}">
                            </div>
                            <div class="input-group-meta position-relative">
                                <label for="auth-signup-username">{{ __('contents.email') }} <span aria-hidden="true">*</span></label>
                                <input id="auth-signup-username" name="username" type="text" autocomplete="username" placeholder="{{ __('Enter Number / Email') }}">
                            </div>
                            <div class="input-group-meta position-relative">
                                <label for="auth-signup-password">{{ __('contents.password') }} <span aria-hidden="true">*</span></label>
                                <input id="auth-signup-password" name="password" type="password" autocomplete="new-password" placeholder="{{ __('Enter Password') }}" class="pass_log_id">
                                <span class="placeholder_icon"><button type="button" class="passVicon" aria-label="{{ __('Show or hide password') }}"><img src="{{ asset('main/images/icon/icon_68.svg') }}" alt=""></button></span>
                            </div>
                            <div class="input-group-meta position-relative">
                                <label for="auth-signup-confirmation">{{ __('contents.confirmPassword') }} <span aria-hidden="true">*</span></label>
                                <input id="auth-signup-confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="{{ __('Re-enter Password') }}" class="pass_log_id">
                                <span class="placeholder_icon"><button type="button" class="passVicon" aria-label="{{ __('Show or hide password') }}"><img src="{{ asset('main/images/icon/icon_68.svg') }}" alt=""></button></span>
                            </div>
                            <div class="agreement-checkbox auth-terms"><div><input type="checkbox" id="remember2"><label for="remember2">{{ __('contents.agree') }} <a href="{{ route('main.terms') }}">{{ __('contents.terms') }}</a> &amp; <a href="{{ route('main.privacy-policy') }}">{{ __('contents.privacyPolicy') }}</a></label></div></div>
                            <button type="submit" class="btn-two auth-submit">{{ __('contents.signup') }}</button>
                        </form>
                    </div>
                </div>
                <div class="auth-divider"><span>{{ __('contents.or') }}</span></div>
                <a href="{{ route('auth.login-with','google') }}" class="social-use-btn auth-google"><img src="{{ asset('main/images/icon/google.png') }}" alt="" width="18" height="18"><span>{{ __('Continue with Google') }}</span></a>
            </div>
        </div>
    </div>
</div>
