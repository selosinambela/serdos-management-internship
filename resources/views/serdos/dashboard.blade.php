<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SERDOS Management</title>
    <!-- Tailwind CSS (Gunakan versi build saat produksi) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js untuk interaksi form & sidebar -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-nunito { font-family: 'Nunito', sans-serif; }
        /* Menghilangkan panah default pada tag summary/details */
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="bg-[#dce6f2] min-h-screen flex text-slate-700 overflow-hidden" x-data="{ sidebarOpen: true }">

    <!-- Sidebar -->
    <aside x-show="sidebarOpen" x-transition.opacity.duration.300ms class="w-56 bg-white flex flex-col shadow-sm shrink-0 h-screen z-10 transition-all">
        <div class="p-5 flex items-center gap-4 border-b border-slate-100">
            <img src="{{ asset('images/serdos-logo.svg') }}" alt="Logo SERDOS" class="w-12 h-12 object-contain shrink-0">
            <div>
                <h1 class="font-bold text-slate-800 leading-tight text-base">SERDOS<br>Management</h1>
            </div>
        </div>
        <nav class="flex-1 p-3 space-y-2 overflow-y-auto custom-scrollbar">
            <!-- Menu Aktif (Biru Muda) -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 bg-[#eaf4fc] text-[#1e588f] rounded-lg font-semibold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dasbor
            </a>
            <a href="{{ route('admin.dosen.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Manajemen Dosen
            </a>
            <!-- Menu Tunjangan (Inactive) -->
            <a href="{{ route('admin.transaksi.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Tunjangan
            </a>
            <!-- Menu Pengaturan Baru -->
            <a href="{{ route('admin.pengaturan.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pengaturan
            </a>
        </nav>
    </aside>

    <!-- Area Konten Utama -->
    <main class="flex-1 flex flex-col min-w-0 h-screen">
        
        <!-- Topbar -->
        <x-topbar />

        <!-- Area Konten yang Bisa di-Scroll -->
        <div class="flex-1 overflow-auto p-4 md:p-6 space-y-6">
            <!-- Header Dashboard & Statistik -->
            <section class="space-y-3">
                <h2 class="text-xl font-bold text-slate-800 tracking-tight">Dashboard Analitik Dosen Yayasan</h2>
                
                <!-- Layout Utama: 1 Baris (Statistik, Pie) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 font-nunito">
                    
                    <!-- Kolom 1: 4 Kartu Statistik (Vertikal Ekstra Padat) -->
                    <div class="flex flex-col gap-1.5">
                        <div class="bg-white px-3 py-1.5 shadow-sm rounded-md flex-1 flex items-center justify-between border border-slate-100">
                            <p class="text-[10px] font-black text-[#1e588f] uppercase tracking-wider">Total Dosen</p>
                            <p class="text-base font-bold text-slate-800">{{ number_format($totalDosen ?? 6031) }}</p>
                        </div>
                        <div class="bg-white px-3 py-1.5 shadow-sm rounded-md flex-1 flex items-center justify-between border border-slate-100">
                            <p class="text-[10px] font-black text-[#1e588f] uppercase tracking-wider">BKD Memenuhi</p>
                            <p class="text-xs font-bold text-slate-500 italic">Belum Terintegrasi</p>
                        </div>
                        <div class="bg-white px-3 py-1.5 shadow-sm rounded-md flex-1 flex items-center justify-between border border-slate-100">
                            <p class="text-[10px] font-black text-[#1e588f] uppercase tracking-wider">Total PTS</p>
                            <p class="text-base font-bold text-slate-800">{{ number_format($totalKampus ?? 222) }}</p>
                        </div>
                        <div class="bg-white px-3 py-1.5 shadow-sm rounded-md flex-1 flex flex-col justify-center border border-slate-100">
                            <p class="text-[10px] font-black text-[#1e588f] uppercase tracking-wider">Dana Dicairkan</p>
                            <p class="text-sm font-bold text-emerald-600">Rp {{ number_format($totalDana ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    
                    <!-- Kolom 2: Pie Chart -->
                    <div class="bg-white p-3 shadow-sm rounded-md border border-slate-100 flex flex-col items-center justify-center">
                        <p class="text-[10px] font-semibold text-[#1e588f] uppercase tracking-wider w-full text-left mb-1">Persentase TPD & TKGB</p>
                        <div class="relative w-full aspect-square flex-1 flex items-center justify-center max-w-[190px]">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                    
                </div>
            </section>

            <!-- Tabel Data Terpusat -->
            <section class="space-y-4">
                <h2 class="text-xl font-bold text-slate-800">Manejemen data Terpusat & Ekspor</h2>
                
                <!-- Filter Bar -->
                <div class="bg-white p-4 shadow-sm rounded-xl overflow-x-auto custom-scrollbar">
                    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-nowrap items-end gap-3 min-w-max">
                        <div class="w-40 shrink-0">
                            <label class="block text-sm font-semibold text-[#1e588f] mb-1.5 truncate">Cari Dosen</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, NUPTK..." class="w-full pl-8 pr-2 py-1.5 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500">
                            </div>
                        </div>
                        <div class="w-28 shrink-0">
                            <label class="block text-sm font-semibold text-[#1e588f] mb-1.5 truncate">PTS</label>
                            <select name="id_pts" class="w-full px-2 py-1.5 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                                <option value="">[Semua]</option>
                                @foreach($institusiList ?? [] as $inst)
                                    <option value="{{ $inst->id_pts }}" {{ request('id_pts') == $inst->id_pts ? 'selected' : '' }}>[{{ $inst->nama_pts }}]</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-28 shrink-0">
                            <label class="block text-sm font-semibold text-[#1e588f] mb-1.5 truncate">Golongan</label>
                            <select name="kdgol" class="w-full px-2 py-1.5 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                                <option value="">[Semua]</option>
                                @foreach(range(1, 9) as $g)
                                    <option value="{{ $g }}" {{ request('kdgol') == $g ? 'selected' : '' }}>[{{ $g }}]</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-28 shrink-0">
                            <label class="block text-sm font-semibold text-[#1e588f] mb-1.5 truncate">Serdos</label>
                            <select name="status_serdos" class="w-full px-2 py-1.5 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                                <option value="">[Semua]</option>
                                <option value="1" {{ request('status_serdos') == '1' ? 'selected' : '' }}>[Ya]</option>
                                <option value="0" {{ request('status_serdos') == '0' ? 'selected' : '' }}>[Tidak]</option>
                            </select>
                        </div>
                        <div class="w-32 shrink-0">
                            <label class="block text-sm font-semibold text-[#1e588f] mb-1.5 truncate">Bank</label>
                            <select name="bank" class="w-full px-2 py-1.5 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                                <option value="">[Semua]</option>
                                @foreach($bankList ?? [] as $bank)
                                    <option value="{{ $bank }}" {{ request('bank') == $bank ? 'selected' : '' }}>[{{ $bank }}]</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-32 shrink-0">
                            <label class="block text-sm font-semibold text-[#1e588f] mb-1.5 truncate">Masa Kerja</label>
                            <select name="masa_kerja" class="w-full px-2 py-1.5 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                                <option value="">[Semua]</option>
                                <option value=">10" {{ request('masa_kerja') == '>10' ? 'selected' : '' }}>[> 10 Thn]</option>
                                <option value="<10" {{ request('masa_kerja') == '<10' ? 'selected' : '' }}>[< 10 Thn]</option>
                            </select>
                        </div>
                        <button type="submit" class="shrink-0 px-5 py-1.5 bg-[#d1efdb] text-[#2c7a4b] font-semibold text-sm border border-[#a3d9b8] rounded-md shadow-sm hover:bg-[#c0e6ce] transition-colors h-[34px]">
                            Filter
                        </button>
                    </form>
                </div>

                <!-- Data Tabel Accordion -->
                <div class="bg-white p-5 shadow-sm rounded-xl">
                    <!-- Baris Tombol Aksi Tabel -->
                    <div class="flex flex-wrap items-center justify-end mb-4 gap-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.dosen.index') }}" class="px-4 py-1.5 bg-[#f0f6fa] text-[#1e588f] font-semibold text-sm border border-[#c4dbef] rounded-full hover:bg-[#e2eff8] flex items-center gap-1.5">
                                <span class="text-lg leading-none">+</span> Tambah Data Dosen
                            </a>
                            <a href="{{ route('dashboard.export', request()->query()) }}" class="px-4 py-1.5 bg-[#f0f6fa] text-[#1e588f] font-semibold text-sm border border-[#c4dbef] rounded-full hover:bg-[#e2eff8] flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Ekspor Data (CSV)
                            </a>
                        </div>
                    </div>

                    <!-- Tabel Data Dosen Grouped by PTS -->
                    <div class="w-full overflow-x-auto border border-slate-200 rounded-md">
                        <table class="w-full text-left border-collapse text-xs leading-tight bg-white table-auto">
                            <thead>
                                <tr class="bg-[#f3f4f6] text-slate-800 font-semibold border-b border-slate-200">
                                    <th class="p-1.5 px-2 border-r border-slate-200 w-24">NIDN</th>
                                    <th class="p-1.5 px-2 border-r border-slate-200 w-24">NUPTK</th>
                                    <th class="p-1.5 px-2 border-r border-slate-200">Nama Dosen</th>
                                    <th class="p-1.5 px-2 border-r border-slate-200 w-20">Bank</th>
                                    <th class="p-1.5 px-2 border-r border-slate-200 w-16">Pangkat</th>
                                    <th class="p-1.5 px-2 border-r border-slate-200 w-8 text-center">MK</th>
                                    <th class="p-1.5 px-2 border-r border-slate-200 w-12 text-center">Serdos</th>
                                    <th class="p-1.5 px-2 border-r border-slate-200">PTS</th>
                                    <th class="p-1.5 px-2 w-20 text-right">Tunjangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dosens ?? [] as $dosen)
                                    <tr class="border-b border-slate-100 last:border-b-0 hover:bg-slate-50 transition-colors">
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-800 font-bold whitespace-normal break-words">{{ $dosen->nidn }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 font-medium whitespace-nowrap">{{ $dosen->nuptk ?? '-' }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-800 font-medium whitespace-normal break-words">{{ $dosen->nama_penerima }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 whitespace-nowrap">{{ $dosen->rekening->nama_bank ?? '-' }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 whitespace-nowrap">Gol. {{ $dosen->kdgol }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 text-center">{{ $dosen->mkgolthn ?? '0' }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 font-bold text-center">
                                            @if($dosen->sertifikasi_count > 0)
                                                <span class="px-1 py-[1px] bg-sky-100 text-sky-700 rounded text-[9px]">Ya</span>
                                            @else
                                                <span class="px-1 py-[1px] bg-slate-100 text-slate-500 rounded text-[9px]">Tdk</span>
                                            @endif
                                        </td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 whitespace-normal break-words">{{ $dosen->institusi?->nama_pts ?? '—' }}</td>
                                        <td class="p-1.5 px-2 text-slate-800 font-semibold whitespace-nowrap text-right">Rp {{ number_format($dosen->transaksi_sum_nilai_bruto, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="p-4 text-center text-xs text-slate-400">Tidak ada data dosen yang ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination Links -->
                    <div class="mt-4">
                        {{ $dosens->links() }}
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Script Chart.js -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data Dinamis dari Controller
            const golonganData = @json($golonganStats ?? []);

            // Doughnut Chart Dinamis
            new Chart(document.getElementById('pieChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: golonganData.map(item => item.label),
                    datasets: [{
                        data: golonganData.map(item => item.total),
                        backgroundColor: ['#1e588f', '#eab308'], // Biru korporat untuk TPD, Kuning emas untuk TKGB
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true, 
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: { 
                        legend: { 
                            position: 'bottom', 
                            labels: { boxWidth: 12, padding: 15, font: { size: 11, family: "'Inter', sans-serif" } } 
                        } 
                    }
                }
            });
        });
    </script>
</body>
</html>
