<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Resource;
use App\Models\Category;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_create_page()
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Test Category']);
        $resource = Resource::create([
            'name' => 'Test Resource',
            'category_id' => $category->id,
            'status' => 'available',
            'location' => 'Room 1',
        ]);

        $response = $this->actingAs($user)->get(route('reservations.create', ['resource_id' => $resource->id]));

        $response->assertStatus(200);
        $response->assertSee('Test Resource');
    }

    public function test_user_can_create_reservation_with_justification()
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Test Category']);
        $resource = Resource::create([
            'name' => 'Test Resource',
            'category_id' => $category->id,
            'status' => 'available',
            'location' => 'Room 1',
        ]);

        $response = $this->actingAs($user)->post(route('reservations.store'), [
            'resource_id' => $resource->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'justification' => 'Need it for testing',
        ]);

        $response->assertRedirect(route('reservations.index'));
        $this->assertDatabaseHas('reservations', [
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'justification' => 'Need it for testing',
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_approve_reservation()
    {
        $admin = User::factory()->create(['role' => 'admin']); // Assuming role based auth
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Test Category']);
        $resource = Resource::create([
            'name' => 'Test Resource',
            'category_id' => $category->id,
            'status' => 'available',
            'location' => 'Room 1',
        ]);

        $reservation = Reservation::create([
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'justification' => 'Please approve',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch(route('reservations.approve', $reservation), [
            'admin_note' => 'Approved by admin',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'approved',
            'admin_note' => 'Approved by admin',
        ]);
        $this->assertDatabaseHas('resources', [
            'id' => $resource->id,
            'status' => 'busy',
        ]);
    }

    public function test_admin_can_reject_reservation()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Test Category']);
        $resource = Resource::create([
            'name' => 'Test Resource',
            'category_id' => $category->id,
            'status' => 'available',
            'location' => 'Room 1',
        ]);

        $reservation = Reservation::create([
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'justification' => 'Please reject',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch(route('reservations.reject', $reservation), [
            'admin_note' => 'Rejected by admin',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'rejected',
            'admin_note' => 'Rejected by admin',
        ]);
    }
}
