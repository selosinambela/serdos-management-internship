<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Dosen;
use App\Models\Institusi;
use App\Models\Rekening;
use App\Models\Sertifikasi;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dosen>
 */
class DosenFactory extends Factory
{
    protected $model = Dosen::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nidn' => fake()->unique()->numerify('DUMMY#####'),
            'nama_penerima' => 'Dosen Dummy ' . fake()->unique()->numberBetween(1, 99999),
            'npwp' => fake()->numerify('DUMMY-NPWP-#####'), // 16 digits NPWP
            'kdgol' => fake('id_ID')->numberBetween(11, 45), // More realistic Golongan
            'mkgolthn' => fake('id_ID')->numberBetween(0, 35),
            'id_pts' => Institusi::inRandomOrder()->first()->id_pts ?? Institusi::factory(),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Dosen $dosen) {
            // Otomatis buat Rekening untuk dosen ini
            Rekening::factory()->create([
                'nidn' => $dosen->nidn,
                'nama_rekening' => $dosen->nama_penerima, // Nama rekening disamakan dengan nama dosen
            ]);

            // Otomatis buat Sertifikasi untuk dosen ini
            Sertifikasi::factory()->create([
                'nidn' => $dosen->nidn,
            ]);
        });
    }
}
