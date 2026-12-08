@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h2 class="text-xl font-bold text-gray-700">Data Barang</h2>
        <a href="{{ route('barang.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-indigo-700 transition text-center">
            + Tambah Barang
        </a>
    </div>

    <!-- Form Search & Filter 3 Tingkat (Departemen -> Kategori -> Sub-Kategori) -->
    <form action="{{ route('barang.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}" 
               placeholder="Cari kode / nama barang..." 
               class="border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">

        <select name="departemen" onchange="this.form.kategori.value=''; this.form.sub_kategori.value=''; this.form.submit()" class="border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">Semua Departemen</option>
            @foreach(array_keys($katalog) as $dept)
                <option value="{{ $dept }}" {{ request('departemen') == $dept ? 'selected' : '' }}>
                    {{ $dept }}
                </option>
            @endforeach
        </select>

        <select name="kategori" onchange="this.form.sub_kategori.value=''; this.form.submit()" class="border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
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

        <select name="sub_kategori" onchange="this.form.submit()" class="border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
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
            <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">
                Cari
            </button>
            @if(request('search') || request('departemen') || request('kategori') || request('sub_kategori'))
                <a href="{{ route('barang.index') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded text-sm hover:bg-gray-300 flex items-center">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <th class="py-3 px-4 border-b">Kode</th>
                    <th class="py-3 px-4 border-b">Nama Barang</th>
                    <th class="py-3 px-4 border-b">Klasifikasi (Dept / Kat / Sub)</th>
                    <th class="py-3 px-4 border-b">Harga Jual</th>
                    <th class="py-3 px-4 border-b">Stok</th>
                    <th class="py-3 px-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm divide-y">
                @forelse($barangs as $barang)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 font-mono text-xs font-semibold">{{ $barang->kode_barang }}</td>
                        <td class="py-3 px-4 font-medium">{{ $barang->nama_barang }}</td>
                        <td class="py-3 px-4 text-xs">
                            <span class="text-gray-400 block">{{ $barang->departemen ?? '-' }}</span>
                            <span class="bg-indigo-50 text-indigo-700 font-semibold px-2 py-0.5 rounded inline-block mt-0.5">
                                {{ $barang->kategori ?? 'Umum' }}
                            </span>
                            @if($barang->sub_kategori)
                                <span class="text-gray-600 block mt-0.5">&rsaquo; {{ $barang->sub_kategori }}</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 font-bold">
                            @if($barang->stok < 5)
                                <span class="text-red-600">{{ $barang->stok }}</span>
                            @elseif($barang->stok < 10)
                                <span class="text-orange-500">{{ $barang->stok }}</span>
                            @else
                                <span class="text-gray-800">{{ $barang->stok }}</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center space-x-2">
                            <a href="{{ route('barang.edit', $barang->id_barang) }}" class="bg-amber-500 text-white text-xs px-3 py-1.5 rounded hover:bg-amber-600 inline-block">
                                Edit
                            </a>
                            <form action="{{ route('barang.destroy', $barang->id_barang) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white text-xs px-3 py-1.5 rounded hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500">Data barang tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $barangs->links() }}
    </div>
</div>
@endsection