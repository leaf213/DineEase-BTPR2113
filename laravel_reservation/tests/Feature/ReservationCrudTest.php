<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ReservationCrudTest extends TestCase
{
    use DatabaseTransactions;

    private string $tempSessionDir;
    private string $adminSessionId;
    private string $customerSessionId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempSessionDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'dineease_test_sess_' . bin2hex(random_bytes(6));
        mkdir($this->tempSessionDir, 0700, true);

        $this->adminSessionId = 'admintest' . bin2hex(random_bytes(10));
        $this->customerSessionId = 'custtest' . bin2hex(random_bytes(10));

        file_put_contents(
            $this->tempSessionDir . DIRECTORY_SEPARATOR . 'sess_' . $this->adminSessionId,
            'user_id|i:1;full_name|s:5:"Admin";role|s:5:"admin";'
        );
        file_put_contents(
            $this->tempSessionDir . DIRECTORY_SEPARATOR . 'sess_' . $this->customerSessionId,
            'user_id|i:2;full_name|s:8:"John Tan";role|s:8:"customer";'
        );

        config(['dineease.php_session_path' => $this->tempSessionDir]);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->tempSessionDir . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
            @unlink($file);
        }
        @rmdir($this->tempSessionDir);

        parent::tearDown();
    }

    public function test_index_displays_existing_seed_reservations_for_admin(): void
    {
        $response = $this->withUnencryptedCookie('PHPSESSID', $this->adminSessionId)
            ->get(route('reservations.index'));

        $response->assertOk();
        $response->assertSee('Table Reservation Management');
        $response->assertSee('John Tan');
        $response->assertSee('Home');
    }

    public function test_index_filters_by_status_and_search_for_admin(): void
    {
        Reservation::create([
            'user_id' => null,
            'customer_name' => 'Filter Target Guest',
            'customer_email' => 'filtertarget@example.com',
            'customer_phone' => '019-1112222',
            'reservation_date' => now()->addDays(2)->toDateString(),
            'reservation_time' => '20:00:00',
            'guest_count' => 2,
            'special_requests' => 'Birthday',
            'status' => 'Pending',
        ]);

        $response = $this->withUnencryptedCookie('PHPSESSID', $this->adminSessionId)
            ->get(route('reservations.index', [
                'status' => 'Confirmed',
                'search' => 'John',
            ]));

        $response->assertOk();
        $response->assertSee('John Tan');
        $response->assertDontSee('Filter Target Guest');
    }

    public function test_create_page_renders_form_and_admin_back_links(): void
    {
        $guestResponse = $this->get(route('reservations.create'));
        $guestResponse->assertOk();
        $guestResponse->assertSee('Reserve a Table');
        $guestResponse->assertSee('Back to DineEase Home');
        $guestResponse->assertSee('novalidate', false);

        $adminResponse = $this->withUnencryptedCookie('PHPSESSID', $this->adminSessionId)
            ->get(route('reservations.create'));
        $adminResponse->assertOk();
        $adminResponse->assertSee('Back to Reservations List');
        $adminResponse->assertSee(route('reservations.index'), false);
    }

    public function test_guest_and_customer_cannot_access_admin_reservation_routes(): void
    {
        $existing = Reservation::firstOrFail();

        // Guest blocked from index, edit, update, destroy
        $this->get(route('reservations.index'))
            ->assertRedirect(route('reservations.create'))
            ->assertSessionHas('error');

        $this->get(route('reservations.edit', $existing->reservation_id))
            ->assertRedirect(route('reservations.create'))
            ->assertSessionHas('error');

        $this->put(route('reservations.update', $existing->reservation_id), [])
            ->assertRedirect(route('reservations.create'))
            ->assertSessionHas('error');

        $this->delete(route('reservations.destroy', $existing->reservation_id))
            ->assertRedirect(route('reservations.create'))
            ->assertSessionHas('error');

        // Customer blocked from index, edit, update, destroy
        $this->withUnencryptedCookie('PHPSESSID', $this->customerSessionId)
            ->get(route('reservations.index'))
            ->assertRedirect(route('reservations.create'))
            ->assertSessionHas('error');

        $this->withUnencryptedCookie('PHPSESSID', $this->customerSessionId)
            ->get(route('reservations.edit', $existing->reservation_id))
            ->assertRedirect(route('reservations.create'))
            ->assertSessionHas('error');

        // Customer POST redirects to create (NOT admin index) with confirmation flash
        $this->withUnencryptedCookie('PHPSESSID', $this->customerSessionId)
            ->post(route('reservations.store'), [
                'customer_name' => 'Customer Guest',
                'customer_email' => 'john@gmail.com',
                'customer_phone' => '012-3456789',
                'reservation_date' => now()->addDays(2)->toDateString(),
                'reservation_time' => '18:30',
                'guest_count' => 3,
            ])
            ->assertRedirect(route('reservations.create'))
            ->assertSessionHas('success');
    }

    public function test_store_rejects_invalid_or_empty_input(): void
    {
        $response = $this->post(route('reservations.store'), [
            'customer_name' => '',
            'customer_email' => 'not-an-email',
            'customer_phone' => 'abc',
            'reservation_date' => '2020-01-01',
            'reservation_time' => '',
            'guest_count' => 25,
        ]);

        $response->assertSessionHasErrors([
            'customer_name',
            'customer_email',
            'customer_phone',
            'reservation_date',
            'reservation_time',
            'guest_count',
        ]);
    }

    public function test_full_crud_lifecycle_create_read_update_delete(): void
    {
        // CREATE (admin)
        $createResponse = $this->withUnencryptedCookie('PHPSESSID', $this->adminSessionId)
            ->post(route('reservations.store'), [
                'customer_name' => 'Test Guest',
                'customer_email' => 'testguest@example.com',
                'customer_phone' => '012-9988776',
                'reservation_date' => now()->addDays(2)->toDateString(),
                'reservation_time' => '18:30',
                'guest_count' => 5,
                'special_requests' => 'Corner table',
            ]);

        $createResponse->assertRedirect(route('reservations.index'));
        $createResponse->assertSessionHas('success');

        $reservation = Reservation::where('customer_email', 'testguest@example.com')->first();
        $this->assertNotNull($reservation);
        $this->assertSame('Pending', $reservation->status);
        $this->assertSame(5, $reservation->guest_count);

        // EDIT PAGE (admin)
        $editResponse = $this->withUnencryptedCookie('PHPSESSID', $this->adminSessionId)
            ->get(route('reservations.edit', $reservation->reservation_id));
        $editResponse->assertOk();
        $editResponse->assertSee('Test Guest');
        $editResponse->assertSee('novalidate', false);

        // UPDATE (admin)
        $updateResponse = $this->withUnencryptedCookie('PHPSESSID', $this->adminSessionId)
            ->put(route('reservations.update', $reservation->reservation_id), [
                'customer_name' => 'Test Guest Updated',
                'customer_email' => 'testguest@example.com',
                'customer_phone' => '012-9988776',
                'reservation_date' => now()->addDays(3)->toDateString(),
                'reservation_time' => '19:45',
                'guest_count' => 6,
                'status' => 'Confirmed',
                'special_requests' => 'Updated note',
            ]);

        $updateResponse->assertRedirect(route('reservations.index'));
        $updateResponse->assertSessionHas('success');

        $reservation->refresh();
        $this->assertSame('Test Guest Updated', $reservation->customer_name);
        $this->assertSame('Confirmed', $reservation->status);
        $this->assertSame(6, $reservation->guest_count);

        // DELETE (admin)
        $deleteResponse = $this->withUnencryptedCookie('PHPSESSID', $this->adminSessionId)
            ->delete(route('reservations.destroy', $reservation->reservation_id));
        $deleteResponse->assertRedirect(route('reservations.index'));
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('reservations', [
            'reservation_id' => $reservation->reservation_id,
        ]);
    }
}
