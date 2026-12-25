@php
    $isKhmer = app()->getLocale() === 'km';
    $switchLabel = $isKhmer ? __('Switch to English') : __('Switch to Khmer');
@endphp
<form class="dashboard-language-toggle" method="POST" action="{{ route('switch.language') }}">
    @csrf
    <input type="hidden" name="locale" value="{{ $isKhmer ? 'en' : 'km' }}">
    <button type="submit" class="dashboard-language-button" aria-label="{{ $switchLabel }}" title="{{ $switchLabel }}">
        <span aria-hidden="true">{{ $isKhmer ? '🇰🇭' : '🇺🇸' }}</span>
    </button>
</form>
