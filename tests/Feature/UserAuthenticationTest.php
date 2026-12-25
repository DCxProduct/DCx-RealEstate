<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class UserAuthenticationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_identifier_detection_accepts_local_phones_and_existing_email_international_formats(): void
    {
        foreach (['015916217', '0123456789', '+85515916217', '85515916217'] as $phone) {
            $this->assertSame('phone', identifyInputType($phone));
        }
        $this->assertSame('email', identifyInputType('member@example.test'));
        foreach (['not-a-contact', '12345', 'member@', '01234567890123456'] as $invalid) {
            $this->assertSame('unknown', identifyInputType($invalid));
        }
    }

    public function test_registration_and_password_login_work_for_email_and_phone_formats(): void
    {
        Mail::fake();
        $local = '0'.random_int(10000000, 99999999);
        $identifiers = [
            ['email', 'auth-'.bin2hex(random_bytes(8)).'@example.test'],
            ['phone', $local],
            ['phone', '0'.random_int(100000000, 999999999)],
            ['phone', '+855'.random_int(10000000, 99999999)],
        ];
        $password = 'Temporary-auth-check-123';
        foreach ($identifiers as [$field, $identifier]) {
            Auth::guard('web')->logout();
            $this->from(route('main.home'))->post(route('auth.register'), [
                'name'=>'Temporary authentication test', 'username'=>$identifier,
                'password'=>$password, 'password_confirmation'=>$password,
            ])->assertRedirect(route('main.home'))->assertSessionHasNoErrors();
            $user = User::where($field, $identifier)->sole();
            $this->assertAuthenticatedAs($user, 'web');
            $this->assertTrue(Hash::check($password, $user->password));

            Auth::guard('web')->logout();
            $this->from(route('main.home'))->post(route('auth.login'), [
                'username'=>$identifier, 'password'=>'Incorrect-test-password',
            ])->assertRedirect(route('main.home'))->assertSessionHasErrors('username');
            $this->assertGuest('web');

            $this->from(route('main.home'))->post(route('auth.login'), [
                'username'=>$identifier, 'password'=>$password,
            ])->assertRedirect(route('main.home'))->assertSessionHasNoErrors();
            $this->assertAuthenticatedAs($user, 'web');

            Auth::guard('web')->logout();
            $before = User::count();
            $this->from(route('main.home'))->post(route('auth.register'), [
                'name'=>'Duplicate test', 'username'=>$identifier,
                'password'=>$password, 'password_confirmation'=>$password,
            ])->assertRedirect(route('main.home'))->assertSessionHasErrors('username');
            $this->assertSame($before, User::count());
            $this->assertGuest('web');
        }
        Mail::assertNothingSent();
    }

    public function test_invalid_identifiers_return_validation_errors_without_authentication_or_fake_registration(): void
    {
        $before = User::count();
        foreach (['not-a-contact', '12345', 'member@', ['invalid']] as $identifier) {
            $this->from(route('main.home'))->post(route('auth.login'), [
                'username'=>$identifier, 'password'=>'Temporary-auth-check-123',
            ])->assertRedirect(route('main.home'))->assertSessionHasErrors('username');
            $this->assertGuest('web');
            $this->from(route('main.home'))->post(route('auth.register'), [
                'name'=>'Invalid identifier test', 'username'=>$identifier,
                'password'=>'Temporary-auth-check-123', 'password_confirmation'=>'Temporary-auth-check-123',
            ])->assertRedirect(route('main.home'))->assertSessionHasErrors('username');
            $this->assertGuest('web');
        }
        $this->assertSame($before, User::count());
    }
}
