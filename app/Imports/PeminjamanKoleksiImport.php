<?php

namespace App\Imports;

use App\Models\PeminjamanKoleksi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PeminjamanKoleksiImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public $rowCount = 0;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Menangani berbagai variasi nama kolom header
        $peminjam = $row['peminjam'] ?? $row['nama_peminjam'] ?? $row['nama'] ?? null;
        $namaKoleksi = $row['nama_koleksi'] ?? $row['koleksi'] ?? null;
        $nomorRegis = $row['nomor_regis'] ?? $row['no_regis'] ?? $row['nomor'] ?? null;
        
        $tanggalPeminjamanRaw = $row['tanggal_peminjaman'] ?? $row['tgl_peminjaman'] ?? $row['tanggal'] ?? null;
        $tanggalPengembalianRaw = $row['tanggal_pengembalian'] ?? $row['tgl_pengembalian'] ?? $row['kembali'] ?? null;

        // Lewati jika kolom wajib (nama peminjam, nama koleksi, no regis atau tanggal) kosong
        if (empty($peminjam) || empty($namaKoleksi) || empty($nomorRegis) || empty($tanggalPeminjamanRaw)) {
            return null;
        }

        try {
            // Menangani format tanggal peminjaman
            if (is_numeric($tanggalPeminjamanRaw)) {
                $tanggalPeminjaman = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggalPeminjamanRaw);
            } else {
                $tanggalPeminjaman = Carbon::parse($tanggalPeminjamanRaw);
            }
        } catch (\Exception $e) {
            $tanggalPeminjaman = now();
        }

        $tanggalPengembalian = null;
        if (!empty($tanggalPengembalianRaw)) {
            try {
                // Menangani format tanggal pengembalian
                if (is_numeric($tanggalPengembalianRaw)) {
                    $tanggalPengembalian = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggalPengembalianRaw);
                } else {
                    $tanggalPengembalian = Carbon::parse($tanggalPengembalianRaw);
                }
            } catch (\Exception $e) {
                $tanggalPengembalian = null;
            }
        }

        $this->rowCount++;

        return new PeminjamanKoleksi([
            'peminjam'              => $peminjam,
            'nama_koleksi'          => $namaKoleksi,
            'nomor_regis'           => $nomorRegis,
            'tanggal_peminjaman'    => $tanggalPeminjaman,
            'tanggal_pengembalian'  => $tanggalPengembalian,
        ]);
    }
}
