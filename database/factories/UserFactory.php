<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factory de Usuarios
 * 
 * Genera datos ficticios de usuarios para pruebas
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'email_verified_at' => now(),
            'password' => 'password123',
            'role' => 'user',
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indica que el email debe ser sin verificar
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }

    /**
     * Crea un usuario administrador
     */
    public function admin()
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'admin',
                'name' => 'Administrador',
                'email' => 'admin@reservas.local',
            ];
        });
    }
}
