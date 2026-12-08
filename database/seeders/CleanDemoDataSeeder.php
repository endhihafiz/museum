<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CleanDemoDataSeeder extends Seeder
{
    /**
     * Hapus semua data demo dari database.
     * Jalankan: php artisan db:seed --class=CleanDemoDataSeeder
     */
    public function run(): void
    {
        // Nonaktifkan foreign key check sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('peminjaman_koleksis')->truncate();
        DB::table('peminjaman_bukus')->truncate();
        DB::table('peminjaman_ruang')->truncate();
        DB::table('kunjungan_detail')->truncate();
        DB::table('kunjungan')->truncate();
        DB::table('koleksi_buku')->truncate();
        DB::table('koleksi_museums')->truncate();
        DB::table('pengunjungs')->truncate();
        DB::table('ruangs')->truncate();

        // Aktifkan kembali
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('🧹 Semua data demo berhasil dihapus!');
        $this->command->info('   Tabel yang dibersihkan:');
        $this->command->info('   - peminjaman_koleksis');
        $this->command->info('   - peminjaman_bukus');
        $this->command->info('   - peminjaman_ruang');
        $this->command->info('   - kunjungan_detail');
        $this->command->info('   - kunjungan');
        $this->command->info('   - koleksi_buku');
        $this->command->info('   - koleksi_museums');
        $this->command->info('   - pengunjungs');
        $this->command->info('   - ruangs');
    }
}
