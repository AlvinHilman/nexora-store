@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Header & Filter Dashboard -->
    <div class="bg-white p-6 rounded-lg shadow-md flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Ringkasan Performa Toko</h2>
            <p class="text-sm text-gray-500">Pantau stok barang, volume penjualan, dan persentase pendapatan.</p>
        </div>

        <form action="{{ route('admin.dashboard') }}" method="GET" class="flex flex-wrap gap-3">
            <select name="kategori" onchange="this.form.submit()" class="border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat }}" {{ $kategoriFilter == $kat ? 'selected' : '' }}>
                        Kategori: {{ $kat }}
                    </option>
                @endforeach
            </select>

            <select name="periode" onchange="this.form.submit()" class="border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="semua" {{ $periodeFilter == 'semua' ? 'selected' : '' }}>Semua Waktu</option>
                <option value="hari_ini" {{ $periodeFilter == 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                <option value="bulan_ini" {{ $periodeFilter == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
            </select>

            @if($kategoriFilter || $periodeFilter !== 'semua')
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded text-sm hover:bg-gray-300">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- 3 Kartu Statistik Utama + Persentase Filter -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Kartu 1: Total Jenis Barang -->
        <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-indigo-600">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-500">Jumlah Produk</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($jumlahBarangFiltered) }} <span class="text-sm font-normal text-gray-500">Item</span></h3>
                </div>
                <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2.5 py-1 rounded-full">
                    {{ $persenBarang }}% dari Total ({{ $totalSemuaBarang }})
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-1.5 mt-4">
                <div class="bg-indigo-600 h-1.5 rounded-full" @style(["width: {$persenBarang}%"])></div>
            </div>
        </div>

        <!-- Kartu 2: Total Barang Terjual -->
        <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-600">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-500">Total Barang Terjual</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($terjualFiltered) }} <span class="text-sm font-normal text-gray-500">Unit</span></h3>
                </div>
                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">
                    {{ $persenTerjual }}% dari Total ({{ number_format($totalSemuaTerjual) }})
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-1.5 mt-4">
                <div class="bg-blue-600 h-1.5 rounded-full" @style(["width: {$persenTerjual}%"])></div>
            </div>
        </div>

        <!-- Kartu 3: Total Pendapatan -->
        <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-600">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-500">Total Pendapatan</p>
                    <h3 class="text-2xl font-bold text-green-700 mt-1">Rp {{ number_format($pendapatanFiltered, 0, ',', '.') }}</h3>
                </div>
                <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">
                    {{ $persenPendapatan }}% dari Total
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-1.5 mt-4">
                <div class="bg-green-600 h-1.5 rounded-full" @style(["width: {$persenPendapatan}%"])></div>
            </div>
        </div>
    </div>

    <!-- Tabel Peringatan Stok Menipis (< 10) -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Peringatan Stok Menipis (Di Bawah 10)</h3>
            <a href="{{ route('barang.index') }}" class="text-sm text-indigo-600 hover:underline font-medium">Kelola Semua Barang &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-xs">
                        <th class="py-3 px-4 border-b">Kode</th>
                        <th class="py-3 px-4 border-b">Nama Barang</th>
                        <th class="py-3 px-4 border-b">Kategori</th>
                        <th class="py-3 px-4 border-b">Sisa Stok</th>
                        <th class="py-3 px-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y">
                    @forelse($barangStokMenipis as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-mono text-xs">{{ $item->kode_barang }}</td>
                            <td class="py-3 px-4 font-medium text-gray-800">{{ $item->nama_barang }}</td>
                            <td class="py-3 px-4">{{ $item->kategori }}</td>
                            <td class="py-3 px-4">
                                @if($item->stok < 5)
                                    <span class="text-red-600 font-bold bg-red-50 px-2.5 py-1 rounded">
                                        {{ $item->stok }} (Kritis)
                                    </span>
                                @else
                                    <span class="text-orange-500 font-bold bg-orange-50 px-2.5 py-1 rounded">
                                        {{ $item->stok }} (Menipis)
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('barang.edit', $item->id_barang) }}" class="bg-indigo-600 text-white text-xs px-3 py-1.5 rounded hover:bg-indigo-700">
                                    Restok
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">Semua stok barang dalam kondisi aman (&ge; 10).</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection