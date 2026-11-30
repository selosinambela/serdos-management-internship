<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Institusi;
use App\Models\Rekening;
use App\Models\Sertifikasi;
use App\Models\TransaksiPencairan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Small, entirely synthetic dataset. No operational files are read.
 */
class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Dummy data may only be seeded in local or testing environments.');
        }

        DB::transaction(function () {
            for ($i = 1; $i <= 6; $i++) {
                $nidn = sprintf('DUMMY%05d', $i);
                $name = 'Dosen Dummy '.$i;
                $institution = Institusi::firstOrCreate(['nama_pts' => 'Universitas Contoh '.(int) ceil($i / 2)]);

                Dosen::firstOrCreate(['nidn' => $nidn], [
                    'nama_penerima' => $name,
                    'npwp' => 'DUMMY-NPWP-'.$i,
                    'kdgol' => $i <= 3 ? 3 : 4,
                    'mkgolthn' => $i,
                    'id_pts' => $institution->id_pts,
                    'status_verifikasi' => 'disetujui',
                ]);

                Rekening::firstOrCreate(['nidn' => $nidn], [
                    'nama_bank' => 'BANK DEMO',
                    'nomor_rekening' => sprintf('DUMMY-REK-%04d', $i),
                    'nama_rekening' => $name,
                ]);

                Sertifikasi::firstOrCreate(['nidn' => $nidn], [
                    'jenis_serdos' => $i <= 3 ? 'Serdos' : 'TKGB',
                    'status' => 'aktif',
                ]);

                $exists = TransaksiPencairan::withTrashed()
                    ->where('nidn', $nidn)
                    ->whereDate('periode_pencairan', '2026-01-01')
                    ->exists();

                if (!$exists) {
                    TransaksiPencairan::create([
                        'nidn' => $nidn,
                        'periode_pencairan' => '2026-01-01',
                        'periode_serdos' => '2026-01-01',
                        'nilai_bruto' => 1000000,
                        'tarif_pajak' => 0,
                        'nilai_pajak' => 0,
                        'nilai_rupiah' => 1000000,
                        'status_verifikasi' => 'draft',
                    ]);
                }
            }
        });
    }
}
