<?php

namespace App\Imports;

use App\Models\KoleksiMuseum;
use App\Models\Peminjam;
use App\Models\PeminjamanKoleksi;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Events\AfterImport;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PeminjamanKoleksiImport implements ToModel, WithHeadingRow, SkipsEmptyRows, WithEvents
{
    /** Jumlah baris yang berhasil dibuat (disimpan oleh Excel::import). */
    public $rowCount = 0;

    /** Jumlah baris yang dilewati karena gagal resolusi/validasi. */
    public $failCount = 0;

    /** ID koleksi yang terpengaruh import ini, untuk sinkronisasi status setelah semua baris tersimpan. */
    private array $koleksiIds = [];

    public function registerEvents(): array
    {
        return [
            AfterImport::class => function () {
                // Dijalankan setelah seluruh baris benar-benar tersimpan,
                // jadi sinkronisasi melihat peminjaman yang baru dibuat.
                foreach (array_unique($this->koleksiIds) as $koleksiId) {
                    KoleksiMuseum::find($koleksiId)?->sinkronkanStatusPeminjaman();
                }
            },
        ];
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Kolom template resmi (lihat PeminjamanKoleksiExport):
        // Peminjam | Nama Koleksi | Nomor Regis | Tanggal Peminjaman | Tanggal Kembali
        // Kolom opsional yang juga diterima bila ada di file: Email Peminjam, Status.
        $namaPeminjam = $row['peminjam'] ?? $row['nama_peminjam'] ?? $row['nama'] ?? null;
        $emailPeminjam = $row['email_peminjam'] ?? $row['email'] ?? null;
        $peminjamIdRaw = $row['peminjam_id'] ?? null;

        $namaKoleksi = $row['nama_koleksi'] ?? $row['koleksi'] ?? null;
        $nomorRegis = $row['nomor_regis'] ?? $row['no_regis'] ?? $row['nomor_registrasi'] ?? $row['nomor'] ?? null;
        $koleksiIdRaw = $row['koleksi_museum_id'] ?? $row['koleksi_id'] ?? null;

        $tanggalPinjamRaw = $row['tanggal_peminjaman'] ?? $row['tanggal_pinjam'] ?? $row['tgl_peminjaman'] ?? $row['tgl_pinjam'] ?? $row['tanggal'] ?? null;
        $tanggalKembaliRaw = $row['tanggal_kembali'] ?? $row['tgl_kembali'] ?? $row['kembali'] ?? null;
        $statusRaw = isset($row['status']) ? strtolower(trim((string) $row['status'])) : null;

        // --- Resolusi Peminjam (FK peminjam_id) ---
        $peminjam = null;
        if (! empty($peminjamIdRaw) && is_numeric($peminjamIdRaw)) {
            $peminjam = Peminjam::find((int) $peminjamIdRaw);
        }
        if (! $peminjam && ! empty($emailPeminjam)) {
            $peminjam = Peminjam::where('email', trim((string) $emailPeminjam))->first();
        }
        if (! $peminjam && ! empty($namaPeminjam)) {
            $peminjam = Peminjam::where('nama', trim((string) $namaPeminjam))->first();
        }

        // --- Resolusi KoleksiMuseum (FK koleksi_museum_id) ---
        $koleksi = null;
        if (! empty($koleksiIdRaw) && is_numeric($koleksiIdRaw)) {
            $koleksi = KoleksiMuseum::find((int) $koleksiIdRaw);
        }
        if (! $koleksi && ! empty($nomorRegis)) {
            // Kolom "Nomor Regis" di template = nomor_registrasi di master koleksi.
            $koleksi = KoleksiMuseum::where('nomor_registrasi', trim((string) $nomorRegis))->first();
        }
        if (! $koleksi && ! empty($namaKoleksi)) {
            $koleksi = KoleksiMuseum::where('nama_koleksi', trim((string) $namaKoleksi))->first();
        }

        // --- Validasi tanggal ---
        $tanggalPinjam = $this->parseTanggal($tanggalPinjamRaw);
        $tanggalKembali = null;
        $tanggalKembaliValid = true;
        if (! empty($tanggalKembaliRaw)) {
            $tanggalKembali = $this->parseTanggal($tanggalKembaliRaw);
            $tanggalKembaliValid = $tanggalKembali !== null;
        }

        // --- Validasi status ---
        $status = 'dipinjam';
        $statusValid = true;
        if (! empty($statusRaw)) {
            if (in_array($statusRaw, ['dipinjam', 'dikembalikan'], true)) {
                $status = $statusRaw;
            } else {
                $statusValid = false;
            }
        }

        if (! $peminjam || ! $koleksi || ! $tanggalPinjam || ! $tanggalKembaliValid || ! $statusValid) {
            $this->failCount++;

            return null;
        }

        if ($tanggalKembali && $tanggalKembali->lt($tanggalPinjam)) {
            $this->failCount++;

            return null;
        }

        // Konsisten dengan logika F3 di controller, tetapi untuk data hasil
        // import tanggal aktual mengikuti tanggal kembali pada file (data
        // historis), bukan tanggal hari ini.
        $tanggalKembaliAktual = $status === 'dikembalikan'
            ? ($tanggalKembali ?? Carbon::today())
            : null;

        $this->rowCount++;
        $this->koleksiIds[] = $koleksi->id;

        return new PeminjamanKoleksi([
            'peminjam_id' => $peminjam->id,
            'koleksi_museum_id' => $koleksi->id,
            'nomor_regis' => $nomorRegis ?: $koleksi->nomor_registrasi,
            'tanggal_peminjaman' => $tanggalPinjam->format('Y-m-d'),
            'tanggal_kembali' => $tanggalKembali?->format('Y-m-d'),
            'tanggal_kembali_aktual' => $tanggalKembaliAktual?->format('Y-m-d'),
            'status' => $status,
        ]);
    }

    private function parseTanggal($raw): ?Carbon
    {
        if (empty($raw)) {
            return null;
        }

        try {
            if (is_numeric($raw)) {
                return Carbon::instance(Date::excelToDateTimeObject((float) $raw));
            }

            return Carbon::parse(trim((string) $raw));
        } catch (\Exception $e) {
            return null;
        }
    }
}
