@if(app()->getLocale() === 'km')
    <link rel="preload" href="{{ asset('main/fonts/kantumruy-pro/KantumruyPro-Variable.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="{{ asset('main/css/khmer-typography.css') }}?v={{ filemtime(public_path('main/css/khmer-typography.css')) }}">
@endif
