<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    /**
     * Seeder DATA DEMO — untuk keperluan screenshot / dokumentasi.
     * Jalankan: php artisan db:seed --class=DemoDataSeeder
     * Hapus    : php artisan db:seed --class=CleanDemoDataSeeder
     */
    public function run(): void
    {
        $now = Carbon::now();

        // ─────────────────────────────────────────────
        // 1. RUANG
        // ─────────────────────────────────────────────
        $ruangIds = [];
        $ruangs = [
            ['nama_ruang' => 'Ruang Kartini',       'kapasitas' => 80,  'lokasi' => 'Lantai 1, Sayap Timur'],
            ['nama_ruang' => 'Ruang Batik Nusantara','kapasitas' => 60,  'lokasi' => 'Lantai 1, Sayap Barat'],
            ['nama_ruang' => 'Ruang Perjuangan',     'kapasitas' => 100, 'lokasi' => 'Lantai 2, Sayap Utara'],
            ['nama_ruang' => 'Aula Serbaguna',       'kapasitas' => 200, 'lokasi' => 'Gedung Utama, Lantai 1'],
            ['nama_ruang' => 'Ruang Riset & Studi',  'kapasitas' => 30,  'lokasi' => 'Lantai 2, Sayap Selatan'],
        ];
        foreach ($ruangs as $r) {
            $ruangIds[] = DB::table('ruangs')->insertGetId(array_merge($r, [
                'created_at' => $now, 'updated_at' => $now,
            ]));
        }

        // ─────────────────────────────────────────────
        // 2. KOLEKSI MUSEUM
        // ─────────────────────────────────────────────
        $koleksiIds = [];
        $koleksis = [
            ['nama_koleksi' => 'Keris Pusaka Kartini',          'kategori' => 'Senjata Tradisional', 'tahun' => 1895, 'status' => 'dipamerkan', 'deskripsi' => 'Keris peninggalan era Kartini dengan ukiran khas Jawa.'],
            ['nama_koleksi' => 'Batik Tulis Jepara Kuno',       'kategori' => 'Tekstil',             'tahun' => 1900, 'status' => 'dipamerkan', 'deskripsi' => 'Batik tulis halus bermotif parang, dibuat pengrajin Jepara.'],
            ['nama_koleksi' => 'Foto Dokumentasi R.A. Kartini', 'kategori' => 'Arsip Foto',          'tahun' => 1898, 'status' => 'dipamerkan', 'deskripsi' => 'Koleksi foto asli Kartini semasa hidup.'],
            ['nama_koleksi' => 'Meja Tulis Kartini',            'kategori' => 'Furnitur Antik',      'tahun' => 1902, 'status' => 'disimpan',   'deskripsi' => 'Meja tulis kayu jati tempat Kartini menulis surat-suratnya.'],
            ['nama_koleksi' => 'Surat Asli Kartini ke Stella',  'kategori' => 'Arsip Surat',         'tahun' => 1899, 'status' => 'dipamerkan', 'deskripsi' => 'Surat berbahasa Belanda kepada sahabat penanya di negeri Belanda.'],
            ['nama_koleksi' => 'Perhiasan Emas Bangsawan Jawa', 'kategori' => 'Perhiasan',           'tahun' => 1880, 'status' => 'dipamerkan', 'deskripsi' => 'Perhiasan emas buatan pengrajin Jepara abad ke-19.'],
            ['nama_koleksi' => 'Gamelan Seperangkat',           'kategori' => 'Alat Musik',          'tahun' => 1910, 'status' => 'dipinjam',   'deskripsi' => 'Satu set gamelan Jawa lengkap, masih berfungsi.'],
            ['nama_koleksi' => 'Wayang Kulit Panakawan',        'kategori' => 'Seni Pertunjukan',    'tahun' => 1905, 'status' => 'dipamerkan', 'deskripsi' => 'Wayang kulit tokoh Semar, Gareng, Petruk, dan Bagong.'],
        ];
        foreach ($koleksis as $k) {
            $koleksiIds[] = DB::table('koleksi_museums')->insertGetId(array_merge($k, [
                'created_at' => $now, 'updated_at' => $now,
            ]));
        }

        // ─────────────────────────────────────────────
        // 3. PENGUNJUNG
        // ─────────────────────────────────────────────
        $pengunjungIds = [];
        $pengunjungs = [
            ['nama' => 'Siti Rahayu',        'email' => 'siti.rahayu@gmail.com',     'no_hp' => '081234567890', 'alamat' => 'Jl. Pemuda No. 12, Kudus'],
            ['nama' => 'Budi Santoso',       'email' => 'budi.santoso@yahoo.com',    'no_hp' => '082345678901', 'alamat' => 'Jl. Diponegoro No. 5, Jepara'],
            ['nama' => 'Dewi Lestari',       'email' => 'dewi.lestari@gmail.com',    'no_hp' => '083456789012', 'alamat' => 'Jl. Ahmad Yani No. 88, Semarang'],
            ['nama' => 'Agus Prasetyo',      'email' => 'agus.prasetyo@outlook.com', 'no_hp' => '084567890123', 'alamat' => 'Jl. Kartini No. 3, Rembang'],
            ['nama' => 'Nur Hidayah',        'email' => 'nurhidayah@gmail.com',      'no_hp' => '085678901234', 'alamat' => 'Jl. Sunan Kudus No. 21, Kudus'],
            ['nama' => 'Rizky Firmansyah',   'email' => 'rizky.f@gmail.com',         'no_hp' => '086789012345', 'alamat' => 'Jl. Gatot Subroto No. 7, Demak'],
            ['nama' => 'Anita Wijayanti',    'email' => 'anita.w@gmail.com',         'no_hp' => '087890123456', 'alamat' => 'Jl. Kenanga No. 15, Pati'],
            ['nama' => 'Dr. Hendra Kusuma',  'email' => 'hendra.k@undip.ac.id',      'no_hp' => '088901234567', 'alamat' => 'Jl. Prof. Soedarto, Semarang'],
            ['nama' => 'Rina Marlina',       'email' => 'rina.marlina@gmail.com',    'no_hp' => '089012345678', 'alamat' => 'Jl. Veteran No. 33, Jepara'],
            ['nama' => 'Fajar Nugroho',      'email' => 'fajar.n@gmail.com',         'no_hp' => '081122334455', 'alamat' => 'Jl. Mawar No. 9, Kudus'],
        ];
        foreach ($pengunjungs as $p) {
            $pengunjungIds[] = DB::table('pengunjungs')->insertGetId(array_merge($p, [
                'created_at' => $now, 'updated_at' => $now,
            ]));
        }

        // ─────────────────────────────────────────────
        // 4. KOLEKSI BUKU
        // ─────────────────────────────────────────────
        $bukuIds = [];
        $bukus = [
            ['judul' => 'Habis Gelap Terbitlah Terang',     'penulis' => 'R.A. Kartini',    'penerbit' => 'Balai Pustaka',    'tahun_terbit' => 1911, 'isbn' => '978-979-407-001-2', 'kategori' => 'Sejarah',      'jumlah_halaman' => 312, 'stok' => 5, 'kondisi' => 'Baik',  'deskripsi' => 'Kumpulan surat-surat Kartini yang diterbitkan pertama kali.'],
            ['judul' => 'Sejarah Museum Kartini Jepara',    'penulis' => 'Tim Penyusun',     'penerbit' => 'Dinas Kebudayaan', 'tahun_terbit' => 2010, 'isbn' => '978-602-1234-56-7', 'kategori' => 'Sejarah',      'jumlah_halaman' => 180, 'stok' => 3, 'kondisi' => 'Baik',  'deskripsi' => 'Dokumentasi lengkap perjalanan Museum Kartini Jepara.'],
            ['judul' => 'Batik Jawa: Motif dan Makna',      'penulis' => 'Harini Suwasono',  'penerbit' => 'Gramedia',         'tahun_terbit' => 2015, 'isbn' => '978-602-03-2345-1','kategori' => 'Seni Budaya',  'jumlah_halaman' => 256, 'stok' => 4, 'kondisi' => 'Baik',  'deskripsi' => 'Eksplorasi mendalam tentang filosofi motif batik Jawa.'],
            ['judul' => 'Perempuan di Titik Nol',           'penulis' => 'Nawal El Saadawi', 'penerbit' => 'Yayasan Obor',     'tahun_terbit' => 2004, 'isbn' => '978-979-461-456-0','kategori' => 'Sastra',       'jumlah_halaman' => 198, 'stok' => 2, 'kondisi' => 'Cukup', 'deskripsi' => 'Novel tentang perjuangan perempuan dalam masyarakat patriarki.'],
            ['judul' => 'Ensiklopedia Budaya Jawa',         'penulis' => 'Koentjaraningrat',  'penerbit' => 'UI Press',         'tahun_terbit' => 1994, 'isbn' => '978-979-456-032-4','kategori' => 'Referensi',    'jumlah_halaman' => 540, 'stok' => 2, 'kondisi' => 'Cukup', 'deskripsi' => 'Referensi komprehensif kebudayaan masyarakat Jawa.'],
            ['judul' => 'Kartini: Biografi Lengkap',        'penulis' => 'Sitisoemandari',   'penerbit' => 'Gunung Agung',     'tahun_terbit' => 1979, 'isbn' => null,               'kategori' => 'Biografi',     'jumlah_halaman' => 420, 'stok' => 3, 'kondisi' => 'Cukup', 'deskripsi' => 'Biografi paling komprehensif tentang kehidupan R.A. Kartini.'],
            ['judul' => 'Arsitektur Tradisional Jepara',    'penulis' => 'Ahmad Fanani',     'penerbit' => 'Andi Publisher',   'tahun_terbit' => 2009, 'isbn' => '978-979-29-1120-3', 'kategori' => 'Seni Budaya',  'jumlah_halaman' => 290, 'stok' => 3, 'kondisi' => 'Baik',  'deskripsi' => 'Kajian arsitektur rumah dan ukiran kayu Jepara.'],
            ['judul' => 'Wayang Kulit: Seni dan Filsafat',  'penulis' => 'Sri Mulyono',      'penerbit' => 'Gunung Agung',     'tahun_terbit' => 1982, 'isbn' => null,               'kategori' => 'Seni Budaya',  'jumlah_halaman' => 310, 'stok' => 2, 'kondisi' => 'Cukup', 'deskripsi' => 'Makna filosofis di balik seni pertunjukan wayang kulit.'],
        ];
        foreach ($bukus as $b) {
            $bukuIds[] = DB::table('koleksi_buku')->insertGetId(array_merge($b, [
                'created_at' => $now, 'updated_at' => $now,
            ]));
        }

        // ─────────────────────────────────────────────
        // 5. KUNJUNGAN (30 hari terakhir)
        // ─────────────────────────────────────────────
        $kunjunganData = [
            // [paud, sd, smp, sma, wna, umum, penelitian, gratis]
            [5, 40, 20, 15,  0, 30,  5, 10],
            [0, 60, 35, 20,  2, 45,  8, 15],
            [8, 55, 28, 18,  1, 38,  6, 12],
            [0,  0,  0,  0,  0,  0,  0,  0],  // tutup
            [0,  0,  0,  0,  0,  0,  0,  0],  // tutup
            [10, 70, 40, 25, 3, 55,  9, 20],
            [6,  48, 22, 17, 1, 40,  7, 14],
            [4,  35, 18, 12, 0, 28,  4, 10],
            [0,  80, 45, 30, 4, 65, 12, 25],
            [12, 65, 38, 22, 2, 50, 10, 18],
            [0,  0,  0,  0,  0,  0,  0,  0],  // tutup
            [0,  0,  0,  0,  0,  0,  0,  0],  // tutup
            [7,  52, 30, 20, 1, 42,  8, 15],
            [5,  44, 25, 16, 0, 35,  6, 12],
            [9,  58, 32, 21, 3, 47,  9, 17],
            [0,  75, 42, 28, 5, 60, 11, 22],
            [11, 68, 37, 24, 2, 54,  9, 19],
            [0,  0,  0,  0,  0,  0,  0,  0],  // tutup
            [0,  0,  0,  0,  0,  0,  0,  0],  // tutup
            [8,  62, 36, 23, 1, 48, 10, 18],
            [6,  50, 28, 19, 2, 40,  7, 14],
            [4,  42, 24, 15, 0, 33,  5, 11],
            [13, 85, 48, 32, 6, 68, 13, 26],
            [10, 72, 41, 27, 3, 57, 11, 20],
            [0,  0,  0,  0,  0,  0,  0,  0],  // tutup
            [0,  0,  0,  0,  0,  0,  0,  0],  // tutup
            [7,  55, 31, 21, 1, 44,  8, 16],
            [9,  60, 34, 22, 2, 49,  9, 17],
            [11, 66, 38, 25, 3, 53, 10, 19],
            [15, 90, 50, 35, 7, 72, 14, 28], // hari ini
        ];

        $institusiMap = [
            'sd'         => ['SDN 1 Jepara', 'SDN 2 Kudus', 'SD Kartini Rembang', 'MI Nurul Huda'],
            'smp'        => ['SMPN 1 Jepara', 'SMPN 3 Kudus', 'MTs Miftahul Ulum'],
            'sma'        => ['SMAN 1 Jepara', 'SMKN 2 Kudus', 'MA Qudsiyyah'],
            'umum'       => ['Umum / Mandiri'],
            'penelitian' => ['Universitas Diponegoro', 'UIN Walisongo', 'Universitas Muria Kudus'],
            'paud'       => ['TK Aisyiyah', 'PAUD Kartini'],
            'wna'        => ['Delegasi Belanda', 'Turis Mancanegara'],
            'gratis'     => ['Kunjungan Gratis Pemkab', 'Anak Yatim Piatu'],
        ];

        $kunjunganIds = [];
        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::today()->subDays(29 - $i)->toDateString();
            $d    = $kunjunganData[$i];

            $kunjunganId = DB::table('kunjungan')->insertGetId([
                'tanggal'    => $date,
                'paud'       => $d[0],
                'sd'         => $d[1],
                'smp'        => $d[2],
                'sma'        => $d[3],
                'wna'        => $d[4],
                'umum'       => $d[5],
                'penelitian' => $d[6],
                'gratis'     => $d[7],
                'keterangan' => ($d[1] + $d[2] + $d[3] == 0) ? 'Hari libur / museum tutup' : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $kunjunganIds[] = $kunjunganId;

            // kunjungan_detail
            $kategoriMap = ['paud' => 0, 'sd' => 1, 'smp' => 2, 'sma' => 3, 'wna' => 4, 'umum' => 5, 'penelitian' => 6, 'gratis' => 7];
            foreach ($kategoriMap as $kat => $idx) {
                if ($d[$idx] > 0 && isset($institusiMap[$kat])) {
                    $institusi = $institusiMap[$kat][array_rand($institusiMap[$kat])];
                    DB::table('kunjungan_detail')->insert([
                        'kunjungan_id' => $kunjunganId,
                        'kategori'     => $kat,
                        'institusi'    => $institusi,
                        'jumlah'       => $d[$idx],
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ]);
                }
            }
        }

        // ─────────────────────────────────────────────
        // 6. PEMINJAMAN RUANG
        // ─────────────────────────────────────────────
        $peminjamanRuang = [
            [0, 0, Carbon::today()->subDays(10), Carbon::today()->subDays(8),  'Kegiatan seminar kebudayaan Jawa',           'Acara berjalan lancar',       'dikembalikan'],
            [1, 1, Carbon::today()->subDays(7),  Carbon::today()->subDays(5),  'Pameran batik nusantara tingkat provinsi',   null,                          'dikembalikan'],
            [2, 2, Carbon::today()->subDays(5),  Carbon::today()->subDays(3),  'Acara peringatan hari Kartini',              'Dihadiri 150 peserta',        'dikembalikan'],
            [3, 3, Carbon::today()->subDays(3),  Carbon::today()->addDays(2),  'Workshop penelitian sejarah lokal',          null,                          'dipinjam'],
            [4, 4, Carbon::today()->subDays(1),  Carbon::today()->addDays(1),  'Studi kelompok mahasiswa sejarah UNDIP',     null,                          'dipinjam'],
            [5, 0, Carbon::today(),              Carbon::today()->addDays(3),  'Pameran foto dokumentasi kemerdekaan',       null,                          'dipinjam'],
            [6, 2, Carbon::today()->subDays(15), Carbon::today()->subDays(13), 'Seminar pendidikan karakter berbasis budaya', 'Peserta 80 guru se-Jepara',  'dikembalikan'],
            [7, 1, Carbon::today()->subDays(20), Carbon::today()->subDays(18), 'Diskusi budaya komunitas pecinta sejarah',   null,                          'dikembalikan'],
        ];
        foreach ($peminjamanRuang as $pr) {
            DB::table('peminjaman_ruang')->insert([
                'pengunjung_id'    => $pengunjungIds[$pr[0] % count($pengunjungIds)],
                'ruang_id'         => $ruangIds[$pr[1] % count($ruangIds)],
                'tanggal_pinjam'   => $pr[2]->toDateString(),
                'tanggal_kembali'  => $pr[3]->toDateString(),
                'dasar_peminjaman' => $pr[4],
                'keterangan'       => $pr[5],
                'status'           => $pr[6],
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }

        // ─────────────────────────────────────────────
        // 7. PEMINJAMAN BUKU
        // ─────────────────────────────────────────────
        $peminjamanBuku = [
            [0, 0, Carbon::today()->subDays(14), Carbon::today()->subDays(7),  'dikembalikan'],
            [1, 1, Carbon::today()->subDays(10), Carbon::today()->subDays(3),  'dikembalikan'],
            [2, 2, Carbon::today()->subDays(8),  Carbon::today()->addDays(6),  'dipinjam'],
            [3, 3, Carbon::today()->subDays(5),  Carbon::today()->addDays(9),  'dipinjam'],
            [4, 4, Carbon::today()->subDays(3),  Carbon::today()->addDays(11), 'dipinjam'],
            [5, 5, Carbon::today()->subDays(20), Carbon::today()->subDays(6),  'dikembalikan'],
            [6, 6, Carbon::today()->subDays(2),  Carbon::today()->addDays(12), 'dipinjam'],
            [7, 7, Carbon::today()->subDays(12), Carbon::today()->subDays(5),  'dikembalikan'],
            [8, 0, Carbon::today()->subDays(1),  Carbon::today()->addDays(13), 'dipinjam'],
            [9, 1, Carbon::today(),              Carbon::today()->addDays(14), 'dipinjam'],
        ];
        foreach ($peminjamanBuku as $pb) {
            DB::table('peminjaman_bukus')->insert([
                'pengunjung_id'   => $pengunjungIds[$pb[0] % count($pengunjungIds)],
                'koleksi_buku_id' => $bukuIds[$pb[1] % count($bukuIds)],
                'tanggal_pinjam'  => $pb[2]->toDateString(),
                'tanggal_kembali' => $pb[3]->toDateString(),
                'status'          => $pb[4],
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);
        }

        // ─────────────────────────────────────────────
        // 8. PEMINJAMAN KOLEKSI
        // ─────────────────────────────────────────────
        $peminjamanKoleksi = [
            [0, 0, 'MUS-2026-001', Carbon::today()->subDays(12), Carbon::today()->subDays(5),  'dikembalikan'],
            [1, 1, 'MUS-2026-002', Carbon::today()->subDays(9),  Carbon::today()->subDays(2),  'dikembalikan'],
            [2, 2, 'MUS-2026-003', Carbon::today()->subDays(6),  Carbon::today()->addDays(8),  'dipinjam'],
            [3, 3, 'MUS-2026-004', Carbon::today()->subDays(4),  Carbon::today()->addDays(10), 'dipinjam'],
            [4, 4, 'MUS-2026-005', Carbon::today()->subDays(2),  Carbon::today()->addDays(12), 'dipinjam'],
            [5, 5, 'MUS-2026-006', Carbon::today()->subDays(18), Carbon::today()->subDays(4),  'dikembalikan'],
            [6, 6, 'MUS-2026-007', Carbon::today()->subDays(1),  Carbon::today()->addDays(13), 'dipinjam'],
        ];
        foreach ($peminjamanKoleksi as $pk) {
            DB::table('peminjaman_koleksis')->insert([
                'pengunjung_id'       => $pengunjungIds[$pk[0] % count($pengunjungIds)],
                'koleksi_museum_id'   => $koleksiIds[$pk[1] % count($koleksiIds)],
                'nomor_regis'         => $pk[2],
                'tanggal_peminjaman'  => $pk[3]->toDateString(),
                'tanggal_pengembalian'=> $pk[4]->toDateString(),
                'status'              => $pk[5],
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);
        }

        $this->command->info('✅ Data demo berhasil ditambahkan!');
        $this->command->info('   - ' . count($ruangIds)       . ' ruang');
        $this->command->info('   - ' . count($koleksiIds)     . ' koleksi museum');
        $this->command->info('   - ' . count($pengunjungIds)  . ' pengunjung');
        $this->command->info('   - ' . count($bukuIds)        . ' buku');
        $this->command->info('   - 30 data kunjungan (30 hari terakhir)');
        $this->command->info('   - ' . count($peminjamanRuang)   . ' peminjaman ruang');
        $this->command->info('   - ' . count($peminjamanBuku)    . ' peminjaman buku');
        $this->command->info('   - ' . count($peminjamanKoleksi) . ' peminjaman koleksi');
        $this->command->warn('⚠️  Setelah screenshot, jalankan: php artisan db:seed --class=CleanDemoDataSeeder');
    }
}
