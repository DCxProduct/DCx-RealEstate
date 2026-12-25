<div class="site-information">
    <div class="inner-banner-three inner-banner text-center z-1 position-relative">
        <div class="bg-wrapper overflow-hidden position-relative z-1">
            <div class="container position-relative z-2">
                <h1 class="mb-35 xl-mb-20 md-mb-10 pt-15 font-garamond text-white">{{ $page['title'] }}</h1>
                <ul class="theme-breadcrumb style-none d-inline-flex align-items-center justify-content-center position-relative z-1 bottom-line"><li><a href="{{ route('main.home') }}">{{ __('contents.home') }}</a></li><li>/</li><li>{{ $page['title'] }}</li></ul>
            </div>
            <img src="{{ asset('main/images/shape/shape_35.svg') }}" class="shapes shape_01" alt="">
            <img src="{{ asset('main/images/shape/shape_36.svg') }}" class="shapes shape_02" alt="">
        </div>
    </div>
    <article class="container site-information-content">
        <h2>{{ $page['title'] }}</h2>
        <p class="text-muted">{{ __('site_pages.updated') }}</p>
        <p>{{ $page['intro'] }}</p>
        @foreach($page['sections'] as [$heading, $text])
        <section><h3>{{ $loop->iteration }}. {{ $heading }}</h3><p>{{ $text }}</p></section>
        @endforeach
        <p class="site-information-links"><a href="{{ route('main.contact') }}">{{ __('site_pages.contact') }}</a>@if(request()->routeIs('main.terms'))<a href="{{ route('main.privacy-policy') }}">{{ __('site_pages.privacy_link') }}</a>@endif</p>
    </article>
</div>
