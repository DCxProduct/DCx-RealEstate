<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Appointment;
use App\Models\Role;
use App\Models\User;
use App\Notifications\GenericNotification;
use App\Support\AdminAccess;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AppointmentBookingTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(\Carbon\Carbon::parse('2026-12-23 10:00:00'));
        Notification::fake();
    }

    protected function tearDown(): void
    {
        $this->travelBack();
        parent::tearDown();
    }

    private function member(): User
    {
        return User::create([
            'name' => 'Appointment Visitor',
            'email' => 'appointment-'.bin2hex(random_bytes(6)).'@example.test',
            'phone' => '+855'.random_int(100000000, 999999999),
            'password' => 'unused',
            'status' => 'active',
        ]);
    }

    private function property(User|Admin $owner): int
    {
        $id = (int) DB::table('properties')->max('id') + 200;
        DB::table('properties')->insert([
            'id' => $id,
            'slug' => 'appointment-check-'.$id,
            'title_en' => 'Appointment check property',
            'status' => 'verified',
            'user_type' => $owner instanceof Admin ? 'admin' : 'user',
            'user_id' => $owner->id,
            'price' => '300',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return $id;
    }

    private function payload(int $property): array
    {
        return [
            'property' => $property,
            'date' => '24/12/2026',
            'time' => '2:00 PM',
            'message' => 'Appointment date regression check',
            'first_name' => 'Guest',
            'last_name' => 'Visitor',
            'contact' => '+85512345678',
            'email' => 'guest@example.test',
        ];
    }

    public function test_guest_booking_saves_the_display_date_as_a_database_date(): void
    {
        $owner = $this->member();
        $property = $this->property($owner);
        $this->from('/visit-property/appointment-check-'.$property)
            ->post(route('main.make-appointment'), $this->payload($property))
            ->assertRedirect('/visit-property/appointment-check-'.$property)
            ->assertSessionHasNoErrors()
            ->assertSessionHas('thanks', 'Visit Appointment Booked Successfully');

        $this->assertDatabaseHas('appointments', [
            'property_id' => $property,
            'date' => '2026-12-24',
            'time' => '14:00:00',
            'user_id' => null,
            'first_name' => 'Guest',
            'last_name' => 'Visitor',
            'email' => 'guest@example.test',
            'message' => 'Appointment date regression check',
        ]);
        Notification::assertSentTo($owner, GenericNotification::class);
    }

    public function test_member_booking_preserves_day_month_order_and_profile_details(): void
    {
        $owner = new Admin();
        $owner->name = 'Appointment admin';
        $owner->email = 'appointment-admin-'.bin2hex(random_bytes(6)).'@example.test';
        $owner->password = 'unused';
        $owner->save();
        $property = $this->property($owner);
        $visitor = $this->member();
        $payload = $this->payload($property);
        $payload['date'] = '05/01/2027';
        $this->actingAs($visitor)->from('/properties')
            ->post(route('main.make-appointment'), $payload)
            ->assertRedirect('/properties')->assertSessionHasNoErrors()->assertSessionHas('thanks');

        $this->assertDatabaseHas('appointments', [
            'property_id' => $property,
            'date' => '2027-01-05',
            'time' => '14:00:00',
            'user_id' => $visitor->id,
            'first_name' => 'Appointment',
            'last_name' => 'Visitor',
            'email' => $visitor->email,
            'contact' => $visitor->phone,
        ]);
        Notification::assertSentTo($owner, GenericNotification::class);
    }

    public function test_invalid_and_non_future_dates_still_return_validation_errors(): void
    {
        $property = $this->property($this->member());
        $before = Appointment::count();
        foreach (['31/02/2027', '2026-12-24', '23/12/2026', '22/12/2026', ''] as $date) {
            $payload = $this->payload($property);
            $payload['date'] = $date;
            $this->from('/properties')->post(route('main.make-appointment'), $payload)
                ->assertRedirect('/properties')->assertSessionHasErrors('date');
        }
        $this->assertSame($before, Appointment::count());
        Notification::assertNothingSent();
    }

    public function test_successful_booking_remains_visible_to_the_property_owner_and_admin(): void
    {
        $owner = $this->member();
        $property = $this->property($owner);
        $this->from('/properties')->post(route('main.make-appointment'), $this->payload($property))
            ->assertRedirect('/properties')->assertSessionHasNoErrors();
        $appointment = Appointment::where('property_id', $property)->sole();

        $this->actingAs($owner)->get(route('user.view-appointments'))->assertOk()
            ->assertViewHas('appointments', fn ($rows) => $rows->contains('id', $appointment->id));
        $this->actingAs($this->member())->get(route('user.view-appointments'))->assertOk()
            ->assertViewHas('appointments', fn ($rows) => !$rows->contains('id', $appointment->id));

        $role = new Role();
        $role->role = 'Appointment check';
        $role->permissions = json_encode(AdminAccess::validPermissions());
        $role->save();
        $admin = new Admin();
        $admin->name = 'Appointment check';
        $admin->email = 'appointment-list-admin-'.bin2hex(random_bytes(6)).'@example.test';
        $admin->password = 'unused';
        $admin->role = $role->id;
        $admin->save();
        $this->actingAs($admin, 'admin')->get(route('admin.view-appointments'))->assertOk()
            ->assertViewHas('appointments', fn ($rows) => $rows->contains('id', $appointment->id));
    }

    public function test_latest_submission_is_row_one_in_owner_and_admin_lists(): void
    {
        $owner = $this->member();
        $property = $this->property($owner);
        $older = $this->payload($property);
        $older['first_name'] = 'Alpha';
        $older['date'] = '31/12/2026';
        $this->from('/properties')->post(route('main.make-appointment'), $older)
            ->assertRedirect('/properties')->assertSessionHasNoErrors();
        $olderId = Appointment::where('property_id', $property)->sole()->id;

        $newer = $this->payload($property);
        $newer['first_name'] = 'Zulu';
        $this->from('/properties')->post(route('main.make-appointment'), $newer)
            ->assertRedirect('/properties')->assertSessionHasNoErrors();
        $newerId = Appointment::where('property_id', $property)->max('id');

        $role = new Role();
        $role->role = 'Appointment ordering check';
        $role->permissions = json_encode(AdminAccess::validPermissions());
        $role->save();
        $admin = new Admin();
        $admin->name = 'Appointment ordering check';
        $admin->email = 'appointment-order-'.bin2hex(random_bytes(6)).'@example.test';
        $admin->password = 'unused';
        $admin->role = $role->id;
        $admin->save();

        foreach (['user.view-appointments', 'admin.view-appointments'] as $route) {
            $this->actingAs($route === 'user.view-appointments' ? $owner : $admin, $route === 'user.view-appointments' ? 'web' : 'admin');
            $response = $this->get(route($route))->assertOk();
            $this->assertSame([(int) $newerId, $olderId], $response->viewData('appointments')->take(2)->pluck('id')->all());
            $dom = new \DOMDocument();
            @$dom->loadHTML($response->getContent());
            $xpath = new \DOMXPath($dom);
            $this->assertSame('#', trim($xpath->query('//table[@id="dataTable"]/thead/tr/th[1]')->item(0)->textContent));
            $this->assertSame('1', trim($xpath->query('//table[@id="dataTable"]/tbody/tr[1]/td[1]')->item(0)->textContent));
            $this->assertSame('2', trim($xpath->query('//table[@id="dataTable"]/tbody/tr[2]/td[1]')->item(0)->textContent));
            $this->assertStringContainsString('Zulu Visitor', $xpath->query('//table[@id="dataTable"]/tbody/tr[1]')->item(0)->textContent);
            $this->assertStringContainsString('Alpha Visitor', $xpath->query('//table[@id="dataTable"]/tbody/tr[2]')->item(0)->textContent);
        }
    }
}
