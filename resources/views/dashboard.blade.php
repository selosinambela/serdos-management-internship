<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SERDOS Management</title>
    <!-- Tailwind CSS (Gunakan versi build saat produksi) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        /* Menghilangkan panah default pada tag summary/details */
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="bg-[#dce6f2] min-h-screen flex text-slate-700 overflow-hidden">

    <!-- Sidebar (Latar Putih) -->
    <aside class="w-64 bg-white flex flex-col shadow-sm shrink-0 h-screen">
        <div class="p-6 flex items-center gap-3 border-b border-slate-100">
            <!-- Logo Mockup -->
            <div class="w-12 h-12 bg-sky-500 rounded-full flex items-center justify-center shrink-0">
                <span class="text-white font-bold text-xs">LOGO</span>
            </div>
            <div>
                <h1 class="font-bold text-slate-800 leading-tight">SERDOS<br>Management</h1>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <!-- Menu Aktif (Biru Muda) -->
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 bg-[#eaf4fc] text-[#1e588f] rounded-lg font-semibold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Manajemen Dosen
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Keuangan
            </a>
        </nav>
    </aside>

    <!-- Area Konten Utama -->
    <main class="flex-1 flex flex-col min-w-0 h-screen">
        
        <!-- Topbar -->
        <x-topbar />

        <!-- Area Konten yang Bisa di-Scroll -->
        <div class="flex-1 overflow-auto p-6 md:p-8 space-y-8">
            
            <!-- Header Dashboard & Statistik -->
            <section class="space-y-4">
                <h2 class="text-2xl font-bold text-slate-800">Dashboard Analitik Dosen Yayasan</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 lg:gap-6">
                    <!-- Kolom Kiri (4 Kartu Statistik dengan Bayangan Lembut) -->
                    <div class="md:col-span-2 grid grid-cols-2 gap-4 lg:gap-6">
                        <div class="bg-white p-5 shadow-sm rounded-xl border border-slate-100">
                            <p class="text-sm font-bold text-[#1e588f]">Total Dosen</p>
                            <p class="mt-2 text-3xl font-bold text-slate-800">{{ number_format($totalDosen ?? 6031) }}</p>
                        </div>
                        <div class="bg-white p-5 shadow-sm rounded-xl border border-slate-100">
                            <p class="text-sm font-bold text-[#1e588f]">Laporan BKD Memenuhi</p>
                            <p class="mt-2 text-3xl font-bold text-slate-800">5,105</p>
                        </div>
                        <div class="bg-white p-5 shadow-sm rounded-xl border border-slate-100">
                            <p class="text-sm font-bold text-[#1e588f]">Total PTS</p>
                            <p class="mt-2 text-3xl font-bold text-slate-800">{{ number_format($totalKampus ?? 222) }}</p>
                        </div>
                        <div class="bg-white p-5 shadow-sm rounded-xl border border-slate-100">
                            <p class="text-sm font-bold text-[#1e588f]">Total Dana/Tunjangan Dicairkan</p>
                            <p class="mt-2 text-3xl font-bold text-slate-800">-</p>
                        </div>
                    </div>
                    
                    <!-- Kolom Kanan (2 Tempat Chart Kosong) -->
                    <div class="bg-white p-5 shadow-sm rounded-xl border border-slate-100 flex flex-col items-center">
                        <p class="text-sm font-bold text-[#1e588f] w-full text-left mb-4">Persentase TPD dan TKGB</p>
                        <div class="relative w-full max-w-[180px] aspect-square">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white p-5 shadow-sm rounded-xl border border-slate-100 flex flex-col">
                        <p class="text-sm font-bold text-[#1e588f] w-full text-left mb-4">Distribusi Dosen Per Kampus 10 Besar</p>
                        <div class="relative w-full h-full min-h-[150px]">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Tabel Data Terpusat -->
            <section class="space-y-4">
                <h2 class="text-xl font-bold text-slate-800">Manejemen data Terpusat & Ekspor</h2>
                
                <!-- Filter Bar -->
                <form method="GET" action="{{ route('dashboard') }}" class="bg-white p-5 shadow-sm rounded-sm flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-xs font-semibold text-[#1e588f] mb-1.5">Cari Dosen</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, NUPTK atau NIDN" class="w-full pl-9 pr-3 py-2 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500">
                        </div>
                    </div>
                    <div class="w-full sm:w-48">
                        <label class="block text-xs font-semibold text-[#1e588f] mb-1.5">Pilih PTS</label>
                        <select name="id_pts" class="w-full px-3 py-2 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                            <option value="">[Semua]</option>
                            @foreach($institusiList ?? [] as $inst)
                                <option value="{{ $inst->id_pts }}" {{ request('id_pts') == $inst->id_pts ? 'selected' : '' }}>[{{ $inst->nama_pts }}]</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-full sm:w-36">
                        <label class="block text-xs font-semibold text-[#1e588f] mb-1.5">Pilih Gol. (kdgol)</label>
                        <select name="kdgol" class="w-full px-3 py-2 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                            <option value="">[Semua]</option>
                            @foreach(range(1, 9) as $g)
                                <option value="{{ $g }}" {{ request('kdgol') == $g ? 'selected' : '' }}>[{{ $g }}]</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-full sm:w-40">
                        <label class="block text-xs font-semibold text-[#1e588f] mb-1.5">Pilih Status Serdos</label>
                        <select name="status_serdos" class="w-full px-3 py-2 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                            <option value="">[Semua]</option>
                            <option value="1" {{ request('status_serdos') == '1' ? 'selected' : '' }}>[Serdos]</option>
                            <option value="0" {{ request('status_serdos') == '0' ? 'selected' : '' }}>[Belum Serdos]</option>
                        </select>
                    </div>
                    <div class="w-full sm:w-40">
                        <label class="block text-xs font-semibold text-[#1e588f] mb-1.5">Masa Kerja (Tahun)</label>
                        <select name="masa_kerja" class="w-full px-3 py-2 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white">
                            <option value="">[Semua]</option>
                            <option value=">10" {{ request('masa_kerja') == '>10' ? 'selected' : '' }}>[> 10 Tahun]</option>
                            <option value="<10" {{ request('masa_kerja') == '<10' ? 'selected' : '' }}>[< 10 Tahun]</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2 bg-[#d1efdb] text-[#2c7a4b] font-semibold text-sm border border-[#a3d9b8] rounded-md shadow-sm hover:bg-[#c0e6ce] transition-colors">
                        Terapkan filter
                    </button>
                </form>

                <!-- Data Tabel Accordion -->
                <div class="bg-white p-5 shadow-sm rounded-sm">
                    <!-- Baris Tombol Aksi Tabel -->
                    <div class="flex flex-wrap items-center justify-end mb-4 gap-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <button class="px-4 py-1.5 bg-[#f0f6fa] text-[#1e588f] font-semibold text-sm border border-[#c4dbef] rounded-full hover:bg-[#e2eff8] flex items-center gap-1.5">
                                <span class="text-lg leading-none">+</span> Tambah Data Dosen
                            </button>
                            <button class="px-4 py-1.5 bg-[#f0f6fa] text-[#1e588f] font-semibold text-sm border border-[#c4dbef] rounded-full hover:bg-[#e2eff8]">
                                Eksplor Laporan
                            </button>
                        </div>
                    </div>

                    <!-- Tabel Data Dosen Grouped by PTS -->
                    <div class="w-full overflow-x-auto border border-slate-200 rounded-md">
                        <table class="w-full text-left border-collapse text-xs leading-tight bg-white table-auto">
                            <thead>
                                <tr class="bg-[#f3f4f6] text-slate-800 font-semibold border-b border-slate-200">
                                    <th class="p-1 px-1.5 border-r border-slate-200 w-24">NIDN</th>
                                    <th class="p-1 px-1.5 border-r border-slate-200">Nama Dosen</th>
                                    <th class="p-1 px-1.5 border-r border-slate-200 w-16">Fakultas</th>
                                    <th class="p-1 px-1.5 border-r border-slate-200 w-16">Pangkat</th>
                                    <th class="p-1 px-1.5 border-r border-slate-200 w-8 text-center">MK</th>
                                    <th class="p-1 px-1.5 border-r border-slate-200 w-12 text-center">Serdos</th>
                                    <th class="p-1 px-1.5 border-r border-slate-200">PTS</th>
                                    <th class="p-1 px-1.5 w-20 text-right">Tunjangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dosens ?? [] as $dosen)
                                    <tr class="border-b border-slate-100 last:border-b-0 hover:bg-slate-50 transition-colors">
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-800 font-bold whitespace-normal break-words">{{ $dosen->nidn }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-800 font-medium whitespace-normal break-words">{{ $dosen->nama_penerima }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 text-center">-</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 whitespace-nowrap">Gol. {{ $dosen->kdgol }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 text-center">{{ $dosen->mkgolthn ?? '0' }}</td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 font-bold text-center">
                                            @if($dosen->sertifikasi->count() > 0)
                                                <span class="px-1 py-[1px] bg-sky-100 text-sky-700 rounded text-[9px]">Ya</span>
                                            @else
                                                <span class="px-1 py-[1px] bg-slate-100 text-slate-500 rounded text-[9px]">Tdk</span>
                                            @endif
                                        </td>
                                        <td class="p-1.5 px-2 border-r border-slate-100 text-slate-600 whitespace-normal break-words">{{ $dosen->institusi?->nama_pts ?? '—' }}</td>
                                        <td class="p-1.5 px-2 text-slate-800 font-semibold whitespace-nowrap text-right">Rp {{ number_format($dosen->transaksi->sum('nilai_bruto'), 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="p-4 text-center text-xs text-slate-400">Tidak ada data dosen yang ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Script Chart.js -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Pie Chart Statis
            new Chart(document.getElementById('pieChart').getContext('2d'), {
                type: 'pie',
                data: {
                    labels: ['III/a', 'III/b', 'III/c'],
                    datasets: [{
                        data: [40, 35, 25],
                        backgroundColor: ['#2ea1fe', '#ffd32a', '#e056fd'],
                        borderColor: '#000', borderWidth: 1
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { position: 'right', labels: { boxWidth: 10, font: { size: 10 } } } }
                }
            });

            // Bar Chart Statis
            new Chart(document.getElementById('barChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['Universitas Contoh A', 'Universitas Contoh B', 'Universitas Contoh C', 'Universitas Contoh D', 'Universitas Contoh E', 'Universitas Contoh F'],
                    datasets: [{
                        label: 'Dosen', data: [220, 180, 80, 60, 50, 40],
                        backgroundColor: '#1d5fa3'
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 8 } } },
                        x: { grid: { display: false }, ticks: { font: { size: 8 } } }
                    }
                }
            });
        });
    </script>
</body>
</html>
