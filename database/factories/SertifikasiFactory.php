<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Sertifikasi;
use App\Models\Dosen;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sertifikasi>
 */
class SertifikasiFactory extends Factory
{
    protected $model = Sertifikasi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nidn' => Dosen::factory(),
            'jenis_serdos' => $this->faker->randomElement(['Sertifikasi Dosen Reguler', 'Sertifikasi Dosen Khusus']),
            'status' => $this->faker->randomElement(['aktif', 'tidak aktif']),
        ];
    }
}
