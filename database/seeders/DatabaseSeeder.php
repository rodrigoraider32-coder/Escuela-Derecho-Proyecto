<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       
        $this->call([
            UserSeeder::class,
            MateriaSeeder::class,
        ]);

        User::firstOrCreate(
            ['email' => 'admin@comunidad.unam.mx'],
            ['name' => 'Coordinación FESC', 
            'password' => '12345678',
            'role' => 'admin',
            'activo' => true,
            'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'maestro@comunidad.unam.mx'],
            ['name' => 'DR. Ricardo Morales', 
            'password' => '12345678',
            'role' => 'maestro',
            'activo' => true,
            'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'alumno@comunidad.unam.mx'],
            ['name' => 'Rodrigo Flores', 
            'password' => '12345678',
            'role' => 'alumno',
            'activo' => true,
            'email_verified_at' => now(),
            ]
        );
    }
}
