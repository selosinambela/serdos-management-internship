<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Verifikasi - SERDOS Management</title>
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
          activeTab: 'pencairan',
          trx: null,
          verifikasi: null,
          formatRupiah(number) {
              return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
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
            <a href="{{ route('verifikator.verifikasi.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                Verifikasi Pencairan
            </a>
            <a href="{{ route('verifikator.dosen.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Verifikasi Dosen
            </a>
            <a href="{{ route('verifikator.verifikasi.riwayat') }}" class="flex items-center gap-3 px-4 py-3 bg-[#eaf4fc] text-[#1e588f] rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Riwayat Verifikasi
            </a>
            <a href="{{ route('verifikator.pengaturan.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pengaturan
            </a>
        </nav>
        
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

    <main class="flex-1 flex flex-col min-w-0 h-screen relative z-10">
        <x-topbar />

        <div class="flex-1 overflow-y-auto custom-scrollbar px-4 pb-8 pt-6 relative">
            
            <div class="mb-6 flex justify-between items-end">
                <div>
                    <h2 class="text-3xl font-bold text-[#1e3a8a]">Riwayat Verifikasi</h2>
                    <p class="text-slate-500 mt-1">Daftar riwayat transaksi pencairan dan verifikasi dosen.</p>
                </div>
            </div>

            <!-- Header Utama / Tab Selector -->
            <div class="flex gap-4 mb-4 border-b border-slate-200">
                <button @click="activeTab = 'pencairan'" :class="activeTab === 'pencairan' ? 'border-[#1e588f] text-[#1e588f] border-b-2 font-bold' : 'text-slate-500 font-semibold border-b-2 border-transparent hover:text-slate-700'" class="px-4 py-2 flex items-center gap-2 transition-colors">
                    Riwayat Pencairan
                    <span class="px-2 py-0.5 rounded-full text-[10px]" :class="activeTab === 'pencairan' ? 'bg-[#eaf4fc] text-[#1e588f]' : 'bg-slate-100 text-slate-500'">{{ $countsPencairan['semua'] }}</span>
                </button>
                <button @click="activeTab = 'dosen'" :class="activeTab === 'dosen' ? 'border-[#1e588f] text-[#1e588f] border-b-2 font-bold' : 'text-slate-500 font-semibold border-b-2 border-transparent hover:text-slate-700'" class="px-4 py-2 flex items-center gap-2 transition-colors">
                    Riwayat Dosen
                    <span class="px-2 py-0.5 rounded-full text-[10px]" :class="activeTab === 'dosen' ? 'bg-[#eaf4fc] text-[#1e588f]' : 'bg-slate-100 text-slate-500'">{{ $countsDosen['semua'] }}</span>
                </button>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 flex flex-col mb-8">
                
                <form method="GET" action="{{ route('verifikator.verifikasi.riwayat') }}" class="p-5 border-b border-slate-100 flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Dosen</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-1 focus:ring-sky-500" placeholder="NIDN, Nama, atau NPWP">
                        </div>
                    </div>
                    <div class="w-40">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Filter Status</label>
                        <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-1 focus:ring-sky-500">
                            <option value="semua" {{ $status == 'semua' ? 'selected' : '' }}>Semua Status</option>
                            <option value="disetujui" {{ $status == 'disetujui' ? 'selected' : '' }}>Diverifikasi / Disetujui</option>
                            <option value="revisi" {{ $status == 'revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                            <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="px-4 py-2 bg-white border border-[#1e588f] text-[#1e588f] rounded-md text-sm font-semibold flex items-center gap-2 hover:bg-[#1e588f] hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Terapkan Filter
                        </button>
                    </div>
                </form>

                <!-- TAB PENCAIRAN -->
                <div x-show="activeTab === 'pencairan'" x-cloak class="flex flex-col">
                    <div class="px-5 border-b border-slate-100 flex gap-6 text-sm font-semibold pt-3 bg-slate-50/50">
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'semua']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'semua' ? 'border-[#3b82f6] text-[#3b82f6]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Semua <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'semua' ? 'bg-[#eff6ff]' : 'bg-slate-100' }} text-xs">{{ $countsPencairan['semua'] }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'disetujui']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'disetujui' ? 'border-[#10b981] text-[#10b981]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Terverifikasi <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'disetujui' ? 'bg-emerald-50' : 'bg-slate-100' }} text-xs">{{ $countsPencairan['disetujui'] }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'revisi']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'revisi' ? 'border-[#f59e0b] text-[#f59e0b]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Perlu Revisi <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'revisi' ? 'bg-amber-50' : 'bg-slate-100' }} text-xs">{{ $countsPencairan['revisi'] }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'ditolak']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'ditolak' ? 'border-[#ef4444] text-[#ef4444]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Ditolak <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'ditolak' ? 'bg-red-50' : 'bg-slate-100' }} text-xs">{{ $countsPencairan['ditolak'] }}</span>
                        </a>
                    </div>
                    <div class="p-3 flex-1 overflow-x-auto">
                        <table class="w-full text-left border-collapse text-[11px] whitespace-nowrap">
                            <thead>
                                <tr class="text-slate-500 border-b border-slate-200">
                                    <th class="py-1.5 px-1.5 font-semibold">No</th>
                                    <th class="py-1.5 px-1.5 font-semibold">NIDN</th>
                                    <th class="py-1.5 px-1.5 font-semibold">Nama Dosen</th>
                                    <th class="py-1.5 px-1.5 font-semibold">PTS</th>
                                    <th class="py-1.5 px-1.5 font-semibold text-center">Bank</th>
                                    <th class="py-1.5 px-1.5 font-semibold text-center">MK</th>
                                    <th class="py-1.5 px-1.5 font-semibold text-center">Gol.</th>
                                    <th class="py-1.5 px-1.5 font-semibold">Nomor SP2D</th>
                                    <th class="py-1.5 px-1.5 font-semibold text-right">Tunjangan</th>
                                    <th class="py-1.5 px-1.5 font-semibold text-center">Status</th>
                                    <th class="py-1.5 px-1.5 font-semibold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-slate-700">
                                @forelse($riwayatPencairan as $idx => $r)
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                    <td class="py-1.5 px-1.5">{{ $riwayatPencairan->firstItem() + $idx }}</td>
                                    <td class="py-1.5 px-1.5 font-bold">{{ $r->dosen->nidn ?? '-' }}</td>
                                    <td class="py-1.5 px-1.5 font-medium">{{ $r->dosen->nama_penerima ?? '-' }}</td>
                                    <td class="py-1.5 px-1.5 max-w-[140px] truncate" title="{{ $r->dosen->institusi->nama_pts ?? '-' }}">{{ $r->dosen->institusi->nama_pts ?? '-' }}</td>
                                    <td class="py-1.5 px-1.5 text-center font-semibold">{{ $r->dosen->rekening->nama_bank ?? '-' }}</td>
                                    <td class="py-1.5 px-1.5 text-center">{{ $r->dosen->mkgolthn ?? '0' }}</td>
                                    <td class="py-1.5 px-1.5 text-center font-semibold">{{ $r->dosen->kdgol ?? '1' }}</td>
                                    <td class="py-1.5 px-1.5">{{ $r->nomor_sp2d ?? '-' }}</td>
                                    <td class="py-1.5 px-1.5 font-semibold text-right text-slate-800">Rp {{ number_format($r->nilai_bruto ?? 0, 0, ',', '.') }}</td>
                                    <td class="py-1.5 px-1.5 text-center">
                                        @if($r->status_verifikasi == 'disetujui')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 text-[10px] font-semibold">
                                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div> Terverifikasi
                                        </span>
                                        @elseif($r->status_verifikasi == 'revisi')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-amber-50 text-amber-600 border border-amber-200 text-[10px] font-semibold">
                                            <div class="w-1.5 h-1.5 rounded-full bg-amber-500"></div> Perlu Revisi
                                        </span>
                                        @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-red-50 text-red-600 border border-red-200 text-[10px] font-semibold">
                                            <div class="w-1.5 h-1.5 rounded-full bg-red-500"></div> Ditolak
                                        </span>
                                        @endif
                                    </td>
                                    <td class="py-1.5 px-1.5 text-center">
                                        <button @click="trx = {{ json_encode($r) }}; verifikasi = { status: '{{ $r->status_verifikasi }}', catatan: '{{ addslashes($r->catatan_riwayat) }}', verified_at: '{{ $r->updated_at }}', verifier: {{ json_encode($r->verifier_riwayat) }} }; showPanel = true;" 
                                                class="px-2.5 py-1 border border-[#1e588f] text-[#1e588f] rounded hover:bg-[#1e588f] hover:text-white transition-colors text-[10px] font-semibold">
                                            Lihat Detail
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="py-8 text-center text-slate-500">
                                        Tidak ada riwayat pencairan untuk status "{{ $status }}".
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($riwayatPencairan->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $riwayatPencairan->links() }}
                    </div>
                    @endif
                </div>

                <!-- TAB DOSEN -->
                <div x-show="activeTab === 'dosen'" x-cloak class="flex flex-col">
                    <div class="px-5 border-b border-slate-100 flex gap-6 text-sm font-semibold pt-3 bg-slate-50/50">
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'semua']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'semua' ? 'border-[#3b82f6] text-[#3b82f6]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Semua <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'semua' ? 'bg-[#eff6ff]' : 'bg-slate-100' }} text-xs">{{ $countsDosen['semua'] }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'disetujui']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'disetujui' ? 'border-[#10b981] text-[#10b981]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Disetujui <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'disetujui' ? 'bg-emerald-50' : 'bg-slate-100' }} text-xs">{{ $countsDosen['disetujui'] }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'revisi']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'revisi' ? 'border-[#f59e0b] text-[#f59e0b]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Perlu Revisi <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'revisi' ? 'bg-amber-50' : 'bg-slate-100' }} text-xs">{{ $countsDosen['revisi'] }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'ditolak']) }}" class="pb-3 px-1 border-b-2 {{ $status == 'ditolak' ? 'border-[#ef4444] text-[#ef4444]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                            Ditolak <span class="ml-1 px-1.5 py-0.5 rounded-full {{ $status == 'ditolak' ? 'bg-red-50' : 'bg-slate-100' }} text-xs">{{ $countsDosen['ditolak'] }}</span>
                        </a>
                    </div>
                    <div class="p-3 flex-1 overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                            <thead>
                                <tr class="text-slate-500 border-b border-slate-200">
                                    <th class="py-2 px-2 font-semibold">No</th>
                                    <th class="py-2 px-2 font-semibold">NIDN</th>
                                    <th class="py-2 px-2 font-semibold">Nama Dosen</th>
                                    <th class="py-2 px-2 font-semibold">PTS</th>
                                    <th class="py-2 px-2 font-semibold text-center">Status Verifikasi</th>
                                    <th class="py-2 px-2 font-semibold text-center">Tanggal Verifikasi</th>
                                    <th class="py-2 px-2 font-semibold">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="text-slate-700">
                                @forelse($riwayatDosen as $idx => $d)
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                    <td class="py-2 px-2">{{ $riwayatDosen->firstItem() + $idx }}</td>
                                    <td class="py-2 px-2">{{ $d->nidn ?? '-' }}</td>
                                    <td class="py-2 px-2 font-medium">{{ $d->nama_penerima ?? '-' }}</td>
                                    <td class="py-2 px-2">{{ $d->institusi->nama_pts ?? '-' }}</td>
                                    <td class="py-2 px-2 text-center">
                                        @if($d->status_verifikasi == 'disetujui')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 text-[10px] font-semibold">
                                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div> Disetujui
                                        </span>
                                        @elseif($d->status_verifikasi == 'revisi')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 border border-amber-200 text-[10px] font-semibold">
                                            <div class="w-1.5 h-1.5 rounded-full bg-amber-500"></div> Perlu Revisi
                                        </span>
                                        @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-50 text-red-600 border border-red-200 text-[10px] font-semibold">
                                            <div class="w-1.5 h-1.5 rounded-full bg-red-500"></div> Ditolak
                                        </span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-2 text-center text-slate-500">{{ $d->updated_at ? \Carbon\Carbon::parse($d->updated_at)->format('d M Y H:i') : '-' }}</td>
                                    <td class="py-2 px-2 max-w-[150px] truncate" title="{{ $d->catatan_verifikator }}">{{ $d->catatan_verifikator ?: '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-500">
                                        Tidak ada riwayat dosen untuk status "{{ $status }}".
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($riwayatDosen->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $riwayatDosen->links() }}
                    </div>
                    @endif
                </div>

            </div>

        </div>

        <!-- OVERLAY PANEL ALPINE -->
        <div x-show="showPanel" x-cloak class="fixed inset-0 z-50 flex justify-end">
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
                    <h2 class="text-lg font-bold text-slate-800">Detail Riwayat Pencairan</h2>
                    <button @click="showPanel = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Panel Body Scrollable -->
                <div class="p-5 flex-1 overflow-y-auto custom-scrollbar space-y-6" x-show="trx && verifikasi">
                    
                    <!-- Status Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border text-xs font-semibold"
                         :class="{
                             'bg-emerald-50 text-emerald-600 border-emerald-200': verifikasi.status == 'disetujui',
                             'bg-amber-50 text-amber-600 border-amber-200': verifikasi.status == 'revisi',
                             'bg-red-50 text-red-600 border-red-200': verifikasi.status == 'ditolak'
                         }">
                        <div class="w-1.5 h-1.5 rounded-full"
                             :class="{
                                 'bg-emerald-500': verifikasi.status == 'disetujui',
                                 'bg-amber-500': verifikasi.status == 'revisi',
                                 'bg-red-500': verifikasi.status == 'ditolak'
                             }"></div>
                        <span x-text="verifikasi.status.toUpperCase()"></span>
                    </div>

                    <!-- Informasi Umum -->
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm mb-3 border-b border-slate-100 pb-2">Informasi Umum</h3>
                        <div class="grid grid-cols-3 gap-y-2 text-sm">
                            <div class="text-slate-500">NIDN</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="trx.dosen?.nidn"></div>
                            
                            <div class="text-slate-500">Nama Dosen</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="trx.dosen?.nama_penerima"></div>
                            
                            <div class="text-slate-500">PTS</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="trx.dosen?.institusi?.nama_pts"></div>
                            
                            <div class="text-slate-500">Periode</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="trx.periode"></div>
                        </div>
                    </div>

                    <!-- Rincian Keuangan -->
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm mb-3 border-b border-slate-100 pb-2">Rincian Keuangan</h3>
                        <div class="grid grid-cols-3 gap-y-2 text-sm">
                            <div class="text-slate-500">Nilai Bruto</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="formatRupiah(trx.nilai_bruto)"></div>
                            
                            <div class="text-slate-500">Tarif Pajak</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="(trx.tarif_pajak || 5) + '%'"></div>
                            
                            <div class="text-slate-500">Nilai Pajak</div>
                            <div class="col-span-2 font-medium text-red-600 text-right" x-text="'- ' + formatRupiah(trx.nilai_pajak)"></div>
                            
                            <div class="text-slate-800 font-bold mt-1 pt-1 border-t border-slate-100">Gaji Bersih</div>
                            <div class="col-span-2 font-bold text-emerald-600 text-right mt-1 pt-1 border-t border-slate-100" x-text="formatRupiah(trx.nilai_rupiah)"></div>
                        </div>
                    </div>

                    <!-- Dokumen Pencairan -->
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm mb-3 border-b border-slate-100 pb-2">Dokumen Pencairan</h3>
                        <div class="grid grid-cols-3 gap-y-2 text-sm">
                            <div class="text-slate-500">No. Rekening</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="trx.dosen?.rekening?.nomor_rekening || '-'"></div>
                            
                            <div class="text-slate-500">Bank</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="trx.dosen?.rekening?.bank || '-'"></div>
                            
                            <div class="text-slate-500">Atas Nama</div>
                            <div class="col-span-2 font-medium text-slate-800 text-right" x-text="trx.dosen?.rekening?.atas_nama || '-'"></div>
                        </div>
                    </div>

                    <!-- Catatan / Riwayat -->
                    <div x-show="verifikasi && verifikasi.catatan">
                        <h3 class="font-bold text-slate-800 text-sm mb-3 border-b border-slate-100 pb-2">Catatan Verifikasi</h3>
                        <div class="bg-slate-50 p-3 rounded border border-slate-200 text-sm text-slate-600" x-text="verifikasi.catatan"></div>
                    </div>

                    <div class="mt-4 text-xs text-slate-400 text-center">
                        Diverifikasi oleh <span x-text="verifikasi.verifier?.nama"></span> pada <span x-text="new Date(verifikasi.verified_at).toLocaleDateString('id-ID', {day:'2-digit',month:'short',year:'numeric',hour:'2-digit',minute:'2-digit'})"></span>
                    </div>
                </div>

            </div>
        </div>

    </main>
</body>
</html>
