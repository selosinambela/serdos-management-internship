<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Verifikasi;
use App\Models\TransaksiPencairan;
use App\Models\User;
use App\Models\Role;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Verifikasi>
 */
class VerifikasiFactory extends Factory
{
    protected $model = Verifikasi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Cari user verifikator untuk data dummy
        $verifikatorRole = Role::where('nama_role', 'Verifikator')->first();
        $verifikator = User::where('role_id', $verifikatorRole?->id)->first();

        return [
            'id_transaksi' => TransaksiPencairan::factory(),
            'verified_by' => $verifikator?->id ?? User::factory(),
            'status' => $this->faker->randomElement(['disetujui', 'revisi', 'ditolak']),
            'catatan' => $this->faker->optional(0.7)->sentence(),
            'verified_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
