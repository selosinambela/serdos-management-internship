<?php

namespace App\Jobs;

use App\Models\Dosen;
use App\Models\TransaksiPencairan;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class GenerateGajiJob implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        $periode = Carbon::now()->startOfMonth();

        DB::transaction(function () use ($periode) {
            $transaksiSudahAda = TransaksiPencairan::whereBetween('periode_pencairan', [
                $periode->toDateString(),
                $periode->copy()->endOfMonth()->toDateString(),
            ])
                ->pluck('nidn')
                ->flip();

            Dosen::withCount('sertifikasi')->chunkById(500, function ($dosens) use ($periode, $transaksiSudahAda) {
                foreach ($dosens as $dosen) {
                    if (!$transaksiSudahAda->has($dosen->nidn)) {
                        $punyaSerdos = $dosen->sertifikasi_count > 0;
                        $nilaiBruto = $punyaSerdos ? 8000000 : 4500000;
                        $tarifPajakPersen = 5;
                        $nilaiPajak = ($nilaiBruto * $tarifPajakPersen) / 100;
                        $nilaiBersih = $nilaiBruto - $nilaiPajak;

                        TransaksiPencairan::create([
                            'nidn' => $dosen->nidn,
                            'periode_pencairan' => $periode->format('Y-m-d'),
                            'nilai_bruto' => $nilaiBruto,
                            'tarif_pajak' => $tarifPajakPersen,
                            'nilai_pajak' => $nilaiPajak,
                            'nilai_rupiah' => $nilaiBersih,
                            'status_verifikasi' => 'draft'
                        ]);
                    }
                }
            }, 'nidn', 'nidn');
        });
    }
}
