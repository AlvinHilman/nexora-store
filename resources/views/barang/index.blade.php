@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <!-- Toast / Alert Notifikasi AJAX -->
    <div id="ajax-alert" class="hidden mb-4 px-4 py-3 rounded text-sm font-medium"></div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h2 class="text-xl font-bold text-gray-700">Data Barang</h2>
        <div class="flex flex-wrap gap-2">
            <a id="btn-export-excel-barang" href="{{ route('barang.exportExcel', request()->query()) }}"
               class="bg-emerald-600 text-white px-3.5 py-2 rounded text-sm font-medium hover:bg-emerald-700 transition text-center">
                Export XLSX
            </a>
            <a id="btn-export-pdf-barang" href="{{ route('barang.exportPdf', request()->query()) }}"
               class="bg-rose-600 text-white px-3.5 py-2 rounded text-sm font-medium hover:bg-rose-700 transition text-center">
                Export PDF
            </a>
            <button type="button" id="btn-tambah-barang"
                    class="bg-indigo-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-indigo-700 transition text-center">
                + Tambah Barang
            </button>
        </div>
    </div>

    <!-- Form Live Search & Filter 3 Tingkat (AJAX) -->
    <form id="filter-form" action="{{ route('barang.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
        <input type="text" 
               id="search-input"
               name="search" 
               value="{{ request('search') }}" 
               placeholder="Ketik kode / nama barang..." 
               autocomplete="off"
               class="border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">

        <select id="filter-departemen" name="departemen" class="border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">Semua Departemen</option>
            @foreach(array_keys($katalog) as $dept)
                <option value="{{ $dept }}" {{ request('departemen') == $dept ? 'selected' : '' }}>
                    {{ $dept }}
                </option>
            @endforeach
        </select>

        <select id="filter-kategori" name="kategori" class="border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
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

        <select id="filter-sub-kategori" name="sub_kategori" class="border rounded px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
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
            <button type="button" id="btn-reset-filter" class="w-full bg-gray-200 text-gray-700 px-3 py-2 rounded text-sm hover:bg-gray-300 transition">
                Reset Filter
            </button>
        </div>
    </form>

    <!-- Indikator Loading Tipis -->
    <div id="barang-table-container" data-katalog='@json($katalog)'>
    @include('barang._table', ['barangs' => $barangs])
</div>

    <!-- Kontainer Tabel yang akan di-render ulang oleh AJAX -->
    <div id="barang-table-container">
        @include('barang._table', ['barangs' => $barangs])
    </div>
</div>

<!-- MODAL FORM TAMBAH & EDIT BARANG (AJAX POST & PUT) -->
<div id="modal-barang" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 bg-indigo-600 text-white flex justify-between items-center">
            <h3 id="modal-title" class="font-bold text-base">Tambah Barang Baru</h3>
            <button type="button" class="btn-close-modal text-white/80 hover:text-white text-xl leading-none">&times;</button>
        </div>

        <form id="form-barang" class="p-6 space-y-4">
            <input type="hidden" id="barang_id" name="barang_id">
            <input type="hidden" id="form_method" name="_method" value="POST">

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Barang</label>
                <input type="text" id="kode_barang" name="kode_barang" class="w-full border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Contoh: BRG-001">
                <p class="error-text text-red-600 text-xs mt-1 hidden" id="error-kode_barang"></p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Barang</label>
                <input type="text" id="nama_barang" name="nama_barang" class="w-full border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Nama produk">
                <p class="error-text text-red-600 text-xs mt-1 hidden" id="error-nama_barang"></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Departemen</label>
                    <select id="modal-departemen" name="departemen" class="w-full border rounded px-2.5 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Pilih Dept</option>
                        @foreach(array_keys($katalog) as $dept)
                            <option value="{{ $dept }}">{{ $dept }}</option>
                        @endforeach
                    </select>
                    <p class="error-text text-red-600 text-xs mt-1 hidden" id="error-departemen"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori</label>
                    <select id="modal-kategori" name="kategori" class="w-full border rounded px-2.5 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Pilih Kategori</option>
                    </select>
                    <p class="error-text text-red-600 text-xs mt-1 hidden" id="error-kategori"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Sub-Kategori</label>
                    <select id="modal-sub-kategori" name="sub_kategori" class="w-full border rounded px-2.5 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Pilih Sub</option>
                    </select>
                    <p class="error-text text-red-600 text-xs mt-1 hidden" id="error-sub_kategori"></p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Harga Jual (Rp)</label>
                    <input type="number" id="harga_jual" name="harga_jual" min="0" class="w-full border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="15000">
                    <p class="error-text text-red-600 text-xs mt-1 hidden" id="error-harga_jual"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Stok</label>
                    <input type="number" id="stok" name="stok" min="0" class="w-full border rounded px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="50">
                    <p class="error-text text-red-600 text-xs mt-1 hidden" id="error-stok"></p>
                </div>
            </div>

            <div class="pt-3 border-t flex justify-end gap-2">
                <button type="button" class="btn-close-modal bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-300 transition">
                    Batal
                </button>
                <button type="submit" id="btn-simpan-barang" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-indigo-700 transition">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    // Data katalog hierarkis dari Laravel config('katalog')
    const katalog = $('#barang-table-container').data('katalog');
    let searchTimer = null;
    let currentPageUrl = "{{ route('barang.index') }}";

    // ==========================================
    // HELPER: Tampilkan Notifikasi & Reset Error
    // ==========================================
    function showAlert(type, message) {
        const alertBox = $('#ajax-alert');
        alertBox.removeClass('hidden bg-green-100 text-green-800 border border-green-300 bg-red-100 text-red-800 border-red-300');
        
        if (type === 'success') {
            alertBox.addClass('bg-green-100 text-green-800 border border-green-300');
        } else {
            alertBox.addClass('bg-red-100 text-red-800 border border-red-300');
        }
        
        alertBox.text(message).fadeIn();
        setTimeout(() => alertBox.fadeOut(), 4000);
    }

    function clearFormErrors() {
        $('.error-text').addClass('hidden').text('');
        $('#form-barang input, #form-barang select').removeClass('border-red-500');
    }

    // ==========================================
    // 1. LIVE SEARCH, FILTER & AJAX PAGINATION
    // ==========================================
    function fetchBarang(url = "{{ route('barang.index') }}") {
        currentPageUrl = url;
        $('#table-loading').removeClass('hidden');

        const params = $.param({
            search: $('#search-input').val(),
            departemen: $('#filter-departemen').val(),
            kategori: $('#filter-kategori').val(),
            sub_kategori: $('#filter-sub-kategori').val()
        });
        $('#btn-export-excel-barang').attr('href', "{{ route('barang.exportExcel') }}?" + params);
        $('#btn-export-pdf-barang').attr('href', "{{ route('barang.exportPdf') }}?" + params);

        $.ajax({
            url: url,
            type: 'GET',
            data: {
                search: $('#search-input').val(),
                departemen: $('#filter-departemen').val(),
                kategori: $('#filter-kategori').val(),
                sub_kategori: $('#filter-sub-kategori').val()
            },
            success: function (htmlResponse) {
                $('#barang-table-container').html(htmlResponse);
            },
            error: function (xhr) {
                console.error('Error memuat data barang:', xhr);
                showAlert('error', 'Gagal memuat data tabel barang.');
            },
            complete: function () {
                $('#table-loading').addClass('hidden');
            }
        });
    }

    // Live search saat mengetik (debounce 350ms agar tidak spam server)
    $('#search-input').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            fetchBarang("{{ route('barang.index') }}");
        }, 350);
    });

    // Mencegah submit form biasa saat menekan Enter di kotak search
    $('#filter-form').on('submit', function (e) {
        e.preventDefault();
        fetchBarang("{{ route('barang.index') }}");
    });

    // Dropdown Filter Berantai (Departemen -> Kategori -> Sub-Kategori)
    $('#filter-departemen').on('change', function () {
        const dept = $(this).val();
        const katSelect = $('#filter-kategori');
        const subSelect = $('#filter-sub-kategori');

        katSelect.html('<option value="">Semua Kategori</option>');
        subSelect.html('<option value="">Semua Sub-Kategori</option>');

        if (dept && katalog[dept]) {
            Object.keys(katalog[dept]).forEach(kat => {
                katSelect.append(`<option value="${kat}">${kat}</option>`);
            });
        } else {
            Object.values(katalog).forEach(deptObj => {
                Object.keys(deptObj).forEach(kat => {
                    katSelect.append(`<option value="${kat}">${kat}</option>`);
                });
            });
        }
        fetchBarang("{{ route('barang.index') }}");
    });

    $('#filter-kategori').on('change', function () {
        const dept = $('#filter-departemen').val();
        const kat = $(this).val();
        const subSelect = $('#filter-sub-kategori');

        subSelect.html('<option value="">Semua Sub-Kategori</option>');

        if (kat) {
            if (dept && katalog[dept] && katalog[dept][kat]) {
                katalog[dept][kat].forEach(sub => subSelect.append(`<option value="${sub}">${sub}</option>`));
            } else {
                Object.values(katalog).forEach(deptObj => {
                    if (deptObj[kat]) {
                        deptObj[kat].forEach(sub => subSelect.append(`<option value="${sub}">${sub}</option>`));
                    }
                });
            }
        }
        fetchBarang("{{ route('barang.index') }}");
    });

    $('#filter-sub-kategori').on('change', function () {
        fetchBarang("{{ route('barang.index') }}");
    });

    // Reset Filter
    $('#btn-reset-filter').on('click', function () {
        $('#search-input').val('');
        $('#filter-departemen').val('').trigger('change');
    });

    // Event Delegation untuk Pagination Links
    $(document).on('click', '#pagination-wrapper a', function (e) {
        e.preventDefault();
        const pageUrl = $(this).attr('href');
        if (pageUrl) {
            fetchBarang(pageUrl);
        }
    });

    // ==========================================
    // 2. DROPDOWN MODAL (DEPARTEMEN -> KATEGORI -> SUB)
    // ==========================================
    function populateModalKategori(dept, selectedKat = '') {
        const katSelect = $('#modal-kategori');
        katSelect.html('<option value="">Pilih Kategori</option>');
        if (dept && katalog[dept]) {
            Object.keys(katalog[dept]).forEach(kat => {
                const selected = kat === selectedKat ? 'selected' : '';
                katSelect.append(`<option value="${kat}" ${selected}>${kat}</option>`);
            });
        }
    }

    function populateModalSubKategori(dept, kat, selectedSub = '') {
        const subSelect = $('#modal-sub-kategori');
        subSelect.html('<option value="">Pilih Sub</option>');
        if (dept && kat && katalog[dept] && katalog[dept][kat]) {
            katalog[dept][kat].forEach(sub => {
                const selected = sub === selectedSub ? 'selected' : '';
                subSelect.append(`<option value="${sub}" ${selected}>${sub}</option>`);
            });
        }
    }

    $('#modal-departemen').on('change', function () {
        populateModalKategori($(this).val());
        $('#modal-sub-kategori').html('<option value="">Pilih Sub</option>');
    });

    $('#modal-kategori').on('change', function () {
        populateModalSubKategori($('#modal-departemen').val(), $(this).val());
    });

    // ==========================================
    // 3. CREATE (POST) & UPDATE (PUT) VIA MODAL AJAX
    // ==========================================
    // Buka Modal Tambah Barang
    $('#btn-tambah-barang').on('click', function () {
        clearFormErrors();
        $('#form-barang')[0].reset();
        $('#barang_id').val('');
        $('#form_method').val('POST');
        $('#modal-kategori').html('<option value="">Pilih Kategori</option>');
        $('#modal-sub-kategori').html('<option value="">Pilih Sub</option>');
        $('#modal-title').text('Tambah Barang Baru');
        $('#btn-simpan-barang').text('Simpan Data');
        $('#modal-barang').removeClass('hidden');
    });

    // Tutup Modal
    $('.btn-close-modal').on('click', function () {
        $('#modal-barang').addClass('hidden');
    });

    // Event Delegation: Klik Tombol Edit di Tabel
    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        clearFormErrors();

        $.get(`/barang/${id}/edit`, function (res) {
            const b = res.data;
            $('#barang_id').val(b.id_barang);
            $('#form_method').val('PUT');
            $('#kode_barang').val(b.kode_barang);
            $('#nama_barang').val(b.nama_barang);
            $('#harga_jual').val(b.harga_jual);
            $('#stok').val(b.stok);

            $('#modal-departemen').val(b.departemen);
            populateModalKategori(b.departemen, b.kategori);
            populateModalSubKategori(b.departemen, b.kategori, b.sub_kategori);

            $('#modal-title').text('Edit Data Barang');
            $('#btn-simpan-barang').text('Simpan Perubahan');
            $('#modal-barang').removeClass('hidden');
        }).fail(function () {
            showAlert('error', 'Gagal mengambil detail barang.');
        });
    });

    // Submit Form Tambah (POST) atau Edit (PUT)
    $('#form-barang').on('submit', function (e) {
        e.preventDefault();
        clearFormErrors();

        const id = $('#barang_id').val();
        const method = $('#form_method').val();
        const url = method === 'POST' ? "{{ route('barang.store') }}" : `/barang/${id}`;
        const btnSubmit = $('#btn-simpan-barang');

        btnSubmit.prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST', // Laravel membaca _method=PUT di dalam serialize()
            data: $(this).serialize(),
            success: function (res) {
                $('#modal-barang').addClass('hidden');
                showAlert('success', res.message);
                fetchBarang(currentPageUrl); // Refresh tabel tanpa reload halaman
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    // Tampilkan pesan error validasi Laravel tepat di bawah input
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function (field, messages) {
                        $(`#${field}, #modal-${field}`).addClass('border-red-500');
                        $(`#error-${field}`).removeClass('hidden').text(messages[0]);
                    });
                } else {
                    showAlert('error', xhr.responseJSON?.message || 'Terjadi kesalahan pada server.');
                }
            },
            complete: function () {
                btnSubmit.prop('disabled', false).text(method === 'POST' ? 'Simpan Data' : 'Simpan Perubahan');
            }
        });
    });

    // ==========================================
    // 4. DELETE BARANG VIA AJAX + EVENT DELEGATION
    // ==========================================
    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');
        const nama = $(this).data('nama');

        if (!confirm(`Yakin ingin menghapus barang "${nama}"?`)) {
            return;
        }

        $.ajax({
            url: `/barang/${id}`,
            type: 'DELETE',
            success: function (res) {
                showAlert('success', res.message);
                // Animasi fadeOut baris lalu refresh tabel
                $(`#row-barang-${id}`).fadeOut(300, function () {
                    fetchBarang(currentPageUrl);
                });
            },
            error: function (xhr) {
                showAlert('error', xhr.responseJSON?.message || 'Gagal menghapus barang.');
            }
        });
    });
});
</script>
@endpush