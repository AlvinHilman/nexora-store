<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';
    protected $primaryKey = 'id_barang';
    protected $guarded = [];
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'departemen',
        'kategori',
        'sub_kategori',
        'harga_jual',
        'harga',
        'stok',
    ];

public function kurangiStok(int $qty): bool
    {
        return static::whereKey($this->getKey())
            ->where('stok', '>=', $qty)
            ->decrement('stok', $qty) === 1;
    }
    public function getRouteKeyName()
    {
        return 'id_barang';
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'barang_id', 'id_barang');
    }

}
