<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPencairan;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiPencairanController extends Controller
{
    /**
     * Menampilkan antarmuka Halaman Keuangan/Tunjangan
     */
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'Semua'); // Default Semua
        $bulanFilter = $request->has('bulan') ? $request->get('bulan') : 7;
        
        $bankList = \App\Models\Rekening::select('nama_bank')->distinct()->orderBy('nama_bank')->pluck('nama_bank');
        $ptsList = \App\Models\Institusi::select('nama_pts')->distinct()->orderBy('nama_pts')->pluck('nama_pts');

        // 1. Ambil Data Dosen dengan Relasi Transaksi Pencairan (Grouping by Dosen)
        $query = Dosen::with([
            'institusi', 
            'rekening', 
            'sertifikasi', 
            'transaksi' => function($q) use ($bulanFilter) {
                if ($bulanFilter) {
                    $q->whereMonth('periode_pencairan', $bulanFilter);
                }
                $q->orderBy('periode_pencairan', 'desc');
            }
        ])->whereHas('transaksi', function($q) use ($bulanFilter, $request) {
            if ($bulanFilter) {
                $q->whereMonth('periode_pencairan', $bulanFilter);
            }
            if ($request->filled('status') && $request->status !== '[Semua]') {
                $status = $request->status;
                if ($status === 'Sudah Cair') {
                    $q->where('status_verifikasi', 'disetujui');
                } elseif ($status === 'Diproses') {
                    $q->whereIn('status_verifikasi', ['menunggu', 'revisi']);
                } elseif ($status === 'Belum Cair') {
                    $q->whereIn('status_verifikasi', ['draft', 'ditolak']);
                }
            }
        })->orderBy('nama_penerima', 'asc');

        if ($jenis !== 'Semua') {
            if ($jenis === 'TKGB') {
                $query->where(function($sub) {
                    $sub->where('kdgol', 'like', 'IV%')
                        ->orWhere('kdgol', '>=', 4);
                });
            } else {
                $query->where(function($sub) {
                    $sub->where('kdgol', 'not like', 'IV%')
                        ->where('kdgol', '<', 4);
                })->orWhereNull('kdgol');
            }
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_penerima', 'like', '%' . $request->search . '%')
                  ->orWhere('nidn', 'like', '%' . $request->search . '%')
                  ->orWhere('npwp', 'like', '%' . $request->search . '%')
                  ->orWhere('nuptk', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('pts')) {
            $query->whereHas('institusi', function($q) use ($request) {
                $q->where('nama_pts', $request->pts);
            });
        }

        if ($request->filled('bank')) {
            $query->whereHas('rekening', function($q) use ($request) {
                $q->where('nama_bank', $request->bank);
            });
        }

        if ($request->filled('status_serdos')) {
            $query->where('status_serdos', $request->status_serdos);
        }

        $dosens = $query->paginate(50)->withQueryString();

        // 2. Hitung Rekapitulasi Status Pencairan (Difilter berdasarkan jenis)
        $statusQuery = TransaksiPencairan::query();
        if ($jenis !== 'Semua') {
            $statusQuery->whereHas('dosen', function($q) use ($jenis) {
                if ($jenis === 'TKGB') {
                    $q->where(function($sub) {
                        $sub->where('kdgol', 'like', 'IV%')->orWhere('kdgol', '>=', 4);
                    });
                } else {
                    $q->where(function($sub) {
                        $sub->where('kdgol', 'not like', 'IV%')->where('kdgol', '<', 4);
                    })->orWhereNull('kdgol');
                }
            });
        }

        $statusRaw = $statusQuery->selectRaw("
            SUM(CASE WHEN status_verifikasi = 'disetujui' THEN 1 ELSE 0 END) as sudah_cair,
            SUM(CASE WHEN status_verifikasi IN ('menunggu','revisi') THEN 1 ELSE 0 END) as diproses,
            SUM(CASE WHEN status_verifikasi IN ('draft', 'ditolak') THEN 1 ELSE 0 END) as belum_cair
        ")->first();

        $sudahCair = (int) ($statusRaw->sudah_cair ?? 0);
        $diproses = (int) ($statusRaw->diproses ?? 0);
        $belumCair = (int) ($statusRaw->belum_cair ?? 0);

        if ($sudahCair == 0 && $diproses == 0 && $belumCair == 0) {
            $status_count = ['sudah_cair' => 0, 'diproses' => 0, 'belum_cair' => 0];
        } else {
            $status_count = ['sudah_cair' => $sudahCair, 'diproses' => $diproses, 'belum_cair' => $belumCair];
        }

        // 3. Data Dinamis untuk Chart.js (Difilter berdasarkan jenis)
        $chartData = array_fill(1, 12, 0);
        $chartDataSerdos = array_fill(1, 12, 0);
        $chartDataGuruBesar = array_fill(1, 12, 0);

        $tahun = 2026;
        $chartQuery = TransaksiPencairan::with('dosen:nidn,kdgol')
            ->select(['id_transaksi', 'nidn', 'periode_pencairan', 'nilai_rupiah'])
            ->whereBetween('periode_pencairan', ["$tahun-01-01", "$tahun-12-31"])
            ->whereIn('status_verifikasi', ['disetujui', 'menunggu']);
            
        if ($jenis !== 'Semua') {
            $chartQuery->whereHas('dosen', function($q) use ($jenis) {
                if ($jenis === 'TKGB') {
                    $q->where(function($sub) {
                        $sub->where('kdgol', 'like', 'IV%')->orWhere('kdgol', '>=', 4);
                    });
                } else {
                    $q->where(function($sub) {
                        $sub->where('kdgol', 'not like', 'IV%')->where('kdgol', '<', 4);
                    })->orWhereNull('kdgol');
                }
            });
        }
        $allTransaksiTahunIni = $chartQuery->get();

        foreach ($allTransaksiTahunIni as $trx) {
            $bulan = Carbon::parse($trx->periode_pencairan)->month;
            $nilaiChart = $trx->nilai_rupiah / 1000000;
            
            if ($jenis === 'Semua') {
                if ($trx->dosen && (str_starts_with($trx->dosen->kdgol, 'IV') || (int)$trx->dosen->kdgol >= 4)) {
                    $chartDataGuruBesar[$bulan] += $nilaiChart;
                } else {
                    $chartDataSerdos[$bulan] += $nilaiChart;
                }
            } else {
                $chartData[$bulan] += $nilaiChart;
            }
        }

        if ($jenis === 'TPD') {
            $chartDataSerdos = $chartData;
            $chartDataGuruBesar = array_fill(1, 12, 0);
        } elseif ($jenis === 'TKGB') {
            $chartDataSerdos = array_fill(1, 12, 0);
            $chartDataGuruBesar = $chartData;
        }

        $chartData = [
            'serdos' => array_values($chartDataSerdos),
            'guru_besar' => array_values($chartDataGuruBesar)
        ];

        return view('transaksi.index', compact(
            'dosens',
            'status_count',
            'jenis',
            'bankList',
            'ptsList',
            'chartData',
            'chartDataSerdos',
            'chartDataGuruBesar',
            'bulanFilter'
        ));
    }

    /**
     * Fungsi Generate Gaji Bulan Ini (Dipicu dari tombol Generate Gaji)
     */
    public function store(Request $request)
    {
        // Jalankan proses generate gaji secara background
        \App\Jobs\GenerateGajiJob::dispatch();

        return redirect()->route('admin.transaksi.index')->with('success', 'Proses Generate Gaji sedang berjalan di latar belakang (Background). Silakan refresh halaman beberapa saat lagi.');
    }

    // --- Fungsi Bawaan (Bisa dikembangkan nanti sesuai kebutuhan) --- //

    public function create() { abort(404); }
    public function show(TransaksiPencairan $transaksi) { abort(404); }
    public function edit(TransaksiPencairan $transaksi) { abort(404); }
    public function update(Request $request, TransaksiPencairan $transaksi) { abort(404); }
    public function destroy(TransaksiPencairan $transaksi) { abort(404); }

    /**
     * Kirim 1 transaksi ke Verifikator.
     * IDOR Guard: Hanya transaksi berstatus draft/revisi/ditolak yang boleh dikirim.
     */
    public function kirimVerifikasi(TransaksiPencairan $transaksi)
    {
        // Guard: cegah pengiriman ulang transaksi yang sudah menunggu/disetujui
        if (!in_array($transaksi->status_verifikasi, ['draft', 'revisi', 'ditolak'])) {
            return back()->with('error', 'Transaksi ini tidak dapat diajukan karena statusnya sudah "' . $transaksi->status_verifikasi . '".');
        }

        DB::transaction(function () use ($transaksi) {
            $transaksi->update(['status_verifikasi' => 'menunggu']);

            // Dapatkan semua user Verifikator
            $verifikators = \App\Models\User::whereHas('role', function($q) {
                $q->where('nama_role', 'Verifikator');
            })->get();

            \Illuminate\Support\Facades\Notification::send($verifikators, new \App\Notifications\TransaksiDikirimNotification(
                "Ada transaksi baru yang menunggu verifikasi (NIDN: {$transaksi->nidn}).",
                route('verifikator.verifikasi.index')
            ));
        });

        return back()->with('success', 'Data transaksi berhasil diajukan ke Verifikator.');
    }

    /**
     * Kirim transaksi massal ke Verifikator.
     * Validasi: ids harus array of integers, dan hanya status draft/revisi/ditolak yang diproses.
     */
    public function kirimVerifikasiMassal(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'required|integer|exists:transaksi_pencairan,id_transaksi',
        ]);

        $ids = $request->input('ids', []);

        // Validate that all transactions have the same bank
        $transaksis = TransaksiPencairan::with('dosen.rekening')
            ->whereIn('id_transaksi', $ids)
            ->whereIn('status_verifikasi', ['draft', 'revisi', 'ditolak'])
            ->get();

        if ($transaksis->isEmpty()) {
            return back()->with('error', 'Tidak ada data valid yang bisa diajukan.');
        }

        $banks = $transaksis->map(function ($t) {
            return $t->dosen && $t->dosen->rekening ? $t->dosen->rekening->nama_bank : null;
        })->unique();

        if ($banks->count() > 1) {
            return back()->with('error', 'Semua data yang diajukan harus berasal dari Bank yang sama.');
        }

        $bankName = $banks->first() ?? 'Tanpa Bank';

        DB::transaction(function () use ($ids, $bankName, $transaksis) {
            // Create Batch
            $batchName = 'Batch Pengajuan ' . date('d M Y H:i:s') . ' - ' . $bankName;
            $batch = \App\Models\BatchPengajuan::create([
                'nama_batch' => $batchName,
                'bank' => $bankName,
                'status' => 'menunggu'
            ]);

            // Update Transaksi
            TransaksiPencairan::whereIn('id_transaksi', $transaksis->pluck('id_transaksi'))
                ->update([
                    'status_verifikasi' => 'menunggu',
                    'batch_pengajuan_id' => $batch->id
                ]);

            // Dapatkan semua user Verifikator
            $verifikators = \App\Models\User::whereHas('role', function($q) {
                $q->where('nama_role', 'Verifikator');
            })->get();

            \Illuminate\Support\Facades\Notification::send($verifikators, new \App\Notifications\TransaksiDikirimNotification(
                count($transaksis) . " transaksi baru ($batchName) menunggu verifikasi.",
                route('verifikator.verifikasi.index')
            ));
        });

        return back()->with('success', count($transaksis) . ' data transaksi berhasil diajukan ke Verifikator dalam satu Batch (' . $bankName . ').');
    }

    /**
     * Cetak Slip Gaji PDF (null-safe)
     */
    public function cetakSlip(TransaksiPencairan $transaksi)
    {
        $transaksi->load(['dosen.institusi', 'dosen.rekening', 'dosen.sertifikasi']);

        if (!$transaksi->dosen) {
            abort(404, 'Data dosen untuk transaksi ini tidak ditemukan.');
        }
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('transaksi.slip', compact('transaksi'));
        $pdf->setPaper('a4', 'portrait');
        
        $namaFile = 'Slip_Gaji_' . str_replace(' ', '_', $transaksi->dosen->nama_penerima) . '_' . $transaksi->periode_pencairan->format('m_Y') . '.pdf';
        
        return $pdf->download($namaFile);
    }

    public function importStatusSerdos(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xls,xlsx|max:10240',
        ]);

        try {
            $file = $request->file('file_excel');
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            
            if (empty($rows)) {
                return back()->with('error', 'File Excel kosong.');
            }

            // Cari index kolom secara dinamis dari baris pertama (header)
            $header = array_map(function($val) {
                return trim(strtolower((string)$val));
            }, $rows[0]);
            
            $nidnIndex = false;
            $statusIndex = false;
            
            foreach ($header as $key => $val) {
                if ($val === 'nidn') {
                    $nidnIndex = $key;
                }
                // Wajib pencocokan persis agar tidak salah membaca 'noserdos' atau 'tglserdos'
                if ($val === 'serdos' || $val === 'status' || $val === 'status serdos' || $val === 'status_serdos') {
                    $statusIndex = $key;
                }
            }

            // Fallback default sesuai format contoh: NIDN di 0, Serdos di 5
            if ($nidnIndex === false) $nidnIndex = 0;
            if ($statusIndex === false) $statusIndex = 5;
            
            $updated = 0;
            foreach ($rows as $index => $row) {
                if ($index == 0) continue; // Skip header
                
                $nidn = isset($row[$nidnIndex]) ? trim((string)$row[$nidnIndex]) : null; 
                $status = isset($row[$statusIndex]) ? trim((string)$row[$statusIndex]) : null;
                
                if ($nidn !== '' && $nidn !== null && $status !== '' && $status !== null && is_numeric($status)) {
                    // Update ke tabel Dosen
                    $affected = Dosen::where('nidn', $nidn)->update(['status_serdos' => $status]);
                    if($affected) $updated++;
                }
            }
            return back()->with('success', "Berhasil memperbarui $updated data status serdos dosen.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses file Excel: ' . $e->getMessage());
        }
    }

    public function indexBatch(Request $request)
    {
        $query = \App\Models\BatchPengajuan::withCount('transaksiPencairan');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_batch', 'like', '%' . $search . '%');
        }

        $batches = $query->latest()->paginate(15)->withQueryString();

        return view('transaksi.batch', compact('batches'));
    }

    public function exportExcel(\App\Models\BatchPengajuan $batch)
    {
        if ($batch->status !== 'disetujui') {
            return back()->with('error', 'Hanya batch yang disetujui yang dapat diekspor.');
        }

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\BatchExport($batch), 'batch_pengajuan_' . $batch->id . '.xlsx');
    }
}
