<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // La contraseña de los tres usuarios es: password

        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@comicstore.test',
            'rol' => 'administrador',
        ]);

        User::factory()->create([
            'name' => 'Carlos Mendoza',
            'email' => 'vendedor@comicstore.test',
            'rol' => 'vendedor',
        ]);

        User::factory()->create([
            'name' => 'Rosa Quispe',
            'email' => 'atencion@comicstore.test',
            'rol' => 'atencion_cliente',
        ]);
    }
}
