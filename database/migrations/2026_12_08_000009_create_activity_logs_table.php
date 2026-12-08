<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * F8: Tabel log aktivitas (audit trail sederhana) yang mencatat
     * aksi buat/ubah/hapus pada data penting beserta pengguna yang
     * melakukannya. user_id nullable + nullOnDelete agar log tetap
     * tersimpan walau akun pengguna dihapus.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi');
            $table->string('subjek_type');
            $table->unsignedBigInteger('subjek_id');
            $table->string('deskripsi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
