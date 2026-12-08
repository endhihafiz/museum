<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * F3: Jatuh tempo & tanggal kembali aktual.
     *
     * - Kolom tanggal_kembali (peminjaman_ruang & peminjaman_bukus) dan
     *   tanggal_pengembalian (peminjaman_koleksis) adalah tanggal rencana /
     *   jatuh tempo pengembalian.
     * - Samakan nama di peminjaman_koleksis menjadi tanggal_kembali.
     * - Tambah tanggal_kembali_aktual (tanggal pengembalian sesungguhnya,
     *   diisi otomatis saat status berubah menjadi 'dikembalikan').
     */
    public function up(): void
    {
        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->renameColumn('tanggal_pengembalian', 'tanggal_kembali');
        });

        Schema::table('peminjaman_ruang', function (Blueprint $table) {
            $table->date('tanggal_kembali_aktual')->nullable();
        });

        Schema::table('peminjaman_bukus', function (Blueprint $table) {
            $table->date('tanggal_kembali_aktual')->nullable();
        });

        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->date('tanggal_kembali_aktual')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman_ruang', function (Blueprint $table) {
            $table->dropColumn('tanggal_kembali_aktual');
        });

        Schema::table('peminjaman_bukus', function (Blueprint $table) {
            $table->dropColumn('tanggal_kembali_aktual');
        });

        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->dropColumn('tanggal_kembali_aktual');
        });

        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->renameColumn('tanggal_kembali', 'tanggal_pengembalian');
        });
    }
};
