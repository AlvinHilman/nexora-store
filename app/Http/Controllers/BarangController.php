<?php

namespace App\Http\Controllers;

use App\Exports\BarangExport;
use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class BarangController
{
    private function buildFilteredQuery(Request $request)
    {
        $query = Barang::query();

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

        return $query->orderBy('nama_barang', 'asc');
    }

    public function index(Request $request)
    {
        $katalog = config('katalog');
        $barangs = $this->buildFilteredQuery($request)
                        ->paginate(10)
                        ->onEachSide(1)
                        ->withQueryString();

        if ($request->ajax()) {
            return view('barang._table', compact('barangs'))->render();
        }

        return view('barang.index', compact('barangs', 'katalog'));
    }

    public function exportExcel(Request $request)
    {
        $barangs  = $this->buildFilteredQuery($request)->get();
        $fileName = 'laporan-data-barang-' . now()->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new BarangExport($barangs), $fileName);
    }

    public function exportPdf(Request $request)
    {
        $barangs  = $this->buildFilteredQuery($request)->get();
        $pdf      = Pdf::loadView('exports.barang_pdf', compact('barangs'))->setPaper('a4', 'landscape');
        $fileName = 'laporan-data-barang-' . now()->format('Y-m-d-His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function create()
    {
        $katalog = config('katalog');
        return view('barang.create', compact('katalog'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang'  => 'required|string|max:50|unique:barangs,kode_barang',
            'nama_barang'  => 'required|string|max:255',
            'departemen'   => 'required|string|max:150',
            'kategori'     => 'required|string|max:150',
            'sub_kategori' => 'required|string|max:150',
            'harga_jual'   => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0|max:1000000',
        ]);

        $barang = Barang::create($data);

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Barang baru berhasil ditambahkan!',
                'data'    => $barang,
            ], 201);
        }

        return redirect()->route('barang.index')->with('success', 'Barang baru berhasil ditambahkan!');
    }

    public function edit(Barang $barang)
    {
        if (request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'data'   => $barang,
            ]);
        }

        $katalog = config('katalog');
        return view('barang.edit', compact('barang', 'katalog'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate([
            'kode_barang' => [
                'required',
                'string',
                'max:50',
                Rule::unique('barangs', 'kode_barang')->ignore($barang->id_barang, 'id_barang'),
            ],
            'nama_barang'  => 'required|string|max:255',
            'departemen'   => 'required|string|max:150',
            'kategori'     => 'required|string|max:150',
            'sub_kategori' => 'required|string|max:150',
            'harga_jual'   => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0|max:1000000',
        ]);

        $barang->update($data);

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Data barang berhasil diperbarui!',
                'data'    => $barang,
            ]);
        }

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy(Request $request, Barang $barang)
    {
        try {
            $barang->delete();

            if ($request->ajax()) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Barang berhasil dihapus!',
                ]);
            }

            return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
        } catch (QueryException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Barang tidak dapat dihapus karena sudah tercatat di riwayat transaksi.',
                ], 409);
            }

            return redirect()->route('barang.index')->with('error', 'Barang tidak dapat dihapus karena sudah tercatat di riwayat transaksi.');
        }
    }
}