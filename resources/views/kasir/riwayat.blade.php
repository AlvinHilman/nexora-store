@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Header & Tombol Export (Khusus Admin) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
        <h2 class="text-xl font-bold text-gray-700">Riwayat Penjualan</h2>
        @if(auth()->user()->role === 'admin')
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('kasir.exportExcel', request()->query()) }}" 
                   class="bg-emerald-600 text-white px-3.5 py-2 rounded text-sm font-medium hover:bg-emerald-700 transition text-center">
                    Export XLSX
                </a>
                <a href="{{ route('kasir.exportPdf', request()->query()) }}" 
                   class="bg-rose-600 text-white px-3.5 py-2 rounded text-sm font-medium hover:bg-rose-700 transition text-center">
                    Export PDF
                </a>
            </div>
        @endif
    </div>

    <!-- Form Search & Filter Kategori -->
    <form action="{{ route('kasir.riwayat') }}" method="GET" class="flex flex-col sm:flex-row gap-3 mb-6">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}" 
               placeholder="Cari No. Nota (misal: TRX-1) atau nama barang..." 
               class="flex-1 border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">

        <select name="kategori" onchange="this.form.submit()" class="border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                    {{ $kat }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">
            Cari
        </button>

        @if(request('search') || request('kategori'))
            <a href="{{ route('kasir.riwayat') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded text-sm hover:bg-gray-300 text-center">
                Reset
            </a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <th class="py-3 px-4 border-b">No. Nota</th>
                    <th class="py-3 px-4 border-b">Tanggal</th>
                    <th class="py-3 px-4 border-b">Total Belanja</th>
                    <th class="py-3 px-4 border-b">Bayar</th>
                    <th class="py-3 px-4 border-b">Kembalian</th>
                    <th class="py-3 px-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm divide-y">
                @forelse($transaksis as $transaksi)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 font-mono text-xs font-semibold">
                            TRX-{{ $transaksi->id_transaksi }}
                        </td>
                        <td class="py-3 px-4">
                            {{ ($transaksi->tanggal ?? $transaksi->created_at)?->format('d/m/Y H:i') ?? '-' }}
                        </td>
                        <td class="py-3 px-4 font-semibold">
                            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4">
                            Rp {{ number_format($transaksi->bayar ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4">
                            Rp {{ number_format($transaksi->kembalian ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-center space-x-2">
                            <a href="{{ route('kasir.show', $transaksi->id_transaksi) }}" 
                               class="bg-gray-700 text-white text-xs px-3 py-1.5 rounded hover:bg-gray-800 inline-block">
                                Cetak Struk
                            </a>

                            @if(auth()->user()->role === 'admin')
                                <form action="{{ route('kasir.destroy', $transaksi->id_transaksi) }}" 
                                      method="POST" 
                                      class="inline" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white text-xs px-3 py-1.5 rounded hover:bg-red-700">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500">Belum ada riwayat transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $transaksis->links() }}
    </div>
</div>
@endsection