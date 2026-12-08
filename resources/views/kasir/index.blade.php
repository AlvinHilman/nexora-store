@extends('layouts.app')

@section('title', 'Transaksi Kasir — Nexora Store')

@section('content')

<!-- Alert Notifikasi Error / Sukses / Validasi -->
@if(session('error'))
    <div class="mb-4 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-xl text-sm font-medium">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="mb-4 bg-emerald-50 border border-emerald-300 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-4 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-xl text-sm">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- BAGIAN KIRI: DAFTAR BARANG (2 Kolom) -->
    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-slate-800">Pilih Barang</h2>
            <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                Kasir: {{ auth()->user()->name }}
            </span>
        </div>

        <!-- Form Search & Filter 3 Tingkat (Departemen -> Kategori -> Sub-Kategori) -->
        <form action="{{ route('kasir.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Cari nama atau kode barang..." 
                   class="sm:col-span-2 border border-slate-200 rounded-lg px-3.5 py-2 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">

            <select name="departemen" 
                    onchange="this.form.kategori.value=''; this.form.sub_kategori.value=''; this.form.submit()" 
                    class="border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
                <option value="">Semua Departemen</option>
                @foreach(array_keys($katalog) as $dept)
                    <option value="{{ $dept }}" {{ request('departemen') == $dept ? 'selected' : '' }}>
                        {{ $dept }}
                    </option>
                @endforeach
            </select>

            <select name="kategori" 
                    onchange="this.form.sub_kategori.value=''; this.form.submit()" 
                    class="border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
                <option value="">Semua Kategori</option>
                @php
                    $daftarKategori = request('departemen') && isset($katalog[request('departemen')])
                        ? array_keys($katalog[request('departemen')])
                        : collect($katalog)->flatMap(fn($k) => array_keys($k))->all();
                @endphp
                @foreach($daftarKategori as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                        {{ $kat }}
                    </option>
                @endforeach
            </select>

            <select name="sub_kategori" 
                    onchange="this.form.submit()" 
                    class="border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
                <option value="">Semua Sub-Kategori</option>
                @php
                    $daftarSub = [];
                    if (request('departemen') && request('kategori') && isset($katalog[request('departemen')][request('kategori')])) {
                        $daftarSub = $katalog[request('departemen')][request('kategori')];
                    } elseif (request('kategori')) {
                        foreach ($katalog as $deptItems) {
                            if (isset($deptItems[request('kategori')])) {
                                $daftarSub = $deptItems[request('kategori')];
                                break;
                            }
                        }
                    }
                @endphp
                @foreach($daftarSub as $sub)
                    <option value="{{ $sub }}" {{ request('sub_kategori') == $sub ? 'selected' : '' }}>
                        {{ $sub }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                    Cari
                </button>

                @if(request('search') || request('departemen') || request('kategori') || request('sub_kategori'))
                    <a href="{{ route('kasir.index') }}" class="bg-slate-100 text-slate-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-200 flex items-center justify-center transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Grid Produk (3 Kolom x 3 Baris = 9 Barang) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @forelse($barangs as $barang)
                <div class="border border-slate-200 rounded-xl p-4 flex flex-col justify-between hover:border-blue-300 hover:shadow-md transition">
                    <div>
                        <div class="flex justify-between items-center mb-2 gap-1">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded shrink-0 {{ $barang->stok <= 5 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600' }}">
                                Stok: {{ $barang->stok }}
                            </span>
                            <span class="text-[10px] font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded truncate" title="{{ $barang->kategori }} - {{ $barang->sub_kategori }}">
                                {{ $barang->sub_kategori ?? $barang->kategori ?? 'Umum' }}
                            </span>
                        </div>
                        <h3 class="font-bold text-slate-800 text-sm line-clamp-2">{{ $barang->nama_barang }}</h3>
                        <p class="text-blue-600 font-bold mt-1">
                            Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}
                        </p>
                    </div>

                    <form action="{{ route('kasir.addCart', $barang->id_barang) }}" method="POST" class="mt-4">
                        @csrf
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white text-sm font-semibold py-2 rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                {{ $barang->stok <= 0 ? 'disabled' : '' }}>
                            {{ $barang->stok <= 0 ? 'Stok Habis' : '+ Tambah' }}
                        </button>
                    </form>
                </div>
            @empty
                <div class="col-span-3 text-center py-8 text-slate-500">
                    Barang tidak ditemukan.
                </div>
            @endforelse
        </div>

        <!-- Navigasi Pagination -->
        <div class="mt-6">
            {{ $barangs->links() }}
        </div>
    </div>

    <!-- BAGIAN KANAN: KERANJANG & PEMBAYARAN (1 Kolom) -->
    <div class="bg-white p-6 rounded-xl shadow-md border border-slate-100 h-fit">
        <h2 class="text-xl font-bold text-slate-800 mb-4 border-b border-slate-100 pb-3">Keranjang Belanja</h2>

        @php
            $cart = session('cart', []);
            $totalBiaya = 0;
        @endphp

        @if(count($cart) > 0)
            <div class="space-y-3 mb-6 max-h-80 overflow-y-auto pr-1">
                @foreach($cart as $id => $item)
                    @php
                        $subtotal = $item['harga'] * $item['jumlah'];
                        $totalBiaya += $subtotal;
                    @endphp
                    <div class="flex justify-between items-center border-b border-slate-100 pb-2.5 text-sm gap-2">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-slate-800 leading-tight truncate" title="{{ $item['nama_barang'] }}">
                                {{ $item['nama_barang'] }}
                            </p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Rp {{ number_format($item['harga'], 0, ',', '.') }} / unit
                            </p>
                        </div>

                        <!-- Kontrol Qty (- / +) -->
                        <div class="flex items-center space-x-1 shrink-0">
                            <form action="{{ route('kasir.updateCart', $id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="aksi" value="kurang">
                                <button type="submit" class="w-6 h-6 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded font-bold text-xs transition">
                                    -
                                </button>
                            </form>

                            <span class="w-6 text-center font-bold text-xs text-slate-700">{{ $item['jumlah'] }}</span>

                            <form action="{{ route('kasir.updateCart', $id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="aksi" value="tambah">
                                <button type="submit" class="w-6 h-6 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded font-bold text-xs transition">
                                    +
                                </button>
                            </form>
                        </div>

                        <div class="flex items-center space-x-2 shrink-0">
                            <span class="font-semibold text-slate-700 text-xs">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                            <form action="{{ route('kasir.removeCart', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold px-1.5 py-0.5 rounded bg-red-50 hover:bg-red-100 transition">
                                    ✕
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-400 text-center py-8">Belum ada barang di keranjang.</p>
        @endif

        <div class="border-t border-slate-100 pt-4">
            <div class="flex justify-between items-center mb-4">
                <span class="font-bold text-slate-700">Total Biaya</span>
                <span class="text-xl font-extrabold text-blue-600">
                    Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                </span>
            </div>

            <form action="{{ route('kasir.checkout') }}" method="POST" onsubmit="this.querySelector('button[type=submit]').disabled = true">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Uang Dibayar (Rp)</label>
                    <input type="number" 
                           name="bayar" 
                           value="{{ old('bayar') }}"
                           required 
                           min="{{ $totalBiaya }}" 
                           placeholder="Masukkan nominal tanpa titik (misal: 50000)" 
                           class="w-full border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm font-medium focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                </div>

                <button type="submit" 
                        class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold py-3 rounded-xl shadow-md shadow-emerald-600/20 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        {{ count($cart) == 0 ? 'disabled' : '' }}>
                    Bayar Sekarang
                </button>
            </form>
        </div>
    </div>

</div>
@endsection