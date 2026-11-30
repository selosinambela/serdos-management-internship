<x-app-layout>
    <div class="max-w-lg space-y-5">
        <div>
            <a href="{{ route('admin.rekening.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="text-xl font-bold text-slate-900">Edit Rekening</h1>
        </div>
        <x-flash-alert/>
        <form method="POST" action="{{ route('admin.rekening.update', $rekening->id_rekening) }}"
              class="rounded-2xl bg-white border border-slate-200 shadow-sm divide-y divide-slate-100">
            @csrf @method('PATCH')
            <div class="px-6 py-5 space-y-4">
                <div class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3">
                    <p class="text-xs text-slate-500">Dosen</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $rekening->dosen?->nama_penerima }}</p>
                    <p class="text-xs font-mono text-slate-500">NIDN: {{ $rekening->nidn }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Bank <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_bank" value="{{ old('nama_bank', $rekening->nama_bank) }}"
                           class="w-full rounded-xl border @error('nama_bank') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    @error('nama_bank') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor Rekening <span class="text-red-500">*</span></label>
                    <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening', $rekening->nomor_rekening) }}"
                           class="w-full rounded-xl border @error('nomor_rekening') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    @error('nomor_rekening') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Pemilik Rekening <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_rekening" value="{{ old('nama_rekening', $rekening->nama_rekening) }}"
                           class="w-full rounded-xl border @error('nama_rekening') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    @error('nama_rekening') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="px-6 py-4 flex justify-end gap-3">
                <a href="{{ route('admin.rekening.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-600 shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-app-layout>
