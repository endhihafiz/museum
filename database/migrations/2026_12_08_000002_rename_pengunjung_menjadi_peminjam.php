<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rename entitas master data "Pengunjung" menjadi "Peminjam".
     *
     * Hanya rename tabel & kolom (data dipertahankan persis):
     * - Tabel pengunjungs -> peminjams
     * - Kolom pengunjung_id -> peminjam_id di peminjaman_ruang,
     *   peminjaman_koleksis, dan peminjaman_bukus
     * - Foreign key dibuat ulang mengarah ke peminjams dengan
     *   perilaku onDelete('cascade') yang sama seperti semula.
     */
    public function up(): void
    {
        // 1. Lepas foreign key pengunjung_id di ketiga tabel peminjaman
        Schema::table('peminjaman_ruang', function (Blueprint $table) {
            $table->dropForeign(['pengunjung_id']);
        });
        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->dropForeign(['pengunjung_id']);
        });
        Schema::table('peminjaman_bukus', function (Blueprint $table) {
            $table->dropForeign(['pengunjung_id']);
        });

        // 2. Rename kolom pengunjung_id -> peminjam_id
        Schema::table('peminjaman_ruang', function (Blueprint $table) {
            $table->renameColumn('pengunjung_id', 'peminjam_id');
        });
        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->renameColumn('pengunjung_id', 'peminjam_id');
        });
        Schema::table('peminjaman_bukus', function (Blueprint $table) {
            $table->renameColumn('pengunjung_id', 'peminjam_id');
        });

        // 3. Rename tabel induk pengunjungs -> peminjams
        Schema::rename('pengunjungs', 'peminjams');

        // 4. Pasang kembali foreign key peminjam_id -> peminjams(id), cascade
        Schema::table('peminjaman_ruang', function (Blueprint $table) {
            $table->foreign('peminjam_id')->references('id')->on('peminjams')->onDelete('cascade');
        });
        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->foreign('peminjam_id')->references('id')->on('peminjams')->onDelete('cascade');
        });
        Schema::table('peminjaman_bukus', function (Blueprint $table) {
            $table->foreign('peminjam_id')->references('id')->on('peminjams')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Lepas foreign key peminjam_id
        Schema::table('peminjaman_ruang', function (Blueprint $table) {
            $table->dropForeign(['peminjam_id']);
        });
        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->dropForeign(['peminjam_id']);
        });
        Schema::table('peminjaman_bukus', function (Blueprint $table) {
            $table->dropForeign(['peminjam_id']);
        });

        // 2. Rename tabel peminjams -> pengunjungs
        Schema::rename('peminjams', 'pengunjungs');

        // 3. Rename kolom peminjam_id -> pengunjung_id
        Schema::table('peminjaman_ruang', function (Blueprint $table) {
            $table->renameColumn('peminjam_id', 'pengunjung_id');
        });
        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->renameColumn('peminjam_id', 'pengunjung_id');
        });
        Schema::table('peminjaman_bukus', function (Blueprint $table) {
            $table->renameColumn('peminjam_id', 'pengunjung_id');
        });

        // 4. Pasang kembali foreign key pengunjung_id -> pengunjungs(id), cascade
        Schema::table('peminjaman_ruang', function (Blueprint $table) {
            $table->foreign('pengunjung_id')->references('id')->on('pengunjungs')->onDelete('cascade');
        });
        Schema::table('peminjaman_koleksis', function (Blueprint $table) {
            $table->foreign('pengunjung_id')->references('id')->on('pengunjungs')->onDelete('cascade');
        });
        Schema::table('peminjaman_bukus', function (Blueprint $table) {
            $table->foreign('pengunjung_id')->references('id')->on('pengunjungs')->onDelete('cascade');
        });
    }
};
