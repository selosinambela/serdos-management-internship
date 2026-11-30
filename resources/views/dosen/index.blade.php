<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Dosen - SERDOS Management</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js untuk interaksi form -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        /* Kustomisasi Scrollbar untuk tabel */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-[#dce6f2] min-h-screen flex text-slate-700 overflow-hidden" x-data="{ sidebarOpen: true }">

    <!-- Sidebar -->
    <aside x-show="sidebarOpen" x-transition.opacity.duration.300ms class="w-56 bg-white flex flex-col shadow-sm shrink-0 h-screen z-20 transition-all">
        <div class="p-5 flex items-center gap-4 border-b border-slate-100">
            <img src="{{ asset('images/serdos-logo.svg') }}" alt="Logo SERDOS" class="w-12 h-12 object-contain shrink-0">
            <div>
                <h1 class="font-bold text-slate-800 leading-tight text-base">SERDOS<br>Management</h1>
            </div>
        </div>
        <nav class="flex-1 p-3 space-y-2 overflow-y-auto custom-scrollbar">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dasbor
            </a>
            <!-- Menu Aktif (Manajemen Dosen) -->
            <a href="{{ route('admin.dosen.index') }}" class="flex items-center gap-3 px-4 py-2.5 bg-[#eaf4fc] text-[#1e588f] rounded-lg font-semibold text-sm">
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

    <!-- Topbar & Main Content wrapped in Alpine.js component -->
    <main class="flex-1 flex flex-col min-w-0 h-screen" x-data="dosenManager()">
        
        <!-- Topbar -->
        <x-topbar />

        <!-- Pesan Sukses/Error -->
        @if(session('success'))
            <div class="mx-6 mt-4 p-4 bg-emerald-50 text-emerald-700 rounded-md border border-emerald-200 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mx-6 mt-4 p-4 bg-red-50 text-red-700 rounded-md border border-red-200 text-sm font-medium">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Area Grid (Tabel Full Width) -->
        <div class="flex-1 overflow-y-auto p-6 custom-scrollbar">
            
            <!-- Panel Tabel Data (Full Width) -->
            <div class="w-full bg-white shadow-sm rounded-xl flex flex-col border border-slate-200 overflow-hidden">
                <!-- Header Panel Kiri -->
                <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4 bg-white z-20">
                    <div class="flex items-center gap-4">
                        <h2 class="font-bold text-[#1e588f]">Data Dosen <span class="text-slate-400 text-sm font-normal">({{ $dosens->total() }} record)</span></h2>
                        <button @click="showHistory = true" type="button" class="text-xs text-sky-600 hover:underline focus:outline-none">History Perubahan</button>
                    </div>
                    <div class="flex items-center gap-3">
                        <!-- Form Import -->
                        <form action="{{ route('admin.dosen.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <input type="file" name="file" accept=".xlsx, .xls, .csv" required class="text-[10px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#dcfce7] file:text-[#166534] hover:file:bg-[#bbf7d0]">
                            <button type="submit" :disabled="submitting" class="px-3 py-1.5 bg-[#dcfce7] text-[#166534] font-bold text-xs border border-[#bbf7d0] rounded shadow-sm hover:bg-[#bbf7d0] transition-colors">
                                <span x-show="!submitting">Impor</span>
                                <span x-show="submitting" style="display:none;">...</span>
                            </button>
                        </form>

                        <!-- Pencarian -->
                        <form method="GET" action="{{ route('admin.dosen.index') }}" class="relative w-full sm:w-48">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari dosen..." class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-sky-500">
                            <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </form>
                    </div>
                </div>

                <!-- Area Tabel -->
                <div class="overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse text-[11px] leading-tight">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr class="text-slate-600">
                                <th class="p-2 font-semibold w-12 text-center whitespace-nowrap">Aksi</th>
                                <th class="p-2 font-semibold w-20 whitespace-nowrap">NIDN</th>
                                <th class="p-2 font-semibold max-w-[120px] whitespace-nowrap">Nama Dosen</th>
                                <th class="p-2 font-semibold max-w-[120px] whitespace-nowrap">PTS</th>
                                <th class="p-2 font-semibold w-12 text-center whitespace-nowrap">Gol</th>
                                <th class="p-2 font-semibold w-12 text-center whitespace-nowrap">MK</th>
                                <th class="p-2 font-semibold whitespace-nowrap">Bank</th>
                                <th class="p-2 font-semibold whitespace-nowrap">No. HP</th>
                                <th class="p-2 font-semibold whitespace-nowrap">Tgl Serdos</th>
                                <th class="p-2 font-semibold whitespace-nowrap">Tunjangan</th>
                                <th class="p-2 font-semibold whitespace-nowrap">Serdos</th>
                                <th class="p-2 font-semibold text-center whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($dosens as $dosen)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="p-2 px-3 flex items-center justify-center gap-3 whitespace-nowrap">
                                        @if($dosen->status_verifikasi !== 'pengajuan_hapus')
                                            <!-- Tombol Edit -->
                                            <button @click="editData({{ $dosen->toJson() }})" type="button" class="text-sky-600 hover:text-sky-800" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            
                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('admin.dosen.destroy', $dosen->nidn) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="button" class="text-red-500 hover:text-red-700 btn-delete-dosen" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-slate-400 text-[10px] italic">Terkunci</span>
                                        @endif
                                    </td>
                                    <td class="p-1.5 px-2 font-bold text-slate-800 whitespace-nowrap">{{ $dosen->nidn }}</td>
                                    <td class="p-1.5 px-2 font-medium text-slate-800 max-w-[120px] whitespace-normal break-words">{{ $dosen->nama_penerima }}</td>
                                    <td class="p-1.5 px-2 text-slate-600 max-w-[120px] whitespace-normal break-words">{{ $dosen->institusi->nama_pts ?? '—' }}</td>
                                    <td class="p-1.5 px-2 text-slate-600 text-center whitespace-nowrap">{{ $dosen->kdgol }}</td>
                                    <td class="p-1.5 px-2 text-slate-600 text-center whitespace-nowrap">{{ $dosen->mkgolthn ?? '0' }}</td>
                                    <td class="p-1.5 px-2 text-slate-600 whitespace-nowrap">{{ $dosen->rekening->nama_bank ?? '—' }}</td>
                                    <td class="p-1.5 px-2 text-slate-600 whitespace-nowrap">{{ $dosen->nomor_hp ?? '—' }}</td>
                                    <td class="p-1.5 px-2 text-slate-600 whitespace-nowrap">{{ $dosen->tanggal_serdos ? \Carbon\Carbon::parse($dosen->tanggal_serdos)->format('d M Y') : '—' }}</td>
                                    <td class="p-1.5 px-2 text-slate-800 font-semibold whitespace-nowrap">Rp {{ number_format($dosen->transaksi_sum_nilai_bruto, 0, ',', '.') }}</td>
                                    <td class="p-1.5 px-2 text-slate-600 text-center whitespace-nowrap">
                                        @if($dosen->sertifikasi_count > 0)
                                            <span class="px-1.5 py-0.5 bg-sky-100 text-sky-700 rounded text-[10px] font-bold">Ya</span>
                                        @else
                                            <span class="px-1.5 py-0.5 bg-slate-100 text-slate-500 rounded text-[10px]">Tdk</span>
                                        @endif
                                    </td>
                                    <td class="p-1.5 px-2 text-center whitespace-nowrap relative group">
                                        @if($dosen->status_verifikasi == 'disetujui')
                                            <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-md text-[10px] font-bold">Disetujui</span>
                                        @elseif($dosen->status_verifikasi == 'menunggu')
                                            <span class="px-2 py-1 bg-amber-100 text-amber-700 rounded-md text-[10px] font-bold">Menunggu</span>
                                        @elseif($dosen->status_verifikasi == 'revisi')
                                            <span class="px-2 py-1 bg-orange-100 text-orange-700 rounded-md text-[10px] font-bold cursor-help">Revisi</span>
                                            @if($dosen->catatan_verifikator)
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block w-48 p-2 bg-slate-800 text-white text-xs rounded shadow-lg z-10 whitespace-normal">
                                                    <div class="font-semibold mb-1 text-orange-300">Catatan Revisi:</div>
                                                    {{ $dosen->catatan_verifikator }}
                                                    <div class="absolute top-full left-1/2 -translate-x-1/2 border-4 border-transparent border-t-slate-800"></div>
                                                </div>
                                            @endif
                                        @elseif($dosen->status_verifikasi == 'ditolak')
                                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-md text-[10px] font-bold cursor-help">Ditolak</span>
                                            @if($dosen->catatan_verifikator)
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block w-48 p-2 bg-slate-800 text-white text-xs rounded shadow-lg z-10 whitespace-normal">
                                                    <div class="font-semibold mb-1 text-red-300">Alasan Ditolak:</div>
                                                    {{ $dosen->catatan_verifikator }}
                                                    <div class="absolute top-full left-1/2 -translate-x-1/2 border-4 border-transparent border-t-slate-800"></div>
                                                </div>
                                            @endif
                                        @elseif($dosen->status_verifikasi == 'pengajuan_hapus')
                                            <span class="px-2 py-1 bg-slate-200 text-slate-700 rounded-md text-[10px] font-bold cursor-help">Mng Hapus</span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover:block w-48 p-2 bg-slate-800 text-white text-xs rounded shadow-lg z-10 whitespace-normal">
                                                <div class="font-semibold mb-1 text-slate-300">Pengajuan Hapus:</div>
                                                Menunggu persetujuan Verifikator untuk dihapus permanen.
                                                <div class="absolute top-full left-1/2 -translate-x-1/2 border-4 border-transparent border-t-slate-800"></div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-8 text-center text-slate-400">Tidak ada data ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer Panel Kiri -->
                <div class="p-4 border-t border-slate-100 flex items-center justify-between bg-slate-50 gap-4 overflow-x-auto custom-scrollbar">
                    <div class="shrink-0">{{ $dosens->onEachSide(1)->links('pagination::tailwind') }}</div>
                    <button type="button" @click="resetForm()" class="px-5 py-2 bg-[#d1efdb] text-[#2c7a4b] font-semibold text-sm border border-[#a3d9b8] rounded-md shadow-sm hover:bg-[#c0e6ce] shrink-0 whitespace-nowrap">
                        + TAMBAHKAN
                    </button>
                </div>
            </div>
        </div>

        <!-- Popup Form Tambah/Edit Dosen -->
        <div x-show="showFormModal" style="display: none;" class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                
                <!-- Background overlay, show/hide based on modal state. -->
                <div x-show="showFormModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0" 
                     class="fixed inset-0 transition-opacity bg-slate-900/50 backdrop-blur-sm" 
                     @click="showFormModal = false"
                     aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal panel -->
                <div x-show="showFormModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="inline-block px-0 pt-0 pb-0 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-xl w-full border border-slate-100 relative">
                    
                    <!-- Header Modal Form -->
                    <div class="p-4 border-b border-slate-100 bg-[#f8fafc] flex justify-between items-center">
                        <h2 class="font-bold text-slate-800 text-sm" x-text="mode === 'create' ? 'TAMBAH DOSEN BARU' : 'EDIT DOSEN SELEKSI'"></h2>
                        <button type="button" @click="showFormModal = false" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded hover:bg-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Form Element -->
                    <form :action="mode === 'create' ? '{{ route('admin.dosen.store') }}' : '/admin/dosen/' + form.nidn_old" method="POST" class="p-5 flex flex-col gap-5 max-h-[75vh] overflow-y-auto custom-scrollbar">
                        @csrf
                        <!-- Hidden method untuk update -->
                        <template x-if="mode === 'edit'">
                            <input type="hidden" name="_method" value="PATCH">
                        </template>
                        <input type="hidden" name="nidn_old" x-model="form.nidn_old">

                        <!-- 1. Informasi Pribadi -->
                        <fieldset class="border border-[#c4dbef] rounded-md p-4 bg-[#fcfdfef0]">
                            <legend class="px-2 text-xs font-bold text-[#1e588f] uppercase">Informasi Pribadi</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">NIDN <span class="text-red-500">*</span></label>
                                    <input type="text" name="nidn" x-model="form.nidn" :readonly="mode === 'edit'" :class="mode === 'edit' ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-white'" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_penerima" x-model="form.nama_penerima" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">NIK / No. KK</label>
                                    <input type="text" name="nik" x-model="form.nik" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" x-model="form.tempat_lahir" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" x-model="form.tanggal_lahir" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                    </div>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Alamat Lengkap</label>
                                    <input type="text" name="alamat" x-model="form.alamat" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kode Pos</label>
                                    <input type="text" name="kode_pos" x-model="form.kode_pos" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nomor HP</label>
                                    <input type="text" name="nomor_hp" x-model="form.nomor_hp" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                            </div>
                        </fieldset>

                        <!-- 2. Informasi Pekerjaan & Gaji -->
                        <fieldset class="border border-[#c4dbef] rounded-md p-4 bg-[#fcfdfef0]">
                            <legend class="px-2 text-xs font-bold text-[#1e588f] uppercase">Informasi Pekerjaan & Gaji</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pilih PTS <span class="text-red-500">*</span></label>
                                    <select name="id_pts" x-model="form.id_pts" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                        <option value="">Pilih Institusi</option>
                                        @foreach($institusi as $inst)
                                            <option value="{{ $inst->id_pts }}">{{ $inst->nama_pts }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">NPWP</label>
                                    <input type="text" name="npwp" x-model="form.npwp" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Golongan</label>
                                        <input type="number" name="kdgol" x-model="form.kdgol" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Masa Kerja (Thn)</label>
                                        <input type="number" name="mkgolthn" x-model="form.mkgolthn" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tahun Gapok</label>
                                    <input type="text" name="tahun_gapok" x-model="form.tahun_gapok" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Gaji Pokok</label>
                                    <input type="number" name="gaji_pokok" x-model="form.gaji_pokok" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tj. Struk/Fung</label>
                                    <input type="text" name="tunjangan_struk_fung" x-model="form.tunjangan_struk_fung" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                            </div>
                        </fieldset>

                        <!-- 3. Informasi Sertifikasi -->
                        <fieldset class="border border-[#c4dbef] rounded-md p-4 bg-[#fcfdfef0]">
                            <legend class="px-2 text-xs font-bold text-[#1e588f] uppercase">Informasi Sertifikasi</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">No. Peserta / Sertifikat</label>
                                    <input type="text" name="nomor_sertifikat" x-model="form.nomor_sertifikat" placeholder="Boleh dikosongkan" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Serdos</label>
                                    <input type="date" name="tanggal_serdos" x-model="form.tanggal_serdos" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tahun Serdos</label>
                                    <input type="number" name="tahun_sertifikasi" x-model="form.tahun_sertifikasi" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tunjangan (Opsional)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-2.5 pointer-events-none">
                                            <span class="text-xs text-slate-500 font-semibold">Rp</span>
                                        </div>
                                        <input type="number" name="tunjangan" x-model="form.tunjangan" placeholder="0" class="w-full pl-8 pr-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                    </div>
                                </div>
                                <div class="flex items-end pb-1.5 sm:col-span-2 mt-1">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="is_kehormatan" x-model="form.is_kehormatan" value="1" class="w-4 h-4 text-[#1e588f] bg-slate-100 border-slate-300 rounded focus:ring-[#1e588f]">
                                        <span class="text-[11px] font-bold text-slate-700">Tunjangan Kehormatan (TKGB)</span>
                                    </label>
                                </div>
                            </div>
                        </fieldset>

                        <!-- 4. Informasi Rekening -->
                        <fieldset class="border border-[#c4dbef] rounded-md p-4 bg-[#fcfdfef0]">
                            <legend class="px-2 text-xs font-bold text-[#1e588f] uppercase">Informasi Rekening</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Bank</label>
                                    <input type="text" name="nama_bank" x-model="form.nama_bank" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nomor Rekening</label>
                                    <input type="text" name="nomor_rekening" x-model="form.nomor_rekening" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Rekening</label>
                                    <input type="text" name="nama_rekening_bank" x-model="form.nama_rekening_bank" class="w-full px-2.5 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-[#1e588f] focus:outline-none bg-white">
                                </div>
                            </div>
                        </fieldset>

                        <!-- Area Tombol Form -->
                        <div class="pt-4 border-t border-slate-100 flex gap-2 justify-end">
                            <button type="button" @click="showFormModal = false" class="px-4 py-2 bg-white text-slate-700 font-semibold text-xs border border-slate-300 rounded hover:bg-slate-50 transition-colors">
                                BATAL
                            </button>
                            <button type="submit" class="px-4 py-2 bg-[#1e588f] text-white font-semibold text-xs rounded shadow-sm hover:bg-[#15416c] transition-colors">
                                SIMPAN
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Popup Histori Perubahan -->
        <div x-show="showHistory" style="display: none;" class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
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
                     class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6 border border-slate-100">
                    
                    <div class="flex justify-between items-center border-b border-slate-100 pb-4 mb-4">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2" id="modal-title">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Histori Perubahan Form
                        </h3>
                        <button @click="showHistory = false" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded hover:bg-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="space-y-4 max-h-[60vh] overflow-y-auto custom-scrollbar pr-2">
                        @forelse($logs as $log)
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full bg-sky-100 text-[#1e588f] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </div>
                                @if(!$loop->last)
                                <div class="h-full w-px bg-slate-200 my-2"></div>
                                @endif
                            </div>
                            <div class="pb-4 flex-1">
                                <p class="text-sm font-semibold text-slate-800">
                                    Data Dosen "{{ $log->new_data['nama_penerima'] ?? 'Tidak diketahui' }}" (NIDN: {{ $log->dosen_nidn }}) diperbarui
                                </p>
                                <p class="text-xs text-slate-500 mt-1">Oleh {{ $log->user->nama ?? 'Sistem' }} - {{ $log->created_at->format('d M Y H:i') }}</p>
                                
                                <!-- Detail Perbandingan -->
                                <div class="mt-3 bg-white border border-slate-200 rounded-lg overflow-hidden">
                                    <div class="px-4 py-2 bg-slate-50 border-b border-slate-200">
                                        <p class="font-semibold text-xs text-slate-700">Detail Perubahan Data:</p>
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        @php
                                            $old = is_array($log->old_data) ? $log->old_data : json_decode($log->old_data ?? '{}', true);
                                            $new = is_array($log->new_data) ? $log->new_data : json_decode($log->new_data ?? '{}', true);
                                            $changes = [];

                                            $labels = [
                                                'nidn' => 'NIDN',
                                                'nama_penerima' => 'Nama Dosen',
                                                'npwp' => 'NPWP',
                                                'id_pts' => 'ID PTS',
                                                'kdgol' => 'Kode Golongan',
                                                'mkgolthn' => 'Masa Kerja Golongan (Thn)',
                                                'rekening.nama_bank' => 'Nama Bank',
                                                'rekening.nomor_rekening' => 'No. Rekening',
                                                'rekening.nama_rekening' => 'Nama Pemilik Rekening',
                                                'sertifikasi.nomor_sertifikat' => 'No. Sertifikat',
                                                'sertifikasi.tahun_sertifikasi' => 'Tahun Sertifikasi'
                                            ];

                                            $flatten = function($array, $prefix = '') use (&$flatten) {
                                                $result = [];
                                                if(!is_array($array)) return $result;
                                                foreach ($array as $key => $value) {
                                                    if (is_array($value)) {
                                                        $result = array_merge($result, $flatten($value, $prefix . $key . '.'));
                                                    } else {
                                                        $result[$prefix . $key] = $value;
                                                    }
                                                }
                                                return $result;
                                            };
                                            
                                            $flatOld = $flatten($old);
                                            $flatNew = $flatten($new);
                                            
                                            foreach ($flatNew as $key => $val) {
                                                $oldVal = $flatOld[$key] ?? null;
                                                if ((string)$oldVal !== (string)$val) {
                                                    $changes[$key] = [
                                                        'old' => $oldVal,
                                                        'new' => $val,
                                                        'label' => $labels[$key] ?? ucwords(str_replace('_', ' ', str_replace('.', ' - ', $key)))
                                                    ];
                                                }
                                            }
                                        @endphp

                                        @forelse($changes as $key => $change)
                                        <div class="px-4 py-3 flex items-start gap-3 hover:bg-slate-50 transition-colors">
                                            <div class="w-1/3 text-xs font-medium text-slate-600 pt-0.5">
                                                {{ $change['label'] }}
                                            </div>
                                            <div class="w-2/3 flex flex-col gap-1 text-xs">
                                                @if($change['old'])
                                                <div class="flex items-center gap-2 text-slate-500 line-through">
                                                    <span class="inline-block w-4 h-4 bg-red-100 text-red-500 rounded text-center leading-4 font-bold text-[10px]">-</span>
                                                    {{ $change['old'] }}
                                                </div>
                                                @else
                                                <div class="flex items-center gap-2 text-slate-400 italic">
                                                    <span class="inline-block w-4 h-4 bg-slate-100 rounded text-center leading-4 font-bold text-[10px]">-</span>
                                                    (Kosong)
                                                </div>
                                                @endif
                                                
                                                <div class="flex items-center gap-2 text-emerald-700 font-medium">
                                                    <span class="inline-block w-4 h-4 bg-emerald-100 text-emerald-600 rounded text-center leading-4 font-bold text-[10px]">+</span>
                                                    {{ $change['new'] ?? '(Dikosongkan)' }}
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                        <div class="px-4 py-3 text-xs text-slate-500 italic text-center">
                                            Data disimpan tanpa ada perubahan nilai.
                                        </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Menunggu Input Data Baru</p>
                                <p class="text-xs text-slate-500 mt-1">Belum ada histori perubahan.</p>
                            </div>
                        </div>
                        @endforelse
                    </div>

                    <div class="mt-6 sm:flex sm:flex-row-reverse gap-3">
                        <button type="button" @click="showHistory = false" class="w-full inline-flex justify-center rounded-md border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1e588f] sm:w-auto sm:text-sm">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Script Alpine.js Component -->
    <script>
        function dosenManager() {
            return {
                mode: 'create', // 'create' atau 'edit'
                showHistory: false, // state untuk modal histori
                showFormModal: false, // state untuk modal form
                form: {
                    nidn_old: '', nidn: '', nama_penerima: '', npwp: '', id_pts: '', kdgol: '', mkgolthn: '',
                    nomor_sertifikat: '', tahun_sertifikasi: '',
                    nama_bank: '', nomor_rekening: '', nama_rekening_bank: '',
                    nik: '', tempat_lahir: '', tanggal_lahir: '', alamat: '', kode_pos: '', nomor_hp: '',
                    tahun_gapok: '', gaji_pokok: '', tunjangan_struk_fung: '', tanggal_serdos: '', is_kehormatan: false
                },
                
                // Fungsi dipanggil saat tombol Edit di tabel diklik
                editData(dosen) {
                    this.mode = 'edit';
                    
                    // Ambil data dari relasi (hindari error null)
                    let sertifikasi = dosen.sertifikasi && dosen.sertifikasi.length > 0 ? dosen.sertifikasi[0] : {};
                    let rekening = dosen.rekening || {};

                    this.form = {
                        nidn_old: dosen.nidn,
                        nidn: dosen.nidn,
                        nama_penerima: dosen.nama_penerima,
                        npwp: dosen.npwp,
                        id_pts: dosen.id_pts,
                        kdgol: dosen.kdgol,
                        mkgolthn: dosen.mkgolthn,
                        nik: dosen.nik || '',
                        tempat_lahir: dosen.tempat_lahir || '',
                        tanggal_lahir: dosen.tanggal_lahir ? dosen.tanggal_lahir.substring(0, 10) : '',
                        alamat: dosen.alamat || '',
                        kode_pos: dosen.kode_pos || '',
                        nomor_hp: dosen.nomor_hp || '',
                        tahun_gapok: dosen.tahun_gapok || '',
                        gaji_pokok: dosen.gaji_pokok || '',
                        tunjangan_struk_fung: dosen.tunjangan_struk_fung || '',
                        tanggal_serdos: dosen.tanggal_serdos ? dosen.tanggal_serdos.substring(0, 10) : '',
                        is_kehormatan: (dosen.is_kehormatan == 1) ? true : false,
                        
                        // Data relasi
                        nomor_sertifikat: sertifikasi.nomor_sertifikat || '',
                        tahun_sertifikasi: sertifikasi.tahun_sertifikasi || '',
                        
                        nama_bank: rekening.nama_bank || '',
                        nomor_rekening: rekening.nomor_rekening || '',
                        nama_rekening_bank: rekening.nama_rekening || ''
                    };
                    
                    this.showFormModal = true;
                },
                
                // Reset form ke mode tambah
                resetForm() {
                    this.mode = 'create';
                    this.form = {
                        nidn_old: '', nidn: '', nama_penerima: '', npwp: '', id_pts: '', kdgol: '', mkgolthn: '',
                        nomor_sertifikat: '', tahun_sertifikasi: '',
                        nama_bank: '', nomor_rekening: '', nama_rekening_bank: '',
                        nik: '', tempat_lahir: '', tanggal_lahir: '', alamat: '', kode_pos: '', nomor_hp: '',
                        tahun_gapok: '', gaji_pokok: '', tunjangan_struk_fung: '', tanggal_serdos: '', is_kehormatan: false
                    };
                    
                    this.showFormModal = true;
                }
            }
        }
    </script>
    <!-- SweetAlert2 Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.btn-delete-dosen');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const form = this.closest('form');
                    Swal.fire({
                        title: 'Konfirmasi Pengajuan Hapus',
                        text: 'Apakah Anda yakin ingin mengajukan penghapusan data dosen ini? Data tidak akan langsung terhapus hingga Verifikator menyetujuinya.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#94a3b8',
                        confirmButtonText: 'Ya, Ajukan Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
