<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Service;
use App\Models\Reservation;
use Tests\TestCase;

/**
 * Tests de Reservas
 * 
 * Verifica que el sistema de reservas funciona correctamente
 */
class ReservationTest extends TestCase
{
    protected $user;
    protected $admin;
    protected $service;

    public function setUp(): void
    {
        parent::setUp();

        // Crear usuario cliente
        $this->user = User::factory()->create([
            'role' => 'user',
        ]);

        // Crear usuario admin
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // Crear servicio
        $this->service = Service::factory()->create();
    }

    public function test_user_can_view_available_services()
    {
        $response = $this->actingAs($this->user)
            ->get('/reservas/crear');

        $response->assertStatus(200);
        $response->assertSee($this->service->name);
    }

    public function test_user_can_create_reservation()
    {
        $response = $this->actingAs($this->user)->post('/reservas', [
            'service_id' => $this->service->id,
            'reservation_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00',
        ]);

        $response->assertRedirect('/reservas');
        $this->assertDatabaseHas('reservations', [
            'user_id' => $this->user->id,
            'service_id' => $this->service->id,
            'status' => 'pending',
        ]);
    }

    public function test_user_cannot_create_conflicting_reservation()
    {
        $date = now()->addDay()->toDateString();
        
        // Crear primera reserva
        Reservation::create([
            'user_id' => $this->user->id,
            'service_id' => $this->service->id,
            'reservation_date' => $date,
            'start_time' => '10:00',
            'end_time' => '10:30',
            'price' => $this->service->price,
            'status' => 'confirmed',
        ]);

        // Intentar crear reserva conflictiva
        $response = $this->actingAs($this->user)->post('/reservas', [
            'service_id' => $this->service->id,
            'reservation_date' => $date,
            'start_time' => '10:00',
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_user_can_cancel_pending_reservation()
    {
        $reservation = Reservation::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->post("/reservas/{$reservation->id}/cancelar");

        $response->assertRedirect('/reservas');
        $this->assertEquals('cancelled', $reservation->fresh()->status);
    }

    public function test_admin_can_view_all_reservations()
    {
        $reservation = Reservation::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get('/admin/reservas');

        $response->assertStatus(200);
        $response->assertSee($reservation->user->name);
    }

    public function test_admin_can_update_reservation_status()
    {
        $reservation = Reservation::factory()->create([
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/reservas/{$reservation->id}/estado", [
                'status' => 'confirmed',
            ]);

        $response->assertRedirect();
        $this->assertEquals('confirmed', $reservation->fresh()->status);
    }

    public function test_user_cannot_access_admin_reservations()
    {
        $response = $this->actingAs($this->user)
            ->get('/admin/reservas');

        $response->assertStatus(403);
    }
}
