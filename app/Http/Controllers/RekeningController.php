<?php

namespace App\Http\Controllers;

use App\Models\Rekening;
use App\Models\Dosen;
use Illuminate\Http\Request;

class RekeningController extends Controller
{
    public function index(Request $request)
    {
        $query = Rekening::with('dosen.institusi');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nomor_rekening', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_rekening', 'like', '%' . $request->search . '%')
                  ->orWhereHas('dosen', fn($q2) => $q2->where('nama_penerima', 'like', '%' . $request->search . '%'));
            });
        }

        $rekening = $query->latest()->paginate(15)->withQueryString();

        return view('rekening.index', compact('rekening'));
    }

    public function create(Request $request)
    {
        $dosens = Dosen::orderBy('nama_penerima')->get();
        $selectedNidn = $request->query('nidn');
        return view('rekening.create', compact('dosens', 'selectedNidn'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn'           => 'required|string|max:10|exists:dosen,nidn|unique:rekening,nidn',
            'nama_bank'      => 'required|string|max:100',
            'nomor_rekening' => 'required|string|max:30',
            'nama_rekening'  => 'required|string|max:150',
        ]);

        Rekening::create($validated);

        return redirect()->route('admin.rekening.index')
            ->with('success', 'Data rekening berhasil ditambahkan.');
    }

    public function edit(Rekening $rekening)
    {
        $dosens = Dosen::orderBy('nama_penerima')->get();
        return view('rekening.edit', compact('rekening', 'dosens'));
    }

    public function update(Request $request, Rekening $rekening)
    {
        $validated = $request->validate([
            'nama_bank'     => 'required|string|max:100',
            'no_rekening'   => 'required|string|max:50',
            'nama_rekening' => 'required|string|max:150',
        ]);

        $rekening->update($validated);

        return redirect()->route('admin.rekening.index')
            ->with('success', 'Data rekening berhasil diperbarui.');
    }

    public function destroy(Rekening $rekening)
    {
        $rekening->delete();
        return redirect()->route('admin.rekening.index')
            ->with('success', 'Data rekening berhasil dihapus.');
    }
}
