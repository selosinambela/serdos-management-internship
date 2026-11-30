<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Data Dosen - SERDOS Management</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#f0f4f8] min-h-screen flex text-slate-700 overflow-hidden font-sans antialiased" 
      x-data="{ 
          sidebarOpen: true, 
          showPanel: false, 
          dosen: null
      }">

    <!-- Sidebar -->
    <aside x-show="sidebarOpen" x-transition.opacity.duration.300ms class="w-56 bg-white flex flex-col shadow-sm shrink-0 h-screen z-20 transition-all border-r border-slate-100">
        <div class="p-5 flex items-center gap-4 border-b border-slate-100">
            <img src="{{ asset('images/serdos-logo.svg') }}" alt="Logo SERDOS" class="w-12 h-12 object-contain shrink-0">
            <div>
                <h1 class="font-bold text-slate-800 leading-tight text-base">SERDOS<br>Management</h1>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto custom-scrollbar">
            <a href="{{ route('verifikator.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dasbor
            </a>
            <!-- Menu Aktif -->
            <a href="{{ route('verifikator.verifikasi.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                Verifikasi Pencairan
            </a>
            <a href="{{ route('verifikator.dosen.index') }}" class="flex items-center gap-3 px-4 py-3 bg-[#eaf4fc] text-[#1e588f] rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Verifikasi Dosen
            </a>
            <a href="{{ route('verifikator.verifikasi.riwayat') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Riwayat Verifikasi
            </a>
            <a href="{{ route('verifikator.pengaturan.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pengaturan
            </a>
        </nav>
        
        <!-- Profil Bawah -->
        <div class="p-4 border-t border-slate-100">
            <div class="flex items-center justify-between p-3 border border-slate-200 rounded-xl bg-slate-50 cursor-pointer hover:bg-slate-100 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-slate-300 flex items-center justify-center text-slate-600 font-bold">
                        {{ substr(auth()->user()->nama ?? 'V', 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-sm font-semibold text-slate-800 truncate">{{ auth()->user()->nama ?? 'Verifikator' }}</div>
                        <div class="text-xs text-slate-500 truncate">{{ auth()->user()->email ?? 'verifikator@example.test' }}</div>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0 h-screen relative z-10">
        
        <!-- Topbar -->
        <x-topbar />

        <!-- Area Scrollable Utama -->
        <div class="flex-1 overflow-y-auto custom-scrollbar px-8 pb-8 pt-8 relative">
            
            @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-lg border border-emerald-200 font-medium">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-lg border border-red-200 font-medium">
                {{ session('error') }}
            </div>
            @endif

            <div class="mb-6">
                <h2 class="text-3xl font-bold text-[#1e3a8a]">Verifikasi Master Data Dosen</h2>
                <p class="text-slate-500 mt-1">Periksa dan setujui penambahan atau perubahan data dosen yang diajukan oleh Admin Keuangan.</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 flex flex-col mb-8">
                
                <!-- Filter Section -->
                <form method="GET" action="{{ route('verifikator.dosen.index') }}" class="p-5 border-b border-slate-100 flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Dosen</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-1 focus:ring-sky-500" placeholder="NIDN atau Nama Dosen">
                        </div>
                    </div>
                    <div class="w-40">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Filter Bank</label>
                        <select name="bank" onchange="this.form.submit()" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-1 focus:ring-sky-500">
                            <option value="">Semua Bank</option>
                            @php
                                $banks = \App\Models\Rekening::select('nama_bank')->distinct()->whereNotNull('nama_bank')->pluck('nama_bank');
                            @endphp
                            @foreach($banks as $b)
                                <option value="{{ $b }}" {{ request('bank') == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-40">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Filter Status</label>
                        <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-1 focus:ring-sky-500">
                            <option value="semua" {{ $status == 'semua' ? 'selected' : '' }}>Semua Status</option>
                            <option value="menunggu" {{ $status == 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="disetujui" {{ $status == 'disetujui' ? 'selected' : '' }}>Sudah Disetujui</option>
                            <option value="revisi" {{ $status == 'revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                            <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            <option value="pengajuan_hapus" {{ $status == 'pengajuan_hapus' ? 'selected' : '' }}>Pengajuan Hapus</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="px-4 py-2 bg-white border border-[#1e588f] text-[#1e588f] rounded-md text-sm font-semibold flex items-center gap-2 hover:bg-[#1e588f] hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Terapkan Filter
                        </button>
                    </div>
                </form>

                <!-- Tabs Navigation -->
                <div class="px-5 border-b border-slate-100 flex gap-6 text-sm font-semibold pt-3">
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'menunggu' ? 'border-[#3b82f6] text-[#3b82f6]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                        Menunggu <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'menunggu' ? 'bg-[#eff6ff]' : 'bg-slate-100' }} text-xs">{{ $counts['menunggu'] }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'disetujui']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'disetujui' ? 'border-[#10b981] text-[#10b981]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                        Disetujui <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'disetujui' ? 'bg-emerald-50' : 'bg-slate-100' }} text-xs">{{ $counts['disetujui'] }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'revisi']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'revisi' ? 'border-[#f59e0b] text-[#f59e0b]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                        Revisi <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'revisi' ? 'bg-amber-50' : 'bg-slate-100' }} text-xs">{{ $counts['revisi'] }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'ditolak']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'ditolak' ? 'border-[#ef4444] text-[#ef4444]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                        Ditolak <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'ditolak' ? 'bg-red-50' : 'bg-slate-100' }} text-xs">{{ $counts['ditolak'] }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'pengajuan_hapus']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'pengajuan_hapus' ? 'border-[#8b5cf6] text-[#8b5cf6]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                        Pengajuan Hapus <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'pengajuan_hapus' ? 'bg-violet-50' : 'bg-slate-100' }} text-xs">{{ $counts['pengajuan_hapus'] ?? 0 }}</span>
                    </a>
                </div>

                <!-- Table -->
                <div class="p-5 flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                        <thead>
                            <tr class="text-slate-500 border-b border-slate-200">
                                <th class="py-2 px-2 font-semibold">No</th>
                                <th class="py-2 px-2 font-semibold">NIDN</th>
                                <th class="py-2 px-2 font-semibold">Nama Dosen</th>
                                <th class="py-2 px-2 font-semibold">PTS</th>
                                <th class="py-2 px-2 font-semibold whitespace-nowrap">Bank / Rek</th>
                                <th class="py-2 px-2 font-semibold text-center">Tanggal Pembaruan</th>
                                <th class="py-2 px-2 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-700">
                            @forelse($dosens as $idx => $d)
                            @php
                                // Perbaikan View-Only: Tangani anomali NIDN terpotong di DB dengan fallback pencarian Rekening
                                $rek = $d->rekening ?? \App\Models\Rekening::where('nidn', 'LIKE', $d->nidn . '%')->first();
                            @endphp
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="py-2 px-2">{{ $dosens->firstItem() + $idx }}</td>
                                <td class="py-2 px-2">{{ $d->nidn ?? '-' }}</td>
                                <td class="py-2 px-2 font-medium">{{ $d->nama_penerima ?? '-' }}</td>
                                <td class="py-2 px-2">{{ $d->institusi->nama_pts ?? '-' }}</td>
                                <td class="py-2 px-2 whitespace-nowrap">{{ $rek->nama_bank ?? '-' }} - {{ $rek->nomor_rekening ?? '-' }}</td>
                                <td class="py-2 px-2 text-center text-slate-500">{{ $d->updated_at ? $d->updated_at->format('d M Y H:i') : '-' }}</td>
                                <td class="py-2 px-2 text-center">
                                    @php
                                        $dosenData = $d->toArray();
                                        $dosenData['rekening_bank'] = $rek->nama_bank ?? '-';
                                        $dosenData['rekening_nomor'] = $rek->nomor_rekening ?? '-';
                                        $dosenData['rekening_nama'] = $rek->nama_rekening ?? '-';
                                        $dosenData['institusi_nama'] = $d->institusi->nama_pts ?? '-';
                                    @endphp
                                    <button @click="dosen = {{ json_encode($dosenData) }}; showPanel = true;" 
                                            class="px-3 py-1.5 border border-[#1e588f] text-[#1e588f] rounded hover:bg-[#1e588f] hover:text-white transition-colors text-[11px] font-semibold">
                                        Periksa Data
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500">
                                    Tidak ada data untuk status "{{ $status }}".
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($dosens->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $dosens->links() }}
                </div>
                @endif
            </div>

        </div>

        <!-- OVERLAY PANEL ALPINE -->
        <div x-show="showPanel" x-cloak class="fixed inset-0 z-50 flex justify-end">
            <!-- Background Overlay -->
            <div x-show="showPanel" x-transition.opacity class="absolute inset-0 bg-slate-900/50" @click="showPanel = false"></div>
            
            <!-- Side Panel -->
            <div x-show="showPanel" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="relative w-[480px] max-w-full bg-white h-full shadow-2xl flex flex-col">
                 
                <!-- Panel Header -->
                <div class="p-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                    <h2 class="text-lg font-bold text-slate-800">Detail Data Dosen</h2>
                    <button @click="showPanel = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Panel Body Scrollable -->
                <div class="p-5 flex-1 overflow-y-auto custom-scrollbar space-y-6" x-show="dosen">
                    
                    <!-- Status Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-50 border border-slate-200 text-xs font-semibold">
                        <span x-text="dosen.status_verifikasi ? dosen.status_verifikasi.toUpperCase() : ''"></span>
                    </div>

                    <!-- Informasi Umum -->
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm mb-3 border-b border-slate-100 pb-2">Informasi Profil</h3>
                        <div class="grid grid-cols-3 gap-y-2 text-sm">
                            <div class="text-slate-500">NIDN</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.nidn || '-'"></div>
                            
                            <div class="text-slate-500">Nama Lengkap</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.nama_penerima || '-'"></div>
                            
                            <div class="text-slate-500">Tempat, Tgl Lahir</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="(dosen.tempat_lahir || '-') + ', ' + (dosen.tanggal_lahir ? new Date(dosen.tanggal_lahir).toLocaleDateString('id-ID') : '-')"></div>
                            
                            <div class="text-slate-500">NIK</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.nik || '-'"></div>
                            
                            <div class="text-slate-500">NPWP</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.npwp || '-'"></div>
                            
                            <div class="text-slate-500">No HP</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.nomor_hp || '-'"></div>
                            
                            <div class="text-slate-500">Alamat Lengkap</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="(dosen.alamat || '-') + ' (Pos: ' + (dosen.kode_pos || '-') + ')'"></div>
                        </div>
                    </div>

                    <!-- Pekerjaan & Kepangkatan -->
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm mb-3 border-b border-slate-100 pb-2">Pekerjaan & Kepangkatan</h3>
                        <div class="grid grid-cols-3 gap-y-2 text-sm">
                            <div class="text-slate-500">Asal Institusi / PTS</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.institusi_nama || '-'"></div>
                            
                            <div class="text-slate-500">Golongan</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.kdgol || '-'"></div>
                            
                            <div class="text-slate-500">Masa Kerja (Thn)</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.mkgolthn || '0'"></div>
                            
                            <div class="text-slate-500">Gaji Pokok</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.gaji_pokok ? new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(dosen.gaji_pokok) : '-'"></div>
                        </div>
                    </div>

                    <!-- Dokumen Pencairan -->
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm mb-3 border-b border-slate-100 pb-2">Data Rekening</h3>
                        <div class="grid grid-cols-3 gap-y-2 text-sm">
                            <div class="text-slate-500">Bank</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.rekening_bank || '-'"></div>
                            
                            <div class="text-slate-500">No. Rekening</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.rekening_nomor || '-'"></div>
                            
                            <div class="text-slate-500">Atas Nama</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.rekening_nama || '-'"></div>
                        </div>
                    </div>

                    <!-- Sertifikasi -->
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm mb-3 border-b border-slate-100 pb-2">Sertifikasi & Tunjangan</h3>
                        <div class="grid grid-cols-3 gap-y-2 text-sm">
                            <div class="text-slate-500">Tgl Serdos</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.tanggal_serdos ? new Date(dosen.tanggal_serdos).toLocaleDateString('id-ID') : '-'"></div>
                            
                            <div class="text-slate-500">Tunjangan Kehormatan</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="dosen.is_kehormatan ? 'Ya' : 'Tidak'"></div>
                        </div>
                    </div>

                    <!-- Catatan Verifikator -->
                    <div x-show="dosen.catatan_verifikator">
                        <h3 class="font-bold text-slate-800 text-sm mb-3 border-b border-slate-100 pb-2">Catatan Verifikator Sebelumnya</h3>
                        <div class="bg-red-50 p-3 rounded border border-red-200 text-sm text-red-700" x-text="dosen.catatan_verifikator"></div>
                    </div>

                </div>
                
                <!-- Panel Footer Aksi (Form) -->
                <div class="p-5 border-t border-slate-100 bg-slate-50 shrink-0" x-show="dosen && ['menunggu', 'revisi', 'pengajuan_hapus'].includes(dosen.status_verifikasi)">
                    <form method="POST" :action="`/verifikator/dosen/${dosen.nidn}/proses`">
                        @csrf

                        <template x-if="dosen.status_verifikasi !== 'pengajuan_hapus'">
                            <div>
                                <div class="mb-4">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Verifikator (Wajib jika Tolak/Revisi)</label>
                                    <textarea name="catatan" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-1 focus:ring-sky-500 bg-white" placeholder="Masukkan alasan jika ditolak atau perlu revisi..."></textarea>
                                </div>
                                
                                <div class="grid grid-cols-3 gap-2">
                                    <button type="submit" name="status" value="disetujui" class="flex flex-col items-center justify-center p-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg transition-colors border border-emerald-600 shadow-sm">
                                        <div class="flex items-center gap-1 font-bold text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Setujui
                                        </div>
                                        <span class="text-[9px] opacity-90">Validasi Data</span>
                                    </button>
                                    
                                    <button type="submit" name="status" value="revisi" class="flex flex-col items-center justify-center p-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg transition-colors border border-amber-600 shadow-sm">
                                        <div class="flex items-center gap-1 font-bold text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            Perlu Revisi
                                        </div>
                                        <span class="text-[9px] opacity-90">Kembalikan ke Admin</span>
                                    </button>
                                    
                                    <button type="submit" name="status" value="ditolak" class="flex flex-col items-center justify-center p-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors border border-red-600 shadow-sm">
                                        <div class="flex items-center gap-1 font-bold text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Tolak
                                        </div>
                                        <span class="text-[9px] opacity-90">Batalkan Permanen</span>
                                    </button>
                                </div>
                            </div>
                        </template>

                        <template x-if="dosen.status_verifikasi === 'pengajuan_hapus'">
                            <div>
                                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                                    <p class="font-bold mb-1 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        PERINGATAN HAPUS DATA
                                    </p>
                                    <p class="text-xs">Data dosen ini diajukan untuk dihapus. Jika disetujui, data akan dihapus permanen beserta seluruh riwayat tunjangannya.</p>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Alasan Penolakan Hapus (Opsional)</label>
                                    <textarea name="catatan" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-1 focus:ring-sky-500 bg-white" placeholder="Masukkan alasan jika Anda menolak penghapusan..."></textarea>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-3">
                                    <button type="submit" name="status" value="disetujui" class="flex flex-col items-center justify-center p-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors border border-red-600 shadow-sm">
                                        <div class="flex items-center gap-1 font-bold text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Setujui Hapus
                                        </div>
                                        <span class="text-[9px] opacity-90">Hapus Permanen</span>
                                    </button>
                                    
                                    <button type="submit" name="status" value="ditolak" class="flex flex-col items-center justify-center p-2 bg-slate-500 hover:bg-slate-600 text-white rounded-lg transition-colors border border-slate-600 shadow-sm">
                                        <div class="flex items-center gap-1 font-bold text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Tolak Hapus
                                        </div>
                                        <span class="text-[9px] opacity-90">Kembalikan Data</span>
                                    </button>
                                </div>
                            </div>
                        </template>

                    </form>
                </div>
                
                <div class="p-5 border-t border-slate-100 bg-slate-50 shrink-0 text-center text-sm text-slate-500" x-show="dosen && !['menunggu', 'revisi', 'pengajuan_hapus'].includes(dosen.status_verifikasi)">
                    Data master dosen ini sudah diverifikasi atau tidak memerlukan proses persetujuan lebih lanjut.
                </div>

            </div>
        </div>

    </main>
</body>
</html>
