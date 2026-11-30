<x-app-layout>
    <div class="max-w-lg space-y-5">
        <div>
            <a href="{{ route('admin.rekening.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <h1 class="text-xl font-bold text-slate-900">Tambah Rekening Dosen</h1>
        </div>
        <x-flash-alert/>
        <form method="POST" action="{{ route('admin.rekening.store') }}"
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
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Bank <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_bank" value="{{ old('nama_bank') }}"
                           class="w-full rounded-xl border @error('nama_bank') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"
                           placeholder="Contoh: BRI, BNI, Mandiri"/>
                    @error('nama_bank') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor Rekening <span class="text-red-500">*</span></label>
                    <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening') }}"
                           class="w-full rounded-xl border @error('nomor_rekening') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    @error('nomor_rekening') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Pemilik Rekening <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_rekening" value="{{ old('nama_rekening') }}"
                           class="w-full rounded-xl border @error('nama_rekening') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    @error('nama_rekening') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="px-6 py-4 flex justify-end gap-3">
                <a href="{{ route('admin.rekening.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-600 shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
