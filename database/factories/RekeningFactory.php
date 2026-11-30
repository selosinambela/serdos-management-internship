<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Rekening;
use App\Models\Dosen;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Rekening>
 */
class RekeningFactory extends Factory
{
    protected $model = Rekening::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nidn' => Dosen::factory(),
            'nama_bank' => fake()->randomElement(['BANK DEMO A', 'BANK DEMO B']),
            'nomor_rekening' => fake()->numerify('DUMMY-REK-#####'), // 13 digits commonly
            'nama_rekening' => 'Pemilik Rekening Dummy',
        ];
    }
}
