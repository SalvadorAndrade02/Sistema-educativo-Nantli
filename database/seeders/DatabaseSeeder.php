<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Los administradores Nantli se crean mediante
        // un procedimiento seguro y controlado.
        //
        // Las instituciones y sus administradores
        // se registran desde la consola de Nantli Soluciones.
    }
}
