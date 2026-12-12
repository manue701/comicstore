<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        // Productos con stock inicial disponible
        for ($i = 0; $i < 30; $i++) {
            Producto::factory()->create([
                'stock' => fake()->numberBetween(10, 100),
            ]);
        }
    }
}

