<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Eksekusi Data Esensial (Roles & Users)
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);
    }
}