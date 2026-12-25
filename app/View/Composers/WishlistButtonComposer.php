<?php

namespace App\View\Composers;

use App\Models\Wishlist;
use Illuminate\View\View;

class WishlistButtonComposer
{
    public function compose(View $view): void
    {
        $userId = auth('web')->id();
        $saved = [];
        if ($userId) {
            $cacheKey = 'wishlist.saved.'.$userId;
            $attributes = request()->attributes;
            if (!$attributes->has($cacheKey)) {
                $attributes->set($cacheKey, Wishlist::where('user_id', $userId)->whereIn('type', ['property', 'rental'])
                    ->get(['type', 'property_id'])->mapWithKeys(fn ($row) => [$row->type.':'.$row->property_id => true])->all());
            }
            $saved = $attributes->get($cacheKey);
        }
        $data = $view->getData();
        $view->with('wishlistSaved', isset($saved[$data['listingType'].':'.$data['listingId']]));
    }
}
