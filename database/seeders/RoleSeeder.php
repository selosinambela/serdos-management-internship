<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Mengisi tabel roles sesuai dengan permintaan
        Role::firstOrCreate(['nama_role' => 'Admin Keuangan']);
        Role::firstOrCreate(['nama_role' => 'Verifikator']);
    }
}