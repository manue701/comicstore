<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Empleado;
use Illuminate\Database\Seeder;

class EmpleadoSeeder extends Seeder
{
    public function run(): void
    {
        // Vincular el usuario vendedor con su ficha de empleado
        $usuario = User::where(
            'email',
            'vendedor@comicstore.test'
        )->firstOrFail();

        Empleado::factory()->create([
            'user_id' => $usuario->id,
            'nombres' => 'Carlos',
            'apellidos' => 'Mendoza Quispe',
            'cargo' => 'Vendedor',
        ]);

        // Cuatro empleados adicionales
        Empleado::factory()->count(4)->create();

        // Empleado inactivo para probar RN04
        Empleado::factory()->inactivo()->create();
    }
}

