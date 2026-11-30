<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keuangan/Tunjangan - SERDOS Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-[#dce6f2] h-screen flex text-slate-700 overflow-hidden font-sans antialiased" x-data="{ sidebarOpen: true }">

    <!-- Sidebar -->
    <aside x-show="sidebarOpen" x-transition.opacity.duration.300ms class="w-56 bg-white flex flex-col shadow-sm shrink-0 h-screen z-10 transition-all">
        <div class="p-5 flex items-center gap-4 border-b border-slate-100">
            <img src="{{ asset('images/serdos-logo.svg') }}" alt="Logo SERDOS" class="w-12 h-12 object-contain shrink-0">
            <div>
                <h1 class="font-bold text-slate-800 leading-tight text-base">SERDOS<br>Management</h1>
            </div>
        </div>
        <nav class="flex-1 p-3 space-y-2 overflow-y-auto custom-scrollbar">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dasbor
            </a>
            <a href="{{ route('admin.dosen.index') }}" class="flex items-center gap-3 px-4 py-2 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Manajemen Dosen
            </a>
            
            <!-- Menu Aktif: Tunjangan -->
            <div class="space-y-1">
                <a href="{{ route('admin.transaksi.index') }}" class="flex items-center gap-3 px-4 py-2.5 bg-[#eaf4fc] text-[#1e588f] rounded-lg font-semibold text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    Tunjangan
                </a>
                <!-- Sub Menu -->
                <div class="pl-12 py-2 space-y-4">
                    <a href="{{ route('admin.transaksi.index', array_merge(request()->query(), ['jenis' => 'TPD'])) }}" class="flex items-center gap-2 text-sm {{ $jenis === 'TPD' ? 'text-[#1e588f] font-semibold' : 'text-slate-400 hover:text-slate-600 font-medium transition-colors' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $jenis === 'TPD' ? 'bg-[#1e588f]' : 'bg-slate-400' }}"></span> Pencairan TPD
                    </a>
                    <a href="{{ route('admin.transaksi.index', array_merge(request()->query(), ['jenis' => 'TKGB'])) }}" class="flex items-center gap-2 text-sm {{ $jenis === 'TKGB' ? 'text-[#1e588f] font-semibold' : 'text-slate-400 hover:text-slate-600 font-medium transition-colors' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $jenis === 'TKGB' ? 'bg-[#1e588f]' : 'bg-slate-400' }}"></span> Pencairan TKGB
                    </a>
                    <a href="{{ route('admin.transaksi.batch.index') }}" class="flex items-center gap-2 text-sm text-slate-400 hover:text-slate-600 font-medium transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Status Batch Pengajuan
                    </a>
                </div>
            </div>

            <!-- Menu Pengaturan -->
            <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-4 py-2 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors mt-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pengaturan
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0 h-screen relative" x-data="{
        showModal: false,
        trx: {},
        openDetail(data) {
            this.trx = data;
            this.showModal = true;
        },
        formatRp(angka) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka || 0);
        }
    }">
        
        <!-- Topbar -->
        <x-topbar />

        <!-- Area Scrollable Utama -->
        <div class="flex-1 overflow-y-auto custom-scrollbar px-6 pb-6 pt-6">
            
            <!-- Judul Halaman & Dropdown Atas -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
                <h2 class="text-xl md:text-2xl font-bold text-slate-800">Keuangan</h2>
                
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-semibold text-slate-600">Jenis Dana</span>
                        <select onchange="window.location.href=this.value" class="border border-slate-300 rounded-md py-1.5 px-3 text-sm focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white">
                            <option value="{{ route('admin.transaksi.index', array_merge(request()->query(), ['jenis' => 'Semua'])) }}" {{ $jenis === 'Semua' ? 'selected' : '' }}>[Semua]</option>
                            <option value="{{ route('admin.transaksi.index', array_merge(request()->query(), ['jenis' => 'TPD'])) }}" {{ $jenis === 'TPD' ? 'selected' : '' }}>TPD</option>
                            <option value="{{ route('admin.transaksi.index', array_merge(request()->query(), ['jenis' => 'TKGB'])) }}" {{ $jenis === 'TKGB' ? 'selected' : '' }}>TKGB</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-semibold text-slate-600">Periode</span>
                        <select onchange="window.location.href=this.value" class="border border-slate-300 rounded-md py-1.5 px-3 text-sm focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white">
                            <option value="{{ request()->fullUrlWithQuery(['bulan' => null]) }}">[Semua Bulan]</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ request()->fullUrlWithQuery(['bulan' => $i]) }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                    Bulan {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            <!-- Dashboard Atas (Grid 2 Kolom) -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
                <!-- Kartu Status Pencairan (Lebih kecil, 1 kolom) -->
                <div class="lg:col-span-1 bg-white rounded-xl shadow-sm border border-slate-100 p-5 flex flex-col">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-8 h-8 rounded bg-[#f1ebfa] text-[#8651d6] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="font-bold text-[#1e588f] text-sm">Status Pencairan</h3>
                    </div>
                    
                    <div class="flex-1 flex flex-col justify-center space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Sudah Cair
                            </div>
                            <span class="font-bold text-slate-800">{{ number_format($status_count['sudah_cair'] ?? 1080, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Diproses
                            </div>
                            <span class="font-bold text-slate-800">{{ number_format($status_count['diproses'] ?? 120, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Belum Cair
                            </div>
                            <span class="font-bold text-slate-800">{{ number_format($status_count['belum_cair'] ?? 45, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Kartu Chart (Lebih lebar, 3 kolom) -->
                <div class="lg:col-span-3 bg-white rounded-xl shadow-sm border border-slate-100 p-5">
                    <h3 class="text-xs font-bold text-center text-slate-800 mb-1">Chart Pembayaran {{ $jenis === 'TKGB' ? 'Tunjangan Kehormatan Guru Besar' : ($jenis === 'TPD' ? 'Tunjangan Profesi Dosen' : 'Keseluruhan Tunjangan (TPD & TKGB)') }} Per Bulan (Januari 2026 - Desember 2026)</h3>
                    <p class="text-[10px] text-center text-slate-500 mb-4">Jumlah Nominal Pembayaran (Miliar IDR)</p>
                    <div class="relative w-full h-[200px]">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Barisan Filter & Tombol Generate -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4 mb-6">
                <form method="GET" action="{{ route('admin.transaksi.index') }}" class="grid grid-cols-1 md:grid-cols-7 lg:grid-cols-7 items-end gap-3" x-data="{ submitting: false }" @submit="submitting = true">
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-[#1e588f] mb-1.5">Cari Dosen</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, NPWP..." class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                        </div>
                    </div>
                    
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-[#1e588f] mb-1.5">Filter PTS</label>
                        <select name="pts" onchange="this.form.submit()" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white text-slate-600">
                            <option value="">[Semua]</option>
                            @foreach($ptsList ?? [] as $ptsName)
                                <option value="{{ $ptsName }}" {{ request('pts') == $ptsName ? 'selected' : '' }}>{{ $ptsName }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-[#1e588f] mb-1.5">Status Serdos</label>
                        <select name="status_serdos" onchange="this.form.submit()" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white text-slate-600">
                            <option value="">[Semua]</option>
                            <option value="0" {{ request('status_serdos') == '0' ? 'selected' : '' }}>Tugas Belajar</option>
                            <option value="1" {{ request('status_serdos') == '1' ? 'selected' : '' }}>Pindah</option>
                            <option value="2" {{ request('status_serdos') == '2' ? 'selected' : '' }}>Aktif</option>
                            <option value="3" {{ request('status_serdos') == '3' ? 'selected' : '' }}>Pensiun</option>
                            <option value="4" {{ request('status_serdos') == '4' ? 'selected' : '' }}>Tersyarat/BKD Belum Terlapor</option>
                            <option value="5" {{ request('status_serdos') == '5' ? 'selected' : '' }}>Meninggal</option>
                        </select>
                    </div>
                    
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-[#1e588f] mb-1.5">Golongan</label>
                        <select onchange="this.form.submit()" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white text-slate-600">
                            <option>[Semua]</option>
                        </select>
                    </div>

                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-[#1e588f] mb-1.5">Bank</label>
                        <select name="bank" onchange="this.form.submit()" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white text-slate-600">
                            <option value="">[Semua]</option>
                            @foreach($bankList ?? [] as $b)
                                <option value="{{ $b }}" {{ request('bank') == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-[#1e588f] mb-1.5">Status</label>
                        <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white text-slate-600">
                            <option value="[Semua]" {{ request('status') == '[Semua]' ? 'selected' : '' }}>[Semua]</option>
                            <option value="Sudah Cair" {{ request('status') == 'Sudah Cair' ? 'selected' : '' }}>Sudah Cair</option>
                            <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Belum Cair" {{ request('status') == 'Belum Cair' ? 'selected' : '' }}>Belum Cair</option>
                        </select>
                    </div>

                    <div class="col-span-1">
                        <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-75 cursor-not-allowed' : 'hover:bg-[#d5eaf6]'" class="w-full h-[38px] bg-[#e6f3fa] text-[#1e588f] font-bold text-xs border border-[#b8daee] rounded-md shadow-sm transition-colors flex items-center justify-center text-center">
                            <span x-show="!submitting">Filter</span>
                            <span x-show="submitting" style="display:none;" class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-[#1e588f]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Payroll -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 flex flex-col overflow-hidden" x-data="{ selectedIds: [], selectAll: false, selectionMode: false, showModalImport: false }" x-init="$watch('selectAll', value => { if(value) { selectedIds = Array.from(document.querySelectorAll('.row-checkbox')).map(cb => cb.value) } else { selectedIds = [] } })">
                
                <!-- Header & Buttons -->
                <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                    <h2 class="font-bold text-[#1e588f] text-lg">Daftar Payroll Dosen (Periode: {{ $bulanFilter ? \Carbon\Carbon::create(2026, $bulanFilter, 1)->translatedFormat('F Y') : 'Semua Bulan' }})</h2>
                    
                    <div class="flex items-center gap-3">
                        <!-- Button Impor Status Serdos -->
                        <button type="button" x-show="!selectionMode" @click="showModalImport = true" class="px-5 py-2 bg-white text-[#1e588f] font-bold text-sm border border-[#b8daee] rounded-full shadow-sm hover:bg-[#eaf4fc] transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Impor Status Serdos
                        </button>

                        <!-- Bulk Action Controls -->
                        <div x-show="selectionMode" class="text-sm text-slate-600 font-medium" style="display: none;">
                            <span x-text="selectedIds.length">0</span> baris dipilih
                        </div>
                        
                        <button type="button" x-show="!selectionMode" @click="selectionMode = true" class="px-5 py-2 bg-[#dcfce7] text-[#166534] font-bold text-sm border border-[#bbf7d0] rounded-full shadow-sm hover:bg-[#bbf7d0] transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Ajukan Verifikasi
                        </button>
                        
                        <button type="button" x-show="selectionMode" @click="selectionMode = false; selectAll = false; selectedIds = []" style="display: none;" class="px-5 py-2 bg-white text-slate-600 font-bold text-sm border border-slate-300 rounded-full shadow-sm hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                        
                        <!-- Form Hidden untuk Bulk Action -->
                        <form action="{{ route('admin.transaksi.kirim_massal') }}" method="POST" class="inline-block" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <template x-for="id in selectedIds" :key="id">
                                <input type="hidden" name="ids[]" :value="id">
                            </template>
                            <button type="submit" x-show="selectionMode && selectedIds.length > 0" :disabled="submitting" :class="submitting ? 'opacity-75 cursor-not-allowed' : 'hover:bg-[#bbf7d0]'" style="display: none;" class="px-5 py-2 bg-[#dcfce7] text-[#166534] font-bold text-sm border border-[#bbf7d0] rounded-full shadow-sm transition-colors flex items-center gap-2">
                                <svg x-show="!submitting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <svg x-show="submitting" style="display:none;" class="animate-spin h-4 w-4 text-[#166534]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span x-text="submitting ? 'Mengirim...' : 'Kirim Pengajuan'"></span>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse text-[11px]">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr class="text-slate-700">
                                <th class="px-2 py-1 text-center w-10" x-show="selectionMode" style="display: none;">
                                    <input type="checkbox" x-model="selectAll" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 h-3 w-3">
                                </th>
                                <th class="px-2 py-1 font-bold text-center w-10 whitespace-nowrap">No</th>
                                <th class="px-2 py-1 font-bold whitespace-nowrap">NIDN</th>
                                <th class="px-2 py-1 font-bold min-w-[120px]">Nama Dosen</th>
                                <th class="px-2 py-1 font-bold min-w-[120px]">Kampus / PTS</th>
                                <th class="px-2 py-1 font-bold text-center">Bank</th>
                                <th class="px-2 py-1 font-bold text-center whitespace-nowrap">MK<br><span class="font-normal text-[9px]">(Tahun)</span></th>
                                <th class="px-2 py-1 font-bold text-center whitespace-nowrap">Gol.<br><span class="font-normal text-[9px]">(kdgol)</span></th>
                                <th class="px-2 py-1 font-bold whitespace-nowrap">Gaji Bersih<br><span class="font-normal text-[9px]">(Take Home Pay)</span></th>
                                <th class="px-2 py-1 font-bold text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($dosens ?? [] as $index => $dosen)
                                @php
                                    $histories = $dosen->transaksi;
                                    $latestTrx = $histories->first(); // Get the latest one for primary display
                                    $totalRupiah = $histories->sum('nilai_rupiah');
                                    
                                    // Status can be based on the latestTrx
                                    $statusDot = 'bg-slate-300';
                                    $statusText = 'Belum Ada';
                                    
                                    if($latestTrx) {
                                        if(in_array($latestTrx->status_verifikasi, ['disetujui'])) {
                                            $statusDot = 'bg-emerald-500';
                                            $statusText = 'Sudah Cair';
                                        } elseif(in_array($latestTrx->status_verifikasi, ['menunggu', 'revisi'])) {
                                            $statusDot = 'bg-amber-500';
                                            $statusText = 'Diproses';
                                        } elseif(in_array($latestTrx->status_verifikasi, ['draft', 'ditolak'])) {
                                            $statusDot = 'bg-red-500';
                                            $statusText = 'Belum Cair';
                                        }
                                    }

                                    // Build the histories array for Alpine JS modal
                                    $historyData = $histories->map(function($h) {
                                        $hStatusText = 'Diproses';
                                        $hStatusColor = 'text-amber-600 bg-amber-100 px-2 py-0.5 rounded text-[10px] font-bold';
                                        if(in_array($h->status_verifikasi, ['disetujui'])) {
                                            $hStatusText = 'Sudah Cair';
                                            $hStatusColor = 'text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded text-[10px] font-bold';
                                        }
                                        if(in_array($h->status_verifikasi, ['draft', 'ditolak'])) {
                                            $hStatusText = 'Belum Cair';
                                            $hStatusColor = 'text-red-600 bg-red-100 px-2 py-0.5 rounded text-[10px] font-bold';
                                        }
                                        
                                        return [
                                            'periode' => $h->periode_pencairan ? \Carbon\Carbon::parse($h->periode_pencairan)->translatedFormat('F Y') : '-',
                                            'nominal' => 'Rp ' . number_format($h->nilai_rupiah, 0, ',', '.'),
                                            'no_sp2d' => $h->nomor_sp2d ?? '-',
                                            'tgl_sp2d' => $h->tanggal_sp2d ? \Carbon\Carbon::parse($h->tanggal_sp2d)->translatedFormat('d M Y') : '-',
                                            'status' => $hStatusText,
                                            'statusColor' => $hStatusColor
                                        ];
                                    })->toArray();

                                    $modalData = [
                                        'nidn' => $dosen->nidn,
                                        'nama_dosen' => $dosen->nama_penerima ?? '—',
                                        'bank' => $dosen->rekening->nama_bank ?? '—',
                                        'no_rekening' => $dosen->rekening->nomor_rekening ?? '—',
                                        'nama_rekening' => $dosen->rekening->nama_rekening ?? '—',
                                        'histories' => $historyData
                                    ];
                                @endphp
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-2 py-1 text-center" x-show="selectionMode" style="display: none;">
                                        @if($latestTrx && in_array($latestTrx->status_verifikasi, ['draft', 'ditolak']))
                                        <input type="checkbox" value="{{ $latestTrx->id_transaksi }}" x-model="selectedIds" class="row-checkbox rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 h-3 w-3">
                                        @endif
                                    </td>
                                    <td class="px-2 py-1 text-center font-bold text-slate-600 whitespace-nowrap">{{ $index + 1 }}</td>
                                    <td class="px-2 py-1 font-bold text-slate-800 whitespace-nowrap">{{ $dosen->nidn }}</td>
                                    <td class="px-2 py-1 font-bold text-slate-800">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span>{{ $dosen->nama_penerima ?? '—' }}</span>
                                            <div class="flex items-center gap-1">
                                                @if($dosen->text_status_serdos)
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap">
                                                        {{ $dosen->text_status_serdos }}
                                                    </span>
                                                @endif
                                                <div class="w-2.5 h-2.5 rounded-full {{ $statusDot }} flex-shrink-0" title="Status Pencairan: {{ $statusText }}"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-2 py-1 text-slate-600">{{ $dosen->institusi->nama_pts ?? '—' }}</td>
                                    <td class="px-2 py-1 text-center text-slate-700 font-semibold">{{ $dosen->rekening->nama_bank ?? '—' }}</td>
                                    <td class="px-2 py-1 text-center text-slate-700 whitespace-nowrap">{{ $dosen->mkgolthn ?? '0' }}</td>
                                    <td class="px-2 py-1 text-center font-semibold text-slate-700 whitespace-nowrap">{{ $dosen->kdgol ?? '1' }}</td>
                                    <td class="px-2 py-1 font-bold text-slate-800 whitespace-nowrap">Rp {{ number_format($totalRupiah, 0, ',', '.') }}</td>
                                    <td class="px-2 py-1 flex items-center justify-center gap-1.5 whitespace-nowrap">
                                        <!-- Tombol Detail (Buka Modal) -->
                                        <button @click="openDetail({{ json_encode($modalData) }})" class="px-2 py-1 border border-sky-300 text-sky-600 rounded bg-sky-50 hover:bg-sky-100 font-semibold transition-colors flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Riwayat
                                        </button>
                                        <!-- Tombol Ajukan Verifikasi -->
                                        @if($latestTrx && in_array($latestTrx->status_verifikasi, ['draft', 'ditolak']))
                                        <form action="{{ route('admin.transaksi.kirim', $latestTrx->id_transaksi) }}" method="POST" class="inline-block" x-show="!selectionMode" x-data="{ submitting: false }" @submit="submitting = true">
                                            @csrf
                                            <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-75 cursor-not-allowed' : 'hover:bg-emerald-100'" class="px-2 py-1 border border-emerald-300 text-emerald-700 rounded bg-emerald-50 font-semibold transition-colors" onclick="if(!submitting) { return confirm('Ajukan data ini untuk diverifikasi?'); } else { return false; }">
                                                <span x-show="!submitting">Ajukan</span>
                                                <span x-show="submitting" style="display:none;">...</span>
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center justify-center space-y-4">
                                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center border border-slate-100">
                                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                            </div>
                                            <div class="text-slate-500 font-bold text-sm">Belum ada data dosen/tunjangan</div>
                                            <p class="text-xs text-slate-400 max-w-sm">Pastikan Anda telah mengimpor data tunjangan dari menu Manajemen Dosen.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                @if(isset($dosens) && $dosens->hasPages())
                <div class="p-4 border-t border-slate-100 flex items-center justify-end gap-3 text-xs text-slate-500 bg-slate-50">
                    {{ $dosens->links('pagination::tailwind') }}
                </div>
                @endif
            <!-- MODAL UPLOAD EXCEL STATUS SERDOS -->
            <div x-show="showModalImport" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-import" role="dialog" aria-modal="true">
                <div x-show="showModalImport" x-transition.opacity class="fixed inset-0 bg-slate-900 bg-opacity-40 backdrop-blur-sm" @click="showModalImport = false"></div>
                <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                    <div x-show="showModalImport" x-transition class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                        <form action="{{ route('admin.transaksi.import_serdos') }}" method="POST" enctype="multipart/form-data" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <div class="bg-white px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-800">Impor Status Serdos (Excel)</h3>
                                <button type="button" @click="showModalImport = false" class="text-slate-400 hover:text-slate-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div class="px-6 py-5 space-y-4">
                                <p class="text-xs text-slate-500 leading-relaxed">Unggah file Excel (<strong>.xls, .xlsx</strong>) dengan format: Kolom A untuk <strong>NIDN</strong>, dan Kolom B untuk <strong>Status Serdos (0-5)</strong>.</p>
                                <div>
                                    <input type="file" name="file_excel" accept=".xls,.xlsx" required class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                                </div>
                            </div>
                            <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-3 rounded-b-xl border-t border-slate-100">
                                <button @click="showModalImport = false" type="button" class="px-4 py-2 text-xs font-bold text-slate-600 bg-white border border-slate-300 rounded hover:bg-slate-50">Batal</button>
                                <button type="submit" :disabled="submitting" class="px-4 py-2 text-xs font-bold text-white bg-[#1e588f] rounded hover:bg-[#15416c] flex items-center gap-2">
                                    <span x-show="!submitting">Impor Data</span>
                                    <span x-show="submitting">Memproses...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            </div>

            <!-- Footer Spacing -->
            <div class="h-8"></div>

        </div> <!-- End Scrollable Area -->

        <!-- ========================================== -->
        <!-- MODAL BOX: DETAIL PENCAIRAN (Alpine.js)    -->
        <!-- ========================================== -->
        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <!-- Background Overlay -->
            <div x-show="showModal" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 bg-slate-900 bg-opacity-40 backdrop-blur-sm transition-opacity" @click="showModal = false"></div>

            <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                <!-- Modal Panel -->
                <div x-show="showModal" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-100">
                    
                    <!-- Header Modal -->
                    <div class="bg-white px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-800" id="modal-title">Detail Pencairan</h3>
                        <button @click="showModal = false" class="text-slate-400 hover:text-slate-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Content Modal -->
                    <div class="px-6 py-5 space-y-5">
                        
                        <!-- Info Identitas -->
                        <div class="grid grid-cols-[100px_10px_1fr] text-xs gap-y-2 text-slate-600 mb-2">
                            <div class="font-semibold">NIDN</div><div>:</div><div class="font-bold text-slate-800" x-text="trx.nidn"></div>
                            <div class="font-semibold">Nama Dosen</div><div>:</div><div class="font-bold text-slate-800" x-text="trx.nama_dosen"></div>
                        </div>

                        <!-- Riwayat SP2D -->
                        <div>
                            <h4 class="text-xs font-bold text-slate-800 border-b border-slate-200 pb-1 mb-2">Riwayat Pencairan SP2D</h4>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                                    <thead class="bg-slate-50 border-b border-slate-200">
                                        <tr class="text-slate-700">
                                            <th class="px-2 py-1.5 font-bold">Periode</th>
                                            <th class="px-2 py-1.5 font-bold text-center">Tgl SP2D</th>
                                            <th class="px-2 py-1.5 font-bold">No SP2D</th>
                                            <th class="px-2 py-1.5 font-bold">Nominal</th>
                                            <th class="px-2 py-1.5 font-bold text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <template x-for="(h, idx) in trx.histories" :key="idx">
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-2 py-1.5 text-slate-800 font-medium" x-text="h.periode"></td>
                                                <td class="px-2 py-1.5 text-center text-slate-600" x-text="h.tgl_sp2d"></td>
                                                <td class="px-2 py-1.5 text-slate-600" x-text="h.no_sp2d"></td>
                                                <td class="px-2 py-1.5 font-bold text-slate-800" x-text="h.nominal"></td>
                                                <td class="px-2 py-1.5 text-center">
                                                    <span :class="h.statusColor" x-text="h.status"></span>
                                                </td>
                                            </tr>
                                        </template>
                                        <template x-if="!trx.histories || trx.histories.length === 0">
                                            <tr>
                                                <td colspan="5" class="px-2 py-4 text-center text-slate-400 italic">Belum ada riwayat pencairan.</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Informasi Rekening -->
                        <div>
                            <h4 class="text-xs font-bold text-slate-800 border-b border-slate-200 pb-1 mb-2">Informasi Rekening</h4>
                            <div class="grid grid-cols-[100px_10px_1fr] text-xs gap-y-2 text-slate-600">
                                <div class="font-medium">Bank</div><div>:</div><div class="font-bold text-slate-800" x-text="trx.bank"></div>
                                <div class="font-medium">No. Rekening</div><div>:</div><div class="font-bold text-slate-800" x-text="trx.no_rekening"></div>
                                <div class="font-medium">Nama Rekening</div><div>:</div><div class="font-bold text-slate-800 uppercase" x-text="trx.nama_rekening"></div>
                            </div>
                        </div>

                        <!-- Catatan Verifikator (Jika Ada) -->
                        <template x-if="trx.catatan_verifikator">
                            <div>
                                <h4 class="text-xs font-bold text-slate-800 border-b border-slate-200 pb-1 mb-2">Komentar / Perintah Verifikator</h4>
                                <div class="bg-orange-50 text-orange-800 p-3 rounded-md border border-orange-200 text-xs leading-relaxed" x-text="trx.catatan_verifikator"></div>
                            </div>
                        </template>

                    </div>

                    <!-- Footer Modal -->
                    <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-3 rounded-b-xl border-t border-slate-100">
                        <button @click="showModal = false" type="button" class="px-5 py-2 text-xs font-bold text-slate-600 bg-white border border-slate-300 rounded hover:bg-slate-50 transition-colors">
                            Tutup
                        </button>
                        <button type="button" class="px-5 py-2 text-xs font-bold text-white bg-[#1e588f] border border-[#1e588f] rounded hover:bg-[#15416c] flex items-center gap-2 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            Cetak Slip
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- Script Chart.js -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartData = @json($chartData);

            // Clustered Bar Chart
            new Chart(document.getElementById('barChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli 2026', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                    datasets: [
                        @if($jenis === 'TPD' || $jenis === 'Semua')
                        { label: 'Tunjangan Profesi Dosen (TPD)', data: chartData.serdos, backgroundColor: '#389486', borderRadius: 2 },
                        @endif
                        @if($jenis === 'TKGB' || $jenis === 'Semua')
                        { label: 'Tunjangan Kehormatan Guru Besar (TKGB)', data: chartData.guru_besar, backgroundColor: '#e99a3e', borderRadius: 2 }
                        @endif
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { 
                        legend: { position: 'top', align: 'end', labels: { boxWidth: 10, font: {size: 10} } } 
                    },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            ticks: { 
                                callback: function(value) { return value + 'Jt'; }, 
                                font: {size: 9} 
                            }, 
                            border: {display: false} 
                        },
                        x: { grid: { display: false }, ticks: { font: {size: 9} } }
                    }
                }
            });
        });
    </script>
</body>
</html>
