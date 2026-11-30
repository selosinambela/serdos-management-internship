<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Institusi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        if ($user && $user->role && $user->role->nama_role === 'Verifikator') {
            return redirect()->route('verifikator.dashboard');
        }

        // 1. Ambil data untuk opsi dropdown
        $institusiList = Institusi::orderBy('nama_pts')->get();
        $bankList = \App\Models\Rekening::select('nama_bank')->distinct()->orderBy('nama_bank')->pluck('nama_bank');

        // 2. Query Utama memanggil Dosen beserta relasi tabelnya
        $query = Dosen::with(['institusi', 'rekening'])
            ->withCount('sertifikasi')
            ->withSum('transaksi', 'nilai_bruto');

        // 3. Logika Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_penerima', 'like', "%{$search}%")
                  ->orWhere('nidn', 'like', "%{$search}%")
                  ->orWhere('nuptk', 'like', "%{$search}%");
            });
        }

        // Filter Bank (dropdown)
        if ($request->filled('bank')) {
            $query->whereHas('rekening', function ($q) use ($request) {
                $q->where('nama_bank', $request->bank);
            });
        }

        // Filter Dropdown PTS
        if ($request->filled('id_pts')) {
            $query->where('id_pts', $request->id_pts);
        }

        // Filter Dropdown Golongan
        if ($request->filled('kdgol')) {
            $query->where('kdgol', $request->kdgol);
        }

        // Filter Dropdown Status Serdos (Punya data sertifikasi atau tidak)
        if ($request->filled('status_serdos')) {
            if ($request->status_serdos == '1') {
                $query->whereHas('sertifikasi');
            } else {
                $query->whereDoesntHave('sertifikasi');
            }
        }

        // Filter Dropdown Masa Kerja
        if ($request->filled('masa_kerja')) {
            if ($request->masa_kerja === '>10') {
                $query->where('mkgolthn', '>', 10);
            } elseif ($request->masa_kerja === '<10') {
                $query->where('mkgolthn', '<=', 10);
            }
        }

        // 4. Hitung Kartu Statistik menggunakan agregasi database (Sangat Cepat)
        $aggQuery = clone $query;
        $totalDosen = $aggQuery->count();
        $totalKampus = $aggQuery->distinct()->count('id_pts');

        // Total Dana/Tunjangan Dicairkan (dari TransaksiPencairan yang disetujui, milik dosen yang tersaring)
        $dosenIdsQuery = (clone $query)->select('dosen.nidn');
        $totalDana = \App\Models\TransaksiPencairan::where('status_verifikasi', 'disetujui')
            ->whereIn('nidn', $dosenIdsQuery)
            ->sum('nilai_rupiah');

        // 5. Query Agregasi untuk Grafik (Pie/Doughnut)
        $tpdTotal = \App\Models\Sertifikasi::whereIn('nidn', (clone $query)->select('dosen.nidn'))
            ->where('jenis_serdos', 'Serdos')
            ->count();
            
        $tkgbTotal = \App\Models\Sertifikasi::whereIn('nidn', (clone $query)->select('dosen.nidn'))
            ->where('jenis_serdos', 'Serdos & Guru Besar')
            ->count();
        
        $totalSemuaSerdos = $tpdTotal + $tkgbTotal;
        $tpdPct = $totalSemuaSerdos > 0 ? round(($tpdTotal / $totalSemuaSerdos) * 100, 1) : 0;
        $tkgbPct = $totalSemuaSerdos > 0 ? round(($tkgbTotal / $totalSemuaSerdos) * 100, 1) : 0;
        
        $golonganStats = collect([
            ['label' => "TPD ({$tpdPct}%)", 'total' => $tpdTotal],
            ['label' => "TKGB ({$tkgbPct}%)", 'total' => $tkgbTotal]
        ]);

        // 6. Paginate Data untuk Tabel (Jangan load semua ke memori!)
        $dosens = $query->orderBy('id_pts')->paginate(50)->withQueryString();
        


        // 6. Kirim data ke View
        return view('serdos.dashboard', compact(
            'institusiList',
            'bankList',
            'totalDosen',
            'totalKampus',
            'dosens',
            'golonganStats',
            'totalDana'
        ));
    }

    public function exportCsv(Request $request)
    {
        $user = auth()->user();
        if ($user && $user->role && $user->role->nama_role === 'Verifikator') {
            return redirect()->route('verifikator.dashboard');
        }

        $query = Dosen::with('institusi')
            ->withCount('sertifikasi')
            ->withSum('transaksi', 'nilai_bruto');

        // Logika Filter (Sama dengan index)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_penerima', 'like', "%{$search}%")
                  ->orWhere('nidn', 'like', "%{$search}%");
            });
        }
        if ($request->filled('id_pts')) {
            $query->where('id_pts', $request->id_pts);
        }
        if ($request->filled('kdgol')) {
            $query->where('kdgol', $request->kdgol);
        }
        if ($request->filled('status_serdos')) {
            if ($request->status_serdos == '1') {
                $query->whereHas('sertifikasi');
            } else {
                $query->whereDoesntHave('sertifikasi');
            }
        }
        if ($request->filled('masa_kerja')) {
            if ($request->masa_kerja === '>10') {
                $query->where('mkgolthn', '>', 10);
            } elseif ($request->masa_kerja === '<10') {
                $query->where('mkgolthn', '<=', 10);
            }
        }

        $filename = "data_dosen_export_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'NIDN',
            'Nama Dosen',
            'Pangkat/Golongan',
            'Masa Kerja (Tahun)',
            'Status Sertifikasi',
            'Kampus / Institusi',
            'Total Tunjangan'
        ];

        $callback = function() use($query, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $query->orderBy('id_pts')->chunk(500, function ($dosens) use ($file) {
                foreach ($dosens as $dosen) {
                    $serdos = $dosen->sertifikasi_count > 0 ? 'Serdos' : 'Belum Serdos';
                    $kampus = $dosen->institusi ? $dosen->institusi->nama_pts : 'Lainnya';
                    $tunjangan = $dosen->transaksi_sum_nilai_bruto ?? 0;

                    fputcsv($file, [
                        $dosen->nidn,
                        $dosen->nama_penerima,
                        'Gol. ' . $dosen->kdgol,
                        $dosen->mkgolthn ?? '0',
                        $serdos,
                        $kampus,
                        $tunjangan
                    ]);
                }
            });
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
