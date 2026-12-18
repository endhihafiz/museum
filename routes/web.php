<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\PeminjamanRuangController;
use App\Http\Controllers\KoleksiBukuController;
use App\Http\Controllers\PeminjamanKoleksiController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\KategoriBukuController;
use App\Http\Controllers\KategoriKoleksiController;
use App\Http\Controllers\KoleksiMuseumController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\PeminjamanBukuController;
use App\Http\Controllers\PerawatanKoleksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;

Route::get('/', function () {
    return redirect('/login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Protected Routes - Semua halaman memerlukan login (role: admin & petugas)
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kunjungan Routes
    Route::prefix('kunjungan')->name('kunjungan.')->group(function () {
        Route::get('/hari-ini', [KunjunganController::class, 'hariIni'])->name('hari-ini');
        Route::get('/riwayat', [KunjunganController::class, 'index'])->name('index');
        Route::get('/statistik', [KunjunganController::class, 'statistik'])->name('statistik');
        Route::get('/rekap-bulanan', [KunjunganController::class, 'rekapBulanan'])->name('rekap-bulanan');

        // API/Ajax Routes
        Route::get('/details', [KunjunganController::class, 'getDetailsByCategory'])->name('details');
        Route::get('/statistik-detail', [KunjunganController::class, 'getStatistikDetail'])->name('statistik.detail');
        Route::get('/data', [KunjunganController::class, 'getKunjunganByTanggal'])->name('data');
        Route::post('/quick-add', [KunjunganController::class, 'quickIncrement'])->name('quick-add');
        Route::post('/quick-add-with-detail', [KunjunganController::class, 'quickIncrementWithDetail'])->name('quick-add-detail');
        Route::post('/quick-minus', [KunjunganController::class, 'quickDecrement'])->name('quick-minus');
        Route::post('/quick-add-gratis', [KunjunganController::class, 'quickAddGratis'])->name('quick-add-gratis');
        Route::post('/quick-minus-gratis', [KunjunganController::class, 'quickMinusGratis'])->name('quick-minus-gratis');
        Route::post('/update-gratis', [KunjunganController::class, 'updateGratis'])->name('update-gratis');
        Route::put('/detail/{id}', [KunjunganController::class, 'updateDetail'])->name('detail.update');
        Route::delete('/detail/{id}', [KunjunganController::class, 'deleteDetail'])->name('detail.destroy');

        // Export/Import
        Route::get('/template', [KunjunganController::class, 'downloadTemplate'])->name('template');
        Route::get('/export', [KunjunganController::class, 'export'])->name('export');
        Route::get('/export-institusi', [KunjunganController::class, 'exportInstitusi'])->name('export-institusi');
        Route::post('/import', [KunjunganController::class, 'import'])->name('import');
    });

    // Standard Resource Routes for Kunjungan (store, update, destroy)
    Route::resource('kunjungan', KunjunganController::class)->except(['index', 'create', 'show', 'edit']);

    // Legacy Redirects
    Route::redirect('/riwayat-kunjungan', '/kunjungan/riwayat');
    Route::redirect('/statistik-institusi', '/kunjungan/statistik');
    Route::redirect('/kunjungan-hari-ini', '/kunjungan/hari-ini');

    // ==========================================
    // DATA MASTER
    // ==========================================

    // Peminjam Routes (CRUD + Export)
    Route::get('/peminjam/export', [PeminjamController::class, 'export'])->name('peminjam.export');
    Route::resource('peminjam', PeminjamController::class);

    // Legacy Redirects (URL lama Pengunjung -> Peminjam)
    Route::redirect('/pengunjung', '/peminjam');
    Route::redirect('/pengunjung/create', '/peminjam/create');
    Route::redirect('/pengunjung/{id}', '/peminjam/{id}');
    Route::redirect('/pengunjung/{id}/edit', '/peminjam/{id}/edit');

    // Data Master khusus admin
    Route::middleware('role:admin')->group(function () {
        // Koleksi Museum Routes (CRUD + Export)
        Route::get('/koleksi-museum/export', [KoleksiMuseumController::class, 'export'])->name('koleksi-museum.export');
        Route::resource('koleksi-museum', KoleksiMuseumController::class);

        // Kategori Koleksi Routes (CRUD, master data khusus admin)
        Route::resource('kategori-koleksi', KategoriKoleksiController::class);

        // Ruang Routes (CRUD)
        Route::resource('ruang', RuangController::class);

        // Kelola Pengguna Routes (CRUD, khusus admin)
        Route::resource('users', UserController::class);

        // Log Aktivitas (audit trail, khusus admin)
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });

    // ==========================================
    // PEMINJAMAN
    // ==========================================

    // Peminjaman Ruang Routes
    Route::prefix('peminjaman-ruang')->name('peminjaman-ruang.')->group(function () {
        Route::get('/{id}/cetak-bukti', [PeminjamanRuangController::class, 'cetakBukti'])->name('cetak-bukti');
        Route::get('/template', [PeminjamanRuangController::class, 'downloadTemplate'])->name('template');
        Route::get('/export', [PeminjamanRuangController::class, 'export'])->name('export');
        Route::post('/import', [PeminjamanRuangController::class, 'import'])->name('import');
        // Kembalikan satu klik dari daftar (otorisasi sama seperti edit:
        // grup auth + role:admin,petugas di atas)
        Route::patch('/{peminjamanRuang}/kembalikan', [PeminjamanRuangController::class, 'kembalikan'])->name('kembalikan');
    });
    Route::resource('peminjaman-ruang', PeminjamanRuangController::class);

    // Peminjaman Koleksi Routes
    Route::prefix('peminjaman-koleksi')->name('peminjaman-koleksi.')->group(function () {
        Route::get('/{id}/cetak-berita-acara', [PeminjamanKoleksiController::class, 'cetakBeritaAcara'])->name('cetak-berita-acara');
        Route::get('/template', [PeminjamanKoleksiController::class, 'downloadTemplate'])->name('template');
        Route::get('/export', [PeminjamanKoleksiController::class, 'export'])->name('export');
        Route::post('/import', [PeminjamanKoleksiController::class, 'import'])->name('import');
        Route::patch('/{peminjamanKoleksi}/kembalikan', [PeminjamanKoleksiController::class, 'kembalikan'])->name('kembalikan');
    });
    Route::resource('peminjaman-koleksi', PeminjamanKoleksiController::class);

    // Peminjaman Buku Routes
    Route::prefix('peminjaman-buku')->name('peminjaman-buku.')->group(function () {
        Route::get('/export', [PeminjamanBukuController::class, 'export'])->name('export');
        Route::patch('/{peminjamanBuku}/kembalikan', [PeminjamanBukuController::class, 'kembalikan'])->name('kembalikan');
    });
    Route::resource('peminjaman-buku', PeminjamanBukuController::class);

    // ==========================================
    // PERAWATAN / KONSERVASI KOLEKSI
    // ==========================================

    // Perawatan Koleksi Routes (CRUD + Export, operasional: admin & petugas)
    Route::get('/perawatan-koleksi/export', [PerawatanKoleksiController::class, 'export'])->name('perawatan-koleksi.export');
    Route::resource('perawatan-koleksi', PerawatanKoleksiController::class);

    // ==========================================
    // BUKU / KOLEKSI BUKU
    // ==========================================

    // Koleksi Buku Routes (khusus admin)
    Route::middleware('role:admin')->group(function () {
        Route::prefix('koleksi-buku')->name('koleksi-buku.')->group(function () {
            Route::get('/template', [KoleksiBukuController::class, 'downloadTemplate'])->name('template');
            Route::get('/export', [KoleksiBukuController::class, 'export'])->name('export');
            Route::post('/import', [KoleksiBukuController::class, 'import'])->name('import');
        });
        Route::resource('koleksi-buku', KoleksiBukuController::class);

        // Kategori Buku Routes (CRUD, master data khusus admin)
        Route::resource('kategori-buku', KategoriBukuController::class);
    });

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});
