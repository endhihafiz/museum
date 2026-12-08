<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // 1. PENGUNJUNG
        // =============================================
        $pengunjungs = [
            ['nama' => 'Budi Santoso',       'email' => 'budi.santoso@gmail.com',      'no_hp' => '081234567890', 'alamat' => 'Jl. Pemuda No. 12, Kudus'],
            ['nama' => 'Siti Rahayu',        'email' => 'siti.rahayu@yahoo.com',        'no_hp' => '082345678901', 'alamat' => 'Jl. Sunan Kudus No. 45, Kudus'],
            ['nama' => 'Ahmad Fauzi',        'email' => 'ahmad.fauzi@gmail.com',        'no_hp' => '083456789012', 'alamat' => 'Jl. HM Subchan No. 8, Kudus'],
            ['nama' => 'Dewi Wulandari',     'email' => 'dewi.wulandari@gmail.com',     'no_hp' => '084567890123', 'alamat' => 'Jl. Kalimantan No. 22, Kudus'],
            ['nama' => 'Rizky Pratama',      'email' => 'rizky.pratama@gmail.com',      'no_hp' => '085678901234', 'alamat' => 'Jl. Ahmad Yani No. 33, Kudus'],
            ['nama' => 'Nurul Hidayah',      'email' => 'nurul.hidayah@gmail.com',      'no_hp' => '086789012345', 'alamat' => 'Jl. Veteran No. 17, Kudus'],
            ['nama' => 'Hendra Setiawan',    'email' => 'hendra.setiawan@gmail.com',    'no_hp' => '087890123456', 'alamat' => 'Jl. Mejobo No. 5, Kudus'],
            ['nama' => 'Yuliana Putri',      'email' => 'yuliana.putri@yahoo.com',      'no_hp' => '088901234567', 'alamat' => 'Jl. Diponegoro No. 9, Kudus'],
            ['nama' => 'Fajar Kurniawan',    'email' => 'fajar.kurniawan@gmail.com',    'no_hp' => '089012345678', 'alamat' => 'Jl. Sudirman No. 55, Kudus'],
            ['nama' => 'Indah Permatasari',  'email' => 'indah.permatasari@gmail.com',  'no_hp' => '081122334455', 'alamat' => 'Jl. Kartini No. 3, Kudus'],
            ['nama' => 'Wahyu Hidayat',      'email' => 'wahyu.hidayat@gmail.com',      'no_hp' => '082233445566', 'alamat' => 'Jl. Kesambi No. 14, Kudus'],
            ['nama' => 'Rina Marlina',       'email' => 'rina.marlina@gmail.com',       'no_hp' => '083344556677', 'alamat' => 'Jl. Pramuka No. 28, Kudus'],
        ];

        foreach ($pengunjungs as $p) {
            DB::table('pengunjungs')->insert(array_merge($p, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // =============================================
        // 2. RUANG
        // =============================================
        $ruangs = [
            ['nama_ruang' => 'Ruang Pameran Utama',    'kapasitas' => 150, 'lokasi' => 'Lantai 1 - Gedung A'],
            ['nama_ruang' => 'Ruang Kartini',          'kapasitas' => 80,  'lokasi' => 'Lantai 1 - Gedung B'],
            ['nama_ruang' => 'Aula Serbaguna',         'kapasitas' => 300, 'lokasi' => 'Lantai 2 - Gedung A'],
            ['nama_ruang' => 'Ruang Seminar',          'kapasitas' => 60,  'lokasi' => 'Lantai 2 - Gedung B'],
            ['nama_ruang' => 'Ruang Edukasi Anak',     'kapasitas' => 40,  'lokasi' => 'Lantai 1 - Gedung C'],
            ['nama_ruang' => 'Ruang Koleksi Khusus',   'kapasitas' => 30,  'lokasi' => 'Lantai 3 - Gedung A'],
        ];

        foreach ($ruangs as $r) {
            DB::table('ruangs')->insert(array_merge($r, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // =============================================
        // 3. KOLEKSI MUSEUM
        // =============================================
        $koleksis = [
            ['nama_koleksi' => 'Keris Pusaka Kartini',          'kategori' => 'Senjata Tradisional', 'tahun' => 1880, 'deskripsi' => 'Keris pusaka peninggalan keluarga Kartini yang digunakan dalam upacara adat.', 'status' => 'dipamerkan'],
            ['nama_koleksi' => 'Kain Batik Kudus Kuno',         'kategori' => 'Tekstil',             'tahun' => 1920, 'deskripsi' => 'Batik tulis Kudus dengan motif khas parijoto, berusia lebih dari 100 tahun.', 'status' => 'dipamerkan'],
            ['nama_koleksi' => 'Surat Kartini Original',        'kategori' => 'Dokumen Bersejarah',  'tahun' => 1899, 'deskripsi' => 'Replika surat Kartini yang dikirimkan kepada Stella Zeehandelaar.', 'status' => 'dipamerkan'],
            ['nama_koleksi' => 'Foto Kartini & Keluarga',       'kategori' => 'Fotografi',           'tahun' => 1900, 'deskripsi' => 'Koleksi foto langka R.A. Kartini bersama keluarga dan sahabatnya.', 'status' => 'dipamerkan'],
            ['nama_koleksi' => 'Perhiasan Emas Tradisional',    'kategori' => 'Perhiasan',           'tahun' => 1890, 'deskripsi' => 'Set perhiasan emas milik bangsawan Jawa era kolonial.', 'status' => 'disimpan'],
            ['nama_koleksi' => 'Gamelan Jawa Kuno',             'kategori' => 'Alat Musik',          'tahun' => 1875, 'deskripsi' => 'Seperangkat gamelan jawa dari era Mataram yang masih terawat.', 'status' => 'dipamerkan'],
            ['nama_koleksi' => 'Wayang Kulit Koleksi',          'kategori' => 'Seni Pertunjukan',    'tahun' => 1910, 'deskripsi' => 'Koleksi wayang kulit tokoh Mahabharata dan Ramayana.', 'status' => 'dipinjam'],
            ['nama_koleksi' => 'Tembikar Majapahit',            'kategori' => 'Arkeologi',           'tahun' => 1400, 'deskripsi' => 'Tembikar tanah liat peninggalan era Kerajaan Majapahit.', 'status' => 'dipamerkan'],
            ['nama_koleksi' => 'Naskah Kuno Jawa',              'kategori' => 'Naskah',              'tahun' => 1750, 'deskripsi' => 'Naskah lontar berisi ajaran moral dan sejarah kerajaan Jawa.', 'status' => 'disimpan'],
            ['nama_koleksi' => 'Lukisan Potret Kartini',        'kategori' => 'Seni Rupa',           'tahun' => 1902, 'deskripsi' => 'Lukisan potret R.A. Kartini karya pelukis Belanda era kolonial.', 'status' => 'dipamerkan'],
        ];

        foreach ($koleksis as $k) {
            DB::table('koleksi_museums')->insert(array_merge($k, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // =============================================
        // 4. KOLEKSI BUKU
        // =============================================
        $bukus = [
            ['judul' => 'Habis Gelap Terbitlah Terang',  'penulis' => 'R.A. Kartini',        'penerbit' => 'Balai Pustaka',      'tahun_terbit' => 1911, 'isbn' => '978-602-226-100-1', 'kategori' => 'Sejarah',    'jumlah_halaman' => 312, 'stok' => 5,  'kondisi' => 'baik'],
            ['judul' => 'Sejarah Kota Kudus',            'penulis' => 'Dr. Ahmad Zaini',     'penerbit' => 'IAIN Kudus Press',   'tahun_terbit' => 2015, 'isbn' => '978-602-8624-10-2', 'kategori' => 'Sejarah',    'jumlah_halaman' => 256, 'stok' => 8,  'kondisi' => 'baik'],
            ['judul' => 'Batik Kudus: Tradisi & Makna',  'penulis' => 'Siti Munawaroh',      'penerbit' => 'Museum Kartini',     'tahun_terbit' => 2018, 'isbn' => '978-602-1234-56-7', 'kategori' => 'Budaya',     'jumlah_halaman' => 180, 'stok' => 3,  'kondisi' => 'baik'],
            ['judul' => 'Wali Songo dan Islamisasi Jawa', 'penulis' => 'Prof. Masyhur',      'penerbit' => 'UIN Press',          'tahun_terbit' => 2012, 'isbn' => '978-602-8624-20-1', 'kategori' => 'Agama',      'jumlah_halaman' => 420, 'stok' => 6,  'kondisi' => 'baik'],
            ['judul' => 'Ensiklopedia Museum Indonesia',  'penulis' => 'Tim Penyusun',       'penerbit' => 'Kemendikbud',        'tahun_terbit' => 2020, 'isbn' => '978-602-9876-54-3', 'kategori' => 'Referensi',  'jumlah_halaman' => 640, 'stok' => 2,  'kondisi' => 'baik'],
            ['judul' => 'Keris: Senjata & Simbol Budaya', 'penulis' => 'Haryono Haryoguritno', 'penerbit' => 'Indonesia Book', 'tahun_terbit' => 2006, 'isbn' => '978-602-1111-11-1', 'kategori' => 'Budaya',     'jumlah_halaman' => 290, 'stok' => 4,  'kondisi' => 'baik'],
            ['judul' => 'Arkeologi Jawa Tengah',         'penulis' => 'Dr. Sugiyarto',       'penerbit' => 'UI Press',           'tahun_terbit' => 2019, 'isbn' => '978-602-2222-22-2', 'kategori' => 'Arkeologi',  'jumlah_halaman' => 350, 'stok' => 7,  'kondisi' => 'baik'],
        ];

        foreach ($bukus as $b) {
            DB::table('koleksi_buku')->insert(array_merge($b, [
                'deskripsi'  => 'Buku referensi koleksi Museum Kartini.',
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // =============================================
        // 5. KUNJUNGAN (30 hari terakhir)
        // =============================================
        $institusi = [
            'SDN 1 Kudus', 'SMPN 2 Kudus', 'SMAN 1 Kudus', 'Universitas Muria Kudus',
            'TK Al-Hikmah', 'SD Muhammadiyah Kudus', 'Dinas Pendidikan Kudus',
            'Pondok Pesantren Qudsiyyah', 'MI NU Banat', 'MTs Negeri Kudus',
        ];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            // Skip hari Minggu biar realistis
            if ($date->dayOfWeek === Carbon::SUNDAY) continue;

            $paud       = rand(0, 25);
            $sd         = rand(10, 60);
            $smp        = rand(5, 40);
            $sma        = rand(5, 35);
            $wna        = rand(0, 5);
            $umum       = rand(5, 30);
            $penelitian = rand(0, 8);
            $gratis     = rand(0, 10);
            $total      = $paud + $sd + $smp + $sma + $wna + $umum + $penelitian + $gratis;

            DB::table('kunjungan')->insert([
                'tanggal'    => $date->toDateString(),
                'paud'       => $paud,
                'sd'         => $sd,
                'smp'        => $smp,
                'sma'        => $sma,
                'wna'        => $wna,
                'umum'       => $umum,
                'penelitian' => $penelitian,
                'gratis'     => $gratis,
                'total'      => $total,
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            // Kunjungan detail per kunjungan
            $numInstitusi = rand(1, 3);
            for ($j = 0; $j < $numInstitusi; $j++) {
                DB::table('kunjungan_detail')->insert([
                    'kunjungan_id' => DB::getPdo()->lastInsertId(),
                    'nama_institusi' => $institusi[array_rand($institusi)],
                    'created_at'   => $date,
                    'updated_at'   => $date,
                ]);
            }
        }

        // =============================================
        // 6. PEMINJAMAN RUANG
        // =============================================
        $pengunjungIds = DB::table('pengunjungs')->pluck('id')->toArray();
        $ruangIds      = DB::table('ruangs')->pluck('id')->toArray();

        $dasarPeminjamans = [
            'Kegiatan seminar pendidikan tentang sejarah lokal',
            'Pameran karya seni siswa SMA se-Kabupaten Kudus',
            'Workshop batik untuk mahasiswa seni rupa',
            'Pertemuan komunitas pecinta sejarah Kudus',
            'Acara launching buku sejarah Museum Kartini',
            'Pelatihan pemandu wisata museum',
            'Kegiatan penelitian akademik mahasiswa',
            'Pertunjukan seni tradisional gamelan',
        ];

        $peminjamanRuangData = [];
        for ($i = 0; $i < 12; $i++) {
            $tglPinjam  = Carbon::today()->subDays(rand(1, 60));
            $sudahKembali = rand(0, 1);
            $peminjamanRuangData[] = [
                'pengunjung_id'    => $pengunjungIds[array_rand($pengunjungIds)],
                'ruang_id'         => $ruangIds[array_rand($ruangIds)],
                'tanggal_pinjam'   => $tglPinjam->toDateString(),
                'tanggal_kembali'  => $sudahKembali ? $tglPinjam->copy()->addDays(rand(1, 3))->toDateString() : null,
                'dasar_peminjaman' => $dasarPeminjamans[array_rand($dasarPeminjamans)],
                'keterangan'       => 'Peserta membawa perlengkapan sendiri.',
                'status'           => $sudahKembali ? 'dikembalikan' : 'dipinjam',
                'created_at'       => $tglPinjam,
                'updated_at'       => $tglPinjam,
            ];
        }

        DB::table('peminjaman_ruang')->insert($peminjamanRuangData);

        // =============================================
        // 7. PEMINJAMAN KOLEKSI
        // =============================================
        $koleksiIds = DB::table('koleksi_museums')->pluck('id')->toArray();

        $peminjamanKoleksiData = [];
        for ($i = 0; $i < 10; $i++) {
            $tglPinjam    = Carbon::today()->subDays(rand(1, 90));
            $sudahKembali = rand(0, 1);
            $peminjamanKoleksiData[] = [
                'pengunjung_id'        => $pengunjungIds[array_rand($pengunjungIds)],
                'koleksi_museum_id'    => $koleksiIds[array_rand($koleksiIds)],
                'nomor_regis'          => 'REG-' . strtoupper(substr(md5(rand()), 0, 6)),
                'tanggal_peminjaman'   => $tglPinjam->toDateString(),
                'tanggal_pengembalian' => $sudahKembali ? $tglPinjam->copy()->addDays(rand(7, 30))->toDateString() : null,
                'status'               => $sudahKembali ? 'dikembalikan' : 'dipinjam',
                'created_at'           => $tglPinjam,
                'updated_at'           => $tglPinjam,
            ];
        }

        DB::table('peminjaman_koleksis')->insert($peminjamanKoleksiData);

        // =============================================
        // 8. PEMINJAMAN BUKU
        // =============================================
        $bukuIds = DB::table('koleksi_buku')->pluck('id')->toArray();

        $peminjamanBukuData = [];
        for ($i = 0; $i < 14; $i++) {
            $tglPinjam    = Carbon::today()->subDays(rand(1, 60));
            $sudahKembali = rand(0, 1);
            $peminjamanBukuData[] = [
                'pengunjung_id'  => $pengunjungIds[array_rand($pengunjungIds)],
                'koleksi_buku_id'=> $bukuIds[array_rand($bukuIds)],
                'tanggal_pinjam' => $tglPinjam->toDateString(),
                'tanggal_kembali'=> $sudahKembali ? $tglPinjam->copy()->addDays(rand(3, 14))->toDateString() : null,
                'status'         => $sudahKembali ? 'dikembalikan' : 'dipinjam',
                'created_at'     => $tglPinjam,
                'updated_at'     => $tglPinjam,
            ];
        }

        DB::table('peminjaman_bukus')->insert($peminjamanBukuData);

        $this->command->info('✅ Sample data berhasil dibuat:');
        $this->command->info('   • 12 Pengunjung');
        $this->command->info('   •  6 Ruang');
        $this->command->info('   • 10 Koleksi Museum');
        $this->command->info('   •  7 Koleksi Buku');
        $this->command->info('   • ~25 Kunjungan (30 hari terakhir)');
        $this->command->info('   • 12 Peminjaman Ruang');
        $this->command->info('   • 10 Peminjaman Koleksi');
        $this->command->info('   • 14 Peminjaman Buku');
        $this->command->info('');
        $this->command->warn('   ⚠️  Hapus dengan: php artisan db:seed --class=CleanSampleDataSeeder');
    }
}
