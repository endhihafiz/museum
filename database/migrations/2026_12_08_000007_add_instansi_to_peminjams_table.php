<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * F10: Tambah kolom instansi (asal lembaga/sekolah/komunitas) pada
     * data peminjam. Kolom opsional (nullable) agar data lama tetap valid.
     */
    public function up(): void
    {
        Schema::table('peminjams', function (Blueprint $table) {
            $table->string('instansi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('peminjams', function (Blueprint $table) {
            $table->dropColumn('instansi');
        });
    }
};
