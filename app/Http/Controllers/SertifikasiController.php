<?php

namespace App\Http\Controllers;

use App\Models\Sertifikasi;
use App\Models\Dosen;
use Illuminate\Http\Request;

class SertifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Sertifikasi::with('dosen.institusi');

        if ($request->filled('search')) {
            $query->whereHas('dosen', fn($q) =>
                $q->where('nama_penerima', 'like', '%' . $request->search . '%')
                  ->orWhere('nidn', 'like', '%' . $request->search . '%')
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sertifikasi = $query->latest()->paginate(15)->withQueryString();

        return view('sertifikasi.index', compact('sertifikasi'));
    }

    public function create(Request $request)
    {
        $dosens = Dosen::orderBy('nama_penerima')->get();
        $selectedNidn = $request->query('nidn');
        return view('sertifikasi.create', compact('dosens', 'selectedNidn'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn'         => 'required|string|max:10|exists:dosen,nidn',
            'jenis_serdos' => 'required|string|max:50',
            'status'       => 'required|in:aktif,tidak aktif',
        ]);

        Sertifikasi::create($validated);

        return redirect()->route('admin.sertifikasi.index')
            ->with('success', 'Data sertifikasi berhasil ditambahkan.');
    }

    public function show(Sertifikasi $sertifikasi)
    {
        $sertifikasi->load('dosen.institusi');
        return view('sertifikasi.show', compact('sertifikasi'));
    }

    public function edit(Sertifikasi $sertifikasi)
    {
        $dosens = Dosen::orderBy('nama_penerima')->get();
        return view('sertifikasi.edit', compact('sertifikasi', 'dosens'));
    }

    public function update(Request $request, Sertifikasi $sertifikasi)
    {
        $validated = $request->validate([
            'jenis_serdos' => 'required|string|max:50',
            'status'       => 'required|in:aktif,tidak aktif',
        ]);

        $sertifikasi->update($validated);

        return redirect()->route('admin.sertifikasi.index')
            ->with('success', 'Data sertifikasi berhasil diperbarui.');
    }

    public function destroy(Sertifikasi $sertifikasi)
    {
        $sertifikasi->delete();
        return redirect()->route('admin.sertifikasi.index')
            ->with('success', 'Data sertifikasi berhasil dihapus.');
    }
}
