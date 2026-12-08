<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BarangExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $barangs;
    private int $rowNumber = 0;

    public function __construct(Collection $barangs)
    {
        $this->barangs = $barangs;
    }

    public function collection()
    {
        return $this->barangs;
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Departemen',
            'Kategori',
            'Sub-Kategori',
            'Harga Jual (Rp)',
            'Stok',
            'Status Stok',
        ];
    }

    public function map($barang): array
    {
        $this->rowNumber++;
        $status = $barang->stok < 5 ? 'Kritis' : ($barang->stok < 10 ? 'Menipis' : 'Aman');

        return [
            $this->rowNumber,
            $barang->kode_barang,
            $barang->nama_barang,
            $barang->departemen ?? '-',
            $barang->kategori ?? 'Umum',
            $barang->sub_kategori ?? '-',
            $barang->harga_jual,
            $barang->stok,
            $status,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}