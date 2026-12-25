<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FrontendDataBindingTest extends TestCase
{
    use DatabaseTransactions;

    public function test_empty_searches_show_zero_results_without_demo_inventory(): void
    {
        $keyword = 'no-results-'.bin2hex(random_bytes(10));
        $this->get('/search-properties?keyword='.$keyword)->assertOk()
            ->assertSee('No properties found')->assertSee('0 properties found')
            ->assertDontSee('class="property-rental-card-main-image"', false)
            ->assertDontSee('demo properties ready')->assertDontSee('javascript:void(0);" class="property-rental-card-action', false);
        $this->get('/search-rentals?keyword='.$keyword)->assertOk()
            ->assertSee('No rentals found')->assertSee('0 rentals found')
            ->assertDontSee('class="other-rental-card-main-image"', false)->assertDontSee('Demo rental cards ready');
    }

    public function test_existing_listing_data_and_page_size_drive_search_results(): void
    {
        DB::table('settings')->where('id', 1)->update(['per_page_results'=>2, 'verified_properties_only'=>'yes']);
        $token = 'binding-'.bin2hex(random_bytes(8));
        $type = DB::table('property_types')->insertGetId(['title_en'=>'Audit property type', 'status'=>'active']);
        $rentalType = DB::table('other_rental_types')->insertGetId(['title_en'=>'Audit rental type', 'status'=>'active']);
        $propertyIds=[]; $rentalIds=[];
        for ($i=0; $i<3; $i++) {
            $record=['slug'=>$token.'-'.$i, 'title_en'=>'Live listing '.$i, 'description_en'=>$token,
                'price'=>1234, 'status'=>'verified', 'user_type'=>'admin',
                'info'=>json_encode(['bedrooms'=>7,'bathrooms'=>3,'furnished'=>'Partial','car_parking'=>2]),
                'created_at'=>now(), 'updated_at'=>now()];
            $propertyIds[]=DB::table('properties')->insertGetId($record+['property_type'=>$type]);
            $rentalIds[]=DB::table('other_rentals')->insertGetId($record+['type'=>$rentalType]);
        }
        $response=$this->get('/search-properties?keyword='.$token)->assertOk()
            ->assertViewHas('properties', fn($items)=>$items->total()===3 && $items->perPage()===2)
            ->assertSee('Live listing 2')->assertSee('1,234')->assertSee('<strong>7</strong>', false);
        DB::table('properties')->where('id', $propertyIds[2])->update(['title_en'=>'Updated from admin', 'price'=>2468]);
        $this->get('/search-properties?keyword='.$token)->assertOk()->assertSee('Updated from admin')->assertSee('2,468');
        $this->get('/search-rentals?keyword='.$token)->assertOk()
            ->assertViewHas('rentals', fn($items)=>$items->total()===3 && $items->perPage()===2)
            ->assertSee('Live listing 2')->assertSee('1,234')->assertSee('<strong>7</strong>', false);
        DB::table('other_rentals')->where('id', $rentalIds[2])->update(['title_en'=>'Updated other rental']);
        $this->get('/search-rentals?keyword='.$token)->assertOk()->assertSee('Updated other rental');
        DB::table('properties')->whereIn('id', $propertyIds)->update(['status'=>'pending']);
        $this->get('/search-properties?keyword='.$token)->assertOk()->assertSee('No properties found')->assertDontSee('Updated from admin');
    }

    public function test_admin_property_creation_preserves_cover_name_and_price_on_frontend(): void
    {
        $token = bin2hex(random_bytes(6));
        $title = 'TEST Card Verification';
        $roleId = DB::table('roles')->insertGetId(['role'=>'Temporary listing test', 'permissions'=>json_encode(['rentals.view','rentals.create'])]);
        $adminId = DB::table('admins')->insertGetId(['name'=>'Listing test', 'email'=>'listing-'.$token.'@example.test', 'password'=>'unused-no-login', 'role'=>$roleId]);
        $this->actingAs(\App\Models\Admin::findOrFail($adminId), 'admin');
        $typeId = DB::table('property_types')->insertGetId(['title_en'=>'TEST Property Type','status'=>'active']);
        $province='test-p-'.$token; $district='test-d-'.$token; $commune='test-c-'.$token;
        DB::table('provinces')->insert(['code'=>$province,'name_en'=>'TEST Province']);
        DB::table('districts')->insert(['code'=>$district,'name_en'=>'TEST District','province_code'=>$province]);
        DB::table('communes')->insert(['code'=>$commune,'name_en'=>'TEST Commune','district_code'=>$district]);
        $this->get(route('admin.post-new-rental', $typeId))->assertOk()->assertSee('name="gallery[]"', false);

        $originalPublicPath = public_path();
        $temporaryPublicPath = sys_get_temp_dir().'/dcx-property-upload-'.$token;
        mkdir($temporaryPublicPath, 0700, true);
        $uploads=[];
        for($i=1; $i<=5; $i++) {
            $uploads[]=new \Illuminate\Http\UploadedFile($originalPublicPath.'/main/images/listing/img_0'.$i.'.jpg', 'test-photo-'.$i.'.jpg', 'image/jpeg', null, true);
        }
        try {
            // Use an isolated upload directory so every file can be cleaned even if creation fails.
            app()->usePublicPath($temporaryPublicPath);
            try {
                $created=$this->post(route('admin.submit-rental'),[
                    'title'=>$title, 'description'=>'Temporary image/name/price verification '.$token,
                    'property_type'=>$typeId, 'price'=>'1234.56', 'contact'=>'+85500000000',
                    'latitude'=>'11.55', 'longitude'=>'104.92', 'province'=>$province,
                    'district'=>$district, 'commune'=>$commune, 'address'=>'TEST listing - not real inventory',
                    'gallery'=>$uploads, 'cover_image'=>'test-photo-3.jpg', 'info_bedrooms'=>'3', 'info_bathrooms'=>'2',
                ]);
            } finally {
                app()->usePublicPath($originalPublicPath);
            }
            $created->assertRedirect('/admin/manage-rentals')->assertSessionHasNoErrors();
            $property=\App\Models\Property::where('description_en','like','%'.$token.'%')->sole();
            $gallery=json_decode($property->gallery, true);
            $this->assertCount(5, $gallery);
            $this->assertSame($gallery[2], $property->thumbnail, 'The selected third photo must remain the cover.');
            $this->assertSame('verified', $property->status);
            $this->assertSame('1234.56', (string)$property->price);
            $imagePath=$temporaryPublicPath.'/uploads/media/'.$property->thumbnail;
            $this->assertFileExists($imagePath);
            $this->assertSame('image/jpeg', getimagesize($imagePath)['mime']);
            $this->assertGreaterThan(0, filesize($imagePath));

            $backend=$this->get('/admin/manage-rentals')->assertOk()->assertSee($title)->assertSee('1,234.56');
            $frontend=$this->get('/search-properties?keyword='.$token)->assertOk();
            $backendDocument=new \DOMDocument(); @$backendDocument->loadHTML($backend->getContent());
            $backendXpath=new \DOMXPath($backendDocument);
            $backendRow=$backendXpath->query('//table[@id="dataTable"]//tr[td//span[normalize-space(.)="'.$title.'"]]')->item(0);
            $this->assertNotNull($backendRow);
            $backendImage=$backendXpath->query('.//img', $backendRow)->item(0)->getAttribute('src');

            $document=new \DOMDocument(); @$document->loadHTML($frontend->getContent());
            $xpath=new \DOMXPath($document);
            $cards=$xpath->query('//article[contains(@class,"property-rental-card")]');
            $this->assertSame(1, $cards->length);
            $card=$cards->item(0);
            $image=$xpath->query('.//img[contains(@class,"property-rental-card-main-image")]', $card)->item(0);
            $name=$xpath->query('.//a[contains(@class,"property-rental-card-title")]', $card)->item(0);
            $price=$xpath->query('.//*[contains(@class,"property-rental-card-price")]', $card)->item(0);
            $this->assertSame($backendImage, $image->getAttribute('src'), 'Backend and frontend must reference the same saved cover file.');
            $this->assertSame(asset('uploads/media/'.$property->thumbnail), $image->getAttribute('src'));
            $this->assertSame($title, trim($name->textContent));
            $symbol=DB::table('settings')->where('id',1)->value('currency_symbol');
            $this->assertSame($symbol.'1,234.56', trim($price->textContent));
        } finally {
            app()->usePublicPath($originalPublicPath);
            \Illuminate\Support\Facades\File::deleteDirectory($temporaryPublicPath);
            $this->assertDirectoryDoesNotExist($temporaryPublicPath);
        }
    }

    public function test_original_public_layout_keeps_real_counts_and_configured_branding(): void
    {
        DB::table('settings')->where('id', 1)->update([
            'footer_logo'=>'configured-footer.svg', 'app_image'=>'configured-app.jpg',
        ]);
        $response=$this->get('/')->assertOk()
            ->assertSee('home-flow-bg-image')->assertSee('banner_01.png')
            ->assertSee('app-feedback-review-card')->assertSee('Subscribe to our newsletter')
            ->assertSee('configured-footer.svg')->assertSee('configured-app.jpg')
            ->assertDontSee('main/css/frontend-ui.css', false)
            ->assertDontSee('main/js/frontend-ui.js', false)
            ->assertDontSee('class="dcx-ui dcx-ui-public"', false);
        $document=new \DOMDocument(); @$document->loadHTML($response->getContent()); $xpath=new \DOMXPath($document);
        $actual=[]; foreach($xpath->query('//*[contains(@class,"feature-offer-value")]') as $node) $actual[]=trim($node->textContent);
        $expected=[DB::table('properties')->where('user_type','admin'), DB::table('other_rentals')->where('user_type','admin')];
        if (DB::table('settings')->where('id',1)->value('verified_properties_only')==='yes') foreach($expected as $query) $query->where('status','verified');
        $this->assertSame([number_format($expected[0]->count()),number_format(DB::table('users')->count()),number_format($expected[1]->count()),number_format(DB::table('plans')->where('status','active')->count())],$actual);
    }

    public function test_saved_testimonials_appear_in_the_original_homepage_feedback_card(): void
    {
        $id=DB::table('testimonials')->insertGetId([
            'name'=>'Visible client', 'title'=>'Rental owner',
            'description'=>'A real review <b>from admin</b>', 'image'=>'client-review.jpg',
        ]);
        $response=$this->get('/')->assertOk();
        $document=new \DOMDocument(); @$document->loadHTML($response->getContent()); $xpath=new \DOMXPath($document);
        $card=$xpath->query('//*[@id="client-feedback"]')->item(0);
        $this->assertNotNull($card);
        $this->assertStringContainsString('Visible client', $card->textContent);
        $this->assertStringContainsString('Rental owner', $card->textContent);
        $this->assertStringContainsString('A real review from admin', $card->textContent);
        $this->assertSame(1,$xpath->query('.//img[@alt="Visible client"]', $card)->length);
        DB::table('testimonials')->where('id',$id)->update(['description'=>'Updated review from admin']);
        $this->get('/')->assertOk()->assertSee('Updated review from admin')->assertDontSee('A real review');
        DB::table('testimonials')->delete();
        $this->get('/')->assertOk()->assertSee('No client testimonials have been published yet.');
    }

    public function test_contact_uses_configured_details_and_the_existing_mail_workflow(): void
    {
        DB::table('settings')->where('id',1)->update(['support_email'=>'support@example.test','business_address'=>'Configured office address','whatsapp_link'=>'https://wa.me/85512345678']);
        $this->get('/contact')->assertOk()->assertSee('mailto:support@example.test',false)
            ->assertSee('Configured office address')->assertSee('https://wa.me/85512345678',false)
            ->assertSee('Configured%20office%20address',false)->assertDontSee('danenakvy');
        Mail::shouldReceive('send')->once()->with('mail.general', \Mockery::on(fn($data)=>$data['data']['email']==='support@example.test'), \Mockery::type('Closure'));
        $this->post('/contact-submit',['name'=>'Test visitor','email'=>'visitor@example.test','message'=>'Test enquiry'])->assertRedirect()->assertSessionHas('success');
        DB::table('settings')->where('id',1)->update(['support_email'=>null]);
        $this->get('/contact')->assertOk()->assertSee('Online enquiries are currently unavailable.');
        $this->post('/contact-submit',['name'=>'Test visitor','email'=>'visitor@example.test','message'=>'Test enquiry'])->assertRedirect()->assertSessionHas('error');
    }

    public function test_static_legal_links_are_connected(): void
    {
        $this->get('/')->assertOk()->assertSee('href="'.route('main.terms').'"',false)->assertSee('href="'.route('main.privacy-policy').'"',false);
        $this->get('/terms')->assertOk()->assertSee('Rental listings')->assertSee('Valuations and maps');
        $this->get('/privacy-policy')->assertOk()->assertSee('Cookies and browser storage');
        $this->get('/pages/terms-conditions')->assertRedirect(route('main.terms'));
        $this->get('/pages/arbitrary-managed-page')->assertNotFound();
    }
}
