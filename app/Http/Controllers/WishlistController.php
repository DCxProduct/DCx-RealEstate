<?php

namespace App\Http\Controllers;

use App\Models\OtherRental;
use App\Models\Property;
use App\Models\Setting;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $settings = Setting::find(1);
        $wishlists = Wishlist::where('user_id', $request->user()->id)->whereIn('type', ['property', 'rental'])
            ->with(['property', 'rental'])->orderByDesc('id')->paginate(20);
        $wishlists->getCollection()->each(function ($entry) use ($settings) {
            $listing = $entry->type === 'property' ? $entry->property : $entry->rental;
            if ($listing && $settings?->verified_properties_only === 'yes' && $listing->status !== 'verified') $listing = null;
            $entry->setRelation('listing', $listing);
        });
        return view('user.wishlist', compact('wishlists', 'settings'));
    }

    public function store(Request $request, int $propertyId, string $type)
    {
        abort_unless(in_array($type, ['property', 'rental'], true), 404);
        $request->validate(['saved'=>['sometimes', 'required', 'boolean']]);
        $saved = $request->boolean('saved', true);
        if ($saved) {
            $listing = ($type === 'property' ? Property::query() : OtherRental::query())->findOrFail($propertyId);
            abort_if(Setting::find(1)?->verified_properties_only === 'yes' && $listing->status !== 'verified', 404);
        }
        DB::transaction(function () use ($request, $propertyId, $type, $saved) {
            // Serialize changes and use the requested state, so repeat submissions cannot toggle twice.
            DB::table('users')->where('id', $request->user()->id)->lockForUpdate()->first();
            $identity = ['user_id'=>$request->user()->id, 'property_id'=>$propertyId, 'type'=>$type];
            if ($saved) Wishlist::firstOrCreate($identity, ['ip_address'=>null]);
            else Wishlist::where($identity)->delete();
        });
        $message = __($saved ? 'wishlist.saved' : 'wishlist.removed');
        if ($request->expectsJson()) return response()->json(['saved'=>$saved, 'message'=>$message]);
        return redirect()->back(303)->with('success', $message);
    }

    public function destroy(Request $request, int $id)
    {
        $entry = Wishlist::where('user_id', $request->user()->id)->findOrFail($id);
        $entry->delete();
        return redirect()->route('user.wishlist', [], 303)->with('success', __('wishlist.removed'));
    }
}
