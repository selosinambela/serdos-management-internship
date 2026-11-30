<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Institusi;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Institusi>
 */
class InstitusiFactory extends Factory
{
    protected $model = Institusi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pts' => 'Universitas Contoh ' . $this->faker->unique()->numberBetween(1, 99999),
        ];
    }
}
