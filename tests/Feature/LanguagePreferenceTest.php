<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminAccess;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LanguagePreferenceTest extends TestCase
{
    use DatabaseTransactions;

    private function language(string $html, string $locale, bool $selector = false): void
    {
        $dom=new \DOMDocument();@$dom->loadHTML('<?xml encoding="UTF-8">'.$html);$xpath=new \DOMXPath($dom);
        $this->assertSame($locale,$xpath->query('//html')->item(0)->getAttribute('lang'));
        $this->assertSame('no',$xpath->query('//html')->item(0)->getAttribute('translate'));
        $this->assertSame(1,$xpath->query('//meta[@name="google" and @content="notranslate"]')->length);
        $this->assertSame(0,$xpath->query('//script[contains(@src,"translate.google.com/translate_a/")]')->length);
        $this->assertStringNotContainsString('googleTranslateElementInit',$html);
        $this->assertStringNotContainsString('setLanguage(', $html);
        if($selector){
            $toggles=$xpath->query('//form[contains(@class,"dashboard-language-toggle")]');
            if($toggles->length){
                $this->assertSame(1,$toggles->length);
                $form=$toggles->item(0);
                $this->assertSame('POST',$form->getAttribute('method'));
                $this->assertSame(route('switch.language'),$form->getAttribute('action'));
                $this->assertSame(1,$xpath->query('.//input[@name="_token"]',$form)->length);
                $this->assertSame($locale==='en'?'km':'en',$xpath->query('.//input[@name="locale"]',$form)->item(0)->getAttribute('value'));
                $button=$xpath->query('.//button[@type="submit"]',$form)->item(0);
                $this->assertNotEmpty($button->getAttribute('aria-label'));
                $this->assertSame($locale==='en'?'🇺🇸':'🇰🇭',trim($button->textContent));
                $this->assertSame(0,$xpath->query('//select[@name="locale"]')->length);
                return;
            }
            $options=$xpath->query('//select[@name="locale"]/option[@selected]');
            $this->assertSame(1,$options->length);
            $this->assertSame($locale,$options->item(0)->getAttribute('value'));
        }
    }

    private function member(): User
    {
        return User::create(['name'=>'Language check','email'=>'locale-'.bin2hex(random_bytes(6)).'@example.test','password'=>'unused','status'=>'active']);
    }

    private function admin(): Admin
    {
        $role=new Role();$role->role='Language check';$role->permissions=json_encode(AdminAccess::validPermissions());$role->save();
        $admin=new Admin();$admin->name='Language check';$admin->email='locale-admin-'.bin2hex(random_bytes(6)).'@example.test';$admin->password='unused';$admin->role=$role->id;$admin->save();
        return $admin;
    }

    public function test_fresh_sessions_render_english_without_loading_an_auto_translator(): void
    {
        $this->language($this->get('/terms')->assertOk()->assertSessionHas('locale','en')->getContent(),'en');
        $this->get('/privacy-policy')->assertOk()->assertSessionHas('locale','en');
        $this->assertSame('en',app()->getLocale());
    }

    public function test_explicit_language_choice_is_consistent_across_public_member_and_admin_pages(): void
    {
        $this->actingAs($this->member(),'web');$this->actingAs($this->admin(),'admin');
        foreach(['km','en','km'] as $locale){
            $this->from('/terms')->post('/switch-language',['locale'=>$locale])->assertRedirect('/terms')->assertSessionHas('locale',$locale);
            foreach(['/terms','/privacy-policy','/contact','/properties','/rentals'] as $path){
                $response=$this->get($path)->assertOk()->assertSessionHas('locale',$locale);
                $this->language($response->getContent(),$locale);
            }
            foreach(['/user/dashboard','/user/wishlist','/admin/dashboard','/admin/geo-locations'] as $path){
                $this->language($this->get($path)->assertOk()->assertSessionHas('locale',$locale)->getContent(),$locale,true);
            }
            $this->get('/rental-location/area?province=12')->assertOk()->assertSessionHas('locale',$locale);
        }
    }

    public function test_invalid_language_requests_cannot_replace_the_current_choice(): void
    {
        $this->withSession(['locale'=>'km']);
        foreach([[],['locale'=>'fr'],['locale'=>''],['locale'=>null],['locale'=>['en']],['locale'=>'KM'],['locale'=>123]] as $payload){
            $this->postJson('/switch-language',$payload)->assertUnprocessable()->assertSessionHas('locale','km');
        }
        $this->language($this->get('/terms?locale=en')->assertOk()->getContent(),'km');
    }

    public function test_dashboard_interfaces_translate_in_both_languages_without_changing_form_codes(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $this->actingAs($this->member(), 'web');
        foreach (['km', 'en'] as $locale) {
            $this->withSession(['locale' => $locale]);
            foreach (['/admin/dashboard', '/admin/valuations/records', '/admin/valuations/boundaries',
                '/admin/valuations/records/create', '/admin/valuations/boundaries/create',
                '/admin/valuation-imports', '/admin/valuation-imports/create', '/admin/add-role',
                '/admin/manage-plans', '/admin/create-admin', '/user/dashboard', '/user/view-appointments', '/user/membership'] as $path) {
                $response = $this->get($path)->assertOk();
                $dom = new \DOMDocument();
                @$dom->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
                $xpath = new \DOMXPath($dom);
                foreach ($xpath->query('//*[@id="admin-content"]//h1 | //*[@id="member-content"]//h1 | //nav[@aria-label="'.__('Admin menu').'"]//a/span[1]') as $label) {
                    if ($locale === 'km') $this->assertMatchesRegularExpression('/[\x{1780}-\x{17FF}]/u', $label->textContent, $path.' has an untranslated heading/menu');
                }
            }
            $records = $this->get('/admin/valuations/records')->assertOk();
            $dom = new \DOMDocument();
            @$dom->loadHTML('<?xml encoding="UTF-8">'.$records->getContent());
            $xpath = new \DOMXPath($dom);
            $this->assertSame(__('Case, address, type or source'), $xpath->query('//*[@id="va-search"]')->item(0)->getAttribute('placeholder'));
            $this->assertSame(__('Actions'), trim($xpath->query('//table/thead/tr/th[last()]')->item(0)->textContent));
            $values = [];
            foreach ($xpath->query('//select[@name="status"]/option') as $option) $values[] = $option->getAttribute('value');
            $this->assertSame(['', 'draft', 'pending_review', 'reviewed', 'published', 'archived'], $values);
        }
    }

    public function test_english_and_khmer_catalogs_have_identical_keys_and_core_labels_are_translated(): void
    {
        $english = json_decode(file_get_contents(resource_path('lang/en.json')), true, flags: JSON_THROW_ON_ERROR);
        $khmer = json_decode(file_get_contents(resource_path('lang/km.json')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame(array_keys($english), array_keys($khmer));
        foreach (['Valuation Records','Reference Boundaries','Search','Actions','Permissions','Appointments',
            'Manage Payments','Manage Plans','Rental Types','Other Rental Types','Control center',
            'Submit for review','Save draft','No data available in table','Show _MENU_ entries'] as $key) {
            $this->assertMatchesRegularExpression('/[\x{1780}-\x{17FF}]/u', $khmer[$key], $key);
        }
    }

    public function test_old_invalid_or_empty_session_values_normalize_to_english(): void
    {
        foreach([null,'','fr',['km']] as $invalid){
            $this->withSession(['locale'=>$invalid]);
            $this->language($this->get('/terms')->assertOk()->assertSessionHas('locale','en')->getContent(),'en');
        }
    }

    public function test_logout_preserves_language_while_clearing_the_authenticated_session(): void
    {
        foreach(['web','admin'] as $guard){
            $this->actingAs($guard==='web'?$this->member():$this->admin(),$guard);
            $this->withSession(['locale'=>'km','private-test-marker'=>'must be cleared']);
            $this->get($guard==='web'?'/user/dashboard':'/admin/dashboard')->assertOk();
            $oldId=session()->getId();$oldToken=session()->token();
            $this->get($guard==='web'?'/user/logout':'/admin/logout')->assertRedirect()->assertSessionHas('locale','km')->assertSessionMissing('private-test-marker');
            $this->assertGuest($guard);
            $this->assertNotSame($oldId,session()->getId());
            $this->assertNotSame($oldToken,session()->token());
            $this->language($this->get('/terms')->assertOk()->getContent(),'km');
        }
    }

    public function test_error_pages_keep_the_selected_language_instead_of_resetting_to_english(): void
    {
        $this->withSession(['locale'=>'km']);
        app()->setLocale('en');
        $this->language($this->get('/pages/missing-language-check-page')->assertNotFound()->getContent(),'km',true);
        $this->get('/admin/manage-pages')->assertNotFound()->assertSessionHas('locale','km');
    }
}
