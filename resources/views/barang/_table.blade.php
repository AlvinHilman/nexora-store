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
                <tr class="hover:bg-gray-50 transition" id="row-barang-{{ $barang->id_barang }}">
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
                        <!-- Tombol Edit AJAX -->
                        <button type="button"
                                data-id="{{ $barang->id_barang }}"
                                class="btn-edit bg-amber-500 text-white text-xs px-3 py-1.5 rounded hover:bg-amber-600 inline-block transition">
                            Edit
                        </button>
                        <!-- Tombol Hapus AJAX -->
                        <button type="button"
                                data-id="{{ $barang->id_barang }}"
                                data-nama="{{ $barang->nama_barang }}"
                                class="btn-delete bg-red-600 text-white text-xs px-3 py-1.5 rounded hover:bg-red-700 transition">
                            Hapus
                        </button>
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

<!-- Wrapper Pagination AJAX -->
<div class="mt-6" id="pagination-wrapper">
    {{ $barangs->links() }}
</div>