<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\TransaksiPencairan;
use App\Models\Dosen;
use App\Models\Verifikasi;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TransaksiPencairan>
 */
class TransaksiPencairanFactory extends Factory
{
    protected $model = TransaksiPencairan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Logika Bruto
        $nilaiBruto = fake('id_ID')->randomElement([3000000, 4500000, 5000000, 7500000, 10000000]);
        
        // 2. Logika Pajak
        $tarifPajak = fake('id_ID')->randomElement([0, 5, 15]); // Persentase pajak
        $nilaiPajak = (int) ($nilaiBruto * ($tarifPajak / 100));
        
        // 3. Logika Take Home Pay (Rupiah)
        $nilaiRupiah = $nilaiBruto - $nilaiPajak;

        $statusVerifikasi = fake('id_ID')->randomElement(['menunggu', 'disetujui', 'revisi', 'ditolak']);

        return [
            'nidn' => Dosen::inRandomOrder()->first()->nidn ?? Dosen::factory(),
            'periode_pencairan' => fake('id_ID')->dateTimeBetween('2026-01-01', '2026-12-31')->format('Y-m-01'),
            'nilai_bruto' => $nilaiBruto,
            'tarif_pajak' => $tarifPajak,
            'nilai_pajak' => $nilaiPajak,
            'nilai_rupiah' => $nilaiRupiah,
            'no_spm' => $statusVerifikasi === 'disetujui' ? fake('id_ID')->numerify('0##') : null,
            'tanggal_spm' => $statusVerifikasi === 'disetujui' ? fake('id_ID')->dateTimeBetween('2026-01-01', '2026-12-31')->format('Y-m-d') : null,
            'nomor_sp2d' => $statusVerifikasi === 'disetujui' ? fake()->numerify('DUMMY-SP2D-###') : null,
            'tanggal_sp2d' => $statusVerifikasi === 'disetujui' ? fake('id_ID')->dateTimeBetween('2026-01-01', '2026-12-31')->format('Y-m-d') : null,
            'periode_serdos' => fake('id_ID')->randomElement(['Jan-26', 'Feb-26', 'Mar-26', 'Apr-26', 'Mei-26']),
            'status_verifikasi' => $statusVerifikasi,
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (TransaksiPencairan $transaksi) {
            // Jika status BUKAN menunggu, maka otomatis buat audit trail di tabel Verifikasi
            if ($transaksi->status_verifikasi !== 'menunggu') {
                $verifikatorRole = Role::where('nama_role', 'Verifikator')->first();
                $verifikator = User::where('role_id', $verifikatorRole?->id)->first();

                // Generate catatan jika direvisi atau ditolak
                $catatan = null;
                if ($transaksi->status_verifikasi === 'revisi') {
                    $catatan = 'Mohon perbaiki dokumen SPM yang dilampirkan.';
                } elseif ($transaksi->status_verifikasi === 'ditolak') {
                    $catatan = 'Data dosen tidak valid untuk periode ini.';
                }

                Verifikasi::factory()->create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'verified_by' => $verifikator?->id ?? User::factory()->create()->id,
                    'status' => $transaksi->status_verifikasi,
                    'catatan' => $catatan,
                    'verified_at' => Carbon::parse($transaksi->created_at)->addDays(rand(1, 5)),
                ]);
            }
        });
    }
}
