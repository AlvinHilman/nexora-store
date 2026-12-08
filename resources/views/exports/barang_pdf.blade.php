<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Barang - Nexora Store</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1f2937; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 15px; }
        .header h1 { margin: 0; font-size: 18px; color: #4f46e5; }
        .header p { margin: 3px 0 0; font-size: 11px; color: #4b5563; }
        .meta { margin-bottom: 12px; font-size: 10px; color: #374151; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background-color: #eef2ff; color: #3730a3; text-align: left; padding: 7px; border: 1px solid #c7d2fe; font-size: 10px; }
        td { padding: 6px 7px; border: 1px solid #e5e7eb; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge-kritis { color: #dc2626; font-weight: bold; }
        .badge-menipis { color: #d97706; font-weight: bold; }
        .badge-aman { color: #059669; font-weight: bold; }
        .summary { width: 45%; margin-left: auto; border-collapse: collapse; }
        .summary td { border: 1px solid #d1d5db; padding: 6px 8px; font-weight: bold; background: #f9fafb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>NEXORA STORE</h1>
        <p>Laporan Data Barang & Inventaris Stok</p>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB |
        <strong>Dicetak Oleh:</strong> {{ auth()->user()->name }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="4%">No</th>
                <th width="12%">Kode</th>
                <th width="25%">Nama Barang</th>
                <th width="26%">Klasifikasi (Dept / Kat / Sub)</th>
                <th class="text-right" width="15%">Harga Jual</th>
                <th class="text-center" width="8%">Stok</th>
                <th class="text-center" width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalUnit = 0; $totalNilaiAset = 0; @endphp
            @forelse($barangs as $index => $b)
                @php
                    $totalUnit += $b->stok;
                    $totalNilaiAset += ($b->harga_jual * $b->stok);
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>
                        {{ $b->departemen ?? '-' }} &rsaquo;
                        <strong>{{ $b->kategori ?? 'Umum' }}</strong>
                        @if($b->sub_kategori) &rsaquo; {{ $b->sub_kategori }} @endif
                    </td>
                    <td class="text-right">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $b->stok }}</td>
                    <td class="text-center">
                        @if($b->stok < 5)
                            <span class="badge-kritis">Kritis</span>
                        @elseif($b->stok < 10)
                            <span class="badge-menipis">Menipis</span>
                        @else
                            <span class="badge-aman">Aman</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Total Jenis Barang</td>
            <td class="text-right">{{ $barangs->count() }} Item</td>
        </tr>
        <tr>
            <td>Total Unit Stok</td>
            <td class="text-right">{{ number_format($totalUnit, 0, ',', '.') }} Unit</td>
        </tr>
        <tr>
            <td>Estimasi Nilai Aset</td>
            <td class="text-right">Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}</td>
        </tr>
    </table>
</body>
</html>