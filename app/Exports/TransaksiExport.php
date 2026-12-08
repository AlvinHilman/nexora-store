<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransaksiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $transaksis;
    private int $rowNumber = 0;

    public function __construct(Collection $transaksis)
    {
        $this->transaksis = $transaksis;
    }

    public function collection()
    {
        return $this->transaksis;
    }

    public function headings(): array
    {
        return [
            'No',
            'No. Nota',
            'Tanggal & Waktu',
            'Kasir',
            'Detail Item Dibeli',
            'Total Belanja (Rp)',
            'Bayar (Rp)',
            'Kembalian (Rp)',
        ];
    }

    public function map($trx): array
    {
        $this->rowNumber++;
        $items = $trx->detailTransaksis->map(function ($d) {
            return ($d->barang->nama_barang ?? 'Item') . ' (' . $d->qty . 'x)';
        })->implode(', ');

        return [
            $this->rowNumber,
            'TRX-' . $trx->id_transaksi,
            ($trx->tanggal ?? $trx->created_at)?->format('d/m/Y H:i') ?? '-',
            $trx->kasir->name ?? 'Admin / Sistem',
            $items,
            $trx->total_harga,
            $trx->bayar ?? 0,
            $trx->kembalian ?? 0,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}