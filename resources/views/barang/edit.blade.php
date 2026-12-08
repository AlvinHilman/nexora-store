@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-bold text-gray-700 mb-4 border-b pb-2">Edit Data Barang</h2>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded mb-4 text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Barang</label>
            <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required class="w-full border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required class="w-full border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Departemen</label>
            <select id="select-departemen" name="departemen" required class="w-full border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="">-- Pilih Departemen --</option>
                @foreach(array_keys($katalog) as $dept)
                    <option value="{{ $dept }}" {{ old('departemen', $barang->departemen) == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <select id="select-kategori" name="kategori" required class="w-full border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="">-- Pilih Kategori --</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sub-Kategori</label>
            <select id="select-sub-kategori" name="sub_kategori" required class="w-full border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="">-- Pilih Sub-Kategori --</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual (Rp)</label>
            <input type="number" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual) }}" required min="0" class="w-full border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" required min="0" class="w-full border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>

        <div class="flex justify-end space-x-2 pt-4 border-t">
            <a href="{{ route('barang.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-300">Batal</a>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script id="katalog-data" type="application/json">
    {!! json_encode([
        'katalog' => $katalog,
        'kategori' => old('kategori', $barang->kategori),
        'subKategori' => old('sub_kategori', $barang->sub_kategori),
    ]) !!}
</script>

<script>
    const payload = JSON.parse(document.getElementById('katalog-data').textContent);
    const katalog = payload.katalog;
    const currentKategori = payload.kategori;
    const currentSubKategori = payload.subKategori;

    const deptEl = document.getElementById('select-departemen');
    const katEl = document.getElementById('select-kategori');
    const subEl = document.getElementById('select-sub-kategori');

    function populateKategori(selectedDept, preselectKat = '') {
        katEl.innerHTML = '<option value="">-- Pilih Kategori --</option>';
        subEl.innerHTML = '<option value="">-- Pilih Kategori Terlebih Dahulu --</option>';

        if (selectedDept && katalog[selectedDept]) {
            Object.keys(katalog[selectedDept]).forEach(kat => {
                const opt = document.createElement('option');
                opt.value = kat;
                opt.textContent = kat;
                if (kat === preselectKat) opt.selected = true;
                katEl.appendChild(opt);
            });
        }
    }

    function populateSubKategori(selectedDept, selectedKat, preselectSub = '') {
        subEl.innerHTML = '<option value="">-- Pilih Sub-Kategori --</option>';

        if (selectedDept && selectedKat && katalog[selectedDept]?.[selectedKat]) {
            katalog[selectedDept][selectedKat].forEach(sub => {
                const opt = document.createElement('option');
                opt.value = sub;
                opt.textContent = sub;
                if (sub === preselectSub) opt.selected = true;
                subEl.appendChild(opt);
            });
        }
    }

    deptEl.addEventListener('change', () => populateKategori(deptEl.value));
    katEl.addEventListener('change', () => populateSubKategori(deptEl.value, katEl.value));

    if (deptEl.value) {
        populateKategori(deptEl.value, currentKategori);
        if (currentKategori) populateSubKategori(deptEl.value, currentKategori, currentSubKategori);
    }
</script>
@endsection