<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Memperbaiki tabel barangs
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('kode_barang')->nullable()->unique()->after('id_barang');
            $table->string('kategori')->default('Umum')->change();
        });

        // Memperbaiki tabel detail_transaksis
        Schema::table('detail_transaksis', function (Blueprint $table) {
            $table->unsignedBigInteger('harga_satuan')->default(0)->after('qty');
            // Menambahkan foreign key yang aman jika tabel berelasi dihapus
            $table->dropForeign(['barang_id']); // Hapus ini jika sebelumnya tidak ada foreign key
            $table->foreign('barang_id')->references('id_barang')->on('barangs')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('kode_barang');
        });
        
        Schema::table('detail_transaksis', function (Blueprint $table) {
            $table->dropForeign(['barang_id']);
            $table->dropColumn('harga_satuan');
        });
    }
};