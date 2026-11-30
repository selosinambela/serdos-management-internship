<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Compatibility entry point for the public demo; seeds synthetic data only.
 */
class RealDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DummyDataSeeder::class);
    }
}
