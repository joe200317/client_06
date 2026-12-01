<?php

namespace Tests\Feature;

use App\Enums\SessionBookingCategory;
use App\Models\Service;
use App\Models\SessionBooking;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_book_a_session(): void
    {
        $service = Service::factory()->create([
            'title' => 'Corporate Programs',
            'is_active' => true,
        ]);

        $payload = [
            '_form' => 'session_booking',
            'name' => 'Rahul Mehta',
            'email' => 'rahul@example.com',
            'category' => SessionBookingCategory::CorporateMind->value,
            'service_id' => $service->id,
            'message' => 'Looking to book a corporate workshop for our leadership team.',
        ];

        $this->from(route('home'))
            ->post(route('bookings.store'), $payload)
            ->assertRedirect(route('home'))
            ->assertSessionHas('booking_success');

        $this->assertDatabaseHas('session_bookings', [
            'email' => 'rahul@example.com',
            'category' => SessionBookingCategory::CorporateMind->value,
            'service_id' => $service->id,
            'program' => 'Corporate Programs',
        ]);

        $this->assertSame(1, SessionBooking::count());
    }

    public function test_session_booking_requires_valid_fields(): void
    {
        $this->from(route('home'))
            ->post(route('bookings.store'), [
                '_form' => 'session_booking',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors(['name', 'email', 'category', 'service_id', 'message']);
    }

    public function test_admin_can_view_booked_sessions(): void
    {
        $this->seed(ContentSeeder::class);

        $admin = User::where('email', 'admin@mindtraining.in')->firstOrFail();
        $service = Service::query()->firstOrFail();

        $booking = SessionBooking::factory()->create([
            'service_id' => $service->id,
            'program' => $service->title,
            'is_read' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee($booking->name);

        $this->actingAs($admin)
            ->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee($booking->email);

        $this->assertTrue($booking->fresh()->is_read);
    }
}
