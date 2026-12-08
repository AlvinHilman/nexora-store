<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id('id_detail');

            $table->unsignedBigInteger('transaksi_id');
            $table->unsignedBigInteger('barang_id');
            $table->integer('qty');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();

            $table->foreign('transaksi_id')
                ->references('id_transaksi')->on('transaksis')
                ->onDelete('cascade');

            $table->foreign('barang_id')
                ->references('id_barang')->on('barangs')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
