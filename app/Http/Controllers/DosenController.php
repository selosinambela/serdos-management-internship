<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Institusi;
use App\Models\Rekening;
use App\Models\Sertifikasi;
use App\Models\LogPerubahanDosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    /**
     * Menampilkan antarmuka Grid (Tabel & Form)
     */
    public function index(Request $request)
    {
        // Panggil Dosen beserta relasinya
        $query = Dosen::with(['institusi', 'rekening'])
            ->withCount('sertifikasi')
            ->withSum('transaksi', 'nilai_bruto');

        // Logika pencarian di tabel kiri
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_penerima', 'like', "%{$search}%")
                  ->orWhere('nidn', 'like', "%{$search}%");
            });
        }

        // Paginate agar rapi di panel kiri
        $dosens = $query->latest()->paginate(15)->withQueryString();
        
        // Ambil list Institusi untuk dropdown di Form
        $institusi = Institusi::orderBy('nama_pts')->get();

        // Ambil Log Perubahan Dosen
        $logs = LogPerubahanDosen::with(['user', 'dosen'])->latest()->take(50)->get();

        return view('dosen.index', compact('dosens', 'institusi', 'logs'));
    }

    /**
     * Menyimpan Dosen Baru
     */
    public function store(Request $request)
    {
        // Validasi input form utama
        $request->validate([
            'nidn'          => 'required|string|max:10', // Hapus unique agar bisa updateOrCreate
            'nama_penerima' => 'required|string|max:150',
            'id_pts'        => 'required|exists:institusi,id_pts',
            'nik' => 'nullable|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'kode_pos' => 'nullable|string|max:255',
            'nomor_hp' => 'nullable|string|max:255',
            'tahun_gapok' => 'nullable|string|max:255',
            'gaji_pokok' => 'nullable|numeric',
            'kdgol' => 'nullable|integer',
            'mkgolthn' => 'nullable|integer',
            'tunjangan_struk_fung' => 'nullable|string|max:255',
            'tanggal_serdos' => 'nullable|date',
            'tunjangan'      => 'nullable|numeric',
        ]);

        // Gunakan Transaction agar jika gagal insert rekening, data dosen tidak gantung
        DB::transaction(function () use ($request) {
            
            $isNewDosen = !Dosen::withTrashed()->where('nidn', $request->nidn)->exists();

            // 1. Simpan Data Dosen (Anti Duplikat)
            $dosen = Dosen::withTrashed()->updateOrCreate(
                ['nidn' => $request->nidn],
                [
                    'nama_penerima' => $request->nama_penerima,
                    'npwp'          => $request->npwp,
                    'id_pts'        => $request->id_pts,
                    'kdgol'         => $request->kdgol ?? 1,
                    'mkgolthn'      => $request->mkgolthn ?? 0,
                    'nik'           => $request->nik,
                    'tempat_lahir'  => $request->tempat_lahir,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'alamat'        => $request->alamat,
                    'kode_pos'      => $request->kode_pos,
                    'nomor_hp'      => $request->nomor_hp,
                    'tahun_gapok'   => $request->tahun_gapok,
                    'gaji_pokok'    => $request->gaji_pokok,
                    'tunjangan_struk_fung' => $request->tunjangan_struk_fung,
                    'tanggal_serdos'=> $request->tanggal_serdos,
                    'is_kehormatan' => $request->has('is_kehormatan'),
                    'status_verifikasi' => 'menunggu',
                ]
            );

            // Jika dosen sebelumnya dihapus (soft delete), kita restore
            if ($dosen->trashed()) {
                $dosen->restore();
            }

            // 2. Simpan Rekening (Jika diisi)
            if ($request->filled('nomor_rekening') || $request->filled('nama_bank')) {
                Rekening::updateOrCreate(
                    ['nidn' => $request->nidn],
                    [
                        'nama_bank'      => $request->nama_bank,
                        'nomor_rekening' => $request->nomor_rekening,
                        'nama_rekening'  => $request->nama_rekening_bank, // field di DB 'nama_rekening'
                    ]
                );
            }

            // 3. Simpan Sertifikasi (Jika diisi)
            if ($request->filled('nomor_sertifikat') || $request->filled('tahun_sertifikasi')) {
                Sertifikasi::updateOrCreate(
                    ['nidn' => $request->nidn],
                    [
                        'nomor_sertifikat'  => $request->nomor_sertifikat,
                        'tahun_sertifikasi' => $request->tahun_sertifikasi,
                        // nomor_peserta dikosongkan secara default sementara
                    ]
                );
            }

            // Buat template dummy/draf transaksi 12 bulan (hanya insert jika Dosen Baru & belum ada datanya)
            if ($isNewDosen) {
                for ($i = 1; $i <= 12; $i++) {
                    $periodeBulanan = '2026-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '-01';
                    \App\Models\TransaksiPencairan::firstOrCreate(
                        [
                            'nidn' => $request->nidn,
                            'periode_pencairan' => $periodeBulanan,
                        ],
                        [
                            'periode_serdos' => $periodeBulanan,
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
            }

            // 4. Simpan Tunjangan Awal (Jika diisi) ke bulan berjalan, agar dinamis dan tidak menimpa bulan lama
            if ($request->filled('tunjangan')) {
                \App\Models\TransaksiPencairan::updateOrCreate(
                    [
                        'nidn' => $request->nidn,
                        'periode_pencairan' => date('Y-m-01')
                    ],
                    [
                        'nilai_bruto'       => $request->tunjangan,
                        'nilai_rupiah'      => $request->tunjangan, // disamakan untuk kemudahan sementara
                        'status_verifikasi' => 'draft', // bisa diubah jika perlu
                    ]
                );
            }
        });

        return redirect()->route('admin.dosen.index')->with('success', 'Data Dosen berhasil disimpan / diperbarui.');
    }

    /**
     * Tampilkan detail (Dialihkan ke index karena menggunakan Modal)
     */
    public function show(string $nidn)
    {
        return redirect()->route('admin.dosen.index');
    }

    /**
     * Memperbarui Dosen yang ada (dipanggil dari form mode Edit)
     */
    public function update(Request $request, string $nidn)
    {
        // Ambil NIDN asli dari input hidden Alpine.js (karena PK NIDN bisa saja ikut diubah)
        $nidnAsli = $request->input('nidn_old', $nidn);
        $dosen = Dosen::where('nidn', $nidnAsli)->firstOrFail();

        $request->validate([
            // NIDN tidak boleh diubah (karena primary key)
            'nidn'          => 'required|string|max:10|exists:dosen,nidn',
            'nama_penerima' => 'required|string|max:150',
            'id_pts'        => 'required|exists:institusi,id_pts',
            'nik' => 'nullable|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'kode_pos' => 'nullable|string|max:255',
            'nomor_hp' => 'nullable|string|max:255',
            'tahun_gapok' => 'nullable|string|max:255',
            'gaji_pokok' => 'nullable|numeric',
            'kdgol' => 'nullable|integer',
            'mkgolthn' => 'nullable|integer',
            'tunjangan_struk_fung' => 'nullable|string|max:255',
            'tanggal_serdos' => 'nullable|date',
            'nama_bank' => 'nullable|string|max:255',
            'nomor_rekening' => 'required_with:nama_bank|nullable|string|max:255',
            'nama_rekening_bank' => 'required_with:nama_bank|nullable|string|max:255',
            'nomor_sertifikat' => 'required_with:tahun_sertifikasi|nullable|string|max:255',
            'tahun_sertifikasi' => 'required_with:nomor_sertifikat|nullable|string|max:4',
            'tunjangan' => 'nullable|numeric',
        ], [
            'nomor_rekening.required_with' => 'Nomor rekening wajib diisi jika nama bank diisi.',
            'nama_rekening_bank.required_with' => 'Nama rekening wajib diisi jika nama bank diisi.',
            'nomor_sertifikat.required_with' => 'Nomor sertifikat wajib diisi jika tahun sertifikasi diisi.',
            'tahun_sertifikasi.required_with' => 'Tahun sertifikasi wajib diisi jika nomor sertifikat diisi.',
        ]);

        DB::transaction(function () use ($request, $dosen) {
            // Ambil relasi yang ada sebelum diupdate
            $dosen->load('rekening', 'sertifikasi');
            
            // Simpan Data Lama
            $oldData = [
                'nidn' => $dosen->nidn,
                'nama_penerima' => $dosen->nama_penerima,
                'npwp' => $dosen->npwp,
                'id_pts' => $dosen->id_pts,
                'kdgol' => $dosen->kdgol,
                'mkgolthn' => $dosen->mkgolthn,
                'nik' => $dosen->nik,
                'tempat_lahir' => $dosen->tempat_lahir,
                'tanggal_lahir' => $dosen->tanggal_lahir,
                'alamat' => $dosen->alamat,
                'kode_pos' => $dosen->kode_pos,
                'nomor_hp' => $dosen->nomor_hp,
                'tahun_gapok' => $dosen->tahun_gapok,
                'gaji_pokok' => $dosen->gaji_pokok,
                'tunjangan_struk_fung' => $dosen->tunjangan_struk_fung,
                'tanggal_serdos' => $dosen->tanggal_serdos,
                'is_kehormatan' => (bool)$dosen->is_kehormatan,
                'rekening' => $dosen->rekening ? $dosen->rekening->only(['nama_bank', 'nomor_rekening', 'nama_rekening']) : null,
                'sertifikasi' => $dosen->sertifikasi ? $dosen->sertifikasi->only(['nomor_sertifikat', 'tahun_sertifikasi']) : null,
            ];

            // 1. Update Tabel Dosen (Tanpa NIDN)
            $dosen->update([
                'nama_penerima' => $request->nama_penerima,
                'npwp'          => $request->npwp,
                'id_pts'        => $request->id_pts,
                'kdgol'         => $request->kdgol ?? 1,
                'mkgolthn'      => $request->mkgolthn ?? 0,
                'nik'           => $request->nik,
                'tempat_lahir'  => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat'        => $request->alamat,
                'kode_pos'      => $request->kode_pos,
                'nomor_hp'      => $request->nomor_hp,
                'tahun_gapok'   => $request->tahun_gapok,
                'gaji_pokok'    => $request->gaji_pokok,
                'tunjangan_struk_fung' => $request->tunjangan_struk_fung,
                'tanggal_serdos'=> $request->tanggal_serdos,
                'is_kehormatan' => $request->has('is_kehormatan'),
                'status_verifikasi' => 'menunggu',
                'catatan_verifikator' => null,
            ]);

            // 2. Update/Create Tabel Rekening
            if ($request->filled('nomor_rekening') || $request->filled('nama_bank') || $request->filled('nama_rekening_bank')) {
                $rekening = Rekening::firstOrNew(['nidn' => $request->nidn]);
                
                if ($request->filled('nama_bank')) {
                    $rekening->nama_bank = $request->nama_bank;
                }
                if ($request->filled('nomor_rekening')) {
                    $rekening->nomor_rekening = $request->nomor_rekening;
                }
                if ($request->filled('nama_rekening_bank')) {
                    $rekening->nama_rekening = $request->nama_rekening_bank;
                }
                
                $rekening->save();
            }

            // 3. Update/Create Tabel Sertifikasi
            if ($request->filled('nomor_sertifikat') || $request->filled('tahun_sertifikasi')) {
                $sertifikasi = Sertifikasi::firstOrNew(['nidn' => $request->nidn]);
                
                if ($request->filled('nomor_sertifikat')) {
                    $sertifikasi->nomor_sertifikat = $request->nomor_sertifikat;
                }
                if ($request->filled('tahun_sertifikasi')) {
                    $sertifikasi->tahun_sertifikasi = $request->tahun_sertifikasi;
                }
                
                $sertifikasi->save();
            }

            // 4. Update/Create Tunjangan (Transaksi Pencairan)
            if ($request->filled('tunjangan')) {
                $transaksi = \App\Models\TransaksiPencairan::firstOrNew([
                    'nidn' => $request->nidn,
                    'periode_pencairan' => date('Y-m-01')
                ]);
                $transaksi->nilai_bruto = $request->tunjangan;
                $transaksi->nilai_rupiah = $request->tunjangan;
                $transaksi->status_verifikasi = $transaksi->status_verifikasi ?? 'draft';
                $transaksi->save();
            }

            // Simpan Data Baru
            $newData = [
                'nidn' => $request->nidn,
                'nama_penerima' => $request->nama_penerima,
                'npwp' => $request->npwp,
                'id_pts' => $request->id_pts,
                'kdgol' => $request->kdgol ?? 1,
                'mkgolthn' => $request->mkgolthn ?? 0,
                'nik' => $request->nik,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'kode_pos' => $request->kode_pos,
                'nomor_hp' => $request->nomor_hp,
                'tahun_gapok' => $request->tahun_gapok,
                'gaji_pokok' => $request->gaji_pokok,
                'tunjangan_struk_fung' => $request->tunjangan_struk_fung,
                'tanggal_serdos' => $request->tanggal_serdos,
                'is_kehormatan' => $request->has('is_kehormatan'),
                'rekening' => [
                    'nama_bank' => $request->nama_bank,
                    'nomor_rekening' => $request->nomor_rekening,
                    'nama_rekening' => $request->nama_rekening_bank,
                ],
                'sertifikasi' => [
                    'nomor_sertifikat' => $request->nomor_sertifikat,
                    'tahun_sertifikasi' => $request->tahun_sertifikasi,
                ]
            ];

            // 4. Catat Log Perubahan
            LogPerubahanDosen::create([
                'dosen_nidn' => $request->nidn,
                'user_id' => Auth::id(),
                'action' => 'updated',
                'old_data' => $oldData,
                'new_data' => $newData
            ]);
        });

        return redirect()->route('admin.dosen.index')->with('success', 'Data Dosen berhasil diperbarui.');
    }

    public function destroy(string $nidn)
    {
        $dosen = Dosen::findOrFail($nidn);
        
        // Alih-alih menghapus langsung, ubah status menjadi pengajuan_hapus
        // Simpan status lama di catatan_verifikator agar bisa dikembalikan jika ditolak
        if ($dosen->status_verifikasi !== 'pengajuan_hapus') {
            $dosen->update([
                'catatan_verifikator' => 'PREV_STATUS:' . $dosen->status_verifikasi, // Prefix khusus untuk mengenali status lama
                'status_verifikasi' => 'pengajuan_hapus'
            ]);
        }

        return redirect()->route('admin.dosen.index')->with('success', 'Penghapusan ditunda! Pengajuan hapus data telah dikirim ke Verifikator.');
    }

    public function importExcel(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240', // max 10MB
        ]);

        try {
            // Naikkan batas waktu eksekusi agar tidak timeout saat import ribuan data
            set_time_limit(0);
            
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\RealDataImport, $request->file('file'));
            return back()->with('success', 'Data Dosen berhasil diimpor dari file Excel.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengimpor data: ' . $e->getMessage());
        }
    }
}
