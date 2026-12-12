<?php

namespace Database\Factories;

use App\Models\Venta;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Cliente;
use App\Models\Empleado;

/**
 * @extends Factory<Venta>
 */
class VentaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'empleado_id' => Empleado::factory(),
            'fecha_hora' => fake()->dateTimeBetween('-30 days', 'now'),
            'total' => 0,
            'estado' => fake()->randomElement([
                'pendiente',
                'completada',
                'cancelada',
            ]),
        ];
    }
}
