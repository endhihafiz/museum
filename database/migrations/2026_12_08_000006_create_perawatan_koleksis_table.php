<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * F6: Modul perawatan / konservasi koleksi museum.
     *
     * Setiap catatan perawatan terikat ke satu koleksi museum; bila koleksi
     * dihapus, riwayat perawatannya ikut terhapus (cascadeOnDelete).
     */
    public function up(): void
    {
        Schema::create('perawatan_koleksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('koleksi_museum_id')->constrained('koleksi_museums')->cascadeOnDelete();
            $table->date('tanggal_perawatan');
            $table->string('jenis_perawatan');
            $table->string('petugas');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perawatan_koleksis');
    }
};
