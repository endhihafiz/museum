<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // (a) Buat tabel master data kategori
        Schema::create('kategori_koleksis', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        Schema::create('kategori_bukus', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        // (b) Isi tabel kategori dengan nilai distinct dari kolom string lama
        $now = now();

        $namaKoleksis = DB::table('koleksi_museums')
            ->select('kategori')
            ->distinct()
            ->pluck('kategori')
            ->filter(fn ($nama) => $nama !== null && trim($nama) !== '')
            ->map(fn ($nama) => trim($nama))
            ->unique();

        foreach ($namaKoleksis as $nama) {
            DB::table('kategori_koleksis')->insertOrIgnore([
                'nama' => $nama,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $namaBukus = DB::table('koleksi_buku')
            ->select('kategori')
            ->distinct()
            ->pluck('kategori')
            ->filter(fn ($nama) => $nama !== null && trim($nama) !== '')
            ->map(fn ($nama) => trim($nama))
            ->unique();

        foreach ($namaBukus as $nama) {
            DB::table('kategori_bukus')->insertOrIgnore([
                'nama' => $nama,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // (c) Tambah kolom kategori_id (FK nullable) ke kedua tabel koleksi
        Schema::table('koleksi_museums', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_koleksis')->nullOnDelete();
        });

        Schema::table('koleksi_buku', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_bukus')->nullOnDelete();
        });

        // (d) Isi kategori_id berdasarkan pencocokan nama string lama
        foreach (DB::table('kategori_koleksis')->get(['id', 'nama']) as $kategori) {
            DB::table('koleksi_museums')
                ->whereRaw('TRIM(kategori) = ?', [$kategori->nama])
                ->update(['kategori_id' => $kategori->id]);
        }

        foreach (DB::table('kategori_bukus')->get(['id', 'nama']) as $kategori) {
            DB::table('koleksi_buku')
                ->whereRaw('TRIM(kategori) = ?', [$kategori->nama])
                ->update(['kategori_id' => $kategori->id]);
        }

        // (e) Drop kolom string kategori lama
        Schema::table('koleksi_museums', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });

        Schema::table('koleksi_buku', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }

    public function down(): void
    {
        // Buat lagi kolom string kategori lama (nullable agar bisa diisi dulu)
        Schema::table('koleksi_museums', function (Blueprint $table) {
            $table->string('kategori')->nullable();
        });

        Schema::table('koleksi_buku', function (Blueprint $table) {
            $table->string('kategori', 50)->nullable();
        });

        // Isi kolom string dari nama kategori lewat kategori_id
        foreach (DB::table('kategori_koleksis')->get(['id', 'nama']) as $kategori) {
            DB::table('koleksi_museums')
                ->where('kategori_id', $kategori->id)
                ->update(['kategori' => $kategori->nama]);
        }

        foreach (DB::table('kategori_bukus')->get(['id', 'nama']) as $kategori) {
            DB::table('koleksi_buku')
                ->where('kategori_id', $kategori->id)
                ->update(['kategori' => $kategori->nama]);
        }

        // Drop FK + kolom kategori_id, lalu drop tabel kategori
        Schema::table('koleksi_museums', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
        });

        Schema::table('koleksi_buku', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
        });

        Schema::dropIfExists('kategori_bukus');
        Schema::dropIfExists('kategori_koleksis');
    }
};
