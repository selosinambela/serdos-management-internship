<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIM Pencairan Dana Dosen Yayasan</title>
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

    <div class="w-full max-w-3xl p-4 sm:p-6">
        <!-- Card Container -->
        <div class="bg-white/90 backdrop-blur-xl border border-white/20 shadow-2xl rounded-[2rem] overflow-hidden flex flex-col md:flex-row transition-all duration-300">
            
            <!-- Left Side: Branding -->
            <div class="w-full md:w-5/12 bg-slate-50/50 p-8 flex flex-col items-center justify-center border-b md:border-b-0 md:border-r border-slate-100/80 relative overflow-hidden">
                <div class="mx-auto w-24 h-24 mb-5 relative z-10">
                    <img src="{{ asset('images/serdos-logo.svg') }}" alt="Logo SERDOS" class="w-full h-full object-contain filter drop-shadow-md transition-transform duration-300 hover:scale-105">
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight text-center leading-tight relative z-10">Portal Tunjangan<br>Dosen</h1>
                <p class="text-sm text-slate-500 mt-2 text-center relative z-10">SERDOS Management</p>
                
                <!-- Ornamen kiri -->
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-sky-100 rounded-full mix-blend-multiply opacity-50"></div>
            </div>

            <!-- Right Side: Form -->
            <div class="w-full md:w-7/12 p-6 sm:p-8 flex flex-col justify-center">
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
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/50 focus:border-sky-500 transition-shadow" 
                                placeholder="admin@example.test">
                        </div>
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="mb-1">
                            <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/50 focus:border-sky-500 transition-shadow" 
                                placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center pt-1">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-sky-600 bg-slate-50 border-slate-300 rounded focus:ring-sky-500 focus:ring-2 accent-sky-500 cursor-pointer">
                        <label for="remember_me" class="ml-2 block text-sm text-slate-600 cursor-pointer">
                            Ingat saya di peramban ini
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-semibold text-white bg-slate-800 hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 transition-colors mb-4">
                            Masuk ke Sistem
                        </button>
                        
                        @if (Route::has('register'))
                            <p class="text-center text-sm text-slate-600">
                                Belum punya akun? 
                                <a href="{{ route('register') }}" class="font-semibold text-sky-600 hover:text-sky-700 transition-colors">
                                    Daftar di sini
                                </a>
                            </p>
                        @endif
                    </div>
                </form>
                
                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        &copy; {{ date('Y') }} Proyek Praktik Kerja Lapangan.<br>SERDOS Management.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
