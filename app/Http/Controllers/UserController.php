<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Hash;
use Str;
use Session;
use App\Models\Aminity;
use App\Models\Property_Type;
use App\Models\Rental_Type;
use App\Models\OtherRental;
use App\Models\Contract_Type;
use App\Models\Property;
use App\Models\Setting;
use App\Models\Rating;
use App\Models\Download;
use App\Models\Affiliate_Service;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Wishlist;
use App\Models\Province;
use App\Models\District;
use App\Models\Commune;
use App\Models\Village;
use App\Models\Appointment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Notifications\GenericNotification;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class UserController extends Controller
{
	public function __construct(){
        $this->middleware(['auth','user']);
    }
    // public function sendToTelegram($propertyId,$type='property'){
    //     $settings = Setting::first();
    //     $user = auth()->user();
    //     $subscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
    //     if(!empty($subscription)){
    //         if($type == 'property'){
    //             $property = Property::findorfail($propertyId);
    //             $images = getMediaByType($property->id,'image');
    //             $link = route('main.view-property',$property->slug);
    //         }else{
    //             $property = OtherRental::findOrFail($propertyId);
    //             $images = getMediaByType($property->id,'image','rental');
    //             $link = route('main.view-rental',$property->slug);
    //         }
    //         if($property->user_type =='user' &&  $property->user_id == auth()->user()->id){
    //             $telegram_bot = json_decode($settings->telegram_bot);
    //             $bot = array_rand($telegram_bot);
    //             $bot = $telegram_bot[$bot];
    //             $botToken = $bot->bot_token;
    //             $chatId = $bot->chat_id;

    //             $media = [];

    //             foreach ($images as $index => $image) {
    //                 $path = public_path('uploads/media/' . $image);

    //                 if (file_exists($path) && filesize($path) <= 10 * 1024 * 1024) {
    //                     $media[] = [
    //                         'type' => 'photo',
    //                         'media' => url('uploads/media/' . $image),
    //                         'caption' => $index === 0 ? $property->title_en . " Check Details: " . $link : '',
    //                     ];
    //                 }
    //             }

    //             // Optionally limit to 10 as per Telegram's max
    //             $media = array_slice($media, 0, 10);
    //             $media[0]['caption'] = $property->title_en . " Check Details: " . $link;


    //             $response = Http::post("https://api.telegram.org/bot{$botToken}/sendMediaGroup", [
    //                 'chat_id' => $chatId,
    //                 'media' => json_encode($media),
    //             ]);
    //             // return $response->json();

    //             return redirect()->back()->with('success','Rental has been shared in telegram group.');
    //         }else{
    //             return redirect()->back()->with('error','Oops! something went wrong try again');
    //         }
    //     }else{
    //         return redirect()->route('user.membership')->with('error','No Active Subscription Found. Please Subscribe a Plan to Continue.');
    //     }
    // }


     public function sendToTelegram($propertyId, $type = 'property')
    {
        $settings = Setting::first();
        $user = auth()->user();

        $subscription = Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();
        if (!$subscription) {
            return redirect()->route('user.membership')
                ->with('error', 'No Active Subscription Found.');
        }

        if ($type === 'property') {
            $property = Property::findOrFail($propertyId);
            $images   = getMediaByType($property->id, 'image') ?? [];
            $link     = route('main.view-property', md5($property->slug));
        } else {
            $property = OtherRental::findOrFail($propertyId);
            $images   = getMediaByType($property->id, 'image', 'rental') ?? [];
            $link     = route('main.view-property', md5($property->slug));
        }

        if ($property->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        $telegram_bots = json_decode($settings->telegram_bot);
        $bot = $telegram_bots[array_rand($telegram_bots)];

        $coverName = $property->thumbnail ?? ($property->cover_image ?? null);
        if (empty($coverName)) {
            $images = is_array($images) ? $images : (array) $images;
            $coverName = count($images) > 0 ? $images[0] : null;
        }
        if (empty($coverName)) {
            return redirect()->back()->with('error', 'No cover image found for this property.');
        }

        $imageUrl = \Illuminate\Support\Str::startsWith($coverName, ['http://', 'https://'])
            ? $coverName
            : asset('uploads/media/' . ltrim($coverName, '/'));

        $rawDescription = $property->description_en ?? $property->description_km ?? 'No description available.';
        $cleanDescription = \Illuminate\Support\Str::limit(strip_tags($rawDescription), 800, '...');

        $currency = $settings->currency_symbol ?? '$';
        $formattedPrice = number_format($property->price, 2);

        $mapText = ($property->latitude && $property->longitude)
            ? "<a href='https://www.google.com/maps?q={$property->latitude},{$property->longitude}'>Open location on Google Maps</a>"
            : "N/A";

        $caption = $cleanDescription . "\n\n\n"
                . "💰 <b>Price:</b> " . $currency . " " . $formattedPrice . "\n"
                . "📞 <b>Contact:</b> " . ($property->contact ?? 'N/A') . "\n"
                . "👁️ <b>View Details:</b> " . $link . "\n\n"
                . "📍 $mapText \n "  ;

        $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendPhoto", [
            'chat_id'    => $bot->chat_id,
            'photo'      => $imageUrl,
            'caption'    => $caption,
            'parse_mode' => 'HTML',
        ]);

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Property details sent to Telegram!');
        }
        $body = $response->json();
        $msg  = $body['description'] ?? $response->body();
        return redirect()->back()->with('error', 'Telegram error: ' . $msg);
    }


    public function sendToFacebook($propertyId, $type = 'property')
    {
        $settings = Setting::first();
        $user = auth()->user();
        $subscription = Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();
        if (empty($subscription)) {
            return redirect()
                ->route('user.membership')
                ->with('error', 'No Active Subscription Found. Please Subscribe a Plan to Continue.');
        }
        if ($type == 'property') {
            $property = Property::findOrFail($propertyId);
            $link = route('main.view-property', $property->slug);
        } else {
            $property = OtherRental::findOrFail($propertyId);
            $link = route('main.view-rental', $property->slug);
        }
        if ($property->user_type == 'user' && $property->user_id == auth()->user()->id) {
            $text = $property->title_en . " Check Details: " . $link;
            $facebookUrl = 'https://www.facebook.com/sharer/sharer.php?u='
                . urlencode($link)
                . '&quote=' . urlencode($text);
            return redirect()->away($facebookUrl);
        } else {
            return redirect()->back()->with('error', 'Oops! something went wrong try again');
        }
    }
    public function shareOnFacebook($propertyId, $type = 'property')
    {
        return $this->sendToFacebook($propertyId, $type);
    }

    public function dashboard(Request $request){
        $user = auth()->user(); 
        $properties = Property::where('user_id',$user->id)->where('user_type','user')->get();
        $settings = Setting::first();
        $ipAddress = $request->ip();

        $wishlists = Wishlist::with('property')
            ->when($user, function ($query) use ($user) {
                return $query->where('user_id', $user->id);
            }, function ($query) use ($ipAddress) {
                return $query->where('ip_address', $ipAddress);
            })
            ->get();
        return view('user.dashboard',compact('properties','wishlists'));
    }
    public function manageRentals(){
        $settings = Setting::find(1);
        $properties = Property::where('user_type','user')->where('user_id',auth()->user()->id)->orderBy('id','desc')->get();
        return view('user.properties',compact('properties','settings'));
    }
    public function deleteFile(Request $request){
        $propertyId = $request->input('property_id');
        $fileName = $request->input('file_name');

        $property = Property::findOrFail($propertyId);
        if($property->user_type =='user' && $property->user_id == auth()->user()->id){
            $gallery = json_decode($property->gallery, true);

            if (in_array($fileName, $gallery)) {
                $filePath = public_path('uploads/media/' . $fileName);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }

                // Update the gallery in the database
                $updatedGallery = array_diff($gallery, [$fileName]);
                $property->gallery = json_encode($updatedGallery);
                $property->save();

                return response()->json(['success' => true, 'message' => 'File deleted.']);
            }
        }

        return response()->json(['success' => false, 'message' => 'File not found or unauthorized.']);
    }

    // public function editRental(Property $property){
    //     if($property->user_type =='user' && $property->user_id == auth()->user()->id){
    //         $aminites = Aminity::where('status','active')->get();
    //         $property_types = Property_Type::where('status','active')->get();
    //         $contract_types = Contract_Type::where('status','active')->get();
    //         $settings = Setting::find(1);
    //         $provinces = Province::all();
    //         $districts = District::where('province_code',$property->province)->get();
    //         $communes = Commune::where('district_code',$property->district)->get();
    //         $villages = Village::where('commune_code',$property->commune);
    //         $type = Property_Type::findorfail($property->property_type);
    //         return view('user.edit-rental',compact('property','aminites','property_types','contract_types','settings','provinces','districts','communes','villages','type'));
    //     }else{
    //         return redirect()->back()->with('error','Access Denied');
    //     }
    // }
    public function editRental(Property $property)
    {
        if ($property->user_type == 'user' && $property->user_id == auth()->user()->id) {

            $type = Property_Type::findOrFail($property->property_type);

            // ✅ ONLY amenities allowed for this property type
            $aminites = Aminity::where('status', 'active')
                ->whereJsonContains('property_type', (string) $type->id)
                ->get();

            $property_types = Property_Type::where('status', 'active')->get();
            $contract_types = Contract_Type::where('status', 'active')->get();
            $settings = Setting::find(1);

            $provinces = Province::all();
            $districts = District::where('province_code', $property->province)->get();
            $communes  = Commune::where('district_code', $property->district)->get();

            // ✅ you forgot ->get() here
            $villages  = Village::where('commune_code', $property->commune)->get();

            return view('user.edit-rental', compact(
                'property','aminites','property_types','contract_types','settings',
                'provinces','districts','communes','villages','type'
            ));
        }

        return redirect()->back()->with('error', 'Access Denied');
    }
    public function updateRental(Request $request){
        $rules = [
            'rental' => 'required',
            'title' => 'required',
            'description' => 'nullable',
            'property_type' => 'required',
            'contact' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'province' => 'required',
            'district' => 'required',
            'commune' => 'required',
            'address' => 'required',
        ];
        if (!$request->has('variation_data')) {
            $rules['price'] = 'required';
        }

        $request->validate($rules);

        $property = Property::findOrFail($request->rental);
        $info = [];
        $utilities = [];
        $others = [];
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'info_')) {
                $info[Str::after($key, 'info_')] = $value;
            } elseif (str_starts_with($key, 'utilities_')) {
                $utilities[Str::after($key, 'utilities_')] = $value;
            } elseif (str_starts_with($key, 'others_')) {
                $others[Str::after($key, 'others_')] = $value;
            }
        }

        if($property->user_type =='user' && $property->user_id == auth()->user()->id){
            // $property->title = $request->title;
            $property->title_en = $request->title;
            $property->title_km = $request->title;
            // $property->description = $request->description;
            $property->description_en = $request->description;
            $property->description_km = $request->description;
            $property->property_type = $request->property_type;

            if ($request->has('variation_data')){
                $property->price = $request->variations_price_1;
                $property->variations = $request->variation_data;
            }else{
                $property->price = $request->price;
            }

            $property->contact = $request->contact;
            $property->latitude = $request->latitude;
            $property->longitude = $request->longitude;

            $property->province = $request->province;
            $property->district = $request->district;
            $property->commune = $request->commune;
            $property->street = $request->street; 
            $property->home = $request->home;
            if(!empty($request->village)){
                $property->village = $request->village;
            }
            $property->address = $request->address;

            if($request->has('amenities')){
                $property->amenities = json_encode($request->amenities);
            }
            if(!empty($info)){
                $property->info = json_encode($info);
            }
            if(!empty($utilities)){
                $property->utilities = json_encode($utilities);
            }
            if(!empty($others)){
                $property->others = json_encode($others);
            }
            if($request->has('gallery')){
                if(!empty($property->gallery)){
                    $media = json_decode($property->gallery);
                }else{
                    $media = [];
                }
                for ($i = 0; $i < count($request->gallery); $i++) {
                    $image = $request->file('gallery')[$i];

                    if ($image) {
                        $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
                        $destinationPath = 'uploads/media';
                        $image->move($destinationPath, $name);
                        array_push($media, $name);
                    }
                }
                $gallery  = json_encode($media);
                $property->gallery = $gallery;
            }
            if ($request->has('cover_image') && !empty($request->cover_image)) {
                $property->thumbnail = $request->cover_image;
            }
            $property->update();
            // return redirect()->back()->with('success','Success, Property Updated Successfully.');
            return redirect('/user/manage-rentals')
                ->with('success','Success, Property Updated Successfully.');
        }else{
            return redirect()->back()->with('error','Access Denied.');
        }
    }
    public function postRental(){
        $user = auth()->user(); 
        $activeSubscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
        if(!empty($activeSubscription)){
            $property_types = Property_Type::where('status','active')->get();
            $settings = Setting::find(1);
            return view('user.type',compact('property_types','settings'));
        }else{
            return redirect()->route('user.membership');
        }
    }
    // public function postNewRental(Property_Type $type){
    //     $user = auth()->user(); 
    //     $activeSubscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
    //     if(!empty($activeSubscription)){
    //         $aminites = Aminity::where('status','active')->get();
    //         $property_types = Property_Type::where('status','active')->get();
    //         $contract_types = Contract_Type::where('status','active')->get();
    //         $provinces = Province::all();
    //         $settings = Setting::find(1);
    //     	return view('user.post-rental',compact('aminites','property_types','contract_types','settings','provinces','type'));
    //     }else{
    //         return redirect()->route('user.membership');
    //     }
    // }
    public function postNewRental(Property_Type $type){
        $user = auth()->user(); 
        $activeSubscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
        if(!empty($activeSubscription)){
            $aminites = Aminity::where('status','active')
                                ->whereJsonContains('property_type', (string)$type->id)
                                ->get();
            $property_types = Property_Type::where('status','active')->get();
            $contract_types = Contract_Type::where('status','active')->get();
            $provinces = Province::all();
            $settings = Setting::find(1);
            return view('user.post-rental', compact('aminites','property_types','contract_types','settings','provinces','type'));
        }else{
            return redirect()->route('user.membership');
        }
    }
    public function submitRental(Request $request){
        $user = auth()->user(); 
        $activeSubscription = \App\Models\Subscription::where('user_id',$user->id)->where('status','active')->first();
        $settings = Setting::find(1);

        if(!empty($activeSubscription)){

            $rules = [
                'title' => 'required',
                'description' => 'nullable',
                'property_type' => 'required',
                'contact' => 'required',
                'gallery' => 'required',
                'latitude' => 'required',
                'longitude' => 'required',
                'province' => 'required',
                'district' => 'required',
                'commune' => 'required',
                'address' => 'required',
            ];

            if (!$request->has('variation_data')) {
                $rules['price'] = 'required';
            }

            $request->validate($rules);

            $info = [];
            $utilities = [];
            $others = [];

            foreach ($request->all() as $key => $value) {
                if (str_starts_with($key, 'info_')) {
                    $info[Str::after($key, 'info_')] = $value;
                } elseif (str_starts_with($key, 'utilities_')) {
                    $utilities[Str::after($key, 'utilities_')] = $value;
                } elseif (str_starts_with($key, 'others_')) {
                    $others[Str::after($key, 'others_')] = $value;
                }
            }

            $property = new Property();
            $property->user_id = auth()->user()->id;

            $slug = Str::slug($request->title);
            if (empty($slug)) {
                $slug = preg_replace('/\s+/', '-', trim($request->title));
                $slug = preg_replace('/[^\p{L}\p{N}\-]+/u', '', $slug);
            }

            $originalSlug = $slug;
            $count = 1;
            while (Property::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
            $property->slug = $slug;

            $property->title_en = $request->title;
            $property->title_km = $request->title;
            $property->description_en = $request->description;
            $property->description_km = $request->description;
            $property->user_type = 'user';
            $property->status = $settings && $settings->verified_properties_only == 'yes' ? 'pending' : 'verified';
            $property->property_type = $request->property_type;

            if ($request->has('variation_data')){
                if($request->filled('variations_price_1')){
                    $property->price = $request->variations_price_1;
                } else {
                    $vData = json_decode($request->variation_data, true);
                    $property->price = (isset($vData[0]['price']) && !empty($vData[0]['price'])) ? $vData[0]['price'] : 0;
                }
                $property->variations = $request->variation_data;
            } else {
                $property->price = $request->filled('price') ? $request->price : 0;
            }

            $property->contact = $request->contact;
            $property->latitude = $request->latitude;
            $property->longitude = $request->longitude;
            $property->province = $request->province;
            $property->district = $request->district;
            $property->commune = $request->commune;
            $property->street = $request->street; 
            $property->home   = $request->home;
            if(!empty($request->village)){
                $property->village = $request->village;
            }
            $property->address = $request->address;

            if($request->has('amenities')){
                $property->amenities = json_encode($request->amenities);
            }

            if(!empty($info)){ $property->info = json_encode($info); }
            if(!empty($utilities)){ $property->utilities = json_encode($utilities); }
            if(!empty($others)){ $property->others = json_encode($others); }

            // ✅ COMPRESS + RESIZE IMAGES + KEEP COVER LOGIC
            if($request->hasFile('gallery')){
                $media = [];
                $thumbnail = null;

                // Cover is the ORIGINAL client filename from your hidden input
                $selectedCoverClientName = $request->cover_image;

                // Settings
                $maxWidth = 1920;     // resize if bigger
                $quality  = 75;       // JPG quality (60-80 typical)

                $manager = new ImageManager(new Driver());

                $destinationPath = public_path('uploads/media');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                foreach ($request->file('gallery') as $image) {
                    if (!$image) continue;

                    $originalName = $image->getClientOriginalName();

                    // Always output as JPG for best compression
                    $name = "Media-" . Str::uuid()->toString() . ".jpg";
                    $fullPath = $destinationPath . DIRECTORY_SEPARATOR . $name;

                    // Read -> resize -> encode (re-encoding removes metadata)
                    $img = $manager->read($image->getRealPath());

                    if ($img->width() > $maxWidth) {
                        $img->scale(width: $maxWidth);
                    }

                    $img->toJpeg($quality)->save($fullPath);

                    $media[] = $name;

                    // Map cover selection: originalName === request cover_image
                    if (!empty($selectedCoverClientName) && $selectedCoverClientName === $originalName) {
                        $thumbnail = $name;
                    }
                }

                $property->gallery = json_encode($media);
                $property->thumbnail = $thumbnail ? $thumbnail : ($media[0] ?? null);
            }

            $property->save();

            return redirect('/user/manage-rentals')
                ->with(
                    'success',
                    $property->status === 'pending'
                        ? 'Success, property added and is now pending admin verification.'
                        : 'Success, property added successfully.'
                );

        } else {
            return redirect()->route('user.membership');
        }
    }
    public function deleteRental(Request $request){
        $rental  = Property::findorfail($request->id);
        if($rental->user_type =='user' && $rental->user_id == auth()->user()->id){
            $gallery = json_decode($rental->gallery);
            foreach($gallery as $g){
                unlink(public_path('uploads/media/'.$g));
            }
            $rental->delete();
            return redirect()->back()->with('success','Rental Deleted Successfully.');
        }else{
            return redirect()->back()->with('error','Access Denied');
        }
    }

    public function manageOtherRentals(){
        $settings = Setting::find(1);
        $rentals = OtherRental::where('user_id', auth()->user()->id)
            ->where(function ($query) {
                $query->where('user_type', 'user')
                    ->orWhereNull('user_type');
            })
            ->orderBy('id','desc')
            ->get();
        return view('user.rentals',compact('rentals','settings'));
    }
    public function deleteRentalFile(Request $request){
        $rentalId = $request->input('property_id');
        $fileName = $request->input('file_name');
        $property = OtherRental::findorfail($rentalId);
        if($property->user_id == auth()->user()->id){
            $gallery = json_decode($property->gallery, true);

            if (in_array($fileName, $gallery)) {
                $filePath = public_path('uploads/media/' . $fileName);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }

                // Update the gallery in the database
                $updatedGallery = array_diff($gallery, [$fileName]);
                $property->gallery = json_encode($updatedGallery);
                $property->save();

                return response()->json(['success' => true, 'message' => 'File deleted.']);
            }
        }

        return response()->json(['success' => false, 'message' => 'File not found or unauthorized.']);
    }
    public function editOtherRental(OtherRental $rental){
        if($rental->user_id == auth()->user()->id){
            $rental_types = Rental_Type::where('status','active')->get();
            $settings = Setting::find(1);
            $provinces = Province::all();
            $districts = District::where('province_code',$rental->province)->get();
            $communes = Commune::where('district_code',$rental->district)->get();
            $villages = Village::where('commune_code',$rental->commune);
            $type = Rental_Type::findorfail($rental->type);
            $contract_types = Contract_Type::where('status','active')->get();
            return view('user.edit-other-rental',compact('rental','rental_types','settings','provinces','districts','communes','villages','type','contract_types'));
        }else{
            return redirect()->back()->with('error','Access Denied');
        }
    }
  public function updateOtherRental(Request $request){
        $request->validate([
            'rental' => 'required',
            'title_en' => 'required',
            'description_en' => 'nullable',
            'type' => 'required',
            'contact' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'province' => 'required',
            'district' => 'required',
            'commune' => 'required',
            'address' => 'required',
            'price' => 'required',
        ]);

        $rental = OtherRental::findorfail($request->rental);
        $info = [];
        $others = [];
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'info_')) {
                $info[Str::after($key, 'info_')] = $value;
            } elseif (str_starts_with($key, 'others_')) {
                $others[Str::after($key, 'others_')] = $value;
            }
        }

        if($rental->user_id == auth()->user()->id){
            $rental->title_en = $request->title_en;
            $rental->description_en = $request->description_en;
            $rental->title_km = $request->title_km;
            $rental->description_km = $request->description_km;
            $rental->type = $request->type;
            $rental->price = $request->price;
            $rental->contact = $request->contact;
            $rental->latitude = $request->latitude;
            $rental->longitude = $request->longitude;
            $rental->province = $request->province;
            $rental->district = $request->district;
            $rental->commune = $request->commune;
            $rental->street = $request->street;
            $rental->home   = $request->home;
            if(!empty($request->village)){
                $rental->village = $request->village;
            }
            $rental->address = $request->address;

            if(!empty($info)){
                $rental->info = json_encode($info);
            }
            if(!empty($others)){
                $rental->others = json_encode($others);
            }
            if($request->has('gallery')){
                if(!empty($rental->gallery)){
                    $media = json_decode($rental->gallery);
                }else{
                    $media = [];
                }
                for ($i = 0; $i < count($request->gallery); $i++) {
                    $image = $request->file('gallery')[$i];

                    if ($image) {
                        $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
                        $destinationPath = 'uploads/media';
                        $image->move($destinationPath, $name);
                        array_push($media, $name);
                    }
                }
                $gallery  = json_encode($media);
                $rental->gallery = $gallery;
            }
            if ($request->filled('cover_image')) {
                $rental->thumbnail = $request->cover_image;
            }
            $rental->update();
            // return redirect()->back()->with('success','Success, Rental Updated Successfully.');
            return redirect('/user/manage-other-rentals')
            ->with('success','Success, Rental Updated Successfully.');
        }else{
            return redirect()->back()->with('error','Access Denied.');
        }
    }
    public function postOtherRental(){
        $user = auth()->user(); 
        $activeSubscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
        if(!empty($activeSubscription)){
            $rental_types = Rental_Type::where('status','active')->get();
            $settings = Setting::find(1);
            return view('user.rental-type',compact('rental_types','settings'));
        }else{
            return redirect()->route('user.membership');
        }
    }
    public function postNewOtherRental(Rental_Type $type){
        $user = auth()->user(); 
        $activeSubscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
        if(!empty($activeSubscription)){
            $rental_types = Rental_Type::where('status','active')->get();
            $provinces = Province::all();
            $contract_types = Contract_Type::where('status','active')->get();
            $settings = Setting::find(1);
            return view('user.post-other-rental',compact('rental_types','settings','provinces','type','contract_types'));
        }else{
            return redirect()->route('user.membership');
        }
    }
    public function submitOtherRental(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'type' => 'required',
            'contact' => 'required',
            'gallery' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'province' => 'required',
            'district' => 'required',
            'commune' => 'required',
            'address' => 'required',
            'price' => 'required',
        ]);

        $user = auth()->user();
        $activeSubscription = Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();
        $settings = Setting::find(1);

        if (empty($activeSubscription)) {
            return redirect()->route('user.membership');
        }

        $info = [];
        $others = [];

        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'info_')) {
                $info[Str::after($key, 'info_')] = $value;
            } elseif (str_starts_with($key, 'others_')) {
                $others[Str::after($key, 'others_')] = $value;
            }
        }

        $rental = new OtherRental();
        $rental->user_id = $user->id;
        $rental->user_type = 'user';
        $rental->status = $settings && $settings->verified_properties_only == 'yes' ? 'pending' : 'verified';

        $slug = Str::slug($request->title);
        if (empty($slug)) {
            $slug = preg_replace('/\s+/', '-', trim($request->title));
            $slug = preg_replace('/[^\p{L}\p{N}\-]+/u', '', $slug);
        }

        $originalSlug = $slug;
        $count = 1;
        while (OtherRental::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $rental->slug = $slug;
        $rental->title_en = $request->title;
        $rental->title_km = $request->title;
        $rental->description_en = $request->description;
        $rental->description_km = $request->description;
        $rental->type = $request->type;
        $rental->price = $request->price;

        $rental->contact = $request->contact;
        $rental->latitude = $request->latitude;
        $rental->longitude = $request->longitude;
        $rental->province = $request->province;
        $rental->district = $request->district;
        $rental->commune = $request->commune;
        $rental->street = $request->street;
        $rental->home = $request->home;

        if (!empty($request->village)) {
            $rental->village = $request->village;
        }

        $rental->address = $request->address;

        if (!empty($info)) {
            $rental->info = json_encode($info);
        }
        if (!empty($others)) {
            $rental->others = json_encode($others);
        }

        // ✅ COMPRESS + RESIZE GALLERY + COVER BY INDEX
        if ($request->hasFile('gallery')) {
            $media = [];
            $files = $request->file('gallery');

            // You can tune these:
            $maxWidth = 1920; // 1280 for smaller
            $quality  = 75;   // 65 for smaller

            $manager = new ImageManager(new Driver());

            $destinationPath = public_path('uploads/media');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            foreach ($files as $image) {
                if (!$image) continue;

                // Always save as JPG (best compression)
                $name = "Media-" . Str::uuid()->toString() . ".jpg";
                $fullPath = $destinationPath . DIRECTORY_SEPARATOR . $name;

                $img = $manager->read($image->getRealPath());

                // Resize only if too large
                if ($img->width() > $maxWidth) {
                    $img->scale(width: $maxWidth);
                }

                // Compress + remove metadata by re-encoding
                $img->toJpeg($quality)->save($fullPath);

                $media[] = $name;
            }

            // Save gallery JSON
            $rental->gallery = json_encode($media);

            // Cover image by index (0,1,2...)
            $coverIndex = $request->input('cover_image');

            if ($coverIndex !== null && $coverIndex !== '' && isset($media[(int)$coverIndex])) {
                $rental->thumbnail = $media[(int)$coverIndex];
            } elseif (!empty($media)) {
                $rental->thumbnail = $media[0];
            }
        }

        $rental->save();

        return redirect('/user/manage-other-rentals')
            ->with(
                'success',
                $rental->status === 'pending'
                    ? 'Success, rental added and is now pending admin verification.'
                    : 'Success, rental added successfully.'
            );
    }    
    public function deleteOtherRental(Request $request){
        $rental  = OtherRental::findorfail($request->id);
        if($rental->user_id == auth()->user()->id){
            $gallery = json_decode($rental->gallery);
            foreach($gallery as $g){
                unlink(public_path('uploads/media/'.$g));
            }
            $rental->delete();
            return redirect()->back()->with('success','Rental Deleted Successfully.');
        }else{
            return redirect()->back()->with('error','Access Denied');
        }
    }

    public function addReview(Request $request){
        $request->validate([
            'property' => 'required',
            'type' => 'required',
            'score' => 'required',
            'comments' => 'required'
        ]);
        if($request->type == 'property'){
            $property = Property::findorfail($request->property);
            if($property->user_type == 'user' && $property->user_id != auth()->user()->id){
                $rating = Rating::where('type','property')->where('property_id',$request->property)->where('user_id',auth()->user()->id)->get();
                if(count($rating) == 0){
                    $review = new Rating();
                    $review->property_id = $request->property;
                    $review->type = 'property';
                    $review->user_id = auth()->user()->id;
                    $review->score = $request->score;
                    $review->comments = $request->comments;
                    if($request->has('gallery')){
                        $media = [];
                        for ($i = 0; $i < count($request->gallery); $i++) {
                            $image = $request->file('gallery')[$i];

                            if ($image) {
                                $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
                                $destinationPath = 'uploads/media';
                                $image->move($destinationPath, $name);
                                array_push($media, $name);
                            }
                        }
                        $gallery  = json_encode($media);
                        $review->gallery = $gallery;
                    }
                    $review->save();
                    return redirect()->back()->with('success','Review Added Successfully!');
                }else{
                    return redirect()->back()->with('error','Review Already Submitted.');
                }
            }else{
                return redirect()->back()->with('error','Cannot submit review on your own property.');
            }
        }else{
            $rental = OtherRental::findorfail($request->property);
            if($rental->user_id != auth()->user()->id){
                $rating = Rating::where('type','rental')->where('property_id',$request->property)->where('user_id',auth()->user()->id)->get();
                if(count($rating) == 0){
                    $review = new Rating();
                    $review->property_id = $request->property;
                    $review->type = 'rental';
                    $review->user_id = auth()->user()->id;
                    $review->score = $request->score;
                    $review->comments = $request->comments;
                    if($request->has('gallery')){
                        $media = [];
                        for ($i = 0; $i < count($request->gallery); $i++) {
                            $image = $request->file('gallery')[$i];

                            if ($image) {
                                $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
                                $destinationPath = 'uploads/media';
                                $image->move($destinationPath, $name);
                                array_push($media, $name);
                            }
                        }
                        $gallery  = json_encode($media);
                        $review->gallery = $gallery;
                    }
                    $review->save();
                    return redirect()->back()->with('success','Review Added Successfully!');
                }else{
                    return redirect()->back()->with('error','Review Already Submitted.');
                }
            }else{
                return redirect()->back()->with('error','Cannot submit review on your own Rental.');
            }
        }
    }
    public function editProfile(Request $request){
        $user = auth()->user();
        return view('user.edit-profile',compact('user'));
    }
    public function updateProfile(Request $request){
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'profile_Pic' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $user = Auth::user();
        $user->name = $request->name;
        $user->phone = $request->phone;
        if($request->has('profile_Pic')){
            $image = $request->file('profile_Pic');
            $file_name = "Prifle Pic-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("main/images/user/", $file_name);
            $user->profile_picture = $file_name;
        }
        if($request->has('password')){
            $user->password = Hash::make($request->password);
        }
        $user->update();
        return redirect()->back()->with('success','Success, Profile Updated.');


    }
    public function deleteProfilePicture(){
        $user = Auth::user();
        unlink("main/images/user/".$user->profile_picture);
        $user->profile_picture = null;
        $user->update();
        return redirect()->back()->with('success','Success, Profile Picture Deleted.');
    }
    public function logout(Request $request){
        // Invalidate the session
        Auth::logout();

        // Regenerate the session to prevent session fixation attacks
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect the user to the login page or home page
        return redirect()->route('main.home')->with('success', 'Success! User logged out successfully.');
    }
    public function viewDownloads(Request $request){
        $user = auth()->user();
        $subscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
        if(!empty($subscription)){
            $plan = Plan::findorfail($subscription->plan_id);
            if($plan->access_downloads == 'yes'){
                $downloads = Download::orderBy('id','desc')->get();
                return view('user.downloads',compact('downloads'));
            }else{
                return redirect()->route('user.membership')->with('error','Your Plan does not include access to downloads.');
            }
        }else{
            return redirect()->route('user.membership')->with('error','No Active Subscription Found. Please Subscribe a Plan to Continue.');
        }
    }
    public function viewAffiliates(Request $request){
        $user = auth()->user();
        $subscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
        if(!empty($subscription)){
            $plan = Plan::findorfail($subscription->plan_id);
            if($plan->access_downloads == 'yes'){
                $affiliates = Affiliate_Service::orderBy('id','desc')->get();
                return view('user.affiliates',compact('affiliates'));
            }else{
                return redirect()->route('user.membership')->with('error','Your Plan does not include access to afilaite services.');
            }
        }else{
            return redirect()->route('user.membership')->with('error','No Active Subscription Found. Please Subscribe a Plan to Continue.');
        }
    }
    // public function subscribePlan(Request $request){
    //     $plan = Plan::findorfail($request->plan);
    //     $period = $request->period;
    //     $type = $request->type;
    //     //check if the plan is active
    //     if($plan->status == 'active'){
    //         $settings = Setting::first();
    //         $user = auth()->user();

    //         //get price by period
    //         if($period == 'montlhy'){
    //             $price = $plan->monthly_price;
    //         }else{
    //             $price = $plan->yearly_price;
    //         }

    //         //Check Current Active Plan
    //         $activeSubscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
    //         if(!empty($activeSubscription)){
    //             $currentPlan = Plan::findorfail($activeSubscription->plan_id);
    //             if($period == 'montlhy'){
    //                 $current_price = $currentPlan->monthly_price;
    //             }else{
    //                 $current_price = $currentPlan->yearly_price;
    //             }
    //             if($current_price > $price){
    //                 return redirect()->back()->with('error','Downgrade not allowed.');
    //             }
    //         }
            
    //         //Trial Subscription
    //         $trial_period = $settings->trial_period;
    //         if($type == 'trial'){
    //             $existing_trial = Subscription::where('user_id',$user->id)->where('plan_id',$plan->id)->get();
    //             if (count($existing_trial) > 0) {
    //                 return redirect()->back()->with('error', 'Already used trial for this plan.');
    //             }else{
    //                 $prefix = 'Trx-'; 
    //                 $timestamp = date('YmdHis');
    //                 $random = bin2hex(random_bytes(2));
    //                 $subscription = new Subscription();
    //                 $subscription->hash = $prefix . $timestamp . $random;
    //                 $subscription->user_id = $user->id;
    //                 $subscription->subscribe_date = date('Y-m-d H:i:s');
    //                 $subscription->expiry_date = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s'). ' + '.$trial_period.' days'));
    //                 $subscription->plan_id = $plan->id;
    //                 $subscription->amount = $price;
    //                 $subscription->type = 'trial';
    //                 $subscription->status = 'inactive';
    //                 $subscription->save();
    //                 session(['subscription' => $subscription->hash ]);
    //                 return redirect()->route('user.success')->with('success','Trial Subscribed Successfully.');
    //             }
    //         }else{
    //             //Normal Subscription
    //             if($price == 0){
    //                 if(!empty($activeSubscription)){
    //                     $currentPlan = Plan::findorfail($activeSubscription->plan_id);
    //                     if($period == 'montlhy'){
    //                         $current_price = $currentPlan->monthly_price;
    //                     }else{
    //                         $current_price = $currentPlan->yearly_price;
    //                     }
    //                     if($current_price > $price){
    //                         return redirect()->back()->with('error','Downgrade not allowed.');
    //                     }else{

    //                         $prefix = 'Trx-'; 
    //                         $timestamp = date('YmdHis');
    //                         $random = bin2hex(random_bytes(2));
    //                         $subscription = new Subscription();
    //                         $subscription->hash = $prefix . $timestamp . $random;
    //                         $subscription->user_id = $user->id;
    //                         $subscription->subscribe_date = date('Y-m-d H:i:s');
    //                         $subscription->expiry_date = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s'). ' + 30 days'));
    //                         $subscription->plan_id = $plan->id;
    //                         $subscription->amount = $price;
    //                         $subscription->type = 'subscription';
    //                         $subscription->status = 'inactive';
    //                         $subscription->save();
    //                         session(['subscription' => $subscription->hash ]);
    //                         return redirect()->route('user.success')->with('success','Plan Upgraded Successfully.');
    //                     }
    //                 }else{
    //                     $prefix = 'Trx-'; 
    //                     $timestamp = date('YmdHis');
    //                     $random = bin2hex(random_bytes(2));
    //                     $subscription = new Subscription();
    //                     $subscription->hash = $prefix . $timestamp . $random;
    //                     $subscription->user_id = $user->id;
    //                     $subscription->subscribe_date = date('Y-m-d H:i:s');
    //                     $subscription->expiry_date = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s'). ' + 30 days'));
    //                     $subscription->plan_id = $plan->id;
    //                     $subscription->amount = $price;
    //                     $subscription->type = 'subscription';
    //                     $subscription->status = 'inactive';
    //                     $subscription->save();
    //                     session(['subscription' => $subscription->hash ]);
    //                     return redirect()->route('user.success')->with('success','Plan Subscribed Successfully.');
    //                 }
    //             }else{
    //                 if(!empty($activeSubscription)){
    //                     $currentPlan = Plan::findorfail($activeSubscription->plan_id);
    //                     if($period == 'montlhy'){
    //                         $current_price = $currentPlan->monthly_price;
    //                     }else{
    //                         $current_price = $currentPlan->yearly_price;
    //                     }
    //                     if($current_price > $price){
    //                         return redirect()->back()->with('error','Downgrade not allowed.');
    //                     }
    //                 }
    //                 if($settings->default_gateway == 'stripe' && $settings->stripe_status == 'active'){
    //                     $payment = stripePayment(config('app.name')." Plan Subscription:","Payment for the Plan: ". $plan->{'title_'.app()->getLocale()},$price);
    //                     $subscription = new Subscription();
    //                     $subscription->hash = $payment->id;
    //                     $subscription->user_id = $user->id;
    //                     $subscription->subscribe_date = date('Y-m-d H:i:s');
    //                     $subscription->expiry_date = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s'). ' + 30 days'));
    //                     $subscription->plan_id = $plan->id;
    //                     $subscription->amount = $price;
    //                     $subscription->type = 'subscription';
    //                     $subscription->status = 'inactive';
    //                     $subscription->save();
    //                     session(['subscription' => $subscription->hash ]);
    //                     return redirect()->away($payment->url);
    //                 }else{
    //                     return redirect()->back()->with('error','Oops! something wnet wrong.');
    //                 }
    //             }
    //         }
    //     }else{
    //         return redirect()->back()->with('error','Oops! something wnet wrong.');
    //     }
    // }
    public function subscribePlan(Request $request){
        $plan = Plan::findorfail($request->plan);
        $period = $request->period;
        $type = $request->type;

        // Check if the plan is active
        if($plan->status == 'active'){
            $settings = Setting::first();
            $user = auth()->user();

            // --- FIX 1: Correct spelling from 'montlhy' to 'monthly' ---
            if($period == 'monthly'){ 
                $price = $plan->monthly_price;
                $days_validity = 30; // Set validity for monthly
            }else{
                $price = $plan->yearly_price;
                $days_validity = 365; // Set validity for yearly
            }

            $activeSubscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
            if(!empty($activeSubscription)){
                $currentPlan = Plan::findorfail($activeSubscription->plan_id);
                
                // --- FIX 2: Correct spelling here too ---
                if($period == 'monthly'){
                    $current_price = $currentPlan->monthly_price;
                }else{
                    $current_price = $currentPlan->yearly_price;
                }

                if($current_price > $price){
                    return redirect()->back()->with('error','Downgrade not allowed.');
                }
            }
            
            $trial_period = $settings->trial_period;
            
            // (The rest of your code remains the same, just keeping it clean)
            if($type == 'trial'){
                $existing_trial = Subscription::where('user_id',$user->id)->where('plan_id',$plan->id)->get();
                if (count($existing_trial) > 0) {
                    return redirect()->back()->with('error', 'Already used trial for this plan.');
                }else{
                    $prefix = 'Trx-'; 
                    $timestamp = date('YmdHis');
                    $random = bin2hex(random_bytes(2));
                    $subscription = new Subscription();
                    $subscription->hash = $prefix . $timestamp . $random;
                    $subscription->user_id = $user->id;
                    $subscription->subscribe_date = now(); // Recommendation: Use now() for better timezone support
                    $subscription->expiry_date = now()->addDays($trial_period);
                    $subscription->plan_id = $plan->id;
                    $subscription->amount = $price;
                    $subscription->type = 'trial';
                    $subscription->status = 'inactive';
                    $subscription->save();
                    session(['subscription' => $subscription->hash ]);
                    return redirect()->route('user.success')->with('success','Trial Subscribed Successfully.');
                }
            }else{
                
                $expiry_date_calculated = now()->addDays($days_validity);

                if($price == 0){
                    $prefix = 'Trx-'; 
                    $timestamp = date('YmdHis');
                    $random = bin2hex(random_bytes(2));
                    $subscription = new Subscription();
                    $subscription->hash = $prefix . $timestamp . $random;
                    $subscription->user_id = $user->id;
                    $subscription->subscribe_date = now();
                    $subscription->expiry_date = $expiry_date_calculated; 
                    $subscription->plan_id = $plan->id;
                    $subscription->amount = $price;
                    $subscription->type = 'subscription';
                    $subscription->status = 'inactive';
                    $subscription->save();
                    session(['subscription' => $subscription->hash ]);
                    return redirect()->route('user.success')->with('success','Plan Subscribed Successfully.');
                    
                }else{
                    if($settings->default_gateway == 'stripe' && $settings->stripe_status == 'active'){
                        
                        // You can customize the name here if needed
                        $paymentName = config('app.name') . " Plan Subscription"; 
                        $paymentDesc = "Payment for: " . $plan->{'title_'.app()->getLocale()};

                        $payment = stripePayment($paymentName, $paymentDesc, $price);
                        
                        $subscription = new Subscription();
                        $subscription->hash = $payment->id;
                        $subscription->user_id = $user->id;
                        $subscription->subscribe_date = now();
                        $subscription->expiry_date = $expiry_date_calculated;
                        $subscription->plan_id = $plan->id;
                        $subscription->amount = $price;
                        $subscription->type = 'subscription';
                        $subscription->status = 'inactive';
                        $subscription->save();
                        session(['subscription' => $subscription->hash ]);
                        return redirect()->away($payment->url);
                    }else{
                        return redirect()->back()->with('error','Oops! something went wrong.');
                    }
                }
            }
        }else{
            return redirect()->back()->with('error','Oops! something went wrong.');
        }
    }
    public function manualPayment($plan_id, $price){
        $plan = \App\Models\Plan::findorfail($plan_id);
        return view('user.manual_qr', compact('plan', 'price'));
    }

    public function manualSubmit(Request $request)
    {
        $request->validate([
            'payment_slip' => 'required|image|max:5120',
            'plan_id'      => 'required',
            'amount'       => 'required',
        ]);
        $filename = null;
        if ($request->hasFile('payment_slip')) {
            $file = $request->file('payment_slip');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/payment_slips'), $filename);
        }
        $newHash = 'cs_qr_payment_' . \Illuminate\Support\Str::random(40);
        $plan = \App\Models\Plan::find($request->plan_id);
        $expiryDate = now()->addMonth(); 
        if ($plan && (float)$request->amount >= (float)$plan->yearly_price) {
            $expiryDate = now()->addYear();
        }
        DB::table('payments')->insert([
            'user_id'       => auth()->id(),
            'plan_id'       => $request->plan_id,
            'amount'        => $request->amount,
            'payment_proof' => $filename,
            'status'        => 'pending',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
        DB::table('subscriptions')->insert([
            'hash'           => $newHash, 
            'user_id'        => auth()->id(),
            'plan_id'        => $request->plan_id,
            'subscribe_date' => now(),
            'expiry_date'    => $expiryDate, 
            'type'           => 'subscription',
            'amount'         => $request->amount,
            'status'         => 'pending',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
        session(['subscription' => $newHash]);
        $admins = \App\Models\User::where('role', 'admin')->get();
        if ($admins->count() > 0) {
            $msg = 'New Payment: $' . $request->amount . ' from ' . auth()->user()->name;
            $link = url('/admin/dashboard'); 
        }
        return redirect()->route('user.my-subscriptions')
            ->with('show_payment_message', true);
    }

    public function success(Request $request){
        $hash = Session::get('subscription');
        if(!empty($hash)){
            $subscription = Subscription::where('hash',$hash)->first();
            $subscription->status = 'active';
            $subscription->update();
            if($subscription->type == 'subscription'){
                return redirect()->route('user.dashboard')->with('success','Plan Subscribed Successfully.');
            }else{
                 return redirect()->route('user.dashboard')->with('success','Trial Subscribed Successfully.');
            }
        }else{
            return redirect()->back()->with('error','Oops! something went wrong.');
        }
    }
    public function failed(Request $request){
        $hash = Session::get('subscription');
        if(!empty($hash)){
            $subscription = Subscription::where('hash',$hash)->first();
            $subscription->status = 'failed';
            $subscription->update();
            return redirect()->route('user.dashboard')->with('error','Oops! Plan Subscription failed.');
        }else{
            return redirect()->back()->with('error','Oops! something went wrong.');
        }
    }
    public function membership(){
        $user = auth()->user();
        $subscription = Subscription::where('user_id',$user->id)->where('status','active')->first();
        $plans = Plan::where('status','active')->get();
        $trialPlan = Plan::where('enable_trial','yes')->orderBy('id','desc')->limit(1)->first();
        if(!empty($subscription)){
            $currentPlan = Plan::findorfail($subscription->plan_id);

            $otherPlan = Plan::where('id','!=',$currentPlan->id)->orderBy('id','desc')->limit(1)->first();
        }else{
            $currentPlan = null;
            $otherPlan = null;
        }
        $settings = Setting::first();
        return view('user.membership',compact('user','subscription','plans','settings','trialPlan','currentPlan'));
    }
    public function mySubscriptions(Request $request){
        $user = auth()->user();
        $subscriptions = Subscription::where('user_id',$user->id)->orderBy('id','desc')->get();
        $settings = Setting::first();
        return view('user.my-subscriptions',compact('subscriptions','settings'));
    }
    public function viewNotifications($id){
        $notification = auth()->user()->notifications()->findOrFail($id);

        $notification->markAsRead();

        return redirect($notification->data['url'] ?? '/');
    }
    public function viewAppointments(){
        $user = auth()->user();
        $my_properties = Property::where('user_type','user')->where('user_id',$user->id)->pluck('id');
        $appointments = Appointment::whereIn('property_id',$my_properties)->get();
        $settings = Setting::find(1);
        return view('user.appointments',compact('appointments','settings'));
    
    }
    

}
