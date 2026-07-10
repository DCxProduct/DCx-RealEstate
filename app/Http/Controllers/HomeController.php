<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\OtherRental;
use App\Models\Setting;
use App\Models\User;
use App\Models\Rating;
use App\Models\Wishlist;
use App\Models\Affiliate_Service;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Page;
use App\Models\Province;
use App\Models\District;
use App\Models\Commune;
use App\Models\Village;
use App\Models\Property_Type;
use App\Models\Rental_Type;
use App\Models\Testimonial;
use App\Models\Appointment;
use App\Models\Admin;
use Illuminate\Support\Facades\Http;

use Session;
use DB;
use Auth;
use Carbon\Carbon;

class HomeController extends Controller
{
   public function index() {
    $settings = Setting::find(1);
    $featured_properties = Property::where('user_type', 'admin');
    $featureVillasQuery = Property::where('user_type', 'admin')
        ->with(['province', 'district', 'commune']);

    if ($settings->verified_properties_only == 'yes') {
        $featured_properties = $featured_properties->where('status','verified');
        $featureVillasQuery = $featureVillasQuery->where('status','verified');
    }

    $limited_offers = clone $featured_properties;
    $featured_properties = $featured_properties->orderBy('id','desc')->paginate(20);
    $limited_offers = $limited_offers->inRandomOrder()->limit(3)->get();
    $featureVillas = (clone $featureVillasQuery)
        ->where('is_featured', 'yes')
        ->orderBy('id', 'desc')
        ->limit(15)
        ->get();

    if ($featureVillas->isEmpty()) {
        $featureVillas = $featureVillasQuery
            ->orderBy('id', 'desc')
            ->limit(15)
            ->get();
    }
    $districts = Property::where('user_type', 'admin')->distinct()->pluck('province');

    if (app()->getLocale() == 'en') {
        $districts_name = DB::table('properties')
            ->join('communes', 'communes.code', '=', 'properties.commune')
            ->join('districts', 'districts.code', '=', 'properties.district')
            ->join('provinces', 'provinces.code', '=', 'properties.province')
            ->where('properties.user_type', 'admin')
            ->select(DB::raw("CONCAT(communes.name_en, ', ', districts.name_en, ', ', provinces.name_en) AS location"))
            ->distinct()
            ->pluck('location');
    } else {
        $districts_name = DB::table('properties')
            ->join('communes', 'communes.code', '=', 'properties.commune')
            ->join('districts', 'districts.code', '=', 'properties.district')
            ->join('provinces', 'provinces.code', '=', 'properties.province')
            ->where('properties.user_type', 'admin')
            ->select(DB::raw("CONCAT(communes.name_km, ', ', districts.name_km, ', ', provinces.name_km) AS location"))
            ->distinct()
            ->pluck('location');
    }

    // ✅ Fixed line here
    $types = Property::where('user_type', 'admin')
        ->select('property_type')
        ->groupBy('property_type')
        ->orderByRaw('MAX(id) DESC')
        ->limit(20)
        ->pluck('property_type');

    $testimonials = Testimonial::all();
    $rentals = OtherRental::where('user_type', 'admin')->orderBy('id','desc')->limit(20)->get();
    $affiliates = Affiliate_Service::orderBy('id','desc')->get();
    $plans = Plan::where('status','active')->get();

    return view('main.home', compact(
        'featured_properties','settings','districts','limited_offers',
        'affiliates','plans','rentals','districts_name','types','testimonials','featureVillas'
    ));
}

    public function about(){
        $page = Page::findOrFail(1);
        $content = $page->{'description_'.app()->getLocale()};
        return view('main.about',compact('content'));
    }
    public function contact(){
        $page = Page::findOrFail(2);
        $content = $page->{'description_'.app()->getLocale()};
        return view('main.contact',compact('content'));
    }
    public function terms(){
        $page = Page::findOrFail(3);
        $content = $page->{'description_'.app()->getLocale()};
        return view('main.terms',compact('content'));
    }
    public function privacyPolicy(){
        $page = Page::findOrFail(4);
        $content = $page->{'description_'.app()->getLocale()};
        return view('main.privacy-policy',compact('content'));
    }
    public function properties(){
        $settings = Setting::find(1);
        $propertiesPerPage = 9;
        $properties = Property::query();
        if($settings->verified_properties_only == 'yes'){
            $properties = $properties->where('status','verified');
        }
        $properties = $properties->orderBy('id','desc')->paginate($propertiesPerPage);
        $propertyTypeDistribution = $this->buildPropertyTypeDistribution($settings);
        if(app()->getLocale() == 'en'){
            $provinces = Province::all()->pluck('name_en')->toArray();
            $districts = District::all()->pluck('name_en')->toArray();
            $communes = Commune::all()->pluck('name_en')->toArray();
            $villages = Village::all()->pluck('name_en')->toArray();
        }else{
            $provinces = Province::all()->pluck('name_km')->toArray();
            $districts = District::all()->pluck('name_km')->toArray();
            $communes = Commune::all()->pluck('name_km')->toArray();
            $villages = Village::all()->pluck('name_km')->toArray();
        }
        $titles_en = Property::all()->pluck('title_en')->toArray();
        $titles_km = Property::all()->pluck('title_km')->toArray();
        $suggestions = json_encode(array_merge($provinces,$districts,$communes,$villages,$titles_en,$titles_km));

        $viewMode = Session::get('view-mode', 'grid'); // default to grid
        $mapVisible = Session::get('map-visible', false); // default to no map

        if ($viewMode === 'list') {
            if ($mapVisible) {
                return view('main.properties-map', compact('properties','suggestions','settings', 'propertyTypeDistribution'));
            } else {
                return view('main.properties-rental', compact('properties','suggestions','settings', 'propertyTypeDistribution'));
            }
        } else { // grid
            if ($mapVisible) {
                return view('main.properties-map-grid', compact('properties','suggestions','settings', 'propertyTypeDistribution'));
            } else {
                return view('main.properties-rental', compact('properties','suggestions','settings', 'propertyTypeDistribution'));
            }
        }
        
        /*if(Session::has('grid-display')){
            $display = Session::get('grid-display');
            if($display == 'true'){
                return view('main.properties-grid',compact('properties','suggestions','settings'));
            }else{
                return view('main.properties',compact('properties','suggestions','settings'));
            }
        }else{
            return view('main.properties-grid',compact('properties','suggestions','settings'));
        }*/
    }
    public function searchQuery(Request $request){
        return $this->searchProperties($request);
    }
    public function searchProperties(Request $request){
        $settings = Setting::find(1);
        $propertiesPerPage = 9;
        $sort = '';
        $keyword = $request->keyword ?? '';
        $type = $request->type ?? '';
        $pr = $request->province ?? '';
        $location = $request->location ?? '';
        $priceRange = $request->price_range ?? '';
        $bedrooms = $request->bedrooms ?? '';
        $bathrooms = $request->bathrooms ?? '';
        $minSize = $request->min_size ?? '';
        $maxSize = $request->max_size ?? '';
        $amenities = collect($request->amenities ?? [])->filter()->values()->all();
        
        $properties = Property::query()->with(['province', 'district', 'commune', 'village']);
        $propertyTypeBaseQuery = Property::query();

        $this->applyPropertyDirectoryFilters($properties, $settings, [
            'keyword' => $keyword,
            'province' => $pr,
            'location' => $location,
            'price_range' => $priceRange,
            'bedrooms' => $bedrooms,
            'bathrooms' => $bathrooms,
            'min_size' => $minSize,
            'max_size' => $maxSize,
            'amenities' => $amenities,
        ]);
        $this->applyPropertyDirectoryFilters($propertyTypeBaseQuery, $settings, [
            'keyword' => $keyword,
            'province' => $pr,
            'location' => $location,
            'price_range' => $priceRange,
            'bedrooms' => $bedrooms,
            'bathrooms' => $bathrooms,
            'min_size' => $minSize,
            'max_size' => $maxSize,
            'amenities' => $amenities,
        ]);

        if (!empty($type)) {
            $properties->where('property_type', $type);
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'new':
                    $properties->orderBy('id', 'desc');
                    $sort = 'new';
                    break;
                case 'lth':
                    $properties->orderBy('price')->orderBy('id', 'desc');
                    $sort = 'lth';
                    break;
                case 'htl':
                    $properties->orderBy('price', 'desc')->orderBy('id', 'desc');
                    $sort = 'htl';
                    break;
            }
        } else {
            $properties->orderBy('id', 'desc');
            $sort = 'new';
        }

        // $properties = $properties->paginate($settings->per_page_results)
        $properties = $properties->paginate($propertiesPerPage)
            ->appends($request->except('page'));
        $propertyTypeDistribution = $this->buildPropertyTypeDistribution($settings, $propertyTypeBaseQuery, $type);

        // Unique cities for the search UI
        if(app()->getLocale() == 'en'){
            $provinces = Province::all()->pluck('name_en')->toArray();
            $districts = District::all()->pluck('name_en')->toArray();
            $communes = Commune::all()->pluck('name_en')->toArray();
            $villages = Village::all()->pluck('name_en')->toArray();
        }else{
            $provinces = Province::all()->pluck('name_km')->toArray();
            $districts = District::all()->pluck('name_km')->toArray();
            $communes = Commune::all()->pluck('name_km')->toArray();
            $villages = Village::all()->pluck('name_km')->toArray();
        }

        $titles_en = Property::all()->pluck('title_en')->toArray();
        $titles_km = Property::all()->pluck('title_km')->toArray();
        $suggestions = json_encode(array_merge($provinces,$districts,$communes,$villages,$titles_en,$titles_km));

        // Render view based on display preference
        $viewMode = Session::get('view-mode', 'grid'); // default to grid
        $mapVisible = Session::get('map-visible', false); // default to no map

        if ($viewMode === 'list') {
            if ($mapVisible) {
                return view('main.properties-map', compact('properties', 'suggestions', 'settings', 'sort', 'keyword','type','location','amenities','pr','priceRange','bedrooms','bathrooms','minSize','maxSize', 'propertyTypeDistribution'));
            } else {
                return view('main.properties-rental', compact('properties', 'suggestions', 'settings', 'sort', 'keyword','type','location','amenities','pr','priceRange','bedrooms','bathrooms','minSize','maxSize', 'propertyTypeDistribution'));
            }
        } else { // grid
            if ($mapVisible) {
                return view('main.properties-map-grid', compact('properties', 'suggestions', 'settings', 'sort', 'keyword','type','location','amenities','pr','priceRange','bedrooms','bathrooms','minSize','maxSize', 'propertyTypeDistribution'));
            } else {
                return view('main.properties-rental', compact('properties', 'suggestions', 'settings', 'sort', 'keyword','type','location','amenities','pr','priceRange','bedrooms','bathrooms','minSize','maxSize', 'propertyTypeDistribution'));
            }
        }
        /*if (Session::has('grid-display') && Session::get('grid-display') === 'false') {
            return view('main.properties', compact('properties', 'suggestions', 'settings', 'sort', 'keyword','type','location','amenities','pr'));
        } else {
            return view('main.properties-grid', compact('properties', 'suggestions', 'settings', 'sort', 'keyword','type','location','amenities','pr'));
        }*/
    }
    public function Rentals(){
        $settings = Setting::find(1);
        $rentalsPerPage = 8;
        $popularOnly = $this->hasPopularOtherRentals($settings);
        $rentals = OtherRental::query();

        if ($popularOnly) {
            $rentals->where('is_featured', 'yes');
        }

        if($settings->verified_properties_only == 'yes'){
            $rentals = $rentals->where('status','verified');
        }
        $rentals = $rentals->orderBy('id','desc')->paginate($rentalsPerPage);
        $rentalTypeDistribution = $this->buildRentalTypeDistribution($settings, $popularOnly ? OtherRental::query()->where('is_featured', 'yes') : null);
        if(app()->getLocale() == 'en'){
            $provinces = Province::all()->pluck('name_en')->toArray();
            $districts = District::all()->pluck('name_en')->toArray();
            $communes = Commune::all()->pluck('name_en')->toArray();
            $villages = Village::all()->pluck('name_en')->toArray();
        }else{
            $provinces = Province::all()->pluck('name_km')->toArray();
            $districts = District::all()->pluck('name_km')->toArray();
            $communes = Commune::all()->pluck('name_km')->toArray();
            $villages = Village::all()->pluck('name_km')->toArray();
        }
        $titles_en = OtherRental::all()->pluck('title_en')->toArray();
        $titles_km = OtherRental::all()->pluck('title_km')->toArray();
        $suggestions = json_encode(array_merge($provinces,$districts,$communes,$villages,$titles_en,$titles_km));

        $viewMode = Session::get('view-mode', 'grid');

        if ($viewMode === 'list') {
            return view('main.rentals', compact('rentals','suggestions','settings', 'rentalTypeDistribution', 'popularOnly'));
        }

        return view('main.rentals-grid', compact('rentals','suggestions','settings', 'rentalTypeDistribution', 'popularOnly'));
    }
    public function searchRentalsQuery(Request $request){
        return $this->searchRentals($request);
    }
    public function searchRentals(Request $request){
        $settings = Setting::find(1);
        $rentalsPerPage = 8;
        $sort = '';
        $keyword = $request->keyword ?? '';
        $type = $request->type ?? '';
        $location = $request->location ?? '';
        $popularOnly = $request->input('popular_only') === 'yes'
            && empty($type)
            && empty($keyword)
            && empty($location)
            && $this->hasPopularOtherRentals($settings);
        
        $rentals = OtherRental::query()->with(['province', 'district', 'commune', 'village']);
        $rentalTypeBaseQuery = OtherRental::query();

        if ($popularOnly) {
            $rentals->where('is_featured', 'yes');
            $rentalTypeBaseQuery->where('is_featured', 'yes');
        }

        $this->applyRentalDirectoryFilters($rentals, $settings, $keyword, $location);
        $this->applyRentalDirectoryFilters($rentalTypeBaseQuery, $settings, $keyword, $location);

        if(!empty($type)){
            $rentals->where('type',$type);
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'new':
                    $rentals->orderBy('id', 'desc');
                    $sort = 'new';
                    break;
                case 'lth':
                    $rentals->orderBy('price')->orderBy('id', 'desc');
                    $sort = 'lth';
                    break;
                case 'htl':
                    $rentals->orderBy('price', 'desc')->orderBy('id', 'desc');
                    $sort = 'htl';
                    break;
            }
        } else {
            $rentals->orderBy('id', 'desc');
            $sort = 'new';
        }

        // Paginate
        $rentals = $rentals->paginate($rentalsPerPage)
            ->appends($request->except('page'));
        $rentalTypeDistribution = $this->buildRentalTypeDistribution($settings, $rentalTypeBaseQuery, $type);

        // Unique cities for the search UI
        if(app()->getLocale() == 'en'){
            $provinces = Province::all()->pluck('name_en')->toArray();
            $districts = District::all()->pluck('name_en')->toArray();
            $communes = Commune::all()->pluck('name_en')->toArray();
            $villages = Village::all()->pluck('name_en')->toArray();
        }else{
            $provinces = Province::all()->pluck('name_km')->toArray();
            $districts = District::all()->pluck('name_km')->toArray();
            $communes = Commune::all()->pluck('name_km')->toArray();
            $villages = Village::all()->pluck('name_km')->toArray();
        }
        $titles_en = OtherRental::all()->pluck('title_en')->toArray();
        $titles_km = OtherRental::all()->pluck('title_km')->toArray();
        $suggestions = json_encode(array_merge($provinces,$districts,$communes,$villages,$titles_en,$titles_km));

        $viewMode = Session::get('view-mode', 'grid');

        if ($viewMode === 'list') {
            return view('main.rentals', compact('rentals', 'suggestions', 'settings', 'sort', 'keyword','type','location', 'rentalTypeDistribution', 'popularOnly'));
        }

        return view('main.rentals-grid', compact('rentals', 'suggestions', 'settings', 'sort', 'keyword','type','location', 'rentalTypeDistribution', 'popularOnly'));

    }

    private function hasPopularOtherRentals(Setting $settings): bool
    {
        $query = OtherRental::query()->where('is_featured', 'yes');

        if ($settings->verified_properties_only === 'yes') {
            $query->where('status', 'verified');
        }

        return $query->exists();
    }

    private function applyRentalDirectoryFilters($query, Setting $settings, string $keyword = '', string $location = ''): void
    {
        if ($settings->verified_properties_only === 'yes') {
            $query->where('status', 'verified');
        }

        if (!empty($location)) {
            $loc = explode(",", $location);
            $searchCommune = trim($loc[0] ?? '');

            if ($searchCommune !== '') {
                if(app()->getLocale() == 'en'){
                    $commune = Commune::where('name_en', $searchCommune)->first();
                }else{
                    $commune = Commune::where('name_km', $searchCommune)->first();
                }

                if ($commune) {
                    $query->where('commune', $commune->code);
                }
            }
        }

        if (!empty($keyword)) {
            $query->where(function ($nestedQuery) use ($keyword) {
                $nestedQuery->where('title_en', 'LIKE', "%{$keyword}%")
                    ->orWhere('description_en', 'LIKE', "%{$keyword}%")
                    ->orWhere('title_km', 'LIKE', "%{$keyword}%")
                    ->orWhere('description_km', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('province', function ($relatedQuery) use ($keyword) {
                        if(app()->getLocale() =='en'){
                            $relatedQuery->where('name_en', 'LIKE', "%{$keyword}%");
                        }else{
                            $relatedQuery->where('name_km', 'LIKE', "%{$keyword}%");
                        }
                    })
                    ->orWhereHas('district', function ($relatedQuery) use ($keyword) {
                        if(app()->getLocale() =='en'){
                            $relatedQuery->where('name_en', 'LIKE', "%{$keyword}%");
                        }else{
                            $relatedQuery->where('name_km', 'LIKE', "%{$keyword}%");
                        }
                    })
                    ->orWhereHas('commune', function ($relatedQuery) use ($keyword) {
                        if(app()->getLocale() =='en'){
                            $relatedQuery->where('name_en', 'LIKE', "%{$keyword}%");
                        }else{
                            $relatedQuery->where('name_km', 'LIKE', "%{$keyword}%");
                        }
                    })
                    ->orWhereHas('village', function ($relatedQuery) use ($keyword) {
                        if(app()->getLocale() =='en'){
                            $relatedQuery->where('name_en', 'LIKE', "%{$keyword}%");
                        }else{
                            $relatedQuery->where('name_km', 'LIKE', "%{$keyword}%");
                        }
                    });
            });
        }
    }

    private function applyPropertyDirectoryFilters($query, Setting $settings, array $filters = []): void
    {
        $keyword = (string) ($filters['keyword'] ?? '');
        $province = (string) ($filters['province'] ?? '');
        $location = (string) ($filters['location'] ?? '');
        $priceRange = (string) ($filters['price_range'] ?? '');
        $bedrooms = $filters['bedrooms'] ?? '';
        $bathrooms = $filters['bathrooms'] ?? '';
        $minSize = $filters['min_size'] ?? '';
        $maxSize = $filters['max_size'] ?? '';
        $amenities = collect($filters['amenities'] ?? [])->filter()->values()->all();

        if ($settings->verified_properties_only === 'yes') {
            $query->where('status', 'verified');
        }

        if (!empty($province)) {
            $query->where('province', $province);
        }

        if (!empty($location)) {
            $loc = explode(",", $location);
            $searchCommune = trim($loc[0] ?? '');

            if ($searchCommune !== '') {
                if (app()->getLocale() == 'en') {
                    $commune = Commune::where('name_en', $searchCommune)->first();
                } else {
                    $commune = Commune::where('name_km', $searchCommune)->first();
                }

                if ($commune) {
                    $query->where('commune', $commune->code);
                }
            }
        }

        if (!empty($priceRange)) {
            if ($priceRange === '5000-plus') {
                $query->where('price', '>=', 5000);
            } else {
                [$minPrice, $maxPrice] = array_pad(explode('-', $priceRange), 2, null);

                if (is_numeric($minPrice) && is_numeric($maxPrice)) {
                    $query->whereBetween('price', [(float) $minPrice, (float) $maxPrice]);
                }
            }
        }

        if ($bedrooms !== '' && is_numeric($bedrooms)) {
            $query->whereRaw(
                "CAST(JSON_UNQUOTE(JSON_EXTRACT(Info, '$.bedrooms')) AS UNSIGNED) >= ?",
                [(int) $bedrooms]
            );
        }

        if ($bathrooms !== '' && is_numeric($bathrooms)) {
            $query->whereRaw(
                "CAST(JSON_UNQUOTE(JSON_EXTRACT(Info, '$.bathrooms')) AS UNSIGNED) >= ?",
                [(int) $bathrooms]
            );
        }

        $sizeExpression = "CAST(COALESCE(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(Info, '$.building_area')), ''), NULLIF(JSON_UNQUOTE(JSON_EXTRACT(Info, '$.land_area')), ''), NULLIF(JSON_UNQUOTE(JSON_EXTRACT(Info, '$.space_area')), '')) AS DECIMAL(10,2))";

        if ($minSize !== '' && is_numeric($minSize)) {
            $query->whereRaw("{$sizeExpression} >= ?", [(float) $minSize]);
        }

        if ($maxSize !== '' && is_numeric($maxSize)) {
            $query->whereRaw("{$sizeExpression} <= ?", [(float) $maxSize]);
        }

        foreach ($amenities as $amenityId) {
            $query->whereJsonContains('amenities', (string) $amenityId);
        }

        if (!empty($keyword)) {
            $query->where(function ($nestedQuery) use ($keyword) {
                $nestedQuery->where('title_en', 'LIKE', "%{$keyword}%")
                    ->orWhere('description_en', 'LIKE', "%{$keyword}%")
                    ->orWhere('title_km', 'LIKE', "%{$keyword}%")
                    ->orWhere('description_km', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('province', function ($relatedQuery) use ($keyword) {
                        if(app()->getLocale() == 'en'){
                            $relatedQuery->where('name_en', 'LIKE', "%{$keyword}%");
                        }else{
                            $relatedQuery->where('name_km', 'LIKE', "%{$keyword}%");
                        }
                    })
                    ->orWhereHas('district', function ($relatedQuery) use ($keyword) {
                        if(app()->getLocale() == 'en'){
                            $relatedQuery->where('name_en', 'LIKE', "%{$keyword}%");
                        }else{
                            $relatedQuery->where('name_km', 'LIKE', "%{$keyword}%");
                        }
                    })
                    ->orWhereHas('commune', function ($relatedQuery) use ($keyword) {
                        if(app()->getLocale() == 'en'){
                            $relatedQuery->where('name_en', 'LIKE', "%{$keyword}%");
                        }else{
                            $relatedQuery->where('name_km', 'LIKE', "%{$keyword}%");
                        }
                    })
                    ->orWhereHas('village', function ($relatedQuery) use ($keyword) {
                        if(app()->getLocale() == 'en'){
                            $relatedQuery->where('name_en', 'LIKE', "%{$keyword}%");
                        }else{
                            $relatedQuery->where('name_km', 'LIKE', "%{$keyword}%");
                        }
                    });
            });
        }
    }

    private function buildPropertyTypeDistribution(Setting $settings, $baseQuery = null, $selectedType = ''): array
    {
        $query = $baseQuery ?: Property::query();

        if ($baseQuery === null && $settings->verified_properties_only === 'yes') {
            $query->where('status', 'verified');
        }

        return Property_Type::where('status', 'active')
            ->orderBy('title_en')
            ->get()
            ->map(function ($propertyType) use ($query, $selectedType) {
                $typeQuery = clone $query;

                return [
                    'id' => $propertyType->id,
                    'title' => $propertyType->{'title_'.app()->getLocale()} ?? $propertyType->title_en,
                    'count' => $typeQuery->where('property_type', $propertyType->id)->count(),
                    'is_active' => (string) $selectedType === (string) $propertyType->id,
                ];
            })
            ->values()
            ->all();
    }

    private function buildRentalTypeDistribution(Setting $settings, $baseQuery = null, $selectedType = ''): array
    {
        $query = $baseQuery ?: OtherRental::query();

        if ($baseQuery === null && $settings->verified_properties_only === 'yes') {
            $query->where('status', 'verified');
        }

        return Rental_Type::where('status', 'active')
            ->orderBy('title_en')
            ->get()
            ->map(function ($rentalType) use ($query, $selectedType) {
                $typeQuery = clone $query;

                return [
                    'id' => $rentalType->id,
                    'title' => $rentalType->{'title_'.app()->getLocale()} ?? $rentalType->title_en,
                    'count' => $typeQuery->where('type', $rentalType->id)->count(),
                    'is_active' => (string) $selectedType === (string) $rentalType->id,
                ];
            })
            ->values()
            ->all();
    }

    public function switchView(Request $request){
        $message = '';
        if(!empty($request->view)){
            // Save the selected view (grid/list)
            if ($request->view == 'grid') {
                Session::put('view-mode', 'grid');
                $message = "Switched to Grid View.";
            } elseif ($request->view == 'list') {
                Session::put('view-mode', 'list');
                $message = "Switched to List View.";
            }
        }

        // Save the map visibility state (on/off)
        if (!empty($request->map)) {
            Session::put('map-visible', $request->map == 'true' ? true : false);
            $message .= $request->map == 'true' ? " Map enabled." : " Map disabled.";
        }

        return redirect()->back()->with('success', $message);
    }
    public function visitProperty(Property $property){
        $settings = Setting::find(1);
        if($property->user_type == 'admin'){
            $user = Admin::findorfail($property->user_id);
        }else{
            $user = User::findorfail($property->user_id);
        }
        $gallery = getMediaByType($property->id,'image');
        $first_image = $gallery[0];

        $account = auth()->user();
        if(!empty($account) && $property->user_type == 'user' && $account->id == $user->id){
            return redirect()->back()->with('error','You cannot make appointment for your own property');
        }else{
            return view('main.visitProperty',compact('settings','user','gallery','first_image','property'));
        }
    }
    public function makeAppointment(Request $request){
        $request->validate([
            'property' => 'required',
            'date'     => 'required|date_format:d/m/Y|after:'.now()->format('d/m/Y'),
            'time'     => 'required',
            'message'  => 'required',
        ]);
        $user = auth()->user();
        $property = Property::findorfail($request->property);
        if($property->user_type == 'admin'){
            $owner = Admin::findorfail($property->user_id);
        }else{
            $owner = User::findorfail($property->user_id);
        }
        $appointment = new Appointment();
        $appointment->property_id = $request->property;
        $appointment->date = $request->date;
        $appointment->time = $request->time;
        $appointment->message = $request->message;

        // if(!empty($user)){
        //     $first_name = explode(" ", $user->name)[0];
        //     $last_name = explode(" ", $user->name)[1];
        //     $appointment->first_name = $first_name;
        //     $appointment->last_name = $last_name;
        //     $appointment->contact = $user->phone;
        //     $appointment->email = $user->email;
        //     $appointment->user_id = $user->id;
        // }else{
        //     if($request->has('first_name')){
        //         $first_name = $request->first_name;
        //         $appointment->first_name = $first_name;
        //     }if($request->has('last_name')){
        //         $last_name = $request->last_name;
        //         $appointment->last_name = $last_name;
        //     }if($request->has('contact')){
        //         $appointment->contact = $request->contact;
        //     }if($request->has('email')){
        //         $appointment->email = $request->email;
        //     }
        // }
        // $appointment->save();
        if (!empty($user)) {
            $parts = preg_split('/\s+/', trim($user->name), 2);
            $first_name = $parts[0] ?? '';
            $last_name  = $parts[1] ?? '';   // will be '' if user has only one name
            $appointment->first_name = $first_name;
            $appointment->last_name  = $last_name;
            $appointment->contact    = $user->phone;
            $appointment->email      = $user->email;
            $appointment->user_id    = $user->id;
        }else{
            if($request->has('first_name')) {
                $appointment->first_name = $request->first_name;
            }
            if($request->has('last_name')) {
                $appointment->last_name = $request->last_name;
            }
            if($request->has('contact')) {
                $appointment->contact = $request->contact;
            }
            if($request->has('email')) {
                $appointment->email = $request->email;
            }
        }
        $appointment->save();
        if($owner->user_type == 'admin'){
            sendNotification($owner,"Appointment request made.",route('admin.dashboard'));
        }else{
            sendNotification($owner,"Appointment request made.",route('user.view-appointments'));
        }
        // sendMail($owner->name,$owner->username,"Appointment Request | ".config('app.name'),"<center> Hello".$owner->name.", a user is trying to visit your property. Here are the contact details and message from the user. </center><br><b>Name:</b> ".$request->first_name." ".$request->last_name."<br> <b>Contact:</b> ".$request->contact."<br><b>Email:</b> ".$request->email."<br>");
        return redirect()->back()->with('thanks','Visit Appointment Booked Successfully');
    }

    public function viewProperty(Property $property){
        $settings = Setting::find(1);
        $property->incrementView();
        if($property->user_type == 'admin'){
            $user = Admin::findorfail($property->user_id);
        }else{
            $user = User::findorfail($property->user_id);
        }
        
        $gallery = getMediaByType($property->id,'image');
        $first_image = (isset($gallery[0]) && !empty($gallery[0])) ? $gallery[0] : 'default.png';
        $videos = getMediaByType($property->id,'video');
        // featured_properties
        $featured_properties = Property::where('id','!=',$property->id);
        if($settings->verified_properties_only == 'yes'){
            $featured_properties = $featured_properties->where('status','verified');
        }
        $featured_properties = $featured_properties->where('is_featured','yes')->limit(3)->latest()->get();

        //similar_properties
        $other_properties = Property::where('id','!=',$property->id)->where('district',$property->district);
        if($settings->verified_properties_only == 'yes'){
            $other_properties = $other_properties->where('status','verified');
        }
        $op_q = clone $other_properties;
        $op = $op_q->where('is_featured','yes')->limit(6)->orderBy('id','desc')->get();
        if($op->isNotEmpty()){
            $other_properties = $op;
        }else{
            $other_properties = $other_properties->limit(6)->orderBy('id','desc')->get();
        }

        $ratings = Rating::where('type','property')->where('property_id',$property->id)->orderBy('id','desc')->get();
        return view('main.property',compact('property','user','settings','gallery','videos','other_properties','featured_properties','first_image','ratings'));
    }

    public function viewRental(OtherRental $rental){
        $settings = Setting::find(1);
        $rental->incrementView();
        if($rental->user_type == 'admin'){
            $user = Admin::findorfail($rental->user_id);
        }else{
            $user = User::findorfail($rental->user_id);
        }
        $gallery = getMediaByType($rental->id,'image','rental');
        $first_image = $gallery[0];
        $videos = getMediaByType($rental->id,'video','rental');
        // featured_properties
        $featured_rentals = OtherRental::where('id','!=',$rental->id);
        if($settings->verified_properties_only == 'yes'){
            $featured_rentals = $featured_rentals->where('status','verified');
        }
        $featured_rentals = $featured_rentals->where('is_featured','yes')->limit(3)->latest()->get();

        //similar_properties
        $other_rentals = OtherRental::where('id','!=',$rental->id)->where('district',$rental->district);
        if($settings->verified_properties_only == 'yes'){
            $other_rentals = $other_rentals->where('status','verified');
        }
        $op_q = clone $other_rentals;
        $op = $op_q->where('is_featured','yes')->limit(6)->orderBy('id','desc')->get();
        if($op->isNotEmpty()){
            $other_rentals = $op;
        }else{
            $other_rentals = $other_rentals->limit(6)->orderBy('id','desc')->get();
        }
        $ratings = Rating::where('type','rental')->where('property_id',$rental->id)->orderBy('id','desc')->get();
        return view('main.rental',compact('rental','user','settings','gallery','videos','other_rentals','featured_rentals','first_image','ratings'));
    }
    public function submitContact(Request $request){
        // sendMail("Admin","ayanhaider006@gmail.com","Contact Form | ".config('app.name'),"<center> <b>Name:</b>".$request->email."<br><b>Email:</b>".$request->email."<br><b>Message: </b>".$request->message."</center>");
        sendMail("Admin","viratanasithan60@gmail.com","Contact Form | ".config('app.name'),"<center> <b>Name:</b>".$request->name."<br><b>Email:</b>".$request->email."<br><b>Message: </b>".$request->message."</center>");
        sendMail("Admin","ayanhaider006@gmail.com","Contact Form | ".config('app.name'),"<center> <b>Name:</b>".$request->email."<br><b>Email:</b>".$request->email."<br><b>Message: </b>".$request->message."</center>");
        return redirect()->back()->with('success', 'Message Sent to Admin.');
    }
    public function addToWishlist(Request $request, $propertyId,$type='property'){
        $user = Auth::user();
        $ipAddress = $request->ip();

        // Check if the property is already in the wishlist
        $existing = Wishlist::where('property_id', $propertyId)->where('type',$type)
            ->when($user, function ($query) use ($user) {
                return $query->where('user_id', $user->id);
            }, function ($query) use ($ipAddress) {
                return $query->where('ip_address', $ipAddress);
            })
            ->first();

        if ($existing) {
            return redirect()->back()->with('error','Rental is already in the wishlist.');
        }

        Wishlist::create([
            'user_id' => $user ? $user->id : null,
            'ip_address' => $user ? null : $ipAddress,
            'property_id' => $propertyId,
            'type' => $type,
        ]);

        return redirect()->back()->with('success','Rental added to wishlist successfully.');
    }

    // Remove a property from the wishlist
    public function removeFromWishlist(Request $request, $propertyId,$type='property')
    {
        $user = Auth::user();
        $ipAddress = $request->ip();

        Wishlist::where('property_id', $propertyId)->where('type',$type)
            ->when($user, function ($query) use ($user) {
                return $query->where('user_id', $user->id);
            }, function ($query) use ($ipAddress) {
                return $query->where('ip_address', $ipAddress);
            })
            ->delete();

        return redirect()->back()->with('success','Property removed from wishlist.');
    }

    // Get all wishlist items for the current user/visitor
    public function getWishlist(Request $request)
    {
        $user = Auth::user();
        $settings = Setting::first();
        $ipAddress = $request->ip();

        $wishlists = Wishlist::with('property')
            ->when($user, function ($query) use ($user) {
                return $query->where('user_id', $user->id);
            }, function ($query) use ($ipAddress) {
                return $query->where('ip_address', $ipAddress);
            })
            ->get();

        return view('main.wishlist',compact('wishlists','settings'));
    }

    public function test(Request $request){
        $settings = Setting::first();
        $botToken = $settings->telegram_bot_token;
        $chatId = $settings->telegram_chat_id;
        $message = json_encode($request->message);

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $message,
        ]);

        if ($response->successful()) {
            return response()->json(['message' => 'Message sent successfully!']);
        } else {
            return response()->json(['error' => 'Failed to send message', 'details' => $response->body()], 500);
        }
    }
    public function viewPage(Page $page){
        dd($page);
    }
    public function cronJobSubscription(){
        $now = Carbon::now();
        $subscriptions = Subscription::where('expiry_date', '<', $now)
            ->where('status', 'active')->update(['status' => 'expired']);
    }
    public function userStats(Request $request){
        $user = auth()->user();
        $properties = Property::where('user_type','user')->where('user_id',$user->id)->latest()->take(10)->get(['id','title_en', 'views', 'impressions']);

        return response()->json($properties);
    }
    public function revenueChart(){
        $settings = Setting::first();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $subscriptions = Subscription::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->get()
            ->groupBy(function ($sub) {
                return $sub->created_at->format('Y-m-d'); // Group by date
            });

        $chartData = [];
        foreach ($subscriptions as $date => $subs) {
            $totalAmount = $subs->sum('amount');
            $subscriptionCount = $subs->count();
            $chartData['labels'][] = $date;
            $chartData['data'][] = $totalAmount;
            $chartData['hoverData'][] = "$subscriptionCount(".$settings->currency_symbol."$totalAmount ".$settings->currency_code.")";
        }

        return response()->json($chartData);
    }
    public function getDistricts(Request $request){
        $nameField = app()->getLocale() === 'en' ? 'name_en' : 'name_km';

        $districts = District::where('province_code', $request->code)
            ->select('code', $nameField . ' as name')
            ->get();

        return response()->json($districts);
    }

    public function getCommunes(Request $request){
        $nameField = app()->getLocale() === 'en' ? 'name_en' : 'name_km';

        $communes = Commune::where('district_code', $request->code)
            ->select('code', $nameField . ' as name')
            ->get();

        return response()->json($communes);
    }

    public function getVillages(Request $request){
        $nameField = app()->getLocale() === 'en' ? 'name_en' : 'name_km';

        $villages = Village::where('commune_code', $request->code)
            ->select('code', $nameField . ' as name')
            ->get();

        return response()->json($villages);
    }

    public function getAveragePrice(Request $request){
        $settings = Setting::first();
        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $type = $request->type;

        $radius = $settings->average_price_radius/1000; // KM

        // Haversine Formula in SQL
        $average = DB::table('properties')
            ->select(DB::raw('AVG(price) as average_price'))
            ->where('property_type', $type)
            ->whereRaw("
                6371 * acos(
                    cos(radians(?)) * cos(radians(latitude)) *
                    cos(radians(longitude) - radians(?)) +
                    sin(radians(?)) * sin(radians(latitude))
                ) < ?
            ", [$latitude, $longitude, $latitude, $radius])
            ->first();
        $type_details = \App\Models\Property_Type::findorfail($type);
        if(empty($type_details->variations)){
            return response()->json([
                'starting_from' => false,
                'average_price' => $average->average_price ?? 0
            ]);
        }else{
            return response()->json([
                'starting_from' => true,
                'average_price' => $average->average_price ?? 0
            ]);
        }
    }
    
}
