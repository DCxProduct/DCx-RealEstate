<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" translate="no">
<head>
    <title>{{ __('Admin Login |') }} {{ config('app.name') }}</title>
    <meta charset="utf-8">
    <meta name="google" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('main/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('main/css/style.css') }}" media="all">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('main/css/admin-login.css') }}?v={{ filemtime(public_path('main/css/admin-login.css')) }}">
    <script src="{{ asset('main/vendor/jquery.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" ></script>
@include('shared.khmer-typography')
</head>
<body class="admin-login-page">
    @if (session()->has('error'))
      <script type="text/javascript">toastr.error('{{ session("error") }}');</script>
    @endif
    @if (session()->has('success'))
      <script type="text/javascript">toastr.success('{{ session("success") }}');</script>
    @endif
    @if ($errors->any())
      @foreach ($errors->all() as $error)
        <script type="text/javascript">toastr.error('{{ $error }}');</script>
      @endforeach
    @endif
    @php
        $loginBrand = trim((string) config('app.name'));
        $loginBrand = $loginBrand !== '' && $loginBrand !== 'Laravel' ? $loginBrand : 'RentalX';
        $loginSettings = \App\Models\Setting::find(1);
        $loginLogo = !empty($loginSettings->header_logo)
            ? asset('uploads/media/'.$loginSettings->header_logo)
            : asset('main/images/logo/logo_01.svg');
    @endphp
    <main id="adminLogin" aria-labelledby="admin-login-title">
        <header class="admin-login-topbar">
            <a class="admin-login-brand" href="{{ route('main.home') }}"><img src="{{ $loginLogo }}" alt="{{ $loginBrand }}"></a>
            <div class="admin-login-topbar-actions">
                <span class="admin-login-workspace">{{ __('ADMIN WORKSPACE') }}</span>
                <a class="admin-login-website" href="{{ route('main.home') }}">{{ __('View Website') }} <span aria-hidden="true">&nearr;</span></a>
            </div>
        </header>
        <div class="admin-login-stage">
        <div class="admin-login-shell">
            <section class="admin-login-form-panel">
                <div class="admin-login-form-content">
                    <div class="admin-login-heading">
                        <span class="admin-login-symbol" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m12 3 7 3v5c0 5-7 10-7 10S5 16 5 11V6l7-3Z"/><path d="m9 11 2 2 4-4"/></svg></span>
                        <h1 id="admin-login-title">{{ __('Sign in') }}</h1>
                        <p>{{ __('Sign in to your admin workspace.') }}</p>
                    </div>
                    <form method="post" action="{{ route('auth.verify-admin') }}">
                        @csrf
                        <div class="admin-login-field">
                            <label for="admin-login-email">{{ __('Email address') }} <span aria-hidden="true">*</span></label>
                            <input id="admin-login-email" name="email" value="{{ old('email') }}" type="email" autocomplete="username" placeholder="{{ __('Enter Email') }}">
                        </div>
                        <div class="admin-login-field">
                            <label for="admin-login-password">{{ __('Password') }} <span aria-hidden="true">*</span></label>
                            <input id="admin-login-password" name="password" type="password" autocomplete="current-password" placeholder="{{ __('Enter Password') }}">
                        </div>
                        <div class="admin-login-options">
                            <div><input name="remember" type="checkbox" value="remember" id="remember"><label for="remember">{{ __('Keep me logged in') }}</label></div>
                        </div>
                        <button type="submit" class="admin-login-submit">{{ __('Sign in') }}</button>
                    </form>
                    <div class="admin-login-form-footer"><span>{{ $loginBrand }}</span><span aria-hidden="true">&middot;</span><span>&copy; {{ date('Y') }}</span></div>
                </div>
            </section>
        </div>
        </div>
    </main>
</body>
</html>