<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;
use App\Models\Aminity;
use App\Models\OtherRental;
use App\Models\Rental_Type;
use App\Models\Property_Type;
use App\Models\Contract_Type;
use App\Models\Property;
use App\Models\Setting;
use App\Models\Wishlist;
use App\Models\Download;
use App\Models\Affiliate_Service;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Page;
use App\Models\Province;
use App\Models\District;
use App\Models\Commune;
use App\Models\Village;
use App\Models\Role;
use App\Models\Testimonial;
use App\Models\Appointment;
use App\Notifications\GenericNotification;
use Auth;
use Hash;
use Str;
use File;
use Illuminate\Support\Facades\Blade;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class AdminController extends Controller
{
    public function __construct(){
        $this->middleware(['admin']);
    }
    public function dashboard(){
        $admin = Auth::guard('admin')->user();
        $users = User::all();
        $rentals = Property::all();
        $subscriptions = Subscription::all();
        return view('admin.dashboard',compact('users','admin','rentals','subscriptions'));
    }
    public function editProfile(Request $request){
        $admin = Auth::guard('admin')->user();
        return view('admin.edit-profile',compact('admin'));
    }
    public function updateProfile(Request $request){
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'profile_Pic' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $admin = Auth::guard('admin')->user();
        $admin->name = $request->name;
        $admin->phone = $request->phone;
        if($request->has('profile_Pic')){
            $image = $request->file('profile_Pic');
            $file_name = "Prifle Pic-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("main/images/admin/", $file_name);
            $admin->profile_picture = $file_name;
        }
        if($request->has('password')){
            $admin->password = Hash::make($request->password);
        }
        $admin->update();
        return redirect()->back()->with('success','Success, Profile Updated.');

    }
    public function deleteProfilePicture(){
        $admin = Auth::guard('admin')->user();
        unlink("main/images/admin/".$admin->profile_picture);
        $admin->profile_picture = null;
        $admin->update();
        return redirect()->back()->with('success','Success, Profile Picture Deleted.');
    }

    public function manageUsers(Request $request){
        $users = User::orderBy('id','desc')->get();
        return view('admin.users',compact('users'));
    }
    public function changeUserPassword(Request $request){
        $request->validate([
            'user' => 'required',
            'password' => 'required',
        ]);
        $user = User::findorfail($request->user);
        $user->password = Hash::make($request->password);
        $user->update();
        return redirect()->back()->with('success','Password Updated Successfully.');
    }
    public function banUser(Request $request){
        $user = User::findorfail($request->id);
        $user->password = Hash::make("Not Allowed");
        $user->status = 'ban';
        $user->update();
        return redirect()->back()->with("success",'User Blocked!');
    }
    public function unbanUser(Request $request){
        $user = User::findorfail($request->id);
        $user->status = null;
        $user->update();
        return redirect()->back()->with("success",'User Unblocked!');
    }

    public function manageAdmins(Request $request){
        $admins = Admin::orderBy('id','desc')->get();
        $roles = Role::all();
        return view('admin.admins',compact('admins','roles'));
    }
    public function changeAdminPassword(Request $request){
        $request->validate([
            'user' => 'required',
            'password' => 'required',
        ]);
        $admin = Admin::findorfail($request->user);
        $admin->password = Hash::make($request->password);
        $admin->update();
        return redirect()->back()->with('success','Password Updated Successfully.');
    }
    public function banAdmin(Request $request){
        $admin = Admin::findorfail($request->id);
        $admin->password = Hash::make("Not Allowed");
        $admin->status = 'ban';
        $admin->update();
        return redirect()->back()->with("success",'User Blocked!');
    }
    public function unbanAdmin(Request $request){
        $admin = Admin::findorfail($request->id);
        $admin->status = null;
        $admin->update();
        return redirect()->back()->with("success",'User Unblocked!');
    }
    public function addAdmin(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:admins,email',
            'phone' => 'required|unique:admins,phone',
            'password' => 'required | min:8',
            'role' => 'required',
        ]);

        $admin  = new Admin();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->password = Hash::make($request->password);
        $admin->role = $request->role;
        $admin->save();
        
        return redirect()->back()->with('success','Admin Registered successfully!');
    }

    public function manageAffiliate(){
        $affiliates = Affiliate_Service::orderBy('id','desc')->get();
        return view('admin.affiliates',compact('affiliates'));
    }
    public function addAffiliate(Request $request){
        $request->validate([
            'title_en' => 'required',
            'title_km' => 'required',
            'logo' => 'required',
            'contact' => 'required',
        ]);
        $affiliate = new Affiliate_Service();
        $affiliate->title_en = $request->title_en;
        $affiliate->title_km = $request->title_km;
        $affiliate->contact = $request->contact;
        if($request->has('link')){
            $affiliate->link = $request->link;
        }
        if($request->has('logo')){
            $image = $request->file('logo');
            $file_name = "Services-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("uploads/Services/", $file_name);
            $affiliate->logo = $file_name;
        }
        $affiliate->save();
        return redirect()->back()->with('success','Affiliate Added Successfully.');
    }
    public function editAffiliate(Request $request){
        $affiliate = Affiliate_Service::findorfail($request->id);
        $affiliates = Affiliate_Service::orderBy('id','desc')->get();
        return view('admin.edit-affiliate',compact('affiliate','affiliates'));
    }
    public function updateAffiliate(Request $request){
         $request->validate([
            'id' => 'required',
            'title_en' => 'required',
            'title_km' => 'required',
            'contact' => 'required',
        ]);
        $affiliate = Affiliate_Service::findorfail($request->id);
        $affiliate->title_en = $request->title_en;
        $affiliate->title_km = $request->title_km;
        $affiliate->contact = $request->contact;
        $affiliate->link = $request->link;
        if($request->has('logo')){
            unlink("uploads/Services/".$affiliate->logo);
            $image = $request->file('logo');
            $file_name = "Service-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("uploads/Services/", $file_name);
            $affiliate->logo = $file_name;
        }
        $affiliate->update();
        return redirect()->back()->with('success','Download Updated Successfully.');
    }
    public function deleteAffiliate(Request $request){
        $affiliate = Affiliate_Service::findorfail($request->id);
        unlink("uploads/Services/".$download->file);
        //count code here
        $affiliate->delete();
        return redirect()->back()->with('success','Affiliate Service Deleted Successfully');
    }


    public function manageDownloads(){
        $downloads = Download::orderBy('id','desc')->get();
        return view('admin.downloads',compact('downloads'));
    }
    public function addDownload(Request $request){
        $request->validate([
            'title_en' => 'required',
            'title_km' => 'required',
            'file' => 'required',
        ]);
        $download = new Download();
        $download->title_en = $request->title_en;
        $download->title_km = $request->title_km;
        if($request->has('file')){
            $image = $request->file('file');
            $file_name = "Document-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("uploads/Documents/", $file_name);
            $download->file = $file_name;
        }
        $download->save();
        return redirect()->back()->with('success','Download Added Successfully.');
    }
    public function editDownload(Request $request){
        $download = Download::findorfail($request->id);
        $downloads = Download::orderBy('id','desc')->get();
        return view('admin.edit-download',compact('download','downloads'));
    }
    public function updateDownload(Request $request){
        $request->validate([
            'id' => 'required',
            'title_en' =>'required',
            'title_km' =>'required',
        ]);
        $download = Download::findorfail($request->id);
        $download->title_en = $request->title_en;
        $download->title_km = $request->title_km;
        if($request->has('file')){
            unlink("uploads/Documents/".$download->file);
            $image = $request->file('file');
            $file_name = "Document-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("uploads/Documents/", $file_name);
            $download->file = $file_name;
        }
        $download->update();
        return redirect()->back()->with('success','Download Updated Successfully.');
    }
    public function deleteDownload(Request $request){
        $download = Download::findorfail($request->id);
        unlink("uploads/Documents/".$download->file);
        //count code here
        $download->delete();
        return redirect()->back()->with('success','Download Deleted Successfully');
    }

    public function manageAminities(){
        $aminites = Aminity::orderBy('id','desc')->get();
        $property_types = Property_Type::where('status','active')->get();
        return view('admin.aminities',compact('aminites','property_types'));
    }
    public function addAminity(Request $request){
        $request->validate([
            'title' => 'required',
            'icon' => 'required',
            'property_type' => 'required',
        ]);
        $aminity = new Aminity();
        $aminity->title_en = $request->title;
        $aminity->title_km = $request->title;
        $aminity->icon = $request->icon;
        $aminity->property_type = json_encode($request->property_type);
        if($request->has('status')){
            $aminity->status = 'active';
        }else{
            $aminity->status = 'inactive';
        }
        $aminity->save();
        return redirect()->back()->with('success','Aminity Added Successfully.');
    }
    public function editAminities(Request $request){
        $aminty = Aminity::findorfail($request->id);
        $types = !empty($aminty->property_type) ? json_decode($aminty->property_type) : [];
        $property_types = Property_Type::where('status','active')->get();
        $aminites = Aminity::orderBy('id','desc')->get();
        return view('admin.edit-aminities',compact('aminty','aminites','types','property_types'));
    }
    public function updateAminity(Request $request){
        $request->validate([
            'id' => 'required',
            'title' =>'required',
            'icon' =>'required',
            'property_type' =>'required',
        ]);
        $aminty = Aminity::findorfail($request->id);
        $aminty->title_en = $request->title;
        $aminty->title_km = $request->title;
        $aminty->icon = $request->icon;
        $aminty->property_type = json_encode($request->property_type);

        if($request->has('status')){
            $aminty->status = 'active';
        }else{
            $aminty->status = 'inactive';
        }
        $aminty->update();
        return redirect()->back()->with('success','Aminity Updated Successfully.');
    }
    public function deleteAminity(Request $request){
        $aminity = Aminity::findorfail($request->id);
        $isLinked = Property::whereJsonContains('amenities', strval($request->id))->exists();
        if ($isLinked) {
            return redirect()->back()->with('error', 'Amenity is linked with properties');
        }
        $aminity->delete();
        return redirect()->back()->with('success','Aminity Deleted Successfully');
    }
    public function manageDistricts(){
        return view('admin.manage-districts');
    }
    public function districtsTemplate(){
        // Create new spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header row
        $sheet->setCellValue('A1', 'Code');
        $sheet->setCellValue('B1', 'Name (EN)');
        $sheet->setCellValue('C1', 'Name (KM)');

        // Style header
        $sheet->getStyle('A1:C1')->getFont()->setBold(true);

        // Fetch all districts
        $districts = District::all();

        // Start writing from row 2
        $row = 2;
        foreach ($districts as $district) {
            $sheet->setCellValue('A' . $row, $district->code);
            $sheet->setCellValue('B' . $row, $district->name_en);
            $sheet->setCellValue('C' . $row, $district->name_km);
            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Create file
        $fileName = 'districts_template.xlsx';
        $writer = new Xlsx($spreadsheet);
        $filePath = storage_path($fileName);

        // Save temporarily
        $writer->save($filePath);

        // Return as download and delete after sending
        return response()->download($filePath)->deleteFileAfterSend(true);
    }
    public function postDistrictsTemplate(Request $request){
        // Validate that file is uploaded
        $request->validate([
            'file' => 'required'
        ]);

        $file = $request->file('file');

        // Load spreadsheet
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();

        // Get highest row number
        $highestRow = $sheet->getHighestRow();

        // Loop through rows (starting from row 2 because row 1 = headers)
        for ($row = 2; $row <= $highestRow; $row++) {
            $code    = trim($sheet->getCell('A' . $row)->getValue());
            $name_en = trim($sheet->getCell('B' . $row)->getValue());
            $name_km = trim($sheet->getCell('C' . $row)->getValue());

            if ($code) {
                // Find district by code
                $district = District::where('code', $code)->first();
                if ($district) {
                    $district->update([
                        'name_en' => $name_en,
                        'name_km' => $name_km,
                    ]);
                }
            }
        }

        return back()->with('success', 'Districts updated successfully from Excel file.');
    }

    public function manageCommunes(){
        return view('admin.manage-communes');
    }
    public function communesTemplate(){
        // Create new spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header row
        $sheet->setCellValue('A1', 'Code');
        $sheet->setCellValue('B1', 'Name (EN)');
        $sheet->setCellValue('C1', 'Name (KM)');

        // Style header
        $sheet->getStyle('A1:C1')->getFont()->setBold(true);

        // Fetch all districts
        $districts = Commune::all();

        // Start writing from row 2
        $row = 2;
        foreach ($districts as $district) {
            $sheet->setCellValue('A' . $row, $district->code);
            $sheet->setCellValue('B' . $row, $district->name_en);
            $sheet->setCellValue('C' . $row, $district->name_km);
            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Create file
        $fileName = 'communes_template.xlsx';
        $writer = new Xlsx($spreadsheet);
        $filePath = storage_path($fileName);

        // Save temporarily
        $writer->save($filePath);

        // Return as download and delete after sending
        return response()->download($filePath)->deleteFileAfterSend(true);
    }
    public function postCommunesTemplate(Request $request){
        // Validate that file is uploaded
        $request->validate([
            'file' => 'required'
        ]);

        $file = $request->file('file');

        // Load spreadsheet
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();

        // Get highest row number
        $highestRow = $sheet->getHighestRow();

        // Loop through rows (starting from row 2 because row 1 = headers)
        for ($row = 2; $row <= $highestRow; $row++) {
            $code    = trim($sheet->getCell('A' . $row)->getValue());
            $name_en = trim($sheet->getCell('B' . $row)->getValue());
            $name_km = trim($sheet->getCell('C' . $row)->getValue());

            if ($code) {
                // Find district by code
                $district = Commune::where('code', $code)->first();
                if ($district) {
                    $district->update([
                        'name_en' => $name_en,
                        'name_km' => $name_km,
                    ]);
                }
            }
        }

        return back()->with('success', 'Communes updated successfully from Excel file.');
    }

    public function manageVillages(){
        return view('admin.manage-villages');
    }
    public function villagesTemplate(){
        // Create new spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header row
        $sheet->setCellValue('A1', 'Code');
        $sheet->setCellValue('B1', 'Name (EN)');
        $sheet->setCellValue('C1', 'Name (KM)');

        // Style header
        $sheet->getStyle('A1:C1')->getFont()->setBold(true);

        // Fetch all districts
        $districts = Village::all();

        // Start writing from row 2
        $row = 2;
        foreach ($districts as $district) {
            $sheet->setCellValue('A' . $row, $district->code);
            $sheet->setCellValue('B' . $row, $district->name_en);
            $sheet->setCellValue('C' . $row, $district->name_km);
            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Create file
        $fileName = 'villages_template.xlsx';
        $writer = new Xlsx($spreadsheet);
        $filePath = storage_path($fileName);

        // Save temporarily
        $writer->save($filePath);

        // Return as download and delete after sending
        return response()->download($filePath)->deleteFileAfterSend(true);
    }
    public function postVillagesTemplate(Request $request){
        // Validate that file is uploaded
        $request->validate([
            'file' => 'required'
        ]);

        $file = $request->file('file');

        // Load spreadsheet
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();

        // Get highest row number
        $highestRow = $sheet->getHighestRow();

        // Loop through rows (starting from row 2 because row 1 = headers)
        for ($row = 2; $row <= $highestRow; $row++) {
            $code    = trim($sheet->getCell('A' . $row)->getValue());
            $name_en = trim($sheet->getCell('B' . $row)->getValue());
            $name_km = trim($sheet->getCell('C' . $row)->getValue());

            if ($code) {
                // Find district by code
                $district = Village::where('code', $code)->first();
                if ($district) {
                    $district->update([
                        'name_en' => $name_en,
                        'name_km' => $name_km,
                    ]);
                }
            }
        }

        return back()->with('success', 'Villages updated successfully from Excel file.');
    }

    public function manageProvince(){
        $provinces = Province::all();
        return view('admin.provinces',compact('provinces'));
    }
    public function editProvince(Request $request){
        $provinces = Province::all();
        $province = Province::findorfail($request->id);
        return view('admin.edit-province',compact('province','provinces'));
    }
    public function updateProvince(Request $request){
        $request->validate([
            'id' => 'required',
            'name_km' => 'required',
        ]);
        $province = Province::findorfail($request->id);
        $province->name_km = $request->name_km;
        if($request->has('image')){
            if(!empty($province->image)){
                unlink(public_path('uploads/Province/'.$province->image));
            }
            $image = $request->file('image');
            $file_name = "Province-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("uploads/Province/", $file_name);
            $province->image = $file_name;
        }
        $province->update();
        return redirect()->back()->with('success','Province Updated Successfully.');
    }

    public function managePropertyType(){
        $property_types = Property_Type::orderBy('id','desc')->get();
        return view('admin.property-types',compact('property_types'));
    }
    public function addPropertyType(Request $request){
        $request->validate([
            'title' => 'required',
            'icon' => 'required',
            'allow_amenities' =>'required',
        ]);
        $property_type = new Property_Type();
        $property_type->title_en = $request->title;
        $property_type->title_km = $request->title;
        $property_type->icon = $request->icon;

        if($request->has('image')){
            $image = $request->file('image');
            $file_name = "Type-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("uploads/Type/", $file_name);
            $property_type->image = $file_name;
        }

        if(!empty($request->info)){
            $property_type->info = json_encode($request->info);
        }
        if(!empty($request->utility)){
            $property_type->utilities = json_encode($request->utility);
        }
        if(!empty($request->others)){
            $property_type->other_terms = json_encode($request->others);
        }
        if($request->has('status')){
            $property_type->status = 'active';
        }else{
            $property_type->status = 'inactive';
        }
        if(!empty($request->allow_amenities)){
            $property_type->allow_amenities = $request->allow_amenities;
        }
        if(!empty($request->variation)){
            $property_type->variations = json_encode($request->variation);
        }
        $property_type->save();
        return redirect()->back()->with('success','Property Type Added Successfully.');
    }
    public function editPropertyType(Request $request){
        $type = Property_Type::findorfail($request->id);
        $property_types = Property_Type::orderBy('id','desc')->get();
        $utilities = !empty($type->utilities) ? json_decode($type->utilities) : [];
        $info = !empty($type->info) ? json_decode($type->info) : [];
        $others = !empty($type->other_terms) ? json_decode($type->other_terms) : [];
        $variations = !empty($type->variations) ? json_decode($type->variations) : [];
        return view('admin.edit-property-type',compact('type','property_types','utilities','info','others','variations'));
    }
    public function updatePropertyType(Request $request){
        $request->validate([
            'id' => 'required',
            'title' =>'required',
            'icon' =>'required',
            'allow_amenities' =>'required',
        ]);
        $type = Property_Type::findorfail($request->id);
        $type->title_en = $request->title;
        $type->title_km = $request->title;
        $type->icon = $request->icon;

        if($request->has('image')){
            if(!empty($type->image)){
                unlink(public_path('uploads/Type/'.$type->image));
            }
            $image = $request->file('image');
            $file_name = "Type-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("uploads/Type/", $file_name);
            $type->image = $file_name;
        }

        if(!empty($request->info)){
            $type->info = json_encode($request->info);
        }
        if(!empty($request->utility)){
            $type->utilities = json_encode($request->utility);
        }
        if(!empty($request->others)){
            $type->other_terms = json_encode($request->others);
        }
        if($request->has('status')){
            $type->status = 'active';
        }else{
            $type->status = 'inactive';
        }
        if(!empty($request->allow_amenities)){
            $type->allow_amenities = $request->allow_amenities;
        }
        if(!empty($request->variation)){
            $type->variations = $request->variation;
        }
        $type->update();
        return redirect()->back()->with('success','Property Type Updated Successfully.');
    }
    public function deletePropertyType(Request $request){
        $type = Property_Type::findorfail($request->id);
        $properties = Property::where('property_type',$request->id)->get();
        if(count($properties) > 0){
            return redirect()->back()->with('error','Properties are listed with Property Type.');
        }
        $type->delete();
        return redirect()->back()->with('success','Property Type Deleted Successfully');
    }

    public function manageTestimonials(){
        $testimonials = Testimonial::orderBy('id','desc')->get();
        return view('admin.testimonials',compact('testimonials'));
    }
    public function addTestimonial(Request $request){
        $request->validate([
            'name' => 'required',
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp',
        ]);
        $testimonial = new Testimonial();
        $testimonial->name = $request->name;
        $testimonial->title = $request->title;
        $testimonial->description = $request->description;

        if($request->has('image')){
            $image = $request->file('image');
            $file_name = "Testimonial-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("uploads/media/", $file_name);
            $testimonial->image = $file_name;
        }
        $testimonial->save();
        return redirect()->back()->with('success','Testimonial Added Successfully.');
    }
    public function editTestimonial(Request $request){
        $testimonial = Testimonial::findorfail($request->id);
        $testimonials = Testimonial::orderBy('id','desc')->get();
        return view('admin.edit-testimonial',compact('testimonial','testimonials'));
    }
    public function updateTestimonial(Request $request){
        $request->validate([
            'id' => 'required',
            'name' => 'required',
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'image|mimes:jpg,jpeg,png,webp',
        ]);
        $testimonial = Testimonial::findorfail($request->id);
        $testimonial->name = $request->name;
        $testimonial->title = $request->title;
        $testimonial->description = $request->description;
        if($request->has('image')){
            if(!empty($testimonial->image)){
                unlink(public_path('uploads/media/'.$testimonial->image));
            }
            $image = $request->file('image');
            $file_name = "Testimonial-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $image->move("uploads/media/", $file_name);
            $testimonial->image = $file_name;
        }
        $testimonial->update();
        return redirect()->back()->with('success','Testimonial Updated Successfully.');
    }
    public function deleteTestimonial(Request $request){
        $testimonial = Testimonial::findorfail($request->id);
        $testimonial->delete();
        return redirect()->back()->with('success','Testimonial Deleted Successfully');
    }

    public function manageRentalType(){
        $rental_types = Rental_Type::orderBy('id','desc')->get();
        return view('admin.rental-types',compact('rental_types'));
    }
    public function addRentalType(Request $request){
        $request->validate([
            'title' => 'required',
        ]);
        $rental_type = new Rental_Type();
        $rental_type->title_en = $request->title;
        $rental_type->title_km = $request->title;
        $rental_type->icon = $request->icon;

        if(!empty($request->info)){
            $rental_type->info = json_encode($request->info);
        }
        if(!empty($request->others)){
            $rental_type->other_terms = json_encode($request->others);
        }
        if($request->has('status')){
            $rental_type->status = 'active';
        }else{
            $rental_type->status = 'inactive';
        }
        if($request->has('in_menu')){
            $type->in_menu = 'yes';
        }else{
            $type->in_menu = 'no';
        }
        $rental_type->save();
        return redirect()->back()->with('success','Rental Type Added Successfully.');
    }
    public function editRentalType(Request $request){
        $type = Rental_Type::findorfail($request->id);
        $rental_types = Rental_Type::orderBy('id','desc')->get();
        $info = !empty($type->info) ? json_decode($type->info) : [];
        $others = !empty($type->other_terms) ? json_decode($type->other_terms) : [];
        return view('admin.edit-rental-type',compact('type','rental_types','info','others'));
    }
    public function updateRentalType(Request $request){
        $request->validate([
            'id' => 'required',
            'title' =>'required',
        ]);
        $type = Rental_Type::findorfail($request->id);
        $type->title_en = $request->title;
        $type->title_km = $request->title;
        $type->icon = $request->icon;
        if(!empty($request->info)){
            $type->info = json_encode($request->info);
        }
        if(!empty($request->others)){
            $type->other_terms = json_encode($request->others);
        }
        if($request->has('status')){
            $type->status = 'active';
        }else{
            $type->status = 'inactive';
        }
        if($request->has('in_menu')){
            $rental_type->in_menu = 'yes';
        }else{
            $rental_type->in_menu = 'no';
        }
        $type->update();
        return redirect()->back()->with('success','Rental Type Updated Successfully.');
    }
    public function deleteRentalType(Request $request){
        $type = Rental_Type::findorfail($request->id);
        $rentals = OtherRental::where('type',$request->id)->get();
        if(count($rentals) > 0){
            return redirect()->back()->with('error','Rentals are listed of this Type.');
        }
        $type->delete();
        return redirect()->back()->with('success','Rental Type Deleted Successfully');
    }

    public function managePlans(){
        $settings = Setting::first();
        $plans = Plan::orderBy('id','desc')->get();
        return view('admin.plans',compact('plans','settings'));
    }
    public function addNewPlan(){
        $settings = Setting::first();
        return view('admin.add-plan',compact('settings'));
    }
    public function addPlan(Request $request){
        $request->validate([
            'title_en' => 'required',
            'title_km' => 'required',
            'monthly_price' => 'required',
            'yearly_price' => 'required',
            'allowed_properties' => 'required',
            'get_market_price' => 'required',
            'social_media_boost' => 'required',
            'access_downloads' => 'required',
            'access_affiliates' => 'required',
            'enable_trial' => 'required',
        ]);
        $plan = new Plan();
        $plan->title_en = $request->title_en;
        $plan->title_km = $request->title_km;
        $plan->monthly_price = $request->monthly_price;
        $plan->yearly_price = $request->yearly_price;
        $plan->allowed_properties = $request->allowed_properties;
        $plan->get_market_price = $request->get_market_price;
        $plan->social_media_boost = $request->social_media_boost;
        $plan->access_downloads = $request->access_downloads;
        $plan->access_affiliates = $request->access_affiliates;
        $plan->enable_trial = $request->enable_trial;
        if($request->has('status')){
            $plan->status = 'active';
        }else{
            $plan->status = 'inactive';
        }
        $plan->save();
        return redirect()->back()->with('success','Plan Added Successfully.');
    }
    public function activatePlan(Request $request){
        $plan = Plan::findorfail($request->id);
        $plan->status='active';
        $plan->update();
        return redirect()->back()->with('success','Plan Activated Successfully.');
    }
    public function inactivePlan(Request $request){
        $plan = Plan::findorfail($request->id);
        $plan->status='inactive';
        $plan->update();
        return redirect()->back()->with('success','Plan Deactivated Successfully.');
    }
    public function editPlan(Request $request){
        $settings = Setting::first();
        $plan = Plan::findorfail($request->id);
        return view('admin.edit-plan',compact('plan','settings'));
    }
    public function updatePlan(Request $request){
        $request->validate([
            'plan' => 'required',
            'title_en' => 'required',
            'title_km' => 'required',
            'monthly_price' => 'required',
            'yearly_price' => 'required',
            'allowed_properties' => 'required',
            'get_market_price' => 'required',
            'social_media_boost' => 'required',
            'access_downloads' => 'required',
            'access_affiliates' => 'required',
            'enable_trial' => 'required',
        ]);
        $plan = Plan::findorfail($request->plan);
        $plan->title_en = $request->title_en;
        $plan->title_km = $request->title_km;
        $plan->monthly_price = $request->monthly_price;
        $plan->yearly_price = $request->yearly_price;
        $plan->allowed_properties = $request->allowed_properties;
        $plan->get_market_price = $request->get_market_price;
        $plan->social_media_boost = $request->social_media_boost;
        $plan->access_downloads = $request->access_downloads;
        $plan->access_affiliates = $request->access_affiliates;
        $plan->enable_trial = $request->enable_trial;
        if($request->has('status')){
            $plan->status = 'active';
        }else{
            $plan->status = 'inactive';
        }
        $plan->update();
        return redirect()->back()->with('success','Plan Updated Successfully.');
    }
    public function deletePlan(Request $request){
        $plan = Plan::findorfail($request->id);
        $subscriptions = Subscription::where('plan_id',$request->id)->get();
        if($subscriptions->count() > 0){
            return redirect()->back()->with('error','Users have already subscribed this plan.');
        }
        $plan->delete();
        return redirect()->back()->with('success','Plan Deleted Successfully');
    }


    public function manageContractType(){
        $contract_types = Contract_Type::orderBy('id','desc')->get();
        return view('admin.contract-types',compact('contract_types'));
    }
    public function addContractType(Request $request){
        $request->validate([
            'title' => 'required',
        ]);
        $contract_type = new Contract_Type();
        $contract_type->title_en = $request->title;
        $contract_type->title_km = $request->title;
        if($request->has('status')){
            $contract_type->status = 'active';
        }else{
            $contract_type->status = 'inactive';
        }
        $contract_type->save();
        return redirect()->back()->with('success','Contract Type Added Successfully.');
    }
    public function editContractType(Request $request){
        $type = Contract_Type::findorfail($request->id);
        $contract_types = Contract_Type::orderBy('id','desc')->get();
        return view('admin.edit-contract-type',compact('type','contract_types'));
    }
    public function updateContractType(Request $request){
        $request->validate([
            'id' => 'required',
            'title' =>'required',
        ]);
        $type = Contract_Type::findorfail($request->id);
        $type->title_en = $request->title;
        $type->title_km = $request->title;
        if($request->has('status')){
            $type->status = 'active';
        }else{
            $type->status = 'inactive';
        }
        $type->update();
        return redirect()->back()->with('success','Contract Type Updated Successfully.');
    }
    public function deleteContractType(Request $request)
    {
        $type = Contract_Type::findOrFail($request->id);

        // Count properties where JSON field "contract_type" matches
        $propertiesCount = Property::whereRaw("JSON_UNQUOTE(JSON_EXTRACT(others, '$.contract_type')) = ?", [$request->id])
            ->count();

        if ($propertiesCount > 0) {
            return redirect()->back()->with('error', 'Properties are listed with this Contract Type.');
        }

        $type->delete();

        return redirect()->back()->with('success', 'Contract Type Deleted Successfully');
    }


    public function editSettings(Request $request){
        $settings = Setting::first();
        return view('admin.settings',compact('settings'));
    }
    public function updateSettings(Request $request){
        $request->validate([
            'smtp_host'=>'required',
            'smtp_port'=>'required',
            'smtp_username'=>'required',
            'smtp_password'=>'required',
            'support_email'=>'required',
            'currency_symbol'=>'required',
            'currency_code'=>'required',
            'map_api_key'=>'required',
            'bots_data'=>'required',
            // 'groups_data'=>'required',
            'per_page_results'=>'required',
            'average_price_radius'=>'required',
        ]);
        $settings = Setting::first();
        $settings->smtp_host = $request->smtp_host;
        $settings->smtp_port = $request->smtp_port;
        $settings->smtp_username = $request->smtp_username;
        $settings->smtp_password = $request->smtp_password;
        $settings->support_email = $request->support_email;
        $settings->currency_symbol = $request->currency_symbol;
        $settings->currency_code = $request->currency_code;
        $settings->stripe_publishable_key = $request->stripe_publishable_key;
        $settings->stripe_secret_key = $request->stripe_secret_key;
        $settings->map_api_key = $request->map_api_key;
        $settings->per_page_results = $request->per_page_results;
        $settings->facebook_link = $request->facebook_link;
        $settings->twitter_link = $request->twitter_link;
        $settings->whatsapp_link = $request->whatsapp_link;
        $settings->instagram_link = $request->instagram_link;
        $settings->telegram_bot = $request->bots_data;
        // $settings->facebook_groups = $request->groups_data;  
        $settings->business_address = $request->business_address;
        $settings->average_price_radius = $request->average_price_radius;
        if($request->has('verified_properties_only')){
            $settings->verified_properties_only = 'yes';
        }else{
            $settings->verified_properties_only = 'no';
        }

        if($request->has('footer_type')){
            $settings->footer_type = 'footer1';
        }else{
            $settings->footer_type = 'footer2';
        }
        if ($request->has('header_logo')) {
            if(!empty($settings->header_logo)){
                $path = public_path('uploads/media/'.$settings->header_logo);
                if (file_exists($path)) {
                    unlink($path);
                }
            }   
            $image = $request->file('header_logo');
            $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $destinationPath = 'uploads/media';
            $image->move($destinationPath, $name);
            $settings->header_logo = $name;
        }
        if ($request->has('footer_logo')) {
            if(!empty($settings->footer_logo)){
                $path = public_path('uploads/media/'.$settings->footer_logo);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $image = $request->file('footer_logo');
            $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $destinationPath = 'uploads/media';
            $image->move($destinationPath, $name);
            $settings->footer_logo = $name;
        }
        if ($request->has('footer_image')) {
            if(!empty($settings->footer_image)){
                $path = public_path('uploads/media/'.$settings->footer_image);
                if (file_exists($path)) {
                    unlink($path);
                } 
            }
            $image = $request->file('footer_image');
            $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $destinationPath = 'uploads/media';
            $image->move($destinationPath, $name);
            $settings->footer_image = $name;
        }
        if ($request->has('app_image')) {
            if(!empty($settings->app_image)){
                $path = public_path('uploads/media/'.$settings->app_image);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $image = $request->file('app_image');
            $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $destinationPath = 'uploads/media';
            $image->move($destinationPath, $name);
            $settings->app_image = $name;
        }
        if ($request->has('banner_image')) {
            if(!empty($settings->banner_image)){
                $path = public_path('uploads/media/'.$settings->banner_image);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $image = $request->file('banner_image');
            $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $destinationPath = 'uploads/media';
            $image->move($destinationPath, $name);
            $settings->banner_image = $name;
        }
        if ($request->has('ad_image')) {
            if(!empty($settings->ad_image)){
                $path = public_path('uploads/media/'.$settings->ad_image);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $image = $request->file('ad_image');
            $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $destinationPath = 'uploads/media';
            $image->move($destinationPath, $name);
            $settings->ad_image = $name;
        }
        if ($request->has('header_image')) {
            if(!empty($settings->header_image)){
                $path = public_path('uploads/media/'.$settings->header_image);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $image = $request->file('header_image');
            $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
            $destinationPath = 'uploads/media';
            $image->move($destinationPath, $name);
            $settings->header_image = $name;
        }
        $settings->update();

        set_env('MAIL_HOST', $request->smtp_host);
        set_env('MAIL_PORT', $request->smtp_port);
        set_env('MAIL_USERNAME', $request->smtp_username);
        set_env('MAIL_FROM_ADDRESS', $request->smtp_username);
        set_env('MAIL_PASSWORD', $request->smtp_password);

        return redirect()->back()->with('success','Settings Updated Successfully.');
    }

    public function manageOtherRentals(){
        $settings = Setting::find(1);
        if($settings->verified_properties_only == 'yes'){
            $properties = OtherRental::where('status','verified')->orderBy('id','desc')->get();
        }else{
            $properties = OtherRental::orderBy('id','desc')->get();
        }
        return view('admin.rentals',compact('properties','settings'));
    }
    public function deleteRentalFile(Request $request){
        $propertyId = $request->input('property_id');
        $fileName = $request->input('file_name');

        $property = OtherRental::findOrFail($propertyId);
        if (in_array($fileName, $gallery)) {
            $filePath = public_path('uploads/media/' . $fileName);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            // Update the gallery in the database
            $updatedGallery = array_values(array_filter($gallery, function($item) use ($fileName) {
                return $item !== $fileName;
            }));
            $property->gallery = json_encode($updatedGallery);
            $property->save();

            return response()->json(['success' => true, 'message' => 'File deleted.']);
        }

        return response()->json(['success' => false, 'message' => 'File not found or unauthorized.']);
    }
    public function postOtherRental(){
        $user = auth('admin')->user();
        $rental_types = Rental_Type::where('status','active')->get();
        $settings = Setting::find(1);
        return view('admin.rental-type',compact('rental_types','settings'));
    }
    public function postNewOtherRental(Rental_Type $type){
        $user = auth('admin')->user();
        $rental_types = Rental_Type::where('status','active')->get();
        $provinces = Province::all();
        $contract_types = Contract_Type::where('status','active')->get();
        $settings = Setting::find(1);
        return view('admin.post-other-rental',compact('rental_types','settings','provinces','type','contract_types'));
    }
    // public function submitOtherRental(Request $request){
    //     $request->validate([
    //         'title' => 'required',
    //         'description' => 'nullable',
    //         'type' => 'required',
    //         'contact' => 'required',
    //         'gallery' => 'required',
    //         'latitude' => 'required',
    //         'longitude' => 'required',
    //         'province' => 'required',
    //         'district' => 'required',
    //         'commune' => 'required',
    //         'address' => 'required',
    //         'price' => 'required',
    //     ]);
    //     $user = auth('admin')->user(); 
    //     $info = [];
    //     $utilities = [];
    //     $others = [];
    //     foreach ($request->all() as $key => $value) {
    //         if (str_starts_with($key, 'info_')) {
    //             $info[Str::after($key, 'info_')] = $value;
    //         } elseif (str_starts_with($key, 'others_')) {
    //             $others[Str::after($key, 'others_')] = $value;
    //         }
    //     }

    //     $rental = new OtherRental();
    //     $rental->user_id = $user->id;
    //     $rental->user_type = 'admin';

    //     $slug = Str::slug($request->title);
    //     if (empty($slug)) {
    //         // Use the original Khmer title, replace spaces with dashes
    //         $slug = preg_replace('/\s+/', '-', trim($request->title));

    //         // Remove unwanted symbols but keep Khmer letters/numbers
    //         $slug = preg_replace('/[^\p{L}\p{N}\-]+/u', '', $slug);
    //     }

    //     // Ensure uniqueness
    //     $originalSlug = $slug;
    //     $count = 1;
    //     while (OtherRental::where('slug', $slug)->exists()) {
    //         $slug = $originalSlug . '-' . $count++;
    //     }
    //     $rental->slug = $slug;
    //     $rental->title_en = $request->title;
    //     $rental->title_km = $request->title;
    //     $rental->description_en = $request->description;
    //     $rental->description_km = $request->description;
    //     $rental->type = $request->type;
    //     $rental->price = $request->price;
        

    //     $rental->contact = $request->contact;
    //     $rental->latitude = $request->latitude;
    //     $rental->longitude = $request->longitude;
    //     $rental->province = $request->province;
    //     $rental->district = $request->district;
    //     $rental->commune = $request->commune;
    //     $rental->street = $request->street; 
    //     $rental->home   = $request->home;
    //     if(!empty($request->village)){
    //         $rental->village = $request->village;
    //     }
    //     $rental->address = $request->address;
    //     if(!empty($info)){
    //         $rental->info = json_encode($info);
    //     }
    //     if(!empty($others)){
    //         $rental->others = json_encode($others);
    //     // --- HANDLE GALLERY & COVER IMAGE ---
    //     if($request->has('gallery')){
    //         $media = [];
    //         $files = $request->file('gallery');

    //         // 1. Upload All Files & Store Names
    //         foreach ($files as $image) {
    //             if ($image) {
    //                 $name = "Media-" . md5(microtime()) . '.' . $image->getClientOriginalExtension();
    //                 $destinationPath = 'uploads/media';
    //                 $image->move($destinationPath, $name);
    //                 $media[] = $name; // Add to array (e.g., Index 0, Index 1, Index 2...)
    //             }
    //         }
            
    //         // 2. Save Gallery JSON
    //         $rental->gallery = json_encode($media);

    //         // 3. SET COVER IMAGE (THUMBNAIL)
    //         // Get the index number from the hidden input (0, 1, 2...)
    //         $coverIndex = $request->input('cover_image'); 

    //         // Use that index to pick the correct filename from our new list
    //         if (isset($media[$coverIndex]) && $coverIndex !== null && $coverIndex !== '') {
    //             // User selected a specific cover
    //             $rental->thumbnail = $media[$coverIndex]; 
    //         } elseif (!empty($media)) {
    //             // Fallback: User didn't select one, use the first image
    //             $rental->thumbnail = $media[0]; 
    //         }
    //     }
    //         $rental->save();
    //         // return redirect()->back()->with('success','Success, Rentaly Added Successfully.');
    //         return redirect('/admin/manage-other-rentals')
    //             ->with('success', 'Success, Rentaly Added Successfully.');
    //     }else{
    //         return redirect()->route('admin.membership');
    //     }
    // }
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

        $user = auth('admin')->user();
        if (!$user) {
            return redirect()->route('admin.membership');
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
        $rental->user_type = 'admin';

        // slug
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

            // Tune these
            $maxWidth = 1920; // 1280 smaller
            $quality  = 75;   // 65 smaller

            $manager = new ImageManager(new Driver());

            $destinationPath = public_path('uploads/media');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            foreach ($files as $image) {
                if (!$image) continue;

                // save as JPG compressed
                $name = "Media-" . Str::uuid()->toString() . ".jpg";
                $fullPath = $destinationPath . DIRECTORY_SEPARATOR . $name;

                $img = $manager->read($image->getRealPath());

                if ($img->width() > $maxWidth) {
                    $img->scale(width: $maxWidth);
                }

                $img->toJpeg($quality)->save($fullPath);

                $media[] = $name;
            }

            $rental->gallery = json_encode($media);

            // cover by index (0,1,2...)
            $coverIndex = $request->input('cover_image');

            if ($coverIndex !== null && $coverIndex !== '' && isset($media[(int)$coverIndex])) {
                $rental->thumbnail = $media[(int)$coverIndex];
            } elseif (!empty($media)) {
                $rental->thumbnail = $media[0];
            }
        }

        $rental->save();

        return redirect('/admin/manage-other-rentals')
            ->with('success', 'Success, Rentaly Added Successfully.');
    }
    public function editOtherRental(OtherRental $rental){
        $aminites = Aminity::where('status','active')->get();
        $property_types = Property_Type::where('status','active')->get();
        $contract_types = Contract_Type::where('status','active')->get();
        $settings = Setting::find(1);
        $provinces = Province::all();
        $districts = District::where('province_code',$rental->province)->get();
        $communes = Commune::where('district_code',$rental->district)->get();
        $villages = Village::where('commune_code',$rental->commune);
        $type = Rental_Type::findorfail($rental->type);
        return view('admin.edit-other-rental',compact('rental','aminites','property_types','contract_types','settings','provinces','districts','communes','villages','type'));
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

        
        if (!empty($request->village)) {
        $rental->village = $request->village;
        }
        if (!empty($info)) {
            $rental->info = json_encode($info);
        }
        if (!empty($others)) {
            $rental->others = json_encode($others);
        }
        $media = !empty($rental->gallery) ? json_decode($rental->gallery, true) : [];
        $newFileMap = []; 
        if ($request->hasFile('gallery')) {
            foreach($request->file('gallery') as $image) {
                if ($image) {
                    $ext = $image->getClientOriginalExtension();
                    $newName = "Media-" . md5(microtime() . rand()) . '.' . $ext;
                    $originalName = $image->getClientOriginalName();
                    $newFileMap[$originalName] = $newName;
                    $image->move('uploads/media', $newName);
                    $media[] = $newName;
                }
            }
            $rental->gallery = json_encode($media);
        }
        if ($request->has('image')) {
            $selectedCover = $request->image;
            if (array_key_exists($selectedCover, $newFileMap)) {
                $rental->thumbnail = $newFileMap[$selectedCover];
            } 
            elseif (in_array($selectedCover, $media)) {
                $rental->thumbnail = $selectedCover;
            }
        } 
        elseif (empty($rental->thumbnail) && count($media) > 0) {
            $rental->thumbnail = $media[0];
        }
        $rental->update();
        // return redirect()->back()->with('success','Success, Rental Updated Successfully.');
        return redirect('/admin/manage-other-rentals')
            ->with('success','Success, Rental Updated Successfully.');

    }
    public function verifyOtherRental(Request $request){
        $rental  = OtherRental::findorfail($request->id);
        $rental->status = 'verified';
        $rental->update();
        return redirect()->back()->with('success','Rental Verified Successfully.');
    }
    public function rejectOtherRental(Request $request){
        $rental  = OtherRental::findorfail($request->id);
        $rental->status = 'unverified';
        $rental->update();
        return redirect()->back()->with('success','Rental Verified Successfully.');
    }
    public function featureOtherRental(Request $request){
        $rental  = OtherRental::findorfail($request->id);
        $rental->is_featured = 'yes';
        $rental->update();
        return redirect()->back()->with('success','Rental Featured Successfully.');
    }
    public function unfeatureOtherRental(Request $request){
        $rental  = OtherRental::findorfail($request->id);
        $rental->is_featured = 'no';
        $rental->update();
        return redirect()->back()->with('success','Rental unfeatured Successfully.');
    }
    // public function deleteOtherRental(Request $request){
    //     $rental  = OtherRental::findorfail($request->id);
    //     $gallery = json_decode($rental->gallery);
    //     foreach($gallery as $g){
    //         unlink(public_path('uploads/media/'.$g));
    //     }
    //     $rental->delete();
    //     return redirect()->back()->with('success','Rental Deleted Successfully.');
    // }
    public function deleteOtherRental(Request $request){
        $rental  = OtherRental::findorfail($request->id);
        $gallery = json_decode($rental->gallery);

        // Check if gallery data exists and is iterable
        if (is_array($gallery) || is_object($gallery)) {
            foreach($gallery as $g){
                $filePath = public_path('uploads/media/'.$g);
                
                // Only delete if the file actually exists
                if(file_exists($filePath)){
                    unlink($filePath);
                }
            }
        }

        $rental->delete();
        return redirect()->back()->with('success','Rental Deleted Successfully.');
    }

    public function manageRentals(){
        $settings = Setting::find(1);
        if($settings->verified_properties_only == 'yes'){
            $properties = Property::where('status','verified')->orderBy('id','desc')->get();
        }else{
            $properties = Property::orderBy('id','desc')->get();
        }
        return view('admin.properties',compact('properties','settings'));
    }
    public function deleteFile(Request $request){
        $propertyId = $request->input('property_id');
        $fileName = $request->input('file_name');

        $property = Property::findOrFail($propertyId);
        $gallery = json_decode($property->gallery, true);
        if (in_array($fileName, $gallery)) {
            $filePath = public_path('uploads/media/' . $fileName);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            // Update the gallery in the database
            $updatedGallery = array_values(array_filter($gallery, function($item) use ($fileName) {
                return $item !== $fileName;
            }));
            $property->gallery = json_encode($updatedGallery);
            $property->save();

            return response()->json(['success' => true, 'message' => 'File deleted.']);
        }

        return response()->json(['success' => false, 'message' => 'File not found or unauthorized.']);
    }
    public function postRental(){
        $user = auth('admin')->user();
        $property_types = Property_Type::where('status','active')->get();
        $settings = Setting::find(1);
        return view('admin.type',compact('property_types','settings'));
    }
    public function postNewRental(Property_Type $type){
        $user = auth('admin')->user();

        
        $aminites = Aminity::where('status', 'active')->whereRaw('JSON_CONTAINS(property_type, ?)', [json_encode((string) $type->id)])->get();
        // $aminites = Aminity::where('status','active')->get();
        $property_types = Property_Type::where('status','active')->get();
        $contract_types = Contract_Type::where('status','active')->get();
        $provinces = Province::all();
        $settings = Setting::find(1);
        return view('admin.post-rental',compact('aminites','property_types','contract_types','settings','provinces','type'));
        
    }
    public function submitRental(Request $request)
    {
        $user = auth('admin')->user();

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
        $property->user_id = $user->id;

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
        $property->user_type = 'admin';
        $property->property_type = $request->property_type;

        if ($request->has('variation_data')) {
            $property->price = $request->variations_price_1;
            $property->variations = $request->variation_data;
        } else {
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

        if (!empty($request->village)) {
            $property->village = $request->village;
        }

        $property->address = $request->address;

        if ($request->has('amenities')) {
            $property->amenities = json_encode($request->amenities);
        }

        if (!empty($info)) {
            $property->info = json_encode($info);
        }
        if (!empty($utilities)) {
            $property->utilities = json_encode($utilities);
        }
        if (!empty($others)) {
            $property->others = json_encode($others);
        }

        // ✅ COMPRESS + RESIZE IMAGES + COVER BY ORIGINAL FILENAME
        if ($request->hasFile('gallery')) {
            $media = [];
            $thumbnail = null;

            // This is the original filename from your hidden input (JS)
            $selectedCoverClientName = $request->input('cover_image');

            // Tune these if you want smaller
            $maxWidth = 1920; // 1280 for smaller
            $quality  = 75;   // 65 for smaller

            $manager = new ImageManager(new Driver());

            $destinationPath = public_path('uploads/media');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            foreach ($request->file('gallery') as $image) {
                if (!$image) continue;

                $originalName = $image->getClientOriginalName();

                // Always save as JPG for best compression
                $name = "Media-" . Str::uuid()->toString() . ".jpg";
                $fullPath = $destinationPath . DIRECTORY_SEPARATOR . $name;

                $img = $manager->read($image->getRealPath());

                if ($img->width() > $maxWidth) {
                    $img->scale(width: $maxWidth);
                }

                // Compress + strip metadata by re-encoding
                $img->toJpeg($quality)->save($fullPath);

                $media[] = $name;

                // Map selected cover original filename -> saved compressed filename
                if (!empty($selectedCoverClientName) && $selectedCoverClientName === $originalName) {
                    $thumbnail = $name;
                }
            }

            $property->gallery = json_encode($media);
            $property->thumbnail = $thumbnail ? $thumbnail : ($media[0] ?? null);
        }

        $property->save();

        return redirect('/admin/manage-rentals')
            ->with('success', 'Success, Property Added Successfully.');
    }

    // public function editRental(Property $property){
    //     $aminites = Aminity::where('status','active')->get();
    //     $property_types = Property_Type::where('status','active')->get();
    //     $contract_types = Contract_Type::where('status','active')->get();
    //     $settings = Setting::find(1);
    //     $provinces = Province::all();
    //     $districts = District::where('province_code',$property->province)->get();
    //     $communes = Commune::where('district_code',$property->district)->get();
    //     $villages = Village::where('commune_code',$property->commune);
    //     $type = Property_Type::findorfail($property->property_type);
    //     return view('admin.edit-rental',compact('property','aminites','property_types','contract_types','settings','provinces','districts','communes','villages','type'));
    // }
    public function editRental(Property $property)
    {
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

        // ✅ you forgot ->get()
        $villages  = Village::where('commune_code', $property->commune)->get();

        return view('admin.edit-rental', compact(
            'property','aminites','property_types','contract_types','settings',
            'provinces','districts','communes','villages','type'
        ));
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

        $property = Property::findorfail($request->rental);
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

        $property->title_en = $request->title;
        $property->description_en = $request->description;
        $property->title_km = $request->title;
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
        $property->home   = $request->home;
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
        return redirect('/admin/manage-rentals')
            ->with('success', 'Success, Property Updated Successfully.');
        
    }
    public function verifyRental(Request $request){
        $rental  = Property::findorfail($request->id);
        $rental->status = 'verified';
        $rental->update();
        return redirect()->back()->with('success','Rental Verified Successfully.');
    }
    public function rejectRental(Request $request){
        $rental  = Property::findorfail($request->id);
        $rental->status = 'unverified';
        $rental->update();
        return redirect()->back()->with('success','Rental Verified Successfully.');
    }
    public function featureRental(Request $request){
        $rental  = Property::findorfail($request->id);
        $rental->is_featured = 'yes';
        $rental->update();
        return redirect()->back()->with('success','Rental Featured Successfully.');
    }
    public function unfeatureRental(Request $request){
        $rental  = Property::findorfail($request->id);
        $rental->is_featured = 'no';
        $rental->update();
        return redirect()->back()->with('success','Rental unfeatured Successfully.');
    }
    public function deleteRental(Request $request){
        $rental  = Property::findorfail($request->id);
        $gallery = json_decode($rental->gallery);
        foreach($gallery as $g){
            File::delete(public_path('uploads/media/'.$g));
            // unlink(public_path('uploads/media/'.$g));
        }
        $rental->delete();
        return redirect()->back()->with('success','Rental Deleted Successfully.');
    }

    public function contentSettings(Request $request){
        $englishContents = include resource_path('lang/en/contents.php');
        $khmerContents = include resource_path('lang/km/contents.php');

        $contents = [];
        foreach ($englishContents as $key => $value) {
            $contents[$key] = [
                'en' => $value,
                'km' => $khmerContents[$key] ?? '',
            ];
        }

        return view('admin.content-settings', compact('contents'));
    }
    public function updateContentSettings(Request $request)
    {
        $updatedContents = $request->input('contents');

        $englishContent = "<?php\n\nreturn [\n";
        $khmerContent = "<?php\n\nreturn [\n";

        foreach ($updatedContents['en'] as $key => $value) {
            $englishValue = addslashes($value);
            $khmerValue = addslashes($updatedContents['km'][$key] ?? '');

            $englishContent .= "    '{$key}' => '{$englishValue}',\n";
            $khmerContent .= "    '{$key}' => '{$khmerValue}',\n";
        }

        $englishContent .= "];";
        $khmerContent .= "];";

        File::put(resource_path('lang/en/contents.php'), $englishContent);
        File::put(resource_path('lang/km/contents.php'), $khmerContent);

        return redirect()->back()->with('success', 'Contents updated successfully!');
    }
    public function manageSubscriptions(Request $request){
        $subscriptions = Subscription::orderBy('id','desc')->get();
        $settings = Setting::first();
        return view('admin.manage-subscriptions',compact('subscriptions','settings'));
    }
    public function activateSubscription(Request $request){
        $subscription  = Subscription::findorfail($request->id);
        $subscription->status = 'active';
        $subscription->update();
        return redirect()->back()->with('success','Subscription Activated Successfully.');
    }
    public function deactivateSubscription(Request $request){
        $subscription  = Subscription::findorfail($request->id);
        $subscription->status = 'inactive';
        $subscription->update();
        return redirect()->back()->with('success','Subscription Deactivated Successfully.');
    }
    public function expireSubscription(Request $request){
        $subscription  = Subscription::findorfail($request->id);
        $subscription->status = 'expired';
        $subscription->update();
        return redirect()->back()->with('success','Subscription Expired Successfully.');
    }
    public function failSubscription(Request $request){
        $subscription  = Subscription::findorfail($request->id);
        $subscription->status = 'failed';
        $subscription->update();
        return redirect()->back()->with('success','Subscription Mark Failed Successfully.');
    }

    public function managePages(){
        $settings = Setting::find(1);
        $pages = Page::where('status','active')->orderBy('id','desc')->get();
        return view('admin.pages',compact('pages','settings'));
    }
    public function editPage(Page $page){
        $settings = Setting::find(1);
        return view('admin.edit-page',compact('page','settings'));
    }
    public function updatePage(Request $request){
        $request->validate([
            'page' => 'required',
            'title_en' => 'required',
            'title_km' => 'required',
        ]);
        $page = Page::findorfail($request->page);
        $page->title_en = $request->title_en;
        $page->title_km = $request->title_km;
        if($request->has('in_footer')){
            $page->in_footer = $request->in_footer;
        }else{
            $page->in_footer = 'no';
        }
        if($request->has('in_header')){
            $page->in_header = $request->in_header;
        }else{
            $page->in_header = 'no';
        }
        if($request->has('status')){
            $page->status = $request->status;
        }else{
            $page->status = 'inactive';
        }
        $page->update();
        return redirect()->back()->with('success','Success, Page Updated Successfully.');
    }
    public function postPage(){
        return view('admin.add-page');
    }
    public function submitPage(Request $request){
        $request->validate([
            'title_en' => 'required',
            'title_km' => 'required',
        ]);
        $page = new Page();
        $slug = Str::slug($request->title_en);

        // Ensure uniqueness
        $originalSlug = $slug;
        $count = 1;
        while (Page::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $page->slug = $slug;
        $page->title_en = $request->title_en;
        $page->title_km = $request->title_km;
        if($request->has('in_footer')){
            $page->in_footer = $request->in_footer;
        }else{
            $page->in_footer = 'no';
        }
        if($request->has('in_header')){
            $page->in_header = $request->in_header;
        }else{
            $page->in_header = 'no';
        }
        if($request->has('status')){
            $page->status = $request->status;
        }else{
            $page->status = 'inactive';
        }
        $page->save();
        return redirect()->back()->with('success','Success, Page Added Successfully.');
    }
    public function deletePage(Request $request){
        $page  = Page::findorfail($request->id);
        if($page->status == 'active'){
            return redirect()->back()->with('error','Cannot Delete Active Page');
        }else{
            $page->delete();
            return redirect()->back()->with('success','Page Deleted Successfully.');
        }
    }
    public function activatePage(Request $request){
        $page  = Page::findorfail($request->id);
        $page->status = 'active';
        $page->update();
        return redirect()->back()->with('success','Page Activated Successfully.');
    }
    public function deactivatePage(Request $request){
        $page  = Page::findorfail($request->id);
        $page->status = 'inactive';
        $page->update();
        return redirect()->back()->with('success','Page Deactivated Successfully.');
    }
    public function editContent(Request $request){
        $page = Page::findorfail($request->id);
        $lang = 'en';
        $content = $page->description_en;
        $settings = Setting::first();
        if($request->lang == 'km'){
            $lang = 'km';
            $content = $page->description_km;
        }
        $content = Blade::render($content);
        return view('admin.editor',compact('content','lang','page','settings'));
    }
    public function updateContent(Request $request){
        $page = Page::findorfail($request->page_id);
        $content = $request->content;
        $page->{'description_'.$request->lang} = $content;
        $page->update();
        return response()->json([
            'stat' => 'success',
            'msg' => 'Page updated successfully!'
        ]);
    }
    public function manageRoles(){
        $admin = Auth::guard('admin')->user();
        $roles = Role::where('id','!=',$admin->role)->orderBy('id','desc')->get();
        return view('admin.roles',compact('roles'));
    }
    public function addRole(Request $request){
        return view('admin.add-role');
    }
    public function insertRole(Request $request){
        $request->validate([
            'role' => 'required',
            'permissions' => 'required',
        ]);
        $role = new Role();
        $role->role = $request->role;
        $role->permissions = json_encode($request->permissions);
        $role->save();
        return redirect()->back()->with('success','Role Added Successfully.');
    }
    public function editRole(Request $request){
        $role = Role::findorfail($request->id);
        $permissions = json_decode($role->permissions);
        return view('admin.edit-role',compact('role','permissions'));
    }
    public function updateRole(Request $request){
        $request->validate([
            'id' => 'required',
            'role' =>'required',
            'permissions' =>'required',
        ]);
        $role = Role::findorfail($request->id);
        $role->role = $request->role;
        $role->permissions = json_encode($request->permissions);
        $role->update();
        return redirect()->back()->with('success','Role Updated Successfully.');
    }
    public function deleteRole(Request $request){
        $role = Role::findorfail($request->id);
        $admins = Admin::where('role',$request->id)->get();
        if($admins->count() > 0){
            return redirect()->back()->with('error','Admin Exsits with that role.');
        }
        $role->delete();
        return redirect()->back()->with('success','Role Deleted Successfully');
    }
    public function viewAppointments(){
        $appointments = Appointment::orderBy('id','desc')->get();
        $settings = Setting::find(1);
        return view('admin.appointments',compact('appointments','settings'));
    
    }
    public function pendingPayments()
    {
        $payments = DB::table('payments')
            ->join('users', 'payments.user_id', '=', 'users.id')
            ->select(
                'payments.*', 
                'users.name as user_name', 
                'users.email', 
                'users.phone',
                'payments.plan_type' 
            )
            ->where('payments.status', 'pending')
            ->orderBy('payments.created_at', 'desc')
            ->get();

        return view('admin.manage-payments', compact('payments'));
    }


    public function approvePayment($id)
    {
        $payment = DB::table('payments')->where('id', $id)->first();
        if (!$payment) return back()->with('error', 'Payment record not found');

        DB::table('payments')->where('id', $id)->update(['status' => 'active']);
        DB::table('subscriptions')
            ->where('user_id', $payment->user_id)
            ->where('plan_id', $payment->plan_id)
            ->where('status', 'pending')
            ->update(['status' => 'active']);

        $user = User::find($payment->user_id);
        if ($user) {
            $user->current_plan = $payment->plan_id;
            
            if ($payment->amount >= 40) {
                $user->plan_expire_date = now()->addYear();
                $planType = 'Yearly';
            } else {
                $user->plan_expire_date = now()->addDays(30);
                $planType = 'Monthly';
            }
            $user->save();
            $message = "Your payment is approved.";
            $url = url('/user/my-subscriptions');
            $user->notify(new GenericNotification($message, $url));
        }
        return back()->with('success', 'Payment has been approved, thanks!');
    }

    public function rejectPayment($id)
    {
        $payment = DB::table('payments')->where('id', $id)->first();
        if (!$payment) return back()->with('error', 'Payment record not found');

        DB::transaction(function () use ($payment, $id) {
            DB::table('payments')->where('id', $id)->update([
                'status'     => 'failed',
                'updated_at' => now()
            ]);

            DB::table('subscriptions')
                ->where('user_id', $payment->user_id)
                ->where('plan_id', $payment->plan_id)
                ->where('status', 'pending')
                ->update([
                    'status'     => 'failed',
                    'updated_at' => now()
                ]);
        });

        $user = User::find($payment->user_id);
        if ($user) {
            $message = "Your payment was rejected. Please check your payment details and try again.";
            $url = url('/user/membership');
            $user->notify(new GenericNotification($message, $url));
        }
        return back()->with('success', 'Payment has been rejected!');
    }
    public function viewNotifications($id){
        $notification = auth()->user()->notifications()->findOrFail($id);
        // dd($notification);

        // Mark as read
        $notification->markAsRead();

        // Redirect to stored URL or fallback
        return redirect($notification->data['url'] ?? '/');
    }
}
