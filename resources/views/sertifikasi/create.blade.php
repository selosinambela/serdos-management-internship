<x-app-layout>
    <div class="max-w-lg space-y-5">
        <div>
            <a href="{{ route('admin.sertifikasi.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="text-xl font-bold text-slate-900">Tambah Sertifikasi</h1>
        </div>
        <x-flash-alert/>
        <form method="POST" action="{{ route('admin.sertifikasi.store') }}"
              class="rounded-2xl bg-white border border-slate-200 shadow-sm divide-y divide-slate-100">
            @csrf
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dosen (NIDN) <span class="text-red-500">*</span></label>
                    <select name="nidn" class="w-full rounded-xl border @error('nidn') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
                        <option value="">— Pilih Dosen —</option>
                        @foreach($dosens as $d)
                            <option value="{{ $d->nidn }}" {{ old('nidn', $selectedNidn) == $d->nidn ? 'selected' : '' }}>
                                {{ $d->nidn }} — {{ $d->nama_penerima }}
                            </option>
                        @endforeach
                    </select>
                    @error('nidn') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jenis Serdos <span class="text-red-500">*</span></label>
                    <input type="text" name="jenis_serdos" value="{{ old('jenis_serdos') }}" maxlength="50"
                           class="w-full rounded-xl border @error('jenis_serdos') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"
                           placeholder="Contoh: Sertifikasi Dosen, TPP, TKGB"/>
                    @error('jenis_serdos') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full rounded-xl border @error('status') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak aktif" {{ old('status') == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="px-6 py-4 flex justify-end gap-3">
                <a href="{{ route('admin.sertifikasi.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-600 shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
