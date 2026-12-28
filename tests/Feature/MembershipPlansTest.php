<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MembershipPlansTest extends TestCase
{
    use DatabaseTransactions;

    private function member(): User
    {
        return User::create(['name'=>'Temporary membership check', 'email'=>'membership-'.bin2hex(random_bytes(8)).'@example.test', 'password'=>'unused-no-login', 'status'=>'active']);
    }

    private function admin(): Admin
    {
        $role = new Role();
        $role->role = 'Temporary plan/payment check';
        $role->permissions = json_encode(['plans.view', 'plans.create', 'plans.update', 'plans.delete', 'payments.view', 'payments.update']);
        $role->save();
        $admin = new Admin();
        $admin->name = 'Temporary plan/payment check';
        $admin->email = 'plan-admin-'.bin2hex(random_bytes(8)).'@example.test';
        $admin->password = 'unused-no-login';
        $admin->role = $role->id;
        $admin->save();
        return $admin;
    }

    private function plan(array $values = []): Plan
    {
        $plan = new Plan();
        foreach (array_replace(['title_en'=>'Plan '.bin2hex(random_bytes(6)), 'title_km'=>'Test plan', 'monthly_price'=>'19.75', 'yearly_price'=>'199.25',
            'allowed_properties'=>7, 'get_market_price'=>'yes', 'social_media_boost'=>'no', 'enable_trial'=>'no', 'status'=>'active'], $values) as $key => $value) {
            $plan->$key = $value;
        }
        $plan->save();
        return $plan->refresh();
    }

    private function subscription(User $member, Plan $plan, string $status = 'active'): Subscription
    {
        $item = new Subscription();
        $item->hash = 'membership-test-'.bin2hex(random_bytes(12));
        $item->user_id = $member->id;
        $item->plan_id = $plan->id;
        $item->status = $status;
        $item->type = 'subscription';
        $item->amount = $plan->monthly_price;
        $item->subscribe_date = now();
        $item->expiry_date = now()->addMonth();
        $item->save();
        return $item;
    }

    private function document(string $html): \DOMXPath
    {
        $document = new \DOMDocument();
        @$document->loadHTML($html);
        return new \DOMXPath($document);
    }

    public static function periods(): array
    {
        return ['monthly'=>['monthly', 30], 'yearly'=>['yearly', 365]];
    }

    public function test_plan_creation_editing_and_activation_update_membership_without_retired_features(): void
    {
        $admin = $this->admin();
        $member = $this->member();
        $payload = ['title_en'=>'Managed plan '.bin2hex(random_bytes(8)), 'title_km'=>'Managed plan', 'monthly_price'=>'19.75', 'yearly_price'=>'199.25',
            'allowed_properties'=>7, 'get_market_price'=>'yes', 'social_media_boost'=>'no', 'enable_trial'=>'yes', 'status'=>'on'];
        $this->actingAs($admin, 'admin')->post(route('admin.insert-plan'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $plan = Plan::where('title_en', $payload['title_en'])->sole();
        $response = $this->actingAs($member, 'web')->get(route('user.membership'))->assertOk()
            ->assertSee('19.75')->assertSee('199.25')->assertSee($plan->title_en)
            ->assertDontSee('View Downloads')->assertDontSee('View Affiliates');
        $this->assertTrue($response->viewData('plans')->contains('id', $plan->id));
        $updated = array_replace($payload, ['plan'=>$plan->id, 'monthly_price'=>'23.50', 'yearly_price'=>'235.00', 'allowed_properties'=>-1]);
        $this->actingAs($admin, 'admin')->post(route('admin.update-plan'), $updated)->assertRedirect()->assertSessionHasNoErrors();
        $this->actingAs($member, 'web')->get(route('user.membership'))->assertOk()->assertSee('23.50')->assertSee('235.00')->assertSee(__('contents.unlimitedProperties'));
        $this->actingAs($admin, 'admin')->get(route('admin.mark-inactive-plan', $plan->id))->assertRedirect();
        $response = $this->actingAs($member, 'web')->get(route('user.membership'))->assertOk();
        $this->assertFalse($response->viewData('plans')->contains('id', $plan->id));
        $this->assertNotSame($plan->id, $response->viewData('trialPlan')?->id);
        $this->actingAs($admin, 'admin')->get(route('admin.activate-plan', $plan->id))->assertRedirect();
        $this->assertSame('active', $plan->fresh()->status);
    }

    public function test_membership_marks_the_subscribed_plan_in_both_tabs_using_the_plan_id(): void
    {
        $member = $this->member();
        $plan = $this->plan();
        $other = $this->plan();
        $subscription = $this->subscription($member, $plan);
        if ($subscription->id === $plan->id) {
            $subscription->id = max(Subscription::max('id'), Plan::max('id')) + 100;
            DB::table('subscriptions')->where('hash', $subscription->hash)->update(['id'=>$subscription->id]);
        }
        $response = $this->actingAs($member, 'web')->get(route('user.membership'))->assertOk();
        $this->assertSame($plan->id, $response->viewData('currentPlan')->id);
        $this->assertNotNull($response->viewData('otherPlan'));
        $xpath = $this->document($response->getContent());
        foreach (['monthly', 'yearly'] as $tab) {
            $active = $xpath->query('//*[@id="'.$tab.'"]//div[contains(@class,"pr-column-wrapper") and contains(concat(" ",normalize-space(@class)," ")," active ")]');
            $this->assertSame(1, $active->length);
            $this->assertStringContainsString($plan->title_en, $active->item(0)->textContent);
            $this->assertSame(1, $xpath->query('.//button[@disabled]', $active->item(0))->length);
            $this->assertSame(0, $xpath->query('.//a[contains(@href,"/subscribe-plan/")]', $active->item(0))->length);
            $this->assertSame(1, $xpath->query('//*[@id="'.$tab.'"]//a[@href="'.route('user.subscribe-plan', [$other->id, $tab, 'subscription']).'"]')->length);
        }
    }

    #[DataProvider('periods')]
    public function test_free_subscription_keeps_existing_activation_and_period_rules(string $period, int $days): void
    {
        $this->freezeTime();
        $member = $this->member();
        $plan = $this->plan(['monthly_price'=>0, 'yearly_price'=>0]);
        $this->actingAs($member, 'web')->get(route('user.subscribe-plan', [$plan->id, $period, 'subscription']))
            ->assertRedirect(route('user.success'))->assertSessionHas('subscription');
        $subscription = Subscription::where('user_id', $member->id)->sole();
        $this->assertSame('inactive', $subscription->status);
        $this->assertSame('0.00', $subscription->amount);
        $this->assertSame(now()->addDays($days)->toDateTimeString(), $subscription->expiry_date);
        $this->get(route('user.success'))->assertRedirect(route('user.dashboard'));
        $this->assertSame('active', $subscription->fresh()->status);
        $this->get(route('user.post-rental'))->assertOk();
        $this->get(route('user.post-other-rental'))->assertOk();
    }

    public function test_trial_uses_existing_duration_and_cannot_be_repeated(): void
    {
        $this->freezeTime();
        DB::table('settings')->where('id', 1)->update(['trial_period'=>9]);
        $member = $this->member();
        $plan = $this->plan(['enable_trial'=>'yes']);
        $this->actingAs($member, 'web')->get(route('user.subscribe-plan', [$plan->id, 'monthly', 'trial']))->assertRedirect(route('user.success'));
        $subscription = Subscription::where('user_id', $member->id)->sole();
        $this->assertSame('trial', $subscription->type);
        $this->assertSame(now()->addDays(9)->toDateTimeString(), $subscription->expiry_date);
        $this->get(route('user.success'))->assertRedirect(route('user.dashboard'));
        $this->from(route('user.membership'))->get(route('user.subscribe-plan', [$plan->id, 'monthly', 'trial']))
            ->assertRedirect(route('user.membership'))->assertSessionHas('error', 'Already used trial for this plan.');
        $this->assertSame(1, Subscription::where('user_id', $member->id)->count());
    }

    #[DataProvider('periods')]
    public function test_paid_checkout_uses_stored_plan_prices_without_contacting_a_gateway(string $period, int $days): void
    {
        $this->freezeTime();
        DB::table('settings')->where('id', 1)->update(['default_gateway'=>'stripe', 'stripe_status'=>'active', 'stripe_secret_key'=>'sk_test_local_fixture']);
        $member = $this->member();
        $plan = $this->plan();
        $expected = $period === 'monthly' ? $plan->monthly_price : $plan->yearly_price;
        $client = $this->createMock(\Stripe\HttpClient\ClientInterface::class);
        $client->expects($this->once())->method('request')->willReturnCallback(function ($method, $url, $headers, $params) use ($expected) {
            $this->assertSame('post', $method);
            $this->assertSame((float)$expected * 100, (float)$params['line_items'][0]['price_data']['unit_amount']);
            return [json_encode(['id'=>'cs_test_local_membership', 'object'=>'checkout.session', 'url'=>'https://checkout.stripe.com/local-test-only']), 200, []];
        });
        $previousClient = \Stripe\ApiRequestor::httpClient();
        \Stripe\ApiRequestor::setHttpClient($client);
        try {
            $this->actingAs($member, 'web')->get(route('user.subscribe-plan', [$plan->id, $period, 'subscription']))
                ->assertRedirect('https://checkout.stripe.com/local-test-only');
        } finally {
            \Stripe\ApiRequestor::setHttpClient($previousClient);
        }
        $subscription = Subscription::where('user_id', $member->id)->sole();
        $this->assertSame('inactive', $subscription->status);
        $this->assertSame($expected, $subscription->amount);
        $this->assertSame(now()->addDays($days)->toDateTimeString(), $subscription->expiry_date);
    }

    #[DataProvider('periods')]
    public function test_qr_submission_stays_pending_until_normal_admin_approval(string $period, int $days): void
    {
        $this->freezeTime();
        Notification::fake();
        $member = $this->member();
        $plan = $this->plan();
        $price = $period === 'monthly' ? $plan->monthly_price : $plan->yearly_price;
        $this->actingAs($member, 'web')->get(route('user.payment.manual', ['plan'=>$plan->id, 'price'=>$price]))->assertOk()->assertViewHas('plan', fn($value)=>$value->id === $plan->id);
        $originalPublicPath = public_path();
        $temporaryPublicPath = sys_get_temp_dir().'/dcx-membership-payment-'.bin2hex(random_bytes(8));
        mkdir($temporaryPublicPath, 0700, true);
        try {
            app()->usePublicPath($temporaryPublicPath);
            try {
                $this->post(route('user.payment.manual.submit'), ['plan_id'=>$plan->id, 'amount'=>$price, 'payment_slip'=>UploadedFile::fake()->image('local-test-slip.png')])
                    ->assertRedirect(route('user.my-subscriptions'))->assertSessionHasNoErrors();
            } finally {
                app()->usePublicPath($originalPublicPath);
            }
            $subscription = Subscription::where('user_id', $member->id)->sole();
            $payment = DB::table('payments')->where('user_id', $member->id)->sole();
            $this->assertSame('pending', $subscription->status);
            $this->assertSame('pending', $payment->status);
            $this->assertFileExists($temporaryPublicPath.'/uploads/payment_slips/'.$payment->payment_proof);
            $expiry = $period === 'monthly' ? now()->addMonth() : now()->addYear();
            $this->assertSame($expiry->toDateTimeString(), $subscription->expiry_date);
            $this->get(route('user.my-subscriptions'))->assertOk()->assertSee($subscription->hash)->assertSee('Pending');
            $this->get(route('user.post-rental'))->assertRedirect(route('user.membership'));
            $this->get(route('user.post-other-rental'))->assertRedirect(route('user.membership'));
            $this->get(route('user.valuations.create'))->assertOk();
            $this->actingAs($this->admin(), 'admin')->get(route('admin.payment.approve', $payment->id))->assertRedirect()->assertSessionHas('success');
            $this->assertSame('active', $subscription->fresh()->status);
            $this->assertSame($expiry->toDateTimeString(), $subscription->fresh()->expiry_date);
            $this->assertSame('active', DB::table('payments')->where('id', $payment->id)->value('status'));
            $this->actingAs($member->fresh(), 'web')->get(route('user.post-rental'))->assertOk();
            $this->get(route('user.post-other-rental'))->assertOk();
        } finally {
            app()->usePublicPath($originalPublicPath);
            File::deleteDirectory($temporaryPublicPath);
        }
    }

    public function test_admin_rejection_and_inactive_plans_keep_existing_access_rules(): void
    {
        Notification::fake();
        $member = $this->member();
        $plan = $this->plan();
        $subscription = $this->subscription($member, $plan, 'pending');
        $payment = DB::table('payments')->insertGetId(['user_id'=>$member->id, 'plan_id'=>$plan->id, 'amount'=>$plan->monthly_price, 'status'=>'pending']);
        $this->actingAs($this->admin(), 'admin')->get(route('admin.payment.reject', $payment))->assertRedirect();
        $this->assertSame('failed', $subscription->fresh()->status);
        $this->assertSame('failed', DB::table('payments')->where('id', $payment)->value('status'));
        $plan->status = 'inactive';
        $plan->save();
        $this->actingAs($member, 'web')->from(route('user.membership'))->get(route('user.subscribe-plan', [$plan->id, 'monthly', 'subscription']))
            ->assertRedirect(route('user.membership'))->assertSessionHas('error');
        $this->assertSame(1, Subscription::where('user_id', $member->id)->count());
        $this->get(route('user.post-rental'))->assertRedirect(route('user.membership'));
        $this->get(route('user.valuations.create'))->assertOk();
    }

    public function test_existing_downgrade_and_subscribed_plan_deletion_rules_are_preserved(): void
    {
        $member = $this->member();
        $current = $this->plan(['monthly_price'=>'100.00', 'yearly_price'=>'1000.00']);
        $lower = $this->plan(['monthly_price'=>'10.00', 'yearly_price'=>'100.00']);
        $subscription = $this->subscription($member, $current);
        foreach (['monthly', 'yearly'] as $period) {
            $this->actingAs($member, 'web')->from(route('user.membership'))
                ->get(route('user.subscribe-plan', [$lower->id, $period, 'subscription']))
                ->assertRedirect(route('user.membership'))->assertSessionHas('error', 'Downgrade not allowed.');
        }
        $this->assertSame(1, Subscription::where('user_id', $member->id)->count());
        $this->get(route('user.my-subscriptions'))->assertOk()->assertSee($subscription->hash)->assertSee($current->title_en);
        $this->actingAs($this->admin(), 'admin')->from(route('admin.manage-plans'))
            ->get(route('admin.delete-plan', $current->id))->assertRedirect(route('admin.manage-plans'))->assertSessionHas('error');
        $this->assertNotNull($current->fresh());
        $this->get(route('admin.delete-plan', $lower->id))->assertRedirect(route('admin.manage-plans'))->assertSessionHas('success');
        $this->assertNull($lower->fresh());
    }
}
