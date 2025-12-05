<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturaSeeder extends Seeder
{
    public function run(): void
    {
        Asignatura::create([
            'nombre' => 'Programación I',
            'creditos' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Asignatura::create([
            'nombre' => 'Arquitectura de Software',
            'creditos' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Asignatura::create([
            'nombre' => 'Bases de Datos',
            'creditos' => 3,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
