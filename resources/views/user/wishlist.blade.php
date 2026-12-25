@extends('layouts.user')
@section('title', __('wishlist.title'))
@section('content')
<div class="member-wishlist">
    
    <div class="bg-white card-box dcx-list-panel border-20 member-wishlist-card">
<div class="dcx-list-heading member-wishlist-heading">
        <div class="member-wishlist-heading-copy">
            <span class="member-wishlist-mark" aria-hidden="true"><i class="fa-regular fa-heart"></i></span>
            <div><h1>{{ __('wishlist.title') }}</h1><p>{{ __('wishlist.intro') }}</p></div>
        </div>
        <a class="member-wishlist-browse" href="{{ route('main.properties') }}">{{ __('wishlist.browse') }} <i class="fa-regular fa-arrow-up-right" aria-hidden="true"></i></a>
    </div>

        <div class="member-wishlist-toolbar">
            <h2>{{ __('wishlist.saved_rentals') }}</h2>
            <span class="member-wishlist-count">{{ trans_choice('wishlist.saved_count', $wishlists->total(), ['count'=>number_format($wishlists->total())]) }}</span>
        </div>
        <div class="table-responsive">
            <table class="table property-list-table member-wishlist-table">
                <thead><tr><th scope="col">#</th><th scope="col">{{ __('wishlist.rental') }}</th><th scope="col">{{ __('wishlist.price') }}</th><th scope="col">{{ __('wishlist.address') }}</th><th scope="col">{{ __('wishlist.saved_on') }}</th><th scope="col">{{ __('wishlist.actions') }}</th></tr></thead>
                <tbody>
                @forelse($wishlists as $entry)
                    @php
                        $listing = $entry->listing;
                        $title = $listing ? ($listing->{'title_'.app()->getLocale()} ?: $listing->title_en) : __('wishlist.unavailable');
                        $url = $listing ? route($entry->type === 'property' ? 'main.view-property' : 'main.view-rental', $listing->slug) : null;
                        $gallery = $listing ? json_decode($listing->gallery ?? '[]', true) : [];
                        $cover = $listing?->thumbnail ?: collect(is_array($gallery) ? $gallery : [])->first(fn($file) => is_string($file) && preg_match('/\.(jpe?g|png|gif|webp)$/i', $file));
                        $coverUrl = $cover && is_file(public_path('uploads/media/'.$cover)) ? asset('uploads/media/'.$cover) : null;
                    @endphp
                    <tr>
                        <td class="member-wishlist-index">{{ $wishlists->firstItem()+$loop->index }}</td>
                        <td class="member-wishlist-rental">
                            <div class="member-wishlist-listing">
                                <span class="member-wishlist-cover" aria-hidden="true">@if($coverUrl)<img src="{{ $coverUrl }}" alt="" loading="lazy">@else<i class="fa-regular fa-image"></i>@endif</span>
                                <div class="member-wishlist-listing-copy">
                                    @if($url)<a class="member-wishlist-title" href="{{ $url }}">{{ $title }}</a>@else<span class="member-wishlist-title text-muted">{{ $title }}</span>@endif
                                    <span class="member-wishlist-type" data-kind="{{ $entry->type }}">{{ __($entry->type === 'property' ? 'wishlist.property' : 'wishlist.other') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="member-wishlist-price" data-label="{{ __('wishlist.price') }}">@if($listing)<strong>{{ $settings->currency_symbol.number_format((float)$listing->price, 2) }}</strong><span>{{ $settings->currency_code }}</span>@else — @endif</td>
                        <td class="member-wishlist-address" data-label="{{ __('wishlist.address') }}"><span>{{ $listing?->address ?: '—' }}</span></td>
                        <td class="member-wishlist-date" data-label="{{ __('wishlist.saved_on') }}">@if($entry->created_at)<time datetime="{{ $entry->created_at->toDateString() }}">{{ $entry->created_at->format('d M Y') }}</time>@else — @endif</td>
                        <td class="member-wishlist-action-cell"><div class="member-wishlist-actions">
                            @if($url)<a class="member-wishlist-view" href="{{ $url }}" aria-label="{{ __('wishlist.view') }}">{{ __('wishlist.view') }} <i class="fa-regular fa-arrow-up-right" aria-hidden="true"></i></a>@endif
                            <form method="post" action="{{ route('user.wishlist.destroy', $entry->id) }}">@csrf @method('DELETE')<button type="submit" class="member-wishlist-remove"><i class="fa-regular fa-trash" aria-hidden="true"></i><span>{{ __('wishlist.remove') }}</span></button></form>
                        </div></td>
                    </tr>
                @empty
                    <tr class="member-wishlist-empty-row"><td colspan="6"><div class="member-wishlist-empty"><span class="member-wishlist-mark" aria-hidden="true"><i class="fa-regular fa-heart"></i></span><h3>{{ __('wishlist.empty_title') }}</h3><p>{{ __('wishlist.empty') }}</p><a class="member-wishlist-browse" href="{{ route('main.properties') }}">{{ __('wishlist.browse') }} <i class="fa-regular fa-arrow-up-right" aria-hidden="true"></i></a></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($wishlists->hasPages())<div class="member-wishlist-pagination dcx-list-footer">{{ $wishlists->links('pagination::bootstrap-5') }}</div>@endif
    </div>
</div>
@endsection
