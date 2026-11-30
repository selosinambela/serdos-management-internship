<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - SIM Pencairan Dana Dosen Yayasan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#dce6f2] flex items-center justify-center min-h-screen text-slate-700 antialiased selection:bg-sky-200 selection:text-sky-900">

    <!-- Decorative Blobs -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-sky-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse"></div>
        <div class="absolute top-40 -left-40 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="w-full max-w-md p-4 sm:p-6">
        <!-- Card Container -->
        <div class="bg-white/90 backdrop-blur-xl border border-white/20 shadow-2xl rounded-[2rem] overflow-hidden p-6 sm:p-8 flex flex-col justify-center">
            
            <!-- Branding -->
            <div class="flex flex-col items-center justify-center mb-6 relative">
                <div class="w-20 h-20 mb-4">
                    <img src="{{ asset('images/serdos-logo.svg') }}" alt="Logo SERDOS" class="w-full h-full object-contain filter drop-shadow-md">
                </div>
                <h1 class="text-xl font-bold text-slate-800 tracking-tight text-center leading-tight">Lupa Kata Sandi</h1>
                <p class="text-sm text-slate-500 mt-1 text-center">SERDOS Management</p>
            </div>

            <!-- Description -->
            <div class="mb-6 text-sm text-slate-600 text-center leading-relaxed">
                Lupa kata sandi Anda? Tidak masalah. Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mereset kata sandi Anda.
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-3">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('status') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/50 focus:border-sky-500 transition-shadow" 
                            placeholder="admin@example.test">
                    </div>
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button & Back to login -->
                <div class="pt-3 flex flex-col gap-3">
                    <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-semibold text-white bg-slate-800 hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 transition-colors">
                        Kirim Link Reset Password
                    </button>
                    
                    <a href="{{ route('login') }}" class="text-center text-sm font-semibold text-slate-600 hover:text-slate-800 transition-colors mt-2">
                        &larr; Kembali ke Halaman Login
                    </a>
                </div>
            </form>
            
        </div>
        
        <div class="mt-6 text-center">
            <p class="text-[11px] text-slate-500 leading-relaxed drop-shadow-sm">
                &copy; {{ date('Y') }} Proyek Praktik Kerja Lapangan.<br>SERDOS Management.
            </p>
        </div>
    </div>
</body>
</html>
