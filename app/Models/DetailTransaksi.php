<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Barang;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksis'; // Sesuaikan nama tabel jika berbeda
    protected $guarded = [];

public function barang() {
    return $this->belongsTo(Barang::class, 'barang_id', 'id_barang');
}
public function transaksi() {
    return $this->belongsTo(Transaksi::class, 'transaksi_id', 'id_transaksi');
}
}