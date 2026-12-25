<div class="appointment-actions">
    <button type="button" class="appointment-action appointment-action-message" title="{{ __('Show message') }}" aria-label="{{ __('Show message') }}" data-bs-toggle="tooltip" data-bs-placement="top" onclick="showMessage(this)" data-message="{{ $appointment->message }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
    </button>
    @if($property)
    <a class="appointment-action appointment-action-view" href="{{ route('main.view-property', $property->slug) }}" title="{{ __('View property') }}" aria-label="{{ __('View property') }}" data-bs-toggle="tooltip" data-bs-placement="top">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3h7v7M21 3l-10 10"/><path d="M10 5H6a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-4"/></svg>
    </a>
    @else
    <span class="appointment-action appointment-action-unavailable" title="{{ __('Property deleted') }}" aria-label="{{ __('Property deleted') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="m6.5 6.5 11 11"/></svg>
    </span>
    @endif
</div>
