<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Nexora Store POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4 sm:p-6">

    <!-- Container Utama Split-Screen -->
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl shadow-blue-950/10 overflow-hidden grid grid-cols-1 lg:grid-cols-12 border border-slate-100">

        <!-- SISI KIRI: BRANDING NEXORA STORE & AKSEN BIRU -->
        <div class="lg:col-span-5 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-900 p-8 sm:p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <!-- Dekorasi Lingkaran Cahaya Halus -->
            <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-400/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-72 h-72 bg-cyan-400/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Logo NX + Nama Brand -->
            <div class="relative z-10 flex items-center space-x-3.5">
                <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center shadow-lg">
                    <span class="text-xl font-extrabold tracking-tighter text-white">NX</span>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight leading-none">Nexora Store</h1>
                    <span class="text-xs text-blue-200 font-medium tracking-wider uppercase">Point of Sale System</span>
                </div>
            </div>

            <!-- Copywriting Tengah -->
            <div class="relative z-10 my-12 lg:my-0">
                <span class="inline-block px-3 py-1 rounded-full bg-blue-500/30 border border-blue-400/30 text-xs font-semibold text-blue-100 mb-4">
                    Smart Retail Management
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight mb-4">
                    Kelola Kasir & Stok Lebih Cepat.
                </h2>
                <p class="text-sm text-blue-100/90 leading-relaxed">
                    Sistem kasir terintegrasi dengan katalog 6 departemen, pemantauan stok real-time, dan laporan penjualan akurat.
                </p>
            </div>

            <!-- Highlight Fitur Bawah -->
            <div class="relative z-10 pt-6 border-t border-white/15 flex items-center justify-between text-xs text-blue-100">
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                    <span>Sistem Aktif & Terenkripsi</span>
                </div>
                <span class="font-semibold text-white/80">v2.0 POS</span>
            </div>
        </div>

        <!-- SISI KANAN: FORM LOGIN -->
        <div class="lg:col-span-7 p-8 sm:p-12 lg:p-14 flex flex-col justify-center bg-white">
            <div class="max-w-md w-full mx-auto">
                <!-- Header Form -->
                <div class="mb-8">
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">
                        Selamat Datang Kembali
                    </h3>
                    <p class="text-sm text-slate-500 mt-1.5">
                        Masuk menggunakan akun <span class="font-semibold text-blue-600">Owner / Admin</span> atau <span class="font-semibold text-blue-600">Kasir</span> Anda.
                    </p>
                </div>

                <!-- Alert Status Session -->
                @if (session('status'))
                    <div class="mb-5 p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-sm text-blue-700 font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Alert Error Validasi -->
                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-sm text-red-600">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <input id="email" 
                                   type="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="username"
                                   placeholder="contoh: owner@pos.com"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/60 text-slate-800 text-sm font-medium focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition">
                        </div>
                    </div>

                    <!-- Input Password + Toggle Lihat Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                                Kata Sandi
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input id="password" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   autocomplete="current-password"
                                   placeholder="••••••••••••"
                                   class="w-full pl-11 pr-11 py-3 rounded-xl border border-slate-200 bg-slate-50/60 text-slate-800 text-sm font-medium focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 outline-none transition">
                            
                            <!-- Tombol Mata (Show/Hide Password) -->
                            <button type="button" 
                                    onclick="togglePassword()" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-blue-600 transition">
                                <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                            <input id="remember_me" 
                                   type="checkbox" 
                                   name="remember" 
                                   class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-slate-600">Ingat sesi login saya</span>
                        </label>
                    </div>

                    <!-- Tombol Submit Biru -->
                    <button type="submit" 
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-600/25 hover:shadow-blue-600/40 active:scale-[0.99] transition duration-150 flex items-center justify-center space-x-2">
                        <span>Masuk ke Sistem</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </form>

                <!-- Footer Hak Cipta -->
                <p class="mt-8 text-center text-xs text-slate-400">
                    &copy; {{ date('Y') }} <span class="font-semibold text-slate-500">Nexora Store</span>. Seluruh hak cipta dilindungi.
                </p>
            </div>
        </div>

    </div>

    <script>
        function togglePassword() {
            const pwdInput = document.getElementById('password');
            pwdInput.type = pwdInput.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>