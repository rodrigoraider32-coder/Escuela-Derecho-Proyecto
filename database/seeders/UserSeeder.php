<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades;
use App\Models\User;
use Laravel\Jetstream\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'profe@escuela.com'],
            ['name' => 'Profesor Ejemplo',
            'password' => '12345678',
            'role' => 'maestro',
            'activo' => true,
            'email_verified_at' => now(),
        ]);

        User::firstOrCreate(
            ['email' => 'alumno@escuela.com'],
            ['name' => 'Alumno Ejemplo',
            'password' => '12345678',
            'role' => 'alumno',
            'activo' => true,
            'email_verified_at' => now(),
        ]);

        User::firstOrCreate(
            ['email' => 'admin@escuela.com'],
            ['name' => 'Administrador',
            'password' => '12345678',
            'role' => 'admin',
            'activo' => true,
            'email_verified_at' => now(),
        ]);
    }
}
