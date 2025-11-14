<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Crear usuario administrador
        User::create([
            'name' => 'Admin ECOCREATIONS',
            'email' => 'admin@ecocreations.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Crear usuario de prueba
        User::create([
            'name' => 'Usuario Demo',
            'email' => 'usuario@demo.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);
    }
}