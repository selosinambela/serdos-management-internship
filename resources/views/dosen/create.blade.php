<x-app-layout>
    <div class="max-w-2xl space-y-5" x-data="{ showHistory: false }">
        <div class="flex items-center justify-between mb-3">
            <div>
                <a href="{{ route('admin.dosen.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 transition-colors mb-3 block">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke Daftar Dosen
                </a>
                <h1 class="text-xl font-bold text-slate-900">Tambah Data Dosen</h1>
            </div>
            
            <button @click="showHistory = true" type="button" class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-semibold text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Lihat Histori Perubahan
            </button>
        </div>

        <x-flash-alert/>

        <form method="POST" action="{{ route('admin.dosen.store') }}"
              class="rounded-xl bg-white border border-slate-200 shadow-sm divide-y divide-slate-100">
            @csrf

            <div class="px-6 py-5 space-y-4">
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-widest">Identitas Dosen</h2>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">NIDN <span class="text-red-500">*</span></label>
                        <input type="text" name="nidn" value="{{ old('nidn') }}" maxlength="10"
                               class="w-full rounded-xl border @error('nidn') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300 font-mono"
                               placeholder="Contoh: DUMMY00001"/>
                        @error('nidn') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Penerima <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_penerima" value="{{ old('nama_penerima') }}"
                               class="w-full rounded-xl border @error('nama_penerima') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                        @error('nama_penerima') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">NPWP</label>
                    <input type="text" name="npwp" value="{{ old('npwp') }}" maxlength="20"
                           class="w-full rounded-xl border @error('npwp') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300 font-mono"
                           placeholder="xx.xxx.xxx.x-xxx.xxx (opsional)"/>
                    @error('npwp') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kode Golongan (kdgol) <span class="text-red-500">*</span></label>
                        <input type="number" name="kdgol" value="{{ old('kdgol') }}" min="1" max="99"
                               class="w-full rounded-xl border @error('kdgol') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                        @error('kdgol') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Masa Kerja (Tahun)</label>
                        <input type="number" name="mkgolthn" value="{{ old('mkgolthn') }}" min="0"
                               class="w-full rounded-xl border @error('mkgolthn') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300"/>
                        @error('mkgolthn') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Institusi (PTS) <span class="text-red-500">*</span></label>
                    <select name="id_pts" class="w-full rounded-xl border @error('id_pts') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
                        <option value="">— Pilih Institusi —</option>
                        @foreach($institusi as $inst)
                            <option value="{{ $inst->id_pts }}" {{ old('id_pts') == $inst->id_pts ? 'selected' : '' }}>
                                {{ $inst->nama_pts }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_pts') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="px-6 py-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.dosen.index') }}"
                   class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-600 shadow-sm transition-colors">
                    Simpan Dosen
                </button>
            </div>
        </form>
    </div>

    <!-- Popup Histori Perubahan -->
    <div x-show="showHistory" 
         style="display: none;"
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" 
         role="dialog" 
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            
            <div x-show="showHistory" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 transition-opacity bg-slate-900/50 backdrop-blur-sm" 
                 @click="showHistory = false"
                 aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showHistory" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                
                <div class="flex justify-between items-center border-b border-slate-100 pb-4 mb-4">
                    <h3 class="text-lg font-bold text-slate-800" id="modal-title">
                        Histori Perubahan Form
                    </h3>
                    <button @click="showHistory = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 max-h-[60vh] overflow-y-auto custom-scrollbar pr-2">
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            </div>
                            <div class="h-full w-px bg-slate-200 my-2"></div>
                        </div>
                        <div class="pb-4">
                            <p class="text-sm font-semibold text-slate-800">Form Tambah Dosen Diakses</p>
                            <p class="text-xs text-slate-500 mt-1">Sistem - Hari ini</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Menunggu Input Data Baru</p>
                            <p class="text-xs text-slate-500 mt-1">Belum ada histori penyimpanan.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 sm:flex sm:flex-row-reverse gap-3">
                    <button type="button" @click="showHistory = false" class="w-full inline-flex justify-center rounded-xl border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 sm:w-auto sm:text-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
