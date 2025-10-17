<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Aquí se llaman los seeders que quieres ejecutar
        $this->call([
            AdminUserSeeder::class, 
        ]);
        $this->call(\Database\Seeders\RolesPermissionsUsersSeeder::class);
    }
}
