<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            if (!Schema::hasColumn('barangs', 'departemen')) {
                $table->string('departemen')->nullable()->after('nama_barang');
            }
            if (!Schema::hasColumn('barangs', 'sub_kategori')) {
                $table->string('sub_kategori')->nullable()->after('kategori');
            }
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['departemen', 'sub_kategori']);
        });
    }
};