<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class AdminDashboardController
{
    public function index(Request $request)
    {
        $kategoriFilter = $request->input('kategori');
        $periodeFilter  = $request->input('periode', 'semua'); // semua, hari_ini, bulan_ini

        // 1. Data Keseluruhan (Untuk pembanding persentase)
        $totalSemuaBarang      = Barang::count();
        $totalSemuaTerjual     = DetailTransaksi::sum('qty');
        $totalSemuaPendapatan  = DetailTransaksi::sum('subtotal');

        // 2. Query Terfilter untuk Barang
        $barangQuery = Barang::query();
        if ($kategoriFilter) {
            $barangQuery->where('kategori', $kategoriFilter);
        }
        $jumlahBarangFiltered = $barangQuery->count();
        $barangStokMenipis    = (clone $barangQuery)->where('stok', '<', 10)->orderBy('stok', 'asc')->get();

        // 3. Query Terfilter untuk Penjualan & Pendapatan
        $detailQuery = DetailTransaksi::query();

        if ($kategoriFilter) {
            $detailQuery->whereHas('barang', function ($q) use ($kategoriFilter) {
                $q->where('kategori', $kategoriFilter);
            });
        }

        if ($periodeFilter === 'hari_ini') {
            $detailQuery->whereHas('transaksi', function ($q) {
                $q->whereDate('tanggal', today());
            });
        } elseif ($periodeFilter === 'bulan_ini') {
            $detailQuery->whereHas('transaksi', function ($q) {
                $q->whereMonth('tanggal', now()->month)
                  ->whereYear('tanggal', now()->year);
            });
        }

        $terjualFiltered    = (clone $detailQuery)->sum('qty');
        $pendapatanFiltered = (clone $detailQuery)->sum('subtotal');

        // 4. Hitung Persentase Kontribusi Filter terhadap Total Keseluruhan
        $persenBarang     = $totalSemuaBarang > 0 ? round(($jumlahBarangFiltered / $totalSemuaBarang) * 100, 1) : 0;
        $persenTerjual    = $totalSemuaTerjual > 0 ? round(($terjualFiltered / $totalSemuaTerjual) * 100, 1) : 0;
        $persenPendapatan = $totalSemuaPendapatan > 0 ? round(($pendapatanFiltered / $totalSemuaPendapatan) * 100, 1) : 0;

        // Ambil daftar kategori untuk dropdown filter
        $kategoris = Barang::select('kategori')->whereNotNull('kategori')->distinct()->pluck('kategori');

        return view('admin.dashboard', compact(
            'jumlahBarangFiltered',
            'terjualFiltered',
            'pendapatanFiltered',
            'totalSemuaBarang',
            'totalSemuaTerjual',
            'totalSemuaPendapatan',
            'persenBarang',
            'persenTerjual',
            'persenPendapatan',
            'barangStokMenipis',
            'kategoris',
            'kategoriFilter',
            'periodeFilter'
        ));
    }
}