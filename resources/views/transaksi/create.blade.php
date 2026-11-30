<x-app-layout>
    <div class="max-w-2xl space-y-5">
        <div>
            <a href="{{ route('admin.transaksi.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Daftar Transaksi
            </a>
            <h1 class="text-xl font-bold text-slate-900">Buat Transaksi Pencairan</h1>
        </div>

        <x-flash-alert/>

        <form method="POST" action="{{ route('admin.transaksi.store') }}"
              class="rounded-2xl bg-white border border-slate-200 shadow-sm divide-y divide-slate-100">
            @csrf

            {{-- Identitas --}}
            <div class="px-6 py-5 space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500">Identitas Dosen</h2>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dosen (NIDN) <span class="text-red-500">*</span></label>
                    <select name="nidn" id="nidn" class="w-full rounded-xl border @error('nidn') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
                        <option value="">— Pilih Dosen —</option>
                        @foreach($dosens as $d)
                            <option value="{{ $d->nidn }}" {{ old('nidn') == $d->nidn ? 'selected' : '' }}>
                                {{ $d->nidn }} — {{ $d->nama_penerima }} ({{ $d->institusi?->nama_pts ?? 'PTS N/A' }})
                            </option>
                        @endforeach
                    </select>
                    @error('nidn') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Periode Pencairan <span class="text-red-500">*</span></label>
                    <input type="date" name="periode_pencairan" value="{{ old('periode_pencairan') }}"
                           class="w-full rounded-xl border @error('periode_pencairan') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    @error('periode_pencairan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Perhitungan Keuangan --}}
            <div class="px-6 py-5 space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500">Perhitungan Keuangan</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nilai Bruto (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="nilai_bruto" id="nilai_bruto" value="{{ old('nilai_bruto') }}" min="0"
                               class="w-full rounded-xl border @error('nilai_bruto') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-sky-300"
                               placeholder="0"/>
                        @error('nilai_bruto') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tarif Pajak (%)</label>
                        <input type="number" name="tarif_pajak" id="tarif_pajak" value="{{ old('tarif_pajak', 0) }}" min="0" max="100" step="0.01"
                               class="w-full rounded-xl border @error('tarif_pajak') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-sky-300"
                               placeholder="0.00"/>
                        @error('tarif_pajak') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Preview Perhitungan (auto-hitung via JS) --}}
                <div class="rounded-2xl bg-slate-800 p-4 space-y-2" id="preview-hitung">
                    <h3 class="text-xs font-semibold uppercase tracking-widest text-slate-400">Preview Perhitungan</h3>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-400">Nilai Bruto</span>
                        <span class="text-sm font-mono text-white" id="prev-bruto">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-400">Nilai Pajak</span>
                        <span class="text-sm font-mono text-red-400" id="prev-pajak">— Rp 0</span>
                    </div>
                    <div class="border-t border-slate-700 pt-2 flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-200">Gaji Bersih (Take Home)</span>
                        <span class="text-lg font-bold font-mono text-emerald-400" id="prev-bersih">Rp 0</span>
                    </div>
                </div>
            </div>

            {{-- Dokumen SPM & SP2D --}}
            <div class="px-6 py-5 space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500">Dokumen (Opsional)</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor SPM</label>
                        <input type="text" name="no_spm" value="{{ old('no_spm') }}" maxlength="50"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal SPM</label>
                        <input type="date" name="tanggal_spm" value="{{ old('tanggal_spm') }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor SP2D</label>
                        <input type="text" name="nomor_sp2d" value="{{ old('nomor_sp2d') }}" maxlength="50"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal SP2D</label>
                        <input type="date" name="tanggal_sp2d" value="{{ old('tanggal_sp2d') }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.transaksi.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-600 shadow-sm">
                    Simpan & Kirim ke Verifikasi
                </button>
            </div>
        </form>
    </div>

    <script>
        const brutoInput  = document.getElementById('nilai_bruto');
        const tarifInput  = document.getElementById('tarif_pajak');
        const prevBruto   = document.getElementById('prev-bruto');
        const prevPajak   = document.getElementById('prev-pajak');
        const prevBersih  = document.getElementById('prev-bersih');

        function formatRp(n) {
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        function hitungPreview() {
            const bruto = parseFloat(brutoInput.value) || 0;
            const tarif = parseFloat(tarifInput.value) || 0;
            const pajak  = Math.round(bruto * tarif / 100);
            const bersih = bruto - pajak;

            prevBruto.textContent  = formatRp(bruto);
            prevPajak.textContent  = '— ' + formatRp(pajak);
            prevBersih.textContent = formatRp(bersih);
        }

        brutoInput.addEventListener('input', hitungPreview);
        tarifInput.addEventListener('input', hitungPreview);
        hitungPreview();
    </script>
</x-app-layout>
