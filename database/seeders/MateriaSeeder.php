<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Materia;
use App\Models\Carreras;

class MateriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $carrera = Carreras::firstOrCreate(
            ['id' => 1],
            ['nombre' => 'Ingeniería en Sistemas', 'code' => 'IS-001']);

        Materia::firstOrCreate(
            ['clave' => 'PW-101'],
            ['nombre' => 'Programación Web',
            'creditos' => 8,
        ]);

        Materia::firstOrCreate(
            ['clave' => 'BD-201'],
            ['nombre' => 'Bases de Datos',
            'creditos' => 8,    
        ]);
        
        $carrera2 = Carreras::firstOrCreate(
            ['id' => 2],
            ['nombre' => 'Licenciatura en Informática', 'code' => 'LI-001']);
    }
}
