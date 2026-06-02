<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private Room $room;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);

        // Create admin user
        $this->admin = User::factory()->create([
            'name' => 'Admin Sri',
            'email' => 'admin_sri@example.com',
        ]);
        $this->admin->assignRole($adminRole);

        // Create normal user
        $this->user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);
        $this->user->assignRole($userRole);

        // Create a room
        $this->room = Room::create([
            'name' => 'Standard Deluxe',
            'slug' => 'standard-deluxe',
            'type' => 'deluxe',
            'price' => 500000,
            'capacity' => 2,
            'bed_type' => 'Queen Bed',
            'description' => 'A standard deluxe room.',
            'rating' => 4.5,
            'amenities' => json_encode(['WiFi', 'AC', 'TV']),
        ]);
    }

    public function test_unauthenticated_user_cannot_access_confirm(): void
    {
        $response = $this->post(route('booking.confirm'), [
            'room_id' => $this->room->id,
            'check_in' => now()->addDay()->toDateString(),
            'nights' => 2,
            'guest_count' => 2,
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_confirm_booking_details(): void
    {
        $checkIn = now()->addDay()->toDateString();
        $response = $this->actingAs($this->user)->post(route('booking.confirm'), [
            'room_id' => $this->room->id,
            'check_in' => $checkIn,
            'nights' => 3,
            'guest_count' => 2,
        ]);

        $response->assertStatus(200);
        $response->assertViewIs('bookings.confirm');
        $response->assertViewHas('bookingData');
        
        $bookingData = $response->viewData('bookingData');
        $this->assertEquals($this->room->id, $bookingData['room']->id);
        $this->assertEquals(3, $bookingData['nights']);
        $this->assertEquals($checkIn, $bookingData['check_in']);
        $this->assertEquals(now()->addDays(4)->toDateString(), $bookingData['check_out']);
        $this->assertEquals(1500000, $bookingData['total_price']);
    }

    public function test_user_can_store_booking_with_payment_method(): void
    {
        $checkIn = now()->addDay()->toDateString();
        $checkOut = now()->addDays(3)->toDateString();

        $response = $this->actingAs($this->user)->post(route('booking.store'), [
            'room_id' => $this->room->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guest_count' => 2,
            'payment_method' => 'Transfer Bank (Virtual Account)',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $booking = Booking::where('user_id', $this->user->id)->first();
        $this->assertNotNull($booking);
        $this->assertEquals($this->room->id, $booking->room_id);
        $this->assertEquals($checkIn, \Carbon\Carbon::parse($booking->check_in)->toDateString());
        $this->assertEquals($checkOut, \Carbon\Carbon::parse($booking->check_out)->toDateString());
        $this->assertEquals(2, $booking->guest_count);
        $this->assertEquals('Transfer Bank (Virtual Account)', $booking->payment_method);
        $this->assertEquals(1000000, $booking->total_price);
    }

    public function test_user_can_download_their_own_pdf(): void
    {
        $booking = Booking::create([
            'user_id' => $this->user->id,
            'room_id' => $this->room->id,
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'guest_count' => 2,
            'total_price' => 500000,
            'payment_method' => 'Cash',
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($this->user)->get(route('booking.pdf', ['id' => $booking->id]));
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_user_cannot_download_other_user_pdf_unless_admin(): void
    {
        $otherUser = User::factory()->create();
        $booking = Booking::create([
            'user_id' => $otherUser->id,
            'room_id' => $this->room->id,
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'guest_count' => 2,
            'total_price' => 500000,
            'payment_method' => 'Cash',
            'status' => 'confirmed',
        ]);

        // Attempt as regular user (not the owner)
        $response = $this->actingAs($this->user)->get(route('booking.pdf', ['id' => $booking->id]));
        $response->assertStatus(403);

        // Attempt as admin (should succeed)
        $responseAdmin = $this->actingAs($this->admin)->get(route('booking.pdf', ['id' => $booking->id]));
        $responseAdmin->assertStatus(200);
    }

    public function test_admin_can_access_dashboard_and_update_status(): void
    {
        $booking = Booking::create([
            'user_id' => $this->user->id,
            'room_id' => $this->room->id,
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'guest_count' => 2,
            'total_price' => 500000,
            'payment_method' => 'Cash',
            'status' => 'pending',
        ]);

        // Normal user cannot access dashboard
        $responseUser = $this->actingAs($this->user)->get(route('admin.dashboard'));
        $responseUser->assertStatus(403);

        // Admin can access dashboard
        $responseAdmin = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertViewHas('bookings');

        // Admin can update status
        $responseUpdate = $this->actingAs($this->admin)->patch(route('admin.booking.status', ['booking' => $booking->id]), [
            'status' => 'confirmed',
        ]);

        $responseUpdate->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'confirmed',
        ]);
    }
}
