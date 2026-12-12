<?php

namespace Database\Seeders;

use App\Models\Venta;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Producto;
use App\Models\DetalleVenta;
use Illuminate\Database\Seeder;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = Cliente::all();

        $empleados = Empleado::where('activo', true)->get();

        $productos = Producto::where('stock', '>', 0)->get();

        for ($i = 0; $i < 60; $i++) {

            $venta = Venta::create([
                'cliente_id' => $clientes->random()->id,
                'empleado_id' => $empleados->random()->id,
                'fecha_hora' => fake()->dateTimeBetween(
                    '-30 days',
                    'now'
                ),
                'total' => 0,
                'estado' => fake()->randomElement([
                    'pendiente',
                    'completada',
                    'cancelada',
                ]),
            ]);

            $total = 0;

            // Seleccionar entre 1 y 3 productos diferentes
            $seleccionados = $productos
                ->random(fake()->numberBetween(1, 3));

            foreach ($seleccionados as $producto) {

                $cantidad = fake()->numberBetween(
                    1,
                    min(3, $producto->stock)
                );

                $precio = $producto->precio;

                $subtotal = round(
                    $cantidad * $precio,
                    2
                );

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            // Actualizar el total de la venta
            $venta->update([
                'total' => $total,
            ]);
        }
    }
}

