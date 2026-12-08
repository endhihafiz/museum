<?php

namespace App\Imports;

use App\Imports\Concerns\ParsesExcelDates;
use App\Models\Peminjam;
use App\Models\PeminjamanRuang;
use App\Models\Ruang;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PeminjamanRuangImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    use ParsesExcelDates;

    public $rowCount = 0;

    /** Jumlah baris yang dilewati karena gagal resolusi/validasi. */
    public $failCount = 0;

    /** Rentang [tanggal_pinjam, tanggal_kembali] baris aktif yang sudah
     *  diterima dari file ini, dikelompokkan per ruang_id (untuk cek F13). */
    private array $rentangDiterima = [];

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Kolom template resmi (lihat PeminjamanRuangExport mode template):
        // Peminjam | Ruang | Tanggal Peminjaman | Tanggal Kembali | Dasar Peminjaman | Keterangan
        // Nama kolom file lama (nama_peminjam, tanggal_pinjam) tetap diterima.
        $namaPeminjam = $row['peminjam'] ?? $row['nama_peminjam'] ?? $row['nama'] ?? null;
        $namaRuang    = $row['ruang'] ?? $row['nama_ruang'] ?? null;
        $tanggalRaw   = $row['tanggal_peminjaman'] ?? $row['tanggal_pinjam'] ?? $row['tanggal'] ?? null;
        $kembaliRaw   = $row['tanggal_kembali'] ?? null;
        $dasar        = $row['dasar_peminjaman'] ?? $row['dasar'] ?? null;
        $keterangan   = $row['keterangan'] ?? $row['ket'] ?? null;
        $statusRaw    = isset($row['status']) ? strtolower(trim((string) $row['status'])) : null;

        // --- Resolusi relasi (FK peminjam_id & ruang_id wajib terisi) ---
        $peminjam = ! empty($namaPeminjam)
            ? Peminjam::where('nama', trim((string) $namaPeminjam))->first()
            : null;
        $ruang = ! empty($namaRuang)
            ? Ruang::where('nama_ruang', trim((string) $namaRuang))->first()
            : null;

        // --- Validasi tanggal (gagal parse = baris gagal, BUKAN diganti hari ini) ---
        $tanggalPinjam  = $this->parseTanggalExcel($tanggalRaw);
        $tanggalKembali = ! empty($kembaliRaw) ? $this->parseTanggalExcel($kembaliRaw) : null;

        // --- Validasi status ---
        $status      = 'dipinjam';
        $statusValid = true;
        if (! empty($statusRaw)) {
            if (in_array($statusRaw, ['dipinjam', 'dikembalikan'], true)) {
                $status = $statusRaw;
            } else {
                $statusValid = false;
            }
        }

        if (! $peminjam || ! $ruang || ! $tanggalPinjam || ! $statusValid
            || ($ruang && ! $ruang->aktif) // ruang nonaktif tidak dapat dipinjam
            || (! empty($kembaliRaw) && ! $tanggalKembali)
            || ($tanggalKembali && $tanggalKembali->lt($tanggalPinjam))) {
            $this->failCount++;

            return null;
        }

        // --- F13: cek bentrok jadwal (aturan yang sama dengan form) ---
        // Hanya baris aktif yang dicek; baris 'dikembalikan' adalah data
        // riwayat dan tidak dicek, sama seperti di form. Baris yang bentrok
        // tidak disimpan dan dihitung gagal seperti kegagalan lainnya.
        $tanggalPinjamStr  = $tanggalPinjam->format('Y-m-d');
        $tanggalKembaliStr = $tanggalKembali?->format('Y-m-d');

        if ($status === 'dipinjam'
            && $this->jadwalBentrok($ruang->id, $tanggalPinjamStr, $tanggalKembaliStr)) {
            $this->failCount++;

            return null;
        }

        // Sama seperti import Peminjaman Koleksi: untuk baris berstatus
        // dikembalikan, tanggal aktual mengikuti tanggal kembali pada file.
        $tanggalKembaliAktual = $status === 'dikembalikan'
            ? ($tanggalKembali ?? Carbon::today())
            : null;

        $this->rowCount++;

        if ($status === 'dipinjam') {
            $this->rentangDiterima[$ruang->id][] = [$tanggalPinjamStr, $tanggalKembaliStr];
        }

        return new PeminjamanRuang([
            'peminjam_id'             => $peminjam->id,
            'ruang_id'                => $ruang->id,
            // Snapshot nama untuk kolom tampilan lama
            'nama_peminjam'           => $peminjam->nama,
            'tanggal_pinjam'          => $tanggalPinjam->format('Y-m-d'),
            'tanggal_kembali'         => $tanggalKembali?->format('Y-m-d'),
            'tanggal_kembali_aktual'  => $tanggalKembaliAktual?->format('Y-m-d'),
            'dasar_peminjaman'        => $dasar,
            'keterangan'              => $keterangan,
            'status'                  => $status,
        ]);
    }

    /**
     * F13: Apakah baris aktif ini bentrok jadwal? Dicek ke database lewat
     * aturan bersama PeminjamanRuang::adaBentrok() DAN ke baris aktif lain
     * yang sudah diterima dari file yang sama. Baris ToModel tersimpan satu
     * per satu, jadi baris awal file sebenarnya ikut terbaca dari database;
     * daftar internal ini menjamin hasil yang sama apa pun pola
     * penyimpanannya — dua baris aktif yang bentrok dalam satu file tidak
     * bisa sama-sama masuk.
     */
    private function jadwalBentrok(int $ruangId, string $tanggalPinjam, ?string $tanggalKembali): bool
    {
        if (PeminjamanRuang::adaBentrok($ruangId, $tanggalPinjam, $tanggalKembali)) {
            return true;
        }

        $akhirDiminta = $tanggalKembali ?? $tanggalPinjam;

        foreach ($this->rentangDiterima[$ruangId] ?? [] as [$pinjamAda, $kembaliAda]) {
            $akhirAda = $kembaliAda ?? $pinjamAda;

            // Rumus overlap yang sama: pinjam <= akhir lawan DAN akhir >= pinjam lawan
            if ($pinjamAda <= $akhirDiminta && $akhirAda >= $tanggalPinjam) {
                return true;
            }
        }

        return false;
    }
}

