<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use App\Models\Reservation;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

/**
 * Seeder Principal
 * 
 * Populate la base de datos con datos iniciales
 * Ejecutar: php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear administrador (idempotente: solo si no existe)
        User::firstOrCreate(
            ['email' => 'admin@reservas.local'],
            [
                'name' => 'Administrador',
                'phone' => fake()->phoneNumber(),
                'password' => 'password123',
                'role' => 'admin',
            ]
        );

        // Crear usuarios de prueba
        $users = User::factory(10)->create();

        // Crear servicios
        $services = Service::factory(9)->create();

        // Crear horarios (lunes a sábado, de 9 a 19 horas)
        $schedules = [
            ['day' => 0, 'open' => false], // Domingo cerrado
            ['day' => 1, 'open' => true],  // Lunes
            ['day' => 2, 'open' => true],  // Martes
            ['day' => 3, 'open' => true],  // Miércoles
            ['day' => 4, 'open' => true],  // Jueves
            ['day' => 5, 'open' => true],  // Viernes
            ['day' => 6, 'open' => true],  // Sábado
        ];

        foreach ($schedules as $schedule) {
            Schedule::create([
                'day_of_week' => $schedule['day'],
                'start_time' => '09:00:00',
                'end_time' => '19:00:00',
                'is_available' => $schedule['open'],
            ]);
        }

        // Crear reservas de prueba
        foreach ($users as $user) {
            $services->random(fake()->numberBetween(1, 3))->each(function ($service) use ($user) {
                Reservation::factory(fake()->numberBetween(1, 3))->create([
                    'user_id' => $user->id,
                    'service_id' => $service->id,
                ]);
            });
        }

        $this->command->info('Base de datos poblada correctamente!');
    }
}
