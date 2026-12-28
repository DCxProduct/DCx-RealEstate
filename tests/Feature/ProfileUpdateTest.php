<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use DatabaseTransactions;

    public static function accounts(): array
    {
        return ['member' => ['web', 'user'], 'admin' => ['admin', 'admin']];
    }

    private function account(string $area): User|Admin
    {
        $account = $area === 'user' ? new User() : new Admin();
        $account->name = 'Temporary profile check';
        $account->email = 'profile-'.bin2hex(random_bytes(8)).'@example.test';
        $account->phone = '0'.random_int(100000000, 999999999);
        $account->password = Hash::make('Profile-test-original-123');
        $account->status = 'active';
        if ($area === 'admin') {
            $role = new Role();
            $role->role = 'Temporary profile check';
            $role->permissions = '[]';
            $role->save();
            $account->role = $role->id;
        }
        $account->save();
        return $account->refresh();
    }

    #[DataProvider('accounts')]
    public function test_my_profile_dropdown_opens_the_existing_form(string $guard, string $area): void
    {
        $account = $this->account($area);
        $this->actingAs($account, $guard);
        $response = $this->get(route($area.'.edit-profile'))->assertOk();
        $document = new \DOMDocument();
        @$document->loadHTML($response->getContent());
        $xpath = new \DOMXPath($document);
        $link = $xpath->query('//a[contains(@class,"dropdown-item") and @href="'.route($area.'.edit-profile').'"]');
        $this->assertSame(1, $link->length);
        $this->assertStringContainsString('My Profile', $link->item(0)->textContent);
        $this->assertSame(0, $xpath->query('//aside//nav//a[@href="'.route($area.'.edit-profile').'"]')->length);
        $this->assertSame(1, $xpath->query('//form[@method="post" and @action="'.route($area.'.update-profile').'"]')->length);
        $this->assertSame($area === 'user' ? 1 : 0, $xpath->query('//input[@name="email"][@readonly]')->length);
    }

    #[DataProvider('accounts')]
    public function test_saving_normal_details_with_a_blank_password_preserves_the_existing_password(string $guard, string $area): void
    {
        $account = $this->account($area);
        $other = $this->account($area);
        $otherBefore = $other->getAttributes();
        $password = $account->password;
        $email = $account->email;
        $role = $account->role;
        $phone = '0'.random_int(100000000, 999999999);
        $newEmail = 'updated-'.bin2hex(random_bytes(8)).'@example.test';
        $this->actingAs($account, $guard)->from(route($area.'.edit-profile'))
            ->post(route($area.'.update-profile'), [
                'name' => 'Updated profile name', 'phone' => $phone,
                'email' => $area === 'admin' ? $newEmail : $email, 'password' => '',
            ])->assertRedirect(route($area.'.edit-profile'))->assertSessionHasNoErrors()->assertSessionHas('success');
        $account->refresh();
        $this->assertSame('Updated profile name', $account->name);
        $this->assertSame($phone, $account->phone);
        $this->assertSame($password, $account->password);
        $this->assertSame($area === 'admin' ? $newEmail : $email, $account->email);
        $this->assertSame($role, $account->role);
        $this->assertSame($otherBefore, $other->fresh()->getAttributes());
        $this->get(route($area.'.edit-profile'))->assertOk()->assertSee('Updated profile name')->assertSee($phone);
    }

    #[DataProvider('accounts')]
    public function test_an_entered_password_is_saved_using_the_existing_hashing_flow(string $guard, string $area): void
    {
        $account = $this->account($area);
        $this->actingAs($account, $guard)->from(route($area.'.edit-profile'))
            ->post(route($area.'.update-profile'), [
                'name' => $account->name, 'phone' => $account->phone,
                'email' => $account->email, 'password' => 'Profile-test-updated-456',
            ])->assertRedirect(route($area.'.edit-profile'))->assertSessionHasNoErrors();
        $account->refresh();
        $this->assertTrue(Hash::check('Profile-test-updated-456', $account->password));
        $this->assertFalse(Hash::check('Profile-test-original-123', $account->password));
    }

    #[DataProvider('accounts')]
    public function test_required_fields_still_reject_invalid_saves_without_changing_the_account(string $guard, string $area): void
    {
        $account = $this->account($area);
        $before = $account->getAttributes();
        $this->actingAs($account, $guard)->from(route($area.'.edit-profile'))
            ->post(route($area.'.update-profile'), ['name' => '', 'phone' => '', 'email' => $account->email])
            ->assertRedirect(route($area.'.edit-profile'))->assertSessionHasErrors(['name', 'phone']);
        $this->assertSame($before, $account->fresh()->getAttributes());
    }

    #[DataProvider('accounts')]
    public function test_photo_upload_display_and_delete_use_the_existing_profile_workflow(string $guard, string $area): void
    {
        $account = $this->account($area);
        $this->actingAs($account, $guard);
        $originalPublicPath = public_path();
        $temporaryPublicPath = sys_get_temp_dir().'/dcx-profile-check-'.bin2hex(random_bytes(8));
        mkdir($temporaryPublicPath, 0700, true);
        try {
            app()->usePublicPath($temporaryPublicPath);
            try {
                $this->from(route($area.'.edit-profile'))->post(route($area.'.update-profile'), [
                    'name' => $account->name, 'phone' => $account->phone, 'email' => $account->email,
                    'password' => '', 'profile_Pic' => UploadedFile::fake()->image('avatar.png', 24, 24),
                ])->assertRedirect(route($area.'.edit-profile'))->assertSessionHasNoErrors();
            } finally {
                app()->usePublicPath($originalPublicPath);
            }
            $account->refresh();
            $this->assertNotEmpty($account->profile_picture);
            $relativePath = 'main/images/'.$area.'/'.$account->profile_picture;
            $this->assertFileExists($temporaryPublicPath.'/'.$relativePath);
            $this->get(route($area.'.edit-profile'))->assertOk()->assertSee(asset($relativePath), false);
            app()->usePublicPath($temporaryPublicPath);
            try {
                $this->from(route($area.'.edit-profile'))->get(route($area.'.delete-profile-pic'))
                    ->assertRedirect(route($area.'.edit-profile'))->assertSessionHas('success');
                $this->assertNull($account->fresh()->profile_picture);
                $this->assertFileDoesNotExist($temporaryPublicPath.'/'.$relativePath);
            } finally {
                app()->usePublicPath($originalPublicPath);
            }
        } finally {
            app()->usePublicPath($originalPublicPath);
            File::deleteDirectory($temporaryPublicPath);
        }
    }

    #[DataProvider('accounts')]
    public function test_an_existing_phone_returns_validation_feedback_without_changing_the_profile(string $guard, string $area): void
    {
        $account = $this->account($area);
        $other = $this->account($area);
        $before = $account->getAttributes();
        $this->actingAs($account, $guard)->from(route($area.'.edit-profile'))
            ->post(route($area.'.update-profile'), [
                'name' => $account->name, 'phone' => $other->phone, 'email' => $account->email,
            ])->assertRedirect(route($area.'.edit-profile'))->assertSessionHasErrors('phone');
        $this->assertSame($before, $account->fresh()->getAttributes());
    }

    public function test_guests_cannot_open_or_submit_profile_updates(): void
    {
        $this->get(route('user.edit-profile'))->assertRedirect(route('login'));
        $this->post(route('user.update-profile'), [])->assertRedirect(route('login'));
        $this->get(route('admin.edit-profile'))->assertRedirect(route('auth.admin-login'));
        $this->post(route('admin.update-profile'), [])->assertRedirect(route('auth.admin-login'));
    }

    public function test_admin_email_validation_prevents_duplicate_or_invalid_email_saves(): void
    {
        $admin = $this->account('admin');
        $other = $this->account('admin');
        $this->actingAs($admin, 'admin');
        foreach ([$other->email, 'invalid-email'] as $email) {
            $this->from(route('admin.edit-profile'))->post(route('admin.update-profile'), [
                'name' => $admin->name, 'phone' => $admin->phone, 'email' => $email,
            ])->assertRedirect(route('admin.edit-profile'))->assertSessionHasErrors('email');
        }
        $this->assertSame($admin->email, $admin->fresh()->email);
    }
}
