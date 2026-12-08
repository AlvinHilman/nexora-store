<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Exports\TransaksiExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class KasirController
{
    public function index(Request $request)
    {
        $katalog = config('katalog');
        $query   = Barang::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('departemen')) {
            $query->where('departemen', $request->departemen);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('sub_kategori')) {
            $query->where('sub_kategori', $request->sub_kategori);
        }

$barangs = $query->orderBy('nama_barang', 'asc')
                 ->paginate(9)
                 ->onEachSide(1)
                 ->withQueryString();

        return view('kasir.index', compact('barangs', 'katalog'));
    }

    public function addCart($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->stok <= 0) {
            return back()->with('error', 'Stok barang habis!');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($cart[$id]['jumlah'] + 1 > $barang->stok) {
                return back()->with('error', 'Jumlah melebihi stok yang tersedia (' . $barang->stok . ')!');
            }
            $cart[$id]['jumlah']++;
        } else {
            $cart[$id] = [
                'nama_barang' => $barang->nama_barang,
                'harga'       => $barang->harga_jual,
                'jumlah'      => 1,
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', $barang->nama_barang . ' ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return back();
        }

        $aksi   = $request->input('aksi'); // 'tambah' atau 'kurang'
        $barang = Barang::find($id);

        if ($aksi === 'tambah') {
            if (!$barang || $cart[$id]['jumlah'] + 1 > $barang->stok) {
                return back()->with('error', 'Stok tidak mencukupi untuk menambah jumlah!');
            }
            $cart[$id]['jumlah']++;
        } elseif ($aksi === 'kurang') {
            if ($cart[$id]['jumlah'] > 1) {
                $cart[$id]['jumlah']--;
            } else {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);
        return back();
    }

    public function removeCart($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Barang dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja masih kosong!');
        }

        $totalHarga = 0;
        foreach ($cart as $item) {
            $totalHarga += $item['harga'] * $item['jumlah'];
        }

        $request->validate([
            'bayar' => 'required|numeric|min:' . $totalHarga,
        ], [
            'bayar.min' => 'Uang pembayaran kurang dari total belanja (Rp ' . number_format($totalHarga, 0, ',', '.') . ')!',
        ]);

        DB::beginTransaction();
        try {
            $transaksiData = [
                'tanggal'     => now(),
                'total_harga' => $totalHarga,
                'bayar'       => $request->bayar,
                'kembalian'   => $request->bayar - $totalHarga,
            ];

            if (\Illuminate\Support\Facades\Schema::hasColumn('transaksis', 'user_id')) {
                $transaksiData['user_id'] = Auth::id();
            }

            $transaksi = Transaksi::create($transaksiData);

            $hasHargaSatuan = \Illuminate\Support\Facades\Schema::hasColumn('detail_transaksis', 'harga_satuan');

            foreach ($cart as $id => $item) {
                $barang = Barang::where('id_barang', $id)->lockForUpdate()->firstOrFail();

                if ($barang->stok < $item['jumlah']) {
                    throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi.");
                }

                $detailData = [
                    'transaksi_id' => $transaksi->id_transaksi,
                    'barang_id'    => $barang->id_barang,
                    'qty'          => $item['jumlah'],
                    'subtotal'     => $item['harga'] * $item['jumlah'],
                ];

                if ($hasHargaSatuan) {
                    $detailData['harga_satuan'] = $item['harga'];
                } else {
                    $detailData['harga'] = $item['harga'];
                }

                DetailTransaksi::create($detailData);

                $barang->decrement('stok', $item['jumlah']);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('kasir.show', $transaksi->id_transaksi)
                             ->with('success', 'Transaksi berhasil!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Transaksi gagal: ' . $e->getMessage());
        }
    }       

    public function show($id)
    {
        $transaksi = Transaksi::with(['detailTransaksis.barang', 'kasir'])->findOrFail($id);
        return view('kasir.show', compact('transaksi'));
    }

    public function riwayat(Request $request)
    {
        $query = Transaksi::with('kasir');

        if ($request->filled('search')) {
            $search  = $request->search;
            $cleanId = str_ireplace('TRX-', '', $search);

            $query->where(function ($q) use ($search, $cleanId) {
                $q->where('id_transaksi', $cleanId)
                  ->orWhereHas('detailTransaksis.barang', function ($sub) use ($search) {
                      $sub->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('kategori')) {
            $kategori = $request->kategori;
            $query->whereHas('detailTransaksis.barang', function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            });
        }

$transaksis = $query->orderBy('created_at', 'desc')
                    ->paginate(10)
                    ->onEachSide(1)
                    ->withQueryString();

        $kategoris = Barang::select('kategori')->whereNotNull('kategori')->distinct()->pluck('kategori');

        return view('kasir.riwayat', compact('transaksis', 'kategoris'));
    }

    public function exportExcel(Request $request)
    {
        $query = Transaksi::with(['kasir', 'detailTransaksis.barang'])->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search  = $request->search;
            $cleanId = str_ireplace('TRX-', '', $search);
            $query->where(function ($q) use ($search, $cleanId) {
                $q->where('id_transaksi', $cleanId)
                  ->orWhereHas('detailTransaksis.barang', function ($sub) use ($search) {
                      $sub->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('kategori')) {
            $kategori = $request->kategori;
            $query->whereHas('detailTransaksis.barang', function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            });
        }

        $transaksis = $query->get();
        $fileName   = 'laporan-penjualan-' . now()->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new TransaksiExport($transaksis), $fileName);
    }

    public function exportPdf(Request $request)
    {
        $query = Transaksi::with(['kasir', 'detailTransaksis.barang'])->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search  = $request->search;
            $cleanId = str_ireplace('TRX-', '', $search);
            $query->where(function ($q) use ($search, $cleanId) {
                $q->where('id_transaksi', $cleanId)
                  ->orWhereHas('detailTransaksis.barang', function ($sub) use ($search) {
                      $sub->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('kategori')) {
            $kategori = $request->kategori;
            $query->whereHas('detailTransaksis.barang', function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            });
        }

        $transaksis = $query->get();
        $pdf        = Pdf::loadView('exports.transaksi_pdf', compact('transaksis'))->setPaper('a4', 'landscape');
        $fileName   = 'laporan-penjualan-' . now()->format('Y-m-d-His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $transaksi = Transaksi::with('detailTransaksis')->findOrFail($id);

            foreach ($transaksi->detailTransaksis as $detail) {
                Barang::where('id_barang', $detail->barang_id)->increment('stok', $detail->qty);
            }

            $transaksi->detailTransaksis()->delete();
            $transaksi->delete();

            DB::commit();
            return redirect()->route('kasir.riwayat')->with('success', 'Riwayat transaksi dihapus dan stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }
}