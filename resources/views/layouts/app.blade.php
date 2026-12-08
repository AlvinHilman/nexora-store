<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aplikasi Kasir')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen">
        <!-- Navbar Sederhana -->
        <nav class="bg-indigo-600 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5">
    <span class="w-8 h-8 rounded-lg bg-white/15 border border-white/25 flex items-center justify-center font-extrabold text-sm tracking-tighter text-white">
        NX
    </span>
    <span class="text-lg font-bold tracking-tight text-white">Nexora Store</span>
</a>

        <div class="flex items-center space-x-6 text-sm font-medium">
            @auth
                @if(Auth::user()->role === 'kasir')
                    <a href="{{ route('kasir.index') }}" class="hover:text-indigo-200 transition">
                        Transaksi Kasir
                    </a>
                    <a href="{{ route('kasir.riwayat') }}" class="hover:text-indigo-200 transition">
                        Riwayat Transaksi
                    </a>
                @endif

@if(Auth::user()->role === 'admin')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-200 transition">Dashboard</a>
    <a href="{{ route('barang.index') }}" class="hover:text-indigo-200 transition">Data Barang</a>
    <a href="{{ route('kasir.riwayat') }}" class="hover:text-indigo-200 transition">Riwayat Transaksi</a>
    <a href="{{ route('users.index') }}" class="hover:text-indigo-200 transition">Pengguna</a>
@endif

                <!-- Tombol Logout -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-indigo-800 hover:bg-indigo-900 px-3 py-1 rounded text-xs transition">
                        Logout ({{ Auth::user()->name }})
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>

        <!-- Page Content / Tempat Section Masuk -->
        <main class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @yield('content')
            </div>
        </main>
    </div>
    <!-- jQuery 3.7.1 CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- Setup Global Header CSRF untuk semua request jQuery AJAX -->
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    <!-- Tempat masuknya script JS/jQuery khusus masing-masing halaman -->
    @stack('scripts')
</body>
</html>