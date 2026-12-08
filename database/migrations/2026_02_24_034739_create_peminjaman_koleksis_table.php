<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peminjaman_koleksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengunjung_id')->constrained('pengunjungs')->onDelete('cascade');
            $table->foreignId('koleksi_museum_id')->constrained('koleksi_museums')->onDelete('cascade');
            $table->string('nomor_regis', 100)->nullable();
            $table->date('tanggal_peminjaman');
            $table->date('tanggal_pengembalian')->nullable();
            $table->string('status')->default('dipinjam');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_koleksis');
    }
};
