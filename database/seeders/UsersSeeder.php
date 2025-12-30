<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@carnecal.com',
            'password' => Hash::make('admin'),
            'documento' => '00000000',
            'telefono' => '3000000000',
            'cargo' => 'Administrador General',
            'rol_id' => 1 // Rol Admin
        ]);
    }
}
