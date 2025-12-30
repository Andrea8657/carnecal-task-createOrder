<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['nombre' => 'Admin']);
        Role::create(['nombre' => 'Planta']);
        Role::create(['nombre' => 'Comercial']);
    }
}
