<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Nexora Store</title>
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
        .summary { width: 45%; margin-left: auto; border-collapse: collapse; }
        .summary td { border: 1px solid #d1d5db; padding: 6px 8px; font-weight: bold; background: #f9fafb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>NEXORA STORE</h1>
        <p>Laporan Rekapitulasi Riwayat Penjualan</p>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB |
        <strong>Dicetak Oleh:</strong> {{ auth()->user()->name }}
        @if(request('kategori'))
            | <strong>Filter Kategori:</strong> {{ request('kategori') }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="4%">No</th>
                <th width="11%">No. Nota</th>
                <th width="14%">Tanggal</th>
                <th width="14%">Kasir</th>
                <th width="29%">Item Dibeli</th>
                <th class="text-right" width="14%">Total Belanja</th>
                <th class="text-right" width="14%">Bayar</th>
            </tr>
        </thead>
        <tbody>
            @php $totalOmzet = 0; @endphp
            @forelse($transaksis as $index => $trx)
                @php $totalOmzet += $trx->total_harga; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>TRX-{{ $trx->id_transaksi }}</td>
                    <td>{{ ($trx->tanggal ?? $trx->created_at)?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $trx->kasir->name ?? 'Admin / Sistem' }}</td>
                    <td>
                        @foreach($trx->detailTransaksis as $d)
                            <div>&bull; {{ $d->barang->nama_barang ?? 'Item' }} ({{ $d->qty }}x)</div>
                        @endforeach
                    </td>
                    <td class="text-right">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($trx->bayar ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Total Transaksi</td>
            <td class="text-right">{{ $transaksis->count() }} Nota</td>
        </tr>
        <tr>
            <td>Total Omzet Penjualan</td>
            <td class="text-right">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
        </tr>
    </table>
</body>
</html>