<?php

namespace App\Http\Controllers;

use App\Models\Verifikasi;
use App\Models\TransaksiPencairan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiController extends Controller
{
    public function dashboard(Request $request)
    {
        // Statistik (1x aggregated query instead of 4x)
        $countsRaw = TransaksiPencairan::selectRaw("
            SUM(CASE WHEN status_verifikasi = 'menunggu' THEN 1 ELSE 0 END) as menunggu,
            SUM(CASE WHEN status_verifikasi = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
            SUM(CASE WHEN status_verifikasi = 'revisi' THEN 1 ELSE 0 END) as revisi,
            SUM(CASE WHEN status_verifikasi = 'ditolak' THEN 1 ELSE 0 END) as ditolak
        ")->first();

        $counts = [
            'menunggu'  => (int) ($countsRaw->menunggu ?? 0),
            'disetujui' => (int) ($countsRaw->disetujui ?? 0),
            'revisi'    => (int) ($countsRaw->revisi ?? 0),
            'ditolak'   => (int) ($countsRaw->ditolak ?? 0),
        ];
        
        $total = array_sum($counts);

        // Transaksi menunggu verifikasi (tabel kiri)
        $query = TransaksiPencairan::with('dosen.institusi')->where('status_verifikasi', 'menunggu');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('dosen', fn($q) =>
                $q->where('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('nidn', 'like', '%' . $search . '%')
            );
        }
        if ($request->filled('periode')) {
            $query->where('periode', $request->periode);
        }

        $transaksiMenunggu = $query->latest()->paginate(5)->withQueryString();

        // Aktivitas Terbaru (tabel kanan) - Ambil 5 riwayat terakhir dari user ini
        $aktivitasTerbaru = Verifikasi::with('transaksi.dosen')
            ->where('verified_by', Auth::id())
            ->latest('verified_at')
            ->take(5)
            ->get();

        return view('verifikasi.dashboard', compact('counts', 'total', 'transaksiMenunggu', 'aktivitasTerbaru'));
    }

    public function index(Request $request)
    {
        $query = \App\Models\BatchPengajuan::withCount('transaksiPencairan');

        // Filter berdasarkan status
        $status = $request->get('status', 'menunggu');
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_batch', 'like', '%' . $search . '%');
        }

        if ($request->filled('bank')) {
            $query->where('bank', $request->bank);
        }

        $batches = $query->latest()->paginate(15)->withQueryString();

        // Counts
        $countsRaw = \App\Models\BatchPengajuan::selectRaw("
            SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) as menunggu,
            SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
            SUM(CASE WHEN status = 'revisi' THEN 1 ELSE 0 END) as revisi,
            SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak
        ")->first();

        $counts = [
            'menunggu'  => (int) ($countsRaw->menunggu ?? 0),
            'disetujui' => (int) ($countsRaw->disetujui ?? 0),
            'revisi'    => (int) ($countsRaw->revisi ?? 0),
            'ditolak'   => (int) ($countsRaw->ditolak ?? 0),
        ];

        return view('verifikasi.index', compact('batches', 'counts', 'status'));
    }

    public function show(TransaksiPencairan $transaksi)
    {
        $transaksi->load('dosen.institusi', 'dosen.rekening', 'dosen.sertifikasi', 'verifikasi.verifier');
        return view('verifikasi.show', compact('transaksi'));
    }

    /**
     * Proses verifikasi transaksi.
     * Guard: Hanya transaksi berstatus 'menunggu' yang bisa diproses.
     * Dibungkus DB::transaction agar data verifikasi dan transaksi tetap sinkron.
     */
    public function proses(Request $request, TransaksiPencairan $transaksi)
    {
        // IDOR Guard: cegah verifikasi ulang transaksi yang sudah diproses
        if ($transaksi->status_verifikasi !== 'menunggu') {
            return redirect()->route('verifikator.verifikasi.index')
                ->with('error', 'Transaksi ini tidak dapat diproses karena statusnya sudah "' . $transaksi->status_verifikasi . '".');
        }

        $validated = $request->validate([
            'status'  => 'required|in:disetujui,revisi,ditolak',
            'catatan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($transaksi, $validated) {
            // Simpan atau update record verifikasi
            Verifikasi::updateOrCreate(
                ['id_transaksi' => $transaksi->id_transaksi],
                [
                    'verified_by' => Auth::id(),
                    'status'      => $validated['status'],
                    'catatan'     => $validated['catatan'] ?? null,
                    'verified_at' => now(),
                ]
            );

            // Update status di tabel transaksi
            $transaksi->update(['status_verifikasi' => $validated['status']]);
        });

        $pesan = match ($validated['status']) {
            'disetujui' => 'Transaksi berhasil disetujui.',
            'revisi'    => 'Transaksi dikembalikan untuk direvisi.',
            'ditolak'   => 'Transaksi berhasil ditolak.',
        };

        // Kirim notifikasi ke Admin Keuangan
        $admins = \App\Models\User::whereHas('role', function($q) {
            $q->where('nama_role', 'Admin Keuangan');
        })->get();

        $type = match ($validated['status']) {
            'disetujui' => 'success',
            'revisi'    => 'warning',
            'ditolak'   => 'danger',
        };

        $pesanNotif = "Transaksi NIDN {$transaksi->nidn} telah " . $validated['status'] . " oleh Verifikator.";

        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\HasilVerifikasiNotification(
            $pesanNotif,
            route('admin.transaksi.index'),
            $type
        ));

        return redirect()->route('verifikator.verifikasi.index')
            ->with('success', $pesan);
    }

    public function riwayat(Request $request)
    {
        $transaksis = \App\Models\TransaksiPencairan::with([
            'dosen.institusi', 
            'dosen.rekening', 
            'dosen.sertifikasi', 
            'verifikasi.verifier', 
            'batchPengajuan'
        ])->whereNotIn('status_verifikasi', ['menunggu', 'diproses', 'draft']);

        $dosens = \App\Models\Dosen::with([
            'institusi',
            'rekening',
            'sertifikasi'
        ])->whereNotIn('status_verifikasi', ['menunggu', 'draft']);

        $status = $request->get('status', 'semua');
        if ($status !== 'semua') {
            $transaksis->where('status_verifikasi', $status);
            $dosens->where('status_verifikasi', $status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $transaksis->whereHas('dosen', fn($q) =>
                $q->where('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('nidn', 'like', '%' . $search . '%')
            );
            $dosens->where(function ($q) use ($search) {
                $q->where('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('nidn', 'like', '%' . $search . '%');
            });
        }

        // Paginasi Terpisah dengan Page Name berbeda
        $riwayatPencairan = $transaksis->latest('updated_at')->paginate(15, ['*'], 'page_pencairan')->withQueryString();
        $riwayatDosen = $dosens->latest('updated_at')->paginate(15, ['*'], 'page_dosen')->withQueryString();

        // Mengambil Catatan & Verifikator untuk Pencairan via Map
        $riwayatPencairan->getCollection()->transform(function ($trx) {
            $trx->catatan_riwayat = $trx->verifikasi ? $trx->verifikasi->catatan : ($trx->batchPengajuan ? $trx->batchPengajuan->catatan : null);
            $trx->verifier_riwayat = ($trx->verifikasi && $trx->verifikasi->verifier) ? $trx->verifikasi->verifier : \Illuminate\Support\Facades\Auth::user();
            return $trx;
        });

        // Counts Pencairan
        $trxCounts = \App\Models\TransaksiPencairan::whereNotIn('status_verifikasi', ['menunggu', 'diproses', 'draft'])
            ->selectRaw("
                COUNT(*) as semua,
                SUM(CASE WHEN status_verifikasi = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
                SUM(CASE WHEN status_verifikasi = 'revisi' THEN 1 ELSE 0 END) as revisi,
                SUM(CASE WHEN status_verifikasi = 'ditolak' THEN 1 ELSE 0 END) as ditolak
            ")->first();

        $countsPencairan = [
            'semua'     => (int) ($trxCounts->semua ?? 0),
            'disetujui' => (int) ($trxCounts->disetujui ?? 0),
            'revisi'    => (int) ($trxCounts->revisi ?? 0),
            'ditolak'   => (int) ($trxCounts->ditolak ?? 0),
        ];

        // Counts Dosen
        $dosenCounts = \App\Models\Dosen::whereNotIn('status_verifikasi', ['menunggu', 'draft'])
            ->selectRaw("
                COUNT(*) as semua,
                SUM(CASE WHEN status_verifikasi = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
                SUM(CASE WHEN status_verifikasi = 'revisi' THEN 1 ELSE 0 END) as revisi,
                SUM(CASE WHEN status_verifikasi = 'ditolak' THEN 1 ELSE 0 END) as ditolak
            ")->first();

        $countsDosen = [
            'semua'     => (int) ($dosenCounts->semua ?? 0),
            'disetujui' => (int) ($dosenCounts->disetujui ?? 0),
            'revisi'    => (int) ($dosenCounts->revisi ?? 0),
            'ditolak'   => (int) ($dosenCounts->ditolak ?? 0),
        ];

        return view('verifikasi.riwayat', compact('riwayatPencairan', 'riwayatDosen', 'countsPencairan', 'countsDosen', 'status'));
    }

    public function prosesBatch(Request $request, \App\Models\BatchPengajuan $batch)
    {
        $validated = $request->validate([
            'status'  => 'required|in:disetujui,revisi,ditolak',
            'catatan' => 'nullable|string|max:1000',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($batch, $validated) {
            $batch->update([
                'status' => $validated['status'],
                'catatan' => $validated['catatan']
            ]);

            // Update all transactions in this batch that are still "menunggu"
            \App\Models\TransaksiPencairan::where('batch_pengajuan_id', $batch->id)
                ->where('status_verifikasi', 'menunggu')
                ->update(['status_verifikasi' => $validated['status']]);
        });

        return redirect()->route('verifikator.verifikasi.index')->with('success', 'Batch ' . $batch->nama_batch . ' berhasil diproses.');
    }

    public function prosesIndividu(Request $request, \App\Models\TransaksiPencairan $transaksi)
    {
        $validated = $request->validate([
            'status'  => 'required|in:revisi,ditolak',
            'catatan' => 'nullable|string|max:1000',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($transaksi, $validated) {
            // Unlink from batch
            $transaksi->update([
                'status_verifikasi' => $validated['status'],
                'batch_pengajuan_id' => null
            ]);
            
            \App\Models\Verifikasi::updateOrCreate(
                ['id_transaksi' => $transaksi->id_transaksi],
                [
                    'verified_by' => \Illuminate\Support\Facades\Auth::id(),
                    'status'      => $validated['status'],
                    'catatan'     => $validated['catatan'] ?? null,
                    'verified_at' => now(),
                ]
            );
        });

        return back()->with('success', 'Data individu berhasil diproses sebagai pengecualian.');
    }
}
