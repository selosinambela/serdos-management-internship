<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Verifikator SERDOS</title>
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
            <a href="{{ route('verifikator.verifikasi.riwayat') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-lg font-semibold text-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Riwayat Verifikasi
            </a>
            <!-- Menu Aktif: Pengaturan -->
            <a href="{{ route('verifikator.pengaturan.index') }}" class="flex items-center gap-3 px-4 py-3 bg-[#eaf4fc] text-[#1e588f] rounded-lg font-semibold text-sm transition-colors">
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
        <div class="flex-1 overflow-y-auto custom-scrollbar px-6 pb-6 pt-6">
            
            <!-- Judul Halaman -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-slate-800">Pengaturan Akun</h2>
                <p class="text-sm text-slate-500 mt-1">Kelola informasi profil dan kata sandi Anda</p>
            </div>

            <!-- Pesan Sukses -->
            @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-md border border-emerald-200">
                {{ session('success') }}
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Form Ubah Password -->
                <div class="bg-white shadow-sm rounded-xl border border-slate-100 p-6">
                    <h3 class="font-bold text-[#1e588f] text-sm mb-4 border-b border-slate-100 pb-2">Ubah Kata Sandi</h3>
                    <form action="/password" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        @if (session('status') === 'password-updated')
                            <div class="p-3 bg-emerald-50 text-emerald-700 rounded-md border border-emerald-200 text-sm mb-4">
                                Kata sandi berhasil diperbarui.
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="w-full px-3 py-2 border @error('current_password', 'updatePassword') border-red-400 @else border-slate-300 @enderror rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white" placeholder="Masukkan kata sandi saat ini">
                            @error('current_password', 'updatePassword') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Baru</label>
                            <input type="password" name="password" class="w-full px-3 py-2 border @error('password', 'updatePassword') border-red-400 @else border-slate-300 @enderror rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white" placeholder="Masukkan kata sandi baru">
                            @error('password', 'updatePassword') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="w-full px-3 py-2 border @error('password_confirmation', 'updatePassword') border-red-400 @else border-slate-300 @enderror rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white" placeholder="Ulangi kata sandi baru">
                            @error('password_confirmation', 'updatePassword') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="px-5 py-2 bg-[#1e588f] text-white font-semibold text-xs border border-[#1e588f] rounded hover:bg-[#15416c] transition-colors">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Form Ubah Profil (Mockup) -->
                <div class="bg-white shadow-sm rounded-xl border border-slate-100 p-6">
                    <h3 class="font-bold text-[#1e588f] text-sm mb-4 border-b border-slate-100 pb-2">Informasi Profil</h3>
                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        
                        @if (session('status') === 'profile-updated')
                            <div class="p-3 bg-emerald-50 text-emerald-700 rounded-md border border-emerald-200 text-sm">
                                Profil berhasil diperbarui.
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ old('nama', auth()->user()->nama) }}" class="w-full px-3 py-2 border @error('nama') border-red-400 @else border-slate-300 @enderror rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white">
                            @error('nama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="w-full px-3 py-2 border @error('email') border-red-400 @else border-slate-300 @enderror rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-sky-500 bg-white">
                            @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="px-5 py-2 bg-slate-100 text-slate-600 font-semibold text-xs border border-slate-300 rounded hover:bg-slate-200 transition-colors">
                                Perbarui Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>

</body>
</html>
