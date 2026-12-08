<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Menambahkan kolom bayar dan kembalian
            $table->decimal('bayar', 12, 2)->default(0)->after('total_harga');
            $table->decimal('kembalian', 12, 2)->default(0)->after('bayar');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Menghapus kolom jika rollback
            $table->dropColumn(['bayar', 'kembalian']);
        });
    }
};