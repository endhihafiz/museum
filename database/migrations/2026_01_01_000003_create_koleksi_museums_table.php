<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koleksi_museums', function (Blueprint $table) {
            $table->id();
            $table->string('nama_koleksi');
            $table->string('kategori')->nullable();
            $table->integer('tahun')->nullable();
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['dipamerkan', 'dipinjam', 'disimpan'])->default('disimpan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koleksi_museums');
    }
};
