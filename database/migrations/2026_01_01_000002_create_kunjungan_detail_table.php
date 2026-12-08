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
        Schema::create('kunjungan_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kunjungan_id')->constrained('kunjungan')->onDelete('cascade');
            $table->enum('kategori', ['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian', 'gratis']);
            $table->string('institusi');
            $table->integer('jumlah');
            $table->timestamps();

            // Index untuk query cepat
            $table->index('kategori');
            $table->index('institusi');
            $table->index(['kunjungan_id', 'kategori']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan_detail');
    }
};
