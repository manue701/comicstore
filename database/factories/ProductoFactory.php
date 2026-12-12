<?php

namespace Database\Factories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(3),
            'tipo' => fake()->randomElement([
                'manga',
                'comic_marvel',
                'comic_dc',
                'novela_grafica',
                'comic_independiente',
                'otro',
            ]),
            'autor' => fake()->name(),
            'editorial' => fake()->randomElement([
                'Panini',
                'Norma Editorial',
                'Planeta Cómic',
                'Ivrea',
                'Editorial independiente',
            ]),
            'categoria' => fake()->randomElement([
                'Acción',
                'Aventura',
                'Ciencia ficción',
                'Fantasía',
                'Terror',
                'Drama',
            ]),
            'precio' => fake()->randomFloat(2, 5, 300),
            'stock' => fake()->numberBetween(0, 100),
        ];
    }
}
