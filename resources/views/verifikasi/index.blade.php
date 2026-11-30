<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pencairan - SERDOS Management</title>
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
          batchData: null,
          formatRupiah(number) {
              let val = parseFloat(number);
              return isNaN(val) ? '-' : new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val);
          }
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
            <a href="{{ route('verifikator.verifikasi.index') }}" class="flex items-center gap-3 px-4 py-3 bg-[#eaf4fc] text-[#1e588f] rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                Verifikasi Pencairan
            </a>
            <a href="{{ route('verifikator.dosen.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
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

            <div class="mb-6">
                <h2 class="text-3xl font-bold text-[#1e3a8a]">Verifikasi Pencairan</h2>
                <p class="text-slate-500 mt-1">Periksa dan verifikasi transaksi pencairan dana dosen yang diajukan oleh Admin.</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 flex flex-col mb-8">
                
                <!-- Filter Section -->
                <form method="GET" action="{{ route('verifikator.verifikasi.index') }}" class="p-3 border-b border-slate-100 flex flex-wrap gap-2 items-end">
                    <div class="flex-1 min-w-[150px]">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cari Dosen</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-8 pr-2 py-1.5 border border-slate-300 rounded text-[11px] focus:ring-1 focus:ring-sky-500" placeholder="NIDN/Nama/NPWP">
                        </div>
                    </div>
                    <div class="w-28">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Periode</label>
                        <select name="periode" onchange="this.form.submit()" class="w-full px-2 py-1.5 border border-slate-300 rounded text-[11px] focus:ring-1 focus:ring-sky-500">
                            <option value="">Semua</option>
                            <option value="Juli 2026" {{ request('periode') == 'Juli 2026' ? 'selected' : '' }}>Juli 2026</option>
                        </select>
                    </div>
                    <div class="w-32">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Filter PTS</label>
                        <select name="pts" onchange="this.form.submit()" class="w-full px-2 py-1.5 border border-slate-300 rounded text-[11px] focus:ring-1 focus:ring-sky-500">
                            <option value="">Semua PTS</option>
                        </select>
                    </div>
                    <div class="w-28">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Filter Bank</label>
                        <select name="bank" onchange="this.form.submit()" class="w-full px-2 py-1.5 border border-slate-300 rounded text-[11px] focus:ring-1 focus:ring-sky-500">
                            <option value="">Semua Bank</option>
                            @php
                                $banks = \App\Models\Rekening::select('nama_bank')->distinct()->whereNotNull('nama_bank')->pluck('nama_bank');
                            @endphp
                            @foreach($banks as $b)
                                <option value="{{ $b }}" {{ request('bank') == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-32">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Filter Status</label>
                        <select name="status" onchange="this.form.submit()" class="w-full px-2 py-1.5 border border-slate-300 rounded text-[11px] focus:ring-1 focus:ring-sky-500">
                            <option value="semua" {{ $status == 'semua' ? 'selected' : '' }}>Semua</option>
                            <option value="menunggu" {{ $status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="disetujui" {{ $status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="revisi" {{ $status == 'revisi' ? 'selected' : '' }}>Revisi</option>
                            <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="px-3 py-1.5 bg-white border border-[#1e588f] text-[#1e588f] rounded text-[11px] font-semibold flex items-center gap-1.5 hover:bg-[#1e588f] hover:text-white transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Terapkan
                        </button>
                    </div>
                </form>

                <!-- Tabs Navigation -->
                <div class="px-5 border-b border-slate-100 flex gap-6 text-sm font-semibold pt-3">
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'menunggu' ? 'border-[#3b82f6] text-[#3b82f6]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                        Menunggu Verifikasi <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'menunggu' ? 'bg-[#eff6ff]' : 'bg-slate-100' }} text-xs">{{ $counts['menunggu'] }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'disetujui']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'disetujui' ? 'border-[#10b981] text-[#10b981]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                        Sudah Diverifikasi <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'disetujui' ? 'bg-emerald-50' : 'bg-slate-100' }} text-xs">{{ $counts['disetujui'] }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'revisi']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'revisi' ? 'border-[#f59e0b] text-[#f59e0b]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                        Perlu Revisi <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'revisi' ? 'bg-amber-50' : 'bg-slate-100' }} text-xs">{{ $counts['revisi'] }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'ditolak']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'ditolak' ? 'border-[#ef4444] text-[#ef4444]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                        Ditolak <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'ditolak' ? 'bg-red-50' : 'bg-slate-100' }} text-xs">{{ $counts['ditolak'] }}</span>
                    </a>
                </div>

                <!-- Table -->
                <div class="p-3 flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse text-[11px] whitespace-nowrap">
                        <thead>
                            <tr class="text-slate-500 border-b border-slate-200">
                                <th class="py-1.5 px-1 font-semibold">No</th>
                                <th class="py-1.5 px-1 font-semibold">Nama Batch</th>
                                <th class="py-1.5 px-1 font-semibold">Bank</th>
                                <th class="py-1.5 px-1 font-semibold text-center">Jml Transaksi</th>
                                <th class="py-1.5 px-1 font-semibold text-center">Tgl Diajukan</th>
                                <th class="py-1.5 px-1 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-700">
                            @forelse($batches as $idx => $batch)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="py-1.5 px-1">{{ $batches->firstItem() + $idx }}</td>
                                <td class="py-1.5 px-1 font-medium">{{ $batch->nama_batch }}</td>
                                <td class="py-1.5 px-1">{{ $batch->bank }}</td>
                                <td class="py-1.5 px-1 text-center font-semibold text-[#1e588f]">{{ $batch->transaksi_pencairan_count }} Data</td>
                                <td class="py-1.5 px-1 text-center text-slate-500">{{ $batch->created_at ? $batch->created_at->format('d/m/Y H:i') : '-' }}</td>
                                <td class="py-1.5 px-1 text-center">
                                    <button type="button" @click="batchData = {{ json_encode($batch) }}; showPanel = true;" 
                                            class="px-3 py-1.5 border border-[#1e588f] text-[#1e588f] rounded hover:bg-[#1e588f] hover:text-white transition-colors text-xs font-semibold inline-block">
                                        Lihat & Proses Batch
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-500">
                                    Tidak ada data untuk status "{{ $status }}".
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($batches->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $batches->links() }}
                </div>
                @endif
            </div>

        </div>
    </main>

    <!-- OVERLAY MODAL ALPINE UNTUK BATCH -->
    <div x-show="showPanel" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6">
            <!-- Background Overlay -->
            <div x-show="showPanel" x-transition.opacity class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showPanel = false"></div>
            
            <!-- Modal Body -->
            <div x-show="showPanel" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative w-full max-w-5xl bg-white rounded-xl shadow-2xl flex flex-col max-h-[90vh]">
                 
                <!-- Modal Header -->
                <div class="p-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                    <div>
                        <h2 class="text-xl font-bold text-[#1e588f] flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            Detail Batch Pengajuan
                        </h2>
                        <p class="text-sm text-slate-500 mt-1" x-text="batchData ? batchData.nama_batch + ' (' + batchData.bank + ')' : ''"></p>
                    </div>
                    <button @click="showPanel = false" class="text-slate-400 hover:text-slate-600 bg-slate-100 hover:bg-slate-200 p-2 rounded-full transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Modal Body Scrollable -->
                <div class="p-6 flex-1 overflow-y-auto custom-scrollbar space-y-6 bg-slate-50">
                    
                    <template x-if="batchData">
                        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                                <h3 class="font-bold text-slate-700">Daftar Transaksi (<span x-text="batchData.transaksi_pencairan.length"></span> Data)</h3>
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold border"
                                     :class="{
                                         'bg-blue-100 text-blue-700 border-blue-200': batchData.status == 'menunggu',
                                         'bg-emerald-100 text-emerald-700 border-emerald-200': batchData.status == 'disetujui',
                                         'bg-amber-100 text-amber-700 border-amber-200': batchData.status == 'revisi',
                                         'bg-red-100 text-red-700 border-red-200': batchData.status == 'ditolak'
                                     }">
                                    <span x-text="batchData.status.toUpperCase()"></span>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-[11px] whitespace-nowrap">
                                    <thead>
                                        <tr class="text-slate-500 border-b border-slate-200 bg-white">
                                            <th class="py-2 px-3 font-semibold">No</th>
                                            <th class="py-2 px-3 font-semibold">NIDN</th>
                                            <th class="py-2 px-3 font-semibold">Nama Dosen</th>
                                            <th class="py-2 px-3 font-semibold">Institusi</th>
                                            <th class="py-2 px-3 font-semibold">Bank & Rekening</th>
                                            <th class="py-2 px-3 font-semibold text-right">Gaji Bersih</th>
                                            <th class="py-2 px-3 font-semibold text-center">Status</th>
                                            <th class="py-2 px-3 font-semibold text-center" x-show="batchData.status == 'menunggu'">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-slate-700">
                                        <template x-for="(trx, index) in batchData.transaksi_pencairan" :key="trx.id_transaksi">
                                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                                <td class="py-2 px-3" x-text="index + 1"></td>
                                                <td class="py-2 px-3 font-medium" x-text="trx.dosen.nidn"></td>
                                                <td class="py-2 px-3 font-medium" x-text="trx.dosen.nama_penerima"></td>
                                                <td class="py-2 px-3 text-slate-500 truncate max-w-[150px]" :title="trx.dosen.institusi?.nama_pts" x-text="trx.dosen.institusi?.nama_pts || '-'"></td>
                                                <td class="py-2 px-3">
                                                    <div class="font-medium" x-text="trx.dosen.rekening?.nama_bank || '-'"></div>
                                                    <div class="text-slate-500" x-text="trx.dosen.rekening?.nomor_rekening || '-'"></div>
                                                </td>
                                                <td class="py-2 px-3 text-right font-bold text-emerald-600" x-text="formatRupiah(trx.nilai_rupiah)"></td>
                                                <td class="py-2 px-3 text-center">
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border"
                                                        :class="{
                                                            'bg-amber-50 text-amber-600 border-amber-200': trx.status_verifikasi == 'menunggu',
                                                            'bg-emerald-50 text-emerald-600 border-emerald-200': trx.status_verifikasi == 'disetujui',
                                                            'bg-red-50 text-red-600 border-red-200': trx.status_verifikasi == 'ditolak',
                                                            'bg-orange-50 text-orange-600 border-orange-200': trx.status_verifikasi == 'revisi'
                                                        }" x-text="trx.status_verifikasi.toUpperCase()">
                                                    </span>
                                                </td>
                                                <td class="py-2 px-3 text-center" x-show="batchData.status == 'menunggu'">
                                                    <form method="POST" :action="`/verifikator/verifikasi/batch/individu/${trx.id_transaksi}`" onsubmit="return confirm('Apakah Anda yakin ingin mengecualikan dan menolak transaksi ini dari batch?')">
                                                        @csrf
                                                        <input type="hidden" name="status" value="ditolak">
                                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold underline" title="Kecualikan dan Tolak">
                                                            Kecualikan
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>
                </div>
                
                <!-- Panel Footer Aksi (Form Proses Batch) -->
                <div class="p-5 border-t border-slate-100 bg-white shrink-0 rounded-b-xl">
                    <template x-if="batchData && batchData.status === 'menunggu'">
                        <form method="POST" :action="`/verifikator/verifikasi/batch/${batchData.id}/proses`">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Verifikasi (Opsional)</label>
                                <textarea name="catatan" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-1 focus:ring-sky-500 bg-slate-50 focus:bg-white transition-colors" placeholder="Masukkan alasan jika ditolak atau direvisi..."></textarea>
                            </div>
                            
                            <div class="flex items-center justify-end gap-3">
                                <button type="submit" name="status" value="ditolak" class="px-6 py-2 bg-white border border-red-200 text-red-600 hover:bg-red-50 font-bold text-sm rounded-lg shadow-sm transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Tolak Batch
                                </button>
                                
                                <button type="submit" name="status" value="revisi" class="px-6 py-2 bg-white border border-amber-200 text-amber-600 hover:bg-amber-50 font-bold text-sm rounded-lg shadow-sm transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    Revisi Batch
                                </button>
                                
                                <button type="submit" name="status" value="disetujui" class="px-8 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-lg shadow-sm transition-colors flex items-center gap-2 border border-emerald-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Setujui Batch
                                </button>
                            </div>
                        </form>
                    </template>
                    <template x-if="batchData && batchData.status !== 'menunggu'">
                        <div class="text-center text-sm text-slate-500 flex items-center justify-center gap-2 p-3 bg-slate-50 rounded-lg border border-slate-200">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Batch ini sudah diproses dan tidak dapat diubah lagi.
                        </div>
                    </template>
                </div>
    </div>

</body>
</html>
