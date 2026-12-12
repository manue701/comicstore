<?php

namespace Database\Factories;

use App\Models\Empleado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Empleado>
 */
class EmpleadoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'dni' => fake()->unique()->numerify('########'),
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName() . ' ' . fake()->lastName(),
            'cargo' => fake()->randomElement([
                'Administrador',
                'Vendedor',
                'Atención al cliente',
            ]),
            'telefono' => fake()->numerify('9########'),
            'activo' => true,
        ];
    }

    public function inactivo(): static
    {
        return $this->state(fn() => [
            'activo' => false,
        ]);
    }
}
