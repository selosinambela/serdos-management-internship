<x-app-layout>
    <div class="max-w-lg space-y-5">
        <div>
            <a href="{{ route('admin.institusi.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="text-xl font-bold text-slate-900">Tambah Institusi</h1>
        </div>
        <x-flash-alert/>
        <form method="POST" action="{{ route('admin.institusi.store') }}"
              class="rounded-2xl bg-white border border-slate-200 shadow-sm divide-y divide-slate-100">
            @csrf
            <div class="px-6 py-5">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Institusi / PTS <span class="text-red-500">*</span></label>
                <input type="text" name="nama_pts" value="{{ old('nama_pts') }}"
                       class="w-full rounded-xl border @error('nama_pts') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"
                       placeholder="Contoh: Universitas Contoh Indonesia"/>
                @error('nama_pts') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="px-6 py-4 flex justify-end gap-3">
                <a href="{{ route('admin.institusi.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-600 shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
