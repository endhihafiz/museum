# Buku Panduan Penggunaan Sistem Informasi Museum Kartini

Selamat datang di Sistem Informasi Museum Kartini. Dokumen ini berisi panduan lengkap penggunaan aplikasi web ini, mulai dari cara login hingga penggunaan setiap fitur yang tersedia.

## Daftar Isi
1. [Akses Awal & Login](#1-akses-awal--login)
2. [Dashboard](#2-dashboard)
3. [Manajemen Pengunjung](#3-manajemen-pengunjung)
   - [Pengunjung Hari Ini](#31-pengunjung-hari-ini)
   - [Riwayat Pengunjung](#32-riwayat-pengunjung)
   - [Statistik Institusi](#33-statistik-institusi)
4. [Peminjaman Ruang](#4-peminjaman-ruang)
5. [Koleksi Buku](#5-koleksi-buku)
6. [Profil & Keamanan](#6-profil--keamanan)

---

## 1. Akses Awal & Login

Sebelum masuk ke dalam sistem, Anda harus memiliki akun yang terdaftar sebagai admin.

1.  Buka aplikasi melalui browser. Anda akan diarahkan ke halaman **Login**.
2.  Masukkan **Email** dan **Password** Anda.
3.  Klik tombol **Login**.
4.  Jika berhasil, Anda akan diarahkan ke halaman **Dashboard**.

> Email = admin@museum.com
> Password = Admin123.

---

## 2. Dashboard

Halaman Dashboard adalah halaman utama yang muncul setelah login. Halaman ini memberikan ringkasan cepat mengenai status sistem saat ini.

-   **Navigasi Sidebar**: Di sebelah kiri layar terdapat menu navigasi untuk mengakses seluruh fitur aplikasi. Menu ini dapat diperkecil (collapse) dengan menekan tombol panah di bagian atas sidebar.
-   **Top Bar**: Menampilkan informasi pengguna yang sedang login dan menu dropdown untuk profil/logout.

---

## 3. Manajemen Pengunjung

Fitur ini digunakan untuk mencatat dan memantau data pengunjung museum. Terdapat tiga menu utama:

### 3.1. Pengunjung Hari Ini
Menu ini dirancang untuk operasional harian di meja resepsionis/loket.

*   **Akses**: Klik menu **Pengunjung** -> **Pengunjung Hari Ini**.
*   **Fungsi**:
    *   **Quick Count**: Menambah jumlah pengunjung secara cepat dengan tombol `+` (Tambah) atau mengurangi dengan tombol `-` (Kurang) untuk berbagai kategori (Umum, Pelajar, Mahasiswa, Wisman).
    *   **Gratis**: Mencatat pengunjung kategori gratis/khusus.
    *   **Real-time Update**: Data yang diinput di halaman ini akan langsung tersimpan ke database untuk tanggal hari ini.

### 3.2. Riwayat Pengunjung
Menu ini digunakan untuk melihat data pengunjung yang telah lampau atau melakukan manajemen data lebih rinci.

*   **Akses**: Klik menu **Pengunjung** -> **Riwayat Pengunjung**.
*   **Fitur**:
    *   **Tabel Data**: Menampilkan daftar riwayat kunjungan.
    *   **Export Excel**: Mengunduh data pengunjung dalam format Excel. Klik tombol **Export** untuk melakukan pengunduhan.
    *   **Import Data**: Memasukkan data pengunjung secara massal dari file Excel.
        1.  Klik **Download Template** untuk mendapatkan format file yang benar.
        2.  Isi file template tersebut dengan data pengunjung.
        3.  Klik tombol **Import**, pilih file yang sudah diisi, lalu upload.

### 3.3. Statistik Institusi
Menu ini menampilkan visualisasi data pengunjung berdasarkan institusi atau kategori lainnya.

*   **Akses**: Klik menu **Pengunjung** -> **Statistik Institusi**.
*   **Fungsi**: Melihat grafik atau rekapitulasi data untuk keperluan laporan dan analisis.

---

## 4. Peminjaman Ruang

Fitur ini digunakan untuk mengelola data peminjaman ruang di area museum.

*   **Akses**: Klik menu **Peminjaman** -> **Peminjaman Ruang**.
*   **Fitur Utama**:
    *   **Tambah Data**: Klik tombol **Tambah** (atau ikon `+`) untuk mencatat peminjaman baru. Isi formulir yang disediakan (Nama Peminjam, Ruangan, Tanggal, dll).
    *   **Edit (Ubah)**: Klik tombol ikon pensil/edit pada baris data yang ingin diubah.
    *   **Hapus**: Klik tombol ikon tempat sampah/hapus untuk menghapus data.
    *   **Detail**: Klik pada baris data untuk melihat informasi lengkap peminjaman.
*   **Export & Import**:
    *   Sama seperti fitur pengunjung, Anda dapat mengunduh data (**Export**) atau mengunggah data (**Import**) menggunakan template yang disediakan (**Template**).

---

## 5. Koleksi Buku

Fitur ini digunakan untuk mengelola inventaris buku yang ada di perpustakaan museum.

*   **Akses**: Klik menu **Buku** -> **Koleksi Buku**.
*   **Fitur Utama**:
    *   **Daftar Buku**: Menampilkan tabel seluruh buku yang terdaftar.
    *   **Tambah Buku**: Klik tombol untuk menambah data buku baru (Judul, Pengarang, Penerbit, Tahun, dll).
    *   **Edit & Hapus**: Tersedia tombol aksi untuk mengubah atau menghapus data buku.
*   **Export & Import**:
    *   Gunakan fitur **Export** untuk backup data atau laporan.
    *   Gunakan fitur **Import** untuk memasukkan banyak data buku sekaligus menggunakan Excel. Pastikan menggunakan format dari tombol **Download Template**.

---

## 6. Profil & Keamanan

Untuk menjaga keamanan akun Anda atau mengubah informasi pribadi.

1.  Klik pada **Nama/Foto Profil** Anda di pojok kanan atas layar.
2.  Pilih **Profil**.
3.  **Halaman Profil**:
    *   **Informasi Profil**: Mengubah nama dan email.
    *   **Update Password**: Mengganti kata sandi. Masukkan password saat ini, password baru, dan konfirmasi password baru.
4.  **Logout**: Untuk keluar dari sistem, klik menu profil di pojok kanan atas, lalu pilih **Keluar**.

---
