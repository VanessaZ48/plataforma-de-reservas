<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory de Reservas
 * 
 * Genera datos ficticios de reservas para pruebas
 */
class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-30 days', '+30 days');
        $hour = fake()->randomElement(['09', '10', '11', '14', '15', '16', '17']);
        $minute = fake()->randomElement(['00', '30']);
        $startTime = "{$hour}:{$minute}:00";
        
        // Crear hora de fin (30 a 60 minutos después)
        $duration = fake()->randomElement([30, 45, 60]);
        $endTime = date('H:i:00', strtotime("+{$duration} minutes", strtotime($startTime)));

        return [
            'reservation_date' => $date->format('Y-m-d'),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'price' => fake()->randomElement([40, 50, 60, 75, 80, 100]),
            'status' => fake()->randomElement(['pending', 'confirmed', 'completed']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
