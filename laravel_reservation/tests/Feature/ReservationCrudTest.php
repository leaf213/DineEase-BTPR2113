<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ReservationCrudTest extends TestCase
{
    use DatabaseTransactions;

    public function test_index_displays_existing_seed_reservations(): void
    {
        $response = $this->get(route('reservations.index'));

        $response->assertOk();
        $response->assertSee('Table Reservation Management');
        $response->assertSee('John Tan');
        $response->assertSee('Alex Wong');
        $response->assertSee('Back to DineEase Home');
    }

    public function test_index_filters_by_status_and_search(): void
    {
        $response = $this->get(route('reservations.index', [
            'status' => 'Confirmed',
            'search' => 'John',
        ]));

        $response->assertOk();
        $response->assertSee('John Tan');
        $response->assertDontSee('Alex Wong');
    }

    public function test_create_page_renders_form(): void
    {
        $response = $this->get(route('reservations.create'));

        $response->assertOk();
        $response->assertSee('Reserve a Table');
        $response->assertSee('customer_name');
        $response->assertSee('guest_count');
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
        // CREATE
        $createResponse = $this->post(route('reservations.store'), [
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

        // EDIT PAGE
        $editResponse = $this->get(route('reservations.edit', $reservation->reservation_id));
        $editResponse->assertOk();
        $editResponse->assertSee('Test Guest');

        // UPDATE
        $updateResponse = $this->put(route('reservations.update', $reservation->reservation_id), [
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

        // DELETE
        $deleteResponse = $this->delete(route('reservations.destroy', $reservation->reservation_id));
        $deleteResponse->assertRedirect(route('reservations.index'));
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('reservations', [
            'reservation_id' => $reservation->reservation_id,
        ]);
    }
}
