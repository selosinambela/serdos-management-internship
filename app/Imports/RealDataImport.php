<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Models\Institusi;
use App\Models\Dosen;
use App\Models\Rekening;
use App\Models\Sertifikasi;
use App\Models\TransaksiPencairan;

class RealDataImport implements ToCollection, WithStartRow, WithCalculatedFormulas, WithChunkReading
{
    public function chunkSize(): int
    {
        return 500;
    }

    public function startRow(): int
    {
        return 2;
    }

    private function parseDate($value)
    {
        if (empty($value)) return null;
        try {
            if (is_numeric($value)) {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d');
            }
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function parseGolongan($kdgol)
    {
        $kdgolStr = trim((string)$kdgol);
        if (strlen($kdgolStr) >= 1 && is_numeric($kdgolStr)) {
            return (int) substr($kdgolStr, 0, 1);
        }
        return (int) $kdgol;
    }

    private function parseJenisSerdos($jenis, $kdgolFormat)
    {
        $jenis = strtolower(trim($jenis));
        $isTkgb = str_contains($jenis, 'tkgb') || str_contains($jenis, 'guru besar') || str_contains($jenis, 'profesor') || (is_numeric($kdgolFormat) && $kdgolFormat >= 4);
        $isTpd = str_contains($jenis, 'serdos') || str_contains($jenis, 'tpd') || empty($jenis);

        if ($isTkgb && $isTpd) {
            return 'Serdos & Guru Besar';
        } elseif ($isTkgb) {
            return 'TKGB';
        } else {
            return 'Serdos';
        }
    }

    public function collection(Collection $rows)
    {
        static $seenInstitusi = [];
        static $seenDosen = [];

        foreach ($rows as $row) {
            if (empty($row[1])) {
                continue;
            }

            $nidn = (string) $row[1];

            $ptsName = $row[19] ?? 'TIDAK DIKETAHUI';
            if (!isset($seenInstitusi[$ptsName])) {
                $institusi = Institusi::firstOrCreate(['nama_pts' => $ptsName]);
                $seenInstitusi[$ptsName] = $institusi->id_pts;
            }
            $id_pts = $seenInstitusi[$ptsName];

            if (!isset($seenDosen[$nidn])) {
                $kdgolFormat = $this->parseGolongan($row[4] ?? '');
                $jenisSerdosVal = $this->parseJenisSerdos($row[18] ?? '', $kdgolFormat);

                // 1. Bebas Duplikasi Master Data (Update jika ada, Create jika belum)
                try {
                    $dosen = Dosen::withTrashed()->updateOrCreate(
                        ['nidn' => $nidn],
                        [
                            'nama_penerima' => $row[2],
                            'npwp' => $row[3],
                            'kdgol' => $kdgolFormat,
                            'mkgolthn' => $row[5],
                            'id_pts' => $id_pts,
                            'status_verifikasi' => 'disetujui',
                        ]
                    );
                } catch (\Exception $e) {}

                Rekening::updateOrCreate(
                    ['nidn' => $nidn],
                    [
                        'nama_bank' => $row[12] ?? 'TIDAK DIKETAHUI',
                        'nomor_rekening' => $row[6],
                        'nama_rekening' => $row[7],
                    ]
                );

                Sertifikasi::updateOrCreate(
                    ['nidn' => $nidn],
                    [
                        'jenis_serdos' => $jenisSerdosVal,
                        'status' => 'aktif',
                    ]
                );

                // Buat template dummy/draf transaksi 12 bulan (hanya insert jika belum ada datanya - firstOrCreate)
                for ($i = 1; $i <= 12; $i++) {
                    $periodeBulanan = '2026-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '-01';
                    TransaksiPencairan::firstOrCreate(
                        [
                            'nidn' => $nidn,
                            'periode_pencairan' => $periodeBulanan,
                        ],
                        [
                            'periode_serdos' => '2026-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '-01',
                            'nilai_bruto' => 0,
                            'tarif_pajak' => 0,
                            'nilai_pajak' => 0,
                            'nilai_rupiah' => 0,
                            'no_spm' => null,
                            'tanggal_spm' => null,
                            'nomor_sp2d' => null,
                            'tanggal_sp2d' => null,
                            'status_verifikasi' => 'draft',
                        ]
                    );
                }
                $seenDosen[$nidn] = true;
            }

            $tanggalSpm = $this->parseDate($row[14] ?? null);
            $tanggalSp2d = $this->parseDate($row[16] ?? null);
            $periodeSerdos = $this->parseDate($row[17] ?? null);

            $bulanExcel = $periodeSerdos ? (int) date('m', strtotime($periodeSerdos)) : null;

            // 2 & 3. Pencatatan Transaksi Dinamis & Akurasi Filter
            // Data transaksi akan diperbarui (updateOrCreate) sesuai bulan periode serdos-nya, berapapun bulannya.
            if ($bulanExcel >= 1 && $bulanExcel <= 12) {
                $periodeBulanan = '2026-' . str_pad($bulanExcel, 2, '0', STR_PAD_LEFT) . '-01';
                
                // Aturan Mutlak: Jika Tanggal SP2D terisi, set status mutlak menjadi Sudah Cair (disetujui).
                $statusMutlak = empty($tanggalSp2d) ? 'draft' : 'disetujui';

                TransaksiPencairan::updateOrCreate(
                    [
                        'nidn' => $nidn,
                        'periode_pencairan' => $periodeBulanan,
                    ],
                    [
                        'periode_serdos' => $periodeSerdos,
                        'nilai_bruto' => $row[8] ?? 0,
                        'tarif_pajak' => $row[9] ?? 0,
                        'nilai_pajak' => $row[10] ?? 0,
                        'nilai_rupiah' => $row[11] ?? 0,
                        'no_spm' => $row[13] ?? null,
                        'tanggal_spm' => $tanggalSpm,
                        'nomor_sp2d' => $row[15] ?? null,
                        'tanggal_sp2d' => $tanggalSp2d,
                        'status_verifikasi' => $statusMutlak,
                    ]
                );
            }
        }
    }
}
