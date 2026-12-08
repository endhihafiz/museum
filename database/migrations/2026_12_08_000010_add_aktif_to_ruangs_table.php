<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom aktif pada tabel ruangs: saklar manual admin untuk
     * menonaktifkan ruang (mis. sedang dalam perawatan) sehingga ruang
     * tidak dapat dipinjam. Default true agar ruang yang sudah ada
     * tetap aktif. Status tampil (Tersedia/Sedang Dipinjam/Nonaktif)
     * dihitung dari kolom ini + jadwal peminjaman, tidak disimpan.
     */
    public function up(): void
    {
        Schema::table('ruangs', function (Blueprint $table) {
            $table->boolean('aktif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('ruangs', function (Blueprint $table) {
            $table->dropColumn('aktif');
        });
    }
};
