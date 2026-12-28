@auth('web')
<form method="post" action="{{ route('user.wishlist.store', [$listingId, $listingType]) }}" class="wishlist-save-form" data-add-label="{{ __('wishlist.add') }}" data-remove-label="{{ __('wishlist.remove_saved') }}" data-error="{{ __('wishlist.error') }}" data-login-required="{{ __('wishlist.login_to_save') }}" data-expired="{{ __('wishlist.expired') }}" data-unavailable="{{ __('wishlist.unavailable') }}">
    @csrf
    <input type="hidden" name="saved" value="{{ $wishlistSaved ? '0' : '1' }}">
    <button type="submit" class="wishlist-save-button {{ $wishlistClass }} {{ $wishlistSaved ? 'is-saved' : '' }}" aria-pressed="{{ $wishlistSaved ? 'true' : 'false' }}" aria-label="{{ __($wishlistSaved ? 'wishlist.remove_saved' : 'wishlist.add') }}" title="{{ __($wishlistSaved ? 'wishlist.remove_saved' : 'wishlist.add') }}">
        <svg class="wishlist-heart" width="1em" height="1em" viewBox="0 0 24 24" fill="{{ $wishlistSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg>
    </button>
</form>
@else
<a href="#loginModal" data-bs-toggle="modal" data-bs-target="#loginModal" class="{{ $wishlistClass }}" aria-label="{{ __('wishlist.login_to_save') }}" title="{{ __('wishlist.login_to_save') }}"><i class="{{ $wishlistIcon }}" aria-hidden="true"></i></a>
@endauth
