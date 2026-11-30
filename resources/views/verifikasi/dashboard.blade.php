<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Verifikator - SERDOS Management</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Chart.js -->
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
<body class="bg-[#f0f4f8] min-h-screen flex text-slate-700 overflow-hidden font-sans antialiased" x-data="{ sidebarOpen: true }">

    <!-- Sidebar -->
    <aside x-show="sidebarOpen" x-transition.opacity.duration.300ms class="w-56 bg-white flex flex-col shadow-sm shrink-0 h-screen z-20 transition-all border-r border-slate-100">
        <div class="p-5 flex items-center gap-4 border-b border-slate-100">
            <img src="{{ asset('images/serdos-logo.svg') }}" alt="Logo SERDOS" class="w-12 h-12 object-contain shrink-0">
            <div>
                <h1 class="font-bold text-slate-800 leading-tight text-base">SERDOS<br>Management</h1>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto custom-scrollbar">
            <!-- Menu Dasbor (Aktif) -->
            <a href="{{ route('verifikator.dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-[#eaf4fc] text-[#1e588f] rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dasbor
            </a>
            <a href="{{ route('verifikator.verifikasi.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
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
    <main class="flex-1 flex flex-col min-w-0 h-screen relative">
        
        <!-- Topbar -->
        <x-topbar />

        <!-- Area Scrollable Utama -->
        <div class="flex-1 overflow-y-auto custom-scrollbar px-8 pb-8 pt-8">
            
            <!-- Ucapan Selamat Datang -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-[#1e3a8a]">Selamat datang, {{ auth()->user()->nama ?? 'Verifikator A' }}</h2>
                <p class="text-slate-500 mt-1">Berikut adalah ringkasan pekerjaan verifikasi Anda.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Kiri: 4 Kartu Statistik -->
                <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Kartu Menunggu -->
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100 flex flex-col justify-between">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="font-semibold text-slate-700 text-sm">Menunggu Verifikasi</span>
                        </div>
                        <div>
                            <div class="flex items-end gap-2">
                                <span class="text-4xl font-bold text-slate-800">{{ $counts['menunggu'] }}</span>
                                <span class="text-sm text-slate-500 pb-1">Transaksi</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">Perlu segera diperiksa</p>
                        </div>
                    </div>

                    <!-- Kartu Diverifikasi -->
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100 flex flex-col justify-between">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="font-semibold text-slate-700 text-sm">Sudah Diverifikasi</span>
                        </div>
                        <div>
                            <div class="flex items-end gap-2">
                                <span class="text-4xl font-bold text-slate-800">{{ $counts['disetujui'] }}</span>
                                <span class="text-sm text-slate-500 pb-1">Transaksi</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">Periode ini</p>
                        </div>
                    </div>

                    <!-- Kartu Perlu Revisi -->
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100 flex flex-col justify-between">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <span class="font-semibold text-slate-700 text-sm">Perlu Revisi</span>
                        </div>
                        <div>
                            <div class="flex items-end gap-2">
                                <span class="text-4xl font-bold text-slate-800">{{ $counts['revisi'] }}</span>
                                <span class="text-sm text-slate-500 pb-1">Transaksi</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">Menunggu perbaikan</p>
                        </div>
                    </div>

                    <!-- Kartu Ditolak -->
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100 flex flex-col justify-between">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </div>
                            <span class="font-semibold text-slate-700 text-sm">Ditolak</span>
                        </div>
                        <div>
                            <div class="flex items-end gap-2">
                                <span class="text-4xl font-bold text-slate-800">{{ $counts['ditolak'] }}</span>
                                <span class="text-sm text-slate-500 pb-1">Transaksi</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-2">Periode ini</p>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Grafik Doughnut -->
                <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm mb-1">Grafik Status Verifikasi</h3>
                        <p class="text-xs text-slate-500 mb-2">Periode Juli 2026</p>
                    </div>
                    
                    <div class="flex items-center gap-3 mt-2">
                        <div class="w-20 h-20 relative shrink-0">
                            <canvas id="chartStatus"></canvas>
                        </div>
                        <div class="flex-1 space-y-1.5">
                            <div class="flex justify-between items-center text-xs">
                                <div class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-amber-400"></div> <span class="text-slate-600">Menunggu</span></div>
                                <span class="font-bold text-slate-800">{{ $counts['menunggu'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <div class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-emerald-500"></div> <span class="text-slate-600">Diverifikasi</span></div>
                                <span class="font-bold text-slate-800">{{ $counts['disetujui'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <div class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-orange-400"></div> <span class="text-slate-600">Revisi</span></div>
                                <span class="font-bold text-slate-800">{{ $counts['revisi'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <div class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-red-500"></div> <span class="text-slate-600">Ditolak</span></div>
                                <span class="font-bold text-slate-800">{{ $counts['ditolak'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="pt-3 mt-3 border-t border-slate-100 flex justify-between items-center text-xs font-bold text-slate-800">
                        <span>Total:</span>
                        <span>{{ $total }}</span>
                    </div>
                </div>

            </div>

            <!-- Bagian Bawah: Kolom Tabel (Kiri) dan Kolom Aktivitas (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Kolom Kiri: Tabel Transaksi Menunggu Verifikasi -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-100 flex flex-col">
                    <div class="p-5 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 text-base">Transaksi Menunggu Verifikasi</h3>
                    </div>
                    
                    <div class="p-5 flex-1 overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                            <thead>
                                <tr class="text-slate-500 border-b border-slate-200">
                                    <th class="py-2 px-2 font-semibold">No</th>
                                    <th class="py-2 px-2 font-semibold">NIDN</th>
                                    <th class="py-2 px-2 font-semibold">Nama Dosen</th>
                                    <th class="py-2 px-2 font-semibold">PTS</th>
                                    <th class="py-2 px-2 font-semibold">Periode</th>
                                    <th class="py-2 px-2 font-semibold">Gaji Bersih</th>
                                    <th class="py-2 px-2 font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-slate-700">
                                @forelse($transaksiMenunggu as $idx => $trx)
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                    <td class="py-2 px-2">{{ $transaksiMenunggu->firstItem() + $idx }}</td>
                                    <td class="py-2 px-2">{{ $trx->dosen->nidn ?? '-' }}</td>
                                    <td class="py-2 px-2 font-medium">{{ $trx->dosen->nama_penerima ?? '-' }}</td>
                                    <td class="py-2 px-2">{{ $trx->dosen->institusi->nama_pts ?? '-' }}</td>
                                    <td class="py-2 px-2">{{ $trx->periode }}</td>
                                    <td class="py-2 px-2 font-semibold">Rp {{ number_format($trx->gaji_bersih, 0, ',', '.') }}</td>
                                    <td class="py-2 px-2">
                                        <a href="{{ route('verifikator.verifikasi.index', ['search' => $trx->dosen->nidn ?? '']) }}" class="px-3 py-1.5 border border-[#1e588f] text-[#1e588f] rounded hover:bg-[#1e588f] hover:text-white transition-colors text-[11px] font-semibold">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-slate-500">
                                        Tidak ada transaksi yang menunggu verifikasi.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($transaksiMenunggu->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $transaksiMenunggu->links() }}
                    </div>
                    @endif
                </div>

                <!-- Kolom Kanan: Pengumuman & Aktivitas -->
                <div class="space-y-6">
                    
                    <!-- Pengumuman / Catatan -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
                        <h3 class="font-bold text-slate-800 text-sm mb-4">Pengumuman / Catatan</h3>
                        <div class="bg-[#f0f7ff] rounded-lg p-4 flex gap-3 text-sm">
                            <div class="text-[#3b82f6] shrink-0 mt-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="text-[#1e3a8a]">
                                <p class="mb-2">Harap periksa setiap data pencairan dengan teliti. Pastikan dokumen SPM dan SP2D sudah sesuai sebelum menyetujui transaksi.</p>
                                <p class="text-xs text-slate-500">- Admin Keuangan<br>08 Juli 2026</p>
                            </div>
                        </div>
                    </div>

                    <!-- Aktivitas Terbaru -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 flex flex-col">
                        <div class="p-5 border-b border-slate-100">
                            <h3 class="font-bold text-slate-800 text-sm">Aktivitas Terbaru</h3>
                        </div>
                        <div class="p-5 space-y-5">
                            @forelse($aktivitasTerbaru as $aktivitas)
                            <div class="flex gap-3">
                                <div class="shrink-0 mt-1">
                                    @if($aktivitas->status == 'disetujui')
                                    <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    @elseif($aktivitas->status == 'revisi')
                                    <div class="w-6 h-6 rounded-full bg-orange-100 flex items-center justify-center text-orange-500">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </div>
                                    @else
                                    <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center text-red-500">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start">
                                        <p class="font-semibold text-slate-800 text-sm">{{ $aktivitas->transaksi->dosen->nama_penerima ?? 'Unknown' }}</p>
                                        <span class="text-[10px] text-slate-400">{{ $aktivitas->verified_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500">Transaksi {{ $aktivitas->status == 'disetujui' ? 'diverifikasi' : ($aktivitas->status == 'revisi' ? 'perlu revisi' : 'ditolak') }}</p>
                                </div>
                            </div>
                            @empty
                            <div class="text-center text-sm text-slate-500 py-4">Belum ada aktivitas.</div>
                            @endforelse
                        </div>
                        <div class="p-4 border-t border-slate-100 text-center">
                            <a href="{{ route('verifikator.verifikasi.riwayat') }}" class="text-[#3b82f6] text-sm font-semibold hover:underline flex items-center justify-center gap-1">
                                Lihat semua aktivitas
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <!-- Script Chart.js -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('chartStatus').getContext('2d');
            const data = {
                labels: ['Menunggu', 'Diverifikasi', 'Revisi', 'Ditolak'],
                datasets: [{
                    data: [
                        {{ $counts['menunggu'] }},
                        {{ $counts['disetujui'] }},
                        {{ $counts['revisi'] }},
                        {{ $counts['ditolak'] }}
                    ],
                    backgroundColor: [
                        '#fbbf24', // amber-400
                        '#10b981', // emerald-500
                        '#fb923c', // orange-400
                        '#ef4444'  // red-500
                    ],
                    borderWidth: 0,
                    cutout: '75%'
                }]
            };
            const config = {
                type: 'doughnut',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: true }
                    }
                }
            };
            new Chart(ctx, config);
        });
    </script>
</body>
</html>
