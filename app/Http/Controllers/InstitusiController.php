<?php

namespace App\Http\Controllers;

use App\Models\Institusi;
use Illuminate\Http\Request;

class InstitusiController extends Controller
{
    public function index(Request $request)
    {
        $query = Institusi::withCount('dosen');

        if ($request->filled('search')) {
            $query->where('nama_pts', 'like', '%' . $request->search . '%');
        }

        $institusi = $query->orderBy('nama_pts')->paginate(15)->withQueryString();

        return view('institusi.index', compact('institusi'));
    }

    public function create()
    {
        return view('institusi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pts' => 'required|string|max:200|unique:institusi,nama_pts',
        ]);

        Institusi::create($validated);

        return redirect()->route('admin.institusi.index')
            ->with('success', 'Data institusi berhasil ditambahkan.');
    }

    public function edit(string $institusi)
    {
        $institusi = Institusi::where('id_pts', $institusi)->firstOrFail();
        return view('institusi.edit', compact('institusi'));
    }

    public function update(Request $request, string $id)
    {
        $institusi = Institusi::where('id_pts', $id)->firstOrFail();
        $validated = $request->validate([
            'nama_pts' => 'required|string|max:200|unique:institusi,nama_pts,' . $institusi->id_pts . ',id_pts',
        ]);

        $institusi->update($validated);

        return redirect()->route('admin.institusi.index')
            ->with('success', 'Data institusi berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $institusi = Institusi::where('id_pts', $id)->firstOrFail();

        if ($institusi->dosen()->count() > 0) {
            return redirect()->route('admin.institusi.index')
                ->with('error', 'Institusi tidak dapat dihapus karena masih memiliki data dosen.');
        }

        $institusi->delete();

        return redirect()->route('admin.institusi.index')
            ->with('success', 'Data institusi berhasil dihapus.');
    }
}
