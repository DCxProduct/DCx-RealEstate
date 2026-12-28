@php
    $accountBrandName = trim((string) config('app.name'));
    $accountBrandName = $accountBrandName !== '' && $accountBrandName !== 'Laravel' ? $accountBrandName : 'RentalX';
@endphp
<section id="accountRecovery" aria-labelledby="account-recovery-title">
    <div class="user-data-form auth-panel">
        <div class="auth-brand">
            <img src="{{ asset('main/images/logo/logo_mark.svg') }}" alt="" width="36" height="36">
            <div><strong>{{ $accountBrandName }}</strong><span>{{ __('Account recovery') }}</span></div>
        </div>
        <div class="auth-heading">
            <h1 id="account-recovery-title">{{ $resetMode ? __('contents.recoverPass') : __('Forgot Password') }}</h1>
            <p>{{ $resetMode ? __('Choose a new password for your account.') : __('Enter the email address or phone number linked to your account.') }}</p>
        </div>
        <form method="post" action="{{ $resetMode ? route('auth.recover-password') : route('auth.forget-password') }}">
            @csrf
            @if($resetMode)
                <input type="hidden" name="token" value="{{ $token }}">
            @endif
            <div class="messages"></div>
            @if($resetMode)
                <div class="input-group-meta">
                    <label for="recovery-password">{{ __('contents.newPass') }} <span aria-hidden="true">*</span></label>
                    <input id="recovery-password" type="password" value="{{ old('password') }}" placeholder="{{ __('New Password*') }}" name="password" autocomplete="new-password" required="required">
                </div>
                <div class="input-group-meta">
                    <label for="recovery-password-confirmation">{{ __('contents.confirmNewPass') }} <span aria-hidden="true">*</span></label>
                    <input id="recovery-password-confirmation" type="password" value="{{ old('confirm_password') }}" placeholder="{{ __('Confirm New Password*') }}" name="password_confirmation" autocomplete="new-password" required="required">
                </div>
            @else
                <div class="input-group-meta">
                    <label for="recovery-username">{{ __('contents.email') }} <span aria-hidden="true">*</span></label>
                    <input id="recovery-username" value="{{ old('username') }}" placeholder="{{ __('Email / Phone *') }}" name="username" autocomplete="username" required="required">
                </div>
            @endif
            <button type="submit" class="btn-two auth-submit">{{ $resetMode ? __('contents.update') : __('contents.recover') }}</button>
        </form>
        <button type="button" class="auth-back" data-bs-toggle="modal" data-bs-target="#loginModal"><span aria-hidden="true">&larr;</span> {{ __('Back to login') }}</button>
    </div>
</section>
