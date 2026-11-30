<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

class VerifikasiDosenController extends Controller
{
    public function index(Request $request)
    {
        $query = Dosen::with('institusi', 'rekening', 'sertifikasi');

        // Filter berdasarkan status
        $status = $request->get('status', 'menunggu');
        if ($status !== 'semua') {
            $query->where('status_verifikasi', $status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('nidn', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('bank')) {
            $bank = $request->bank;
            $query->whereHas('rekening', function($q) use ($bank) {
                $q->where('nama_bank', $bank);
            });
        }

        $dosens = $query->latest()->paginate(15)->withQueryString();

        // Hitung total untuk masing-masing status
        $countsRaw = Dosen::selectRaw("
            SUM(CASE WHEN status_verifikasi = 'menunggu' THEN 1 ELSE 0 END) as menunggu,
            SUM(CASE WHEN status_verifikasi = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
            SUM(CASE WHEN status_verifikasi = 'revisi' THEN 1 ELSE 0 END) as revisi,
            SUM(CASE WHEN status_verifikasi = 'ditolak' THEN 1 ELSE 0 END) as ditolak,
            SUM(CASE WHEN status_verifikasi = 'pengajuan_hapus' THEN 1 ELSE 0 END) as pengajuan_hapus
        ")->first();

        $counts = [
            'menunggu'  => (int) ($countsRaw->menunggu ?? 0),
            'disetujui' => (int) ($countsRaw->disetujui ?? 0),
            'revisi'    => (int) ($countsRaw->revisi ?? 0),
            'ditolak'   => (int) ($countsRaw->ditolak ?? 0),
            'pengajuan_hapus' => (int) ($countsRaw->pengajuan_hapus ?? 0),
        ];

        return view('verifikasi.dosen', compact('dosens', 'counts', 'status'));
    }

    public function proses(Request $request, string $nidn)
    {
        $dosen = Dosen::where('nidn', $nidn)->firstOrFail();

        // Hanya data dosen yang sedang direvisi, menunggu, atau pengajuan_hapus yang bisa diproses
        if (!in_array($dosen->status_verifikasi, ['menunggu', 'revisi', 'pengajuan_hapus'])) {
             return redirect()->route('verifikator.dosen.index')
                ->with('error', 'Status dosen ini sudah "' . $dosen->status_verifikasi . '" dan tidak bisa diubah.');
        }

        $validated = $request->validate([
            'status'  => 'required|in:disetujui,revisi,ditolak',
            'catatan' => 'nullable|string|max:1000',
        ]);

        if (in_array($validated['status'], ['revisi', 'ditolak']) && empty($validated['catatan'])) {
            return redirect()->back()->with('error', 'Catatan wajib diisi jika menolak atau meminta revisi.');
        }

        // Logic Khusus Pengajuan Hapus
        if ($dosen->status_verifikasi === 'pengajuan_hapus') {
            if ($validated['status'] === 'disetujui') {
                // Hard Delete Data
                $dosen->rekening()->delete();
                $dosen->sertifikasi()->delete();
                $dosen->delete();
                return redirect()->route('verifikator.dosen.index')->with('success', 'Pengajuan penghapusan disetujui. Data Dosen telah dihapus permanen.');
            } else {
                // Tolak Hapus -> Kembalikan ke status semula
                $originalStatus = 'disetujui'; // Default fallback
                if ($dosen->catatan_verifikator && str_starts_with($dosen->catatan_verifikator, 'PREV_STATUS:')) {
                    $originalStatus = str_replace('PREV_STATUS:', '', $dosen->catatan_verifikator);
                }
                $dosen->update([
                    'status_verifikasi' => $originalStatus,
                    'catatan_verifikator' => $validated['catatan'] ?? null // Timpa dengan alasan penolakan hapus
                ]);
                return redirect()->route('verifikator.dosen.index')->with('success', 'Pengajuan penghapusan ditolak. Data Dosen batal dihapus.');
            }
        }

        DB::transaction(function () use ($dosen, $validated) {
            $dosen->update([
                'status_verifikasi' => $validated['status'],
                'catatan_verifikator' => in_array($validated['status'], ['revisi', 'ditolak']) ? $validated['catatan'] : null,
            ]);
        });

        $pesan = match ($validated['status']) {
            'disetujui' => 'Data dosen berhasil disetujui.',
            'revisi'    => 'Data dosen dikembalikan untuk direvisi.',
            'ditolak'   => 'Data dosen berhasil ditolak.',
        };

        // TODO: Optionally send notification to Admin Keuangan

        return redirect()->route('verifikator.dosen.index')->with('success', $pesan);
    }
}
