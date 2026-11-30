<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Batch Pengajuan - SERDOS Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
                    <a href="{{ route('admin.transaksi.index', array_merge(request()->query(), ['jenis' => 'TPD'])) }}" class="flex items-center gap-2 text-sm text-slate-400 hover:text-slate-600 font-medium transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Pencairan TPD
                    </a>
                    <a href="{{ route('admin.transaksi.index', array_merge(request()->query(), ['jenis' => 'TKGB'])) }}" class="flex items-center gap-2 text-sm text-slate-400 hover:text-slate-600 font-medium transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Pencairan TKGB
                    </a>
                    <a href="{{ route('admin.transaksi.batch.index') }}" class="flex items-center gap-2 text-sm text-[#1e588f] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#1e588f]"></span> Status Batch Pengajuan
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
    <main class="flex-1 flex flex-col min-w-0 h-screen relative">
        
        <!-- Topbar -->
        <x-topbar />

        <!-- Area Scrollable Utama -->
        <div class="flex-1 overflow-y-auto custom-scrollbar px-6 pb-6 pt-6">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
                <h2 class="text-xl md:text-2xl font-bold text-slate-800">Status Batch Pengajuan</h2>
                
                <form method="GET" action="{{ route('admin.transaksi.batch.index') }}" class="flex items-center gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Batch..." class="pl-9 pr-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:border-sky-500 bg-white shadow-sm w-64">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-white border border-slate-300 rounded-md shadow-sm text-sm font-semibold text-slate-700 hover:bg-slate-50">Cari</button>
                </form>
            </div>

            <!-- Pesan Sukses / Error -->
            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md shadow-sm">
                    <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
                    <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Tabel Daftar Batch -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 flex flex-col overflow-hidden">
                <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-[#1e588f]">Riwayat Pengajuan ke Verifikator</h3>
                    <p class="text-xs text-slate-500">Batch yang telah disetujui dapat diunduh sebagai file Excel untuk proses pencairan (SP2D).</p>
                </div>
                
                <div class="p-3 flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse text-[11px] whitespace-nowrap">
                        <thead>
                            <tr class="text-slate-500 border-b border-slate-200">
                                <th class="py-1.5 px-2 font-semibold">No</th>
                                <th class="py-1.5 px-2 font-semibold">Nama Batch</th>
                                <th class="py-1.5 px-2 font-semibold">Bank Tujuan</th>
                                <th class="py-1.5 px-2 font-semibold text-center">Jml Transaksi</th>
                                <th class="py-1.5 px-2 font-semibold text-center">Tgl Diajukan</th>
                                <th class="py-1.5 px-2 font-semibold text-center">Status</th>
                                <th class="py-1.5 px-2 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-700">
                            @forelse($batches as $idx => $b)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="py-2 px-2">{{ $batches->firstItem() + $idx }}</td>
                                <td class="py-2 px-2 font-bold text-slate-800">{{ $b->nama_batch }}</td>
                                <td class="py-2 px-2">{{ $b->bank }}</td>
                                <td class="py-2 px-2 text-center font-semibold text-[#1e588f]">{{ $b->transaksi_pencairan_count }} Data</td>
                                <td class="py-2 px-2 text-center text-slate-500">{{ $b->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-2 px-2 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold 
                                        @if($b->status == 'menunggu') bg-blue-100 text-blue-700
                                        @elseif($b->status == 'disetujui') bg-emerald-100 text-emerald-700
                                        @elseif($b->status == 'revisi') bg-amber-100 text-amber-700
                                        @else bg-red-100 text-red-700 @endif
                                    ">
                                        {{ strtoupper($b->status) }}
                                    </span>
                                    
                                    @if($b->catatan)
                                        <div class="mt-1 text-[9px] text-slate-500 truncate max-w-[150px] mx-auto" title="{{ $b->catatan }}">
                                            {{ $b->catatan }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-2 px-2 text-center">
                                    @if($b->status == 'disetujui')
                                    <a href="{{ route('admin.transaksi.batch.export', $b->id) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-[#10b981] text-white rounded font-semibold hover:bg-emerald-600 transition-colors shadow-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        Download Excel
                                    </a>
                                    @else
                                    <span class="text-slate-400 italic text-[10px]">Menunggu/Gagal</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500">
                                    Belum ada batch pengajuan yang dikirim ke Verifikator.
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

</body>
</html>
