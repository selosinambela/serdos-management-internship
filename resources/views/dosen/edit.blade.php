<x-app-layout>
    <div class="max-w-2xl space-y-5">
        <div>
            <a href="{{ route('admin.dosen.show', $dosen->nidn) }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 transition-colors mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Detail Dosen
            </a>
            <h1 class="text-xl font-bold text-slate-900">Edit Data Dosen</h1>
            <p class="mt-1 text-sm text-slate-500">NIDN: <span class="font-mono font-semibold">{{ $dosen->nidn }}</span></p>
        </div>

        <x-flash-alert/>

        <form method="POST" action="{{ route('admin.dosen.update', $dosen->nidn) }}"
              class="rounded-xl bg-white border border-slate-200 shadow-sm divide-y divide-slate-100">
            @csrf @method('PATCH')

            <div class="px-6 py-5 space-y-4">
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-widest">Identitas Dosen</h2>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Penerima <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_penerima" value="{{ old('nama_penerima', $dosen->nama_penerima) }}"
                           class="w-full rounded-xl border @error('nama_penerima') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    @error('nama_penerima') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">NPWP</label>
                    <input type="text" name="npwp" value="{{ old('npwp', $dosen->npwp) }}" maxlength="20"
                           class="w-full rounded-xl border @error('npwp') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300 font-mono"/>
                    @error('npwp') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kode Golongan (kdgol) <span class="text-red-500">*</span></label>
                        <input type="number" name="kdgol" value="{{ old('kdgol', $dosen->kdgol) }}" min="1" max="99"
                               class="w-full rounded-xl border @error('kdgol') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                        @error('kdgol') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Masa Kerja (Tahun)</label>
                        <input type="number" name="mkgolthn" value="{{ old('mkgolthn', $dosen->mkgolthn) }}" min="0"
                               class="w-full rounded-xl border @error('mkgolthn') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                        @error('mkgolthn') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Institusi (PTS) <span class="text-red-500">*</span></label>
                    <select name="id_pts" class="w-full rounded-xl border @error('id_pts') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
                        <option value="">— Pilih Institusi —</option>
                        @foreach($institusi as $inst)
                            <option value="{{ $inst->id_pts }}" {{ old('id_pts', $dosen->id_pts) == $inst->id_pts ? 'selected' : '' }}>
                                {{ $inst->nama_pts }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_pts') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="px-6 py-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.dosen.show', $dosen->nidn) }}"
                   class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-600 shadow-sm transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
