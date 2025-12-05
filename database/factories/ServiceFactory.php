<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory de Servicios
 * 
 * Genera datos ficticios de servicios para pruebas
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $services = [
            ['Corte de Cabello', 'Corte estándar con estilo personalizado', 50, 30],
            ['Corte Infantil', 'Corte especial para niños', 40, 25],
            ['Barba Completa', 'Afeitado y perfilado de barba', 35, 20],
            ['Tinte de Cabello', 'Coloración total o raíces', 80, 60],
            ['Tratamiento Capilar', 'Mascarilla hidratante profunda', 60, 30],
            ['Masaje Relajante', 'Masaje de 60 minutos', 100, 60],
            ['Facial Completo', 'Limpieza y tratamiento facial', 75, 45],
            ['Pedicura', 'Cuidado completo de pies', 55, 40],
            ['Manicura', 'Cuidado de manos y uñas', 45, 30],
        ];

        $service = fake()->randomElement($services);

        return [
            'name' => $service[0],
            'description' => $service[1],
            'price' => $service[2],
            'duration_minutes' => $service[3],
            'is_active' => true,
        ];
    }
}
