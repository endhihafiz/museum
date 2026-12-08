<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('koleksi_museums', function (Blueprint $table) {
            $table->string('nomor_registrasi')->nullable()->unique();
            $table->string('foto')->nullable();
            $table->string('kondisi')->nullable();
            $table->string('lokasi_simpan')->nullable();
            $table->string('asal_perolehan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('koleksi_museums', function (Blueprint $table) {
            $table->dropUnique(['nomor_registrasi']);
            $table->dropColumn(['nomor_registrasi', 'foto', 'kondisi', 'lokasi_simpan', 'asal_perolehan']);
        });
    }
};
