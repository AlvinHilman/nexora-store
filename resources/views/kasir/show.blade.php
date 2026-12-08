@extends('layouts.app')

@section('title', 'Detail Transaksi - Nota')

@section('content')
<style>
    /* --- CSS KHUSUS UNTUK PRINTER THERMAL KASIR --- */
    @media print {
        /* Sembunyikan seluruh elemen bawaan layout (sidebar, navbar, dll) */
        body * {
            visibility: hidden;
        }
        /* Hanya tampilkan area id="print-area" dan anak-anaknya */
        #print-area, #print-area * {
            visibility: visible;
        }
        #print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 58mm; /* Ubah ke 80mm jika printer Anda ukuran besar */
            margin: 0;
            padding: 0;
            font-family: 'Courier New', Courier, monospace; /* Font khas struk */
            font-size: 12px;
            color: #000;
        }
        /* Pastikan elemen tombol disembunyikan saat dicetak */
        .no-print {
            display: none !important;
        }
        /* Reset margin halaman browser */
        @page {
            margin: 0;
        }
    }
</style>

<div class="max-w-sm mx-auto bg-white p-6 rounded-lg shadow-md mt-4">
    
    <!-- ================= AREA CETAK NOTA ================= -->
    <div id="print-area" class="p-4 border border-gray-200 rounded-md">
        
        <!-- Header Toko -->
        <div class="text-center mb-4">
            <h2 class="text-xl font-extrabold uppercase tracking-wider text-gray-800">NEXORA STORE</h2>
            <p class="text-xs text-gray-600">Jl. Mawar Indah NO.01 </p>
            <p class="text-xs text-gray-600">Telp: 0895620125737</p>
        </div>

        <div class="border-b border-dashed border-gray-400 mb-4"></div>

<!-- Info Transaksi -->
<div class="text-xs text-gray-700 mb-4 space-y-1">
    <p>No Nota &nbsp;: {{ $transaksi->id_transaksi ?? $transaksi->id }}</p>
    <p>Tanggal &nbsp;: {{ \Carbon\Carbon::parse($transaksi->tanggal ?? $transaksi->created_at)->format('d-m-Y H:i') }}</p>
    <p>Kasir &nbsp;&nbsp;&nbsp;: {{ $transaksi->kasir->name ?? 'Admin / Sistem' }}</p>
</div>

        <div class="border-b border-dashed border-gray-400 mb-4"></div>

        <!-- Detail Barang yang Dibeli -->
        <table class="w-full text-xs text-gray-700 mb-4">
            <thead>
                <tr class="text-left border-b border-gray-300">
                    <th class="pb-1 font-semibold">Item</th>
                    <th class="pb-1 text-center font-semibold">Qty</th>
                    <th class="pb-1 text-right font-semibold">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($transaksi->detailTransaksis as $detail)
                <tr>
                    <td class="py-2 pr-1">{{ $detail->barang->nama_barang ?? 'Barang Dihapus' }}</td>
                    <td class="py-2 text-center">{{ $detail->qty }}</td>
                    <td class="py-2 text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-b border-dashed border-gray-400 mb-3"></div>

        <!-- Ringkasan Pembayaran -->
        <div class="text-xs text-gray-800 space-y-1">
            <div class="flex justify-between font-bold text-sm">
                <span>Total:</span>
                <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Tunai:</span>
                <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kembali:</span>
                <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="border-b border-dashed border-gray-400 mt-3 mb-4"></div>

        <!-- Footer / Ucapan Terima Kasih -->
        <div class="text-center text-xs text-gray-600">
            <p class="font-semibold mb-1">Terima Kasih Atas Kunjungan Anda</p>
            <p class="text-[10px]">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
        </div>
    </div>
    <!-- ================= AKHIR AREA CETAK ================= -->

    <!-- AREA TOMBOL (TIDAK IKUT TERCETAK) -->
    <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3 no-print">
        <a href="{{ route('kasir.index') }}" class="px-5 py-2.5 bg-gray-500 hover:bg-gray-600 text-white rounded text-sm font-semibold transition text-center w-full sm:w-auto">
            Kembali ke Kasir
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-sm font-bold transition flex justify-center items-center w-full sm:w-auto shadow-md">
            <!-- Icon Print SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak Struk
        </button>
    </div>

</div>
@endsection