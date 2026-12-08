<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class LogAktivitas
{
    /**
     * F8: Catat satu aktivitas (audit trail) untuk sebuah model.
     *
     * Contoh:
     *   LogAktivitas::catat('dibuat', $koleksi, LogAktivitas::deskripsi('dibuat', 'koleksi museum', $koleksi));
     *
     * user_id diisi dari pengguna yang sedang login; aman bernilai null
     * bila tidak ada sesi login (mis. proses otomatis/seeder).
     */
    public static function catat(string $aksi, Model $subjek, string $deskripsi): void
    {
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'aksi'        => $aksi,
            'subjek_type' => $subjek::class,
            'subjek_id'   => $subjek->getKey(),
            'deskripsi'   => $deskripsi,
        ]);
    }

    /**
     * Susun deskripsi yang manusiawi, mis. "Menambahkan koleksi museum 'Wayang Kulit'".
     * $jenis adalah nama modul dalam huruf kecil, mis. 'koleksi museum', 'peminjam'.
     */
    public static function deskripsi(string $aksi, string $jenis, Model $subjek): string
    {
        $verba = match ($aksi) {
            'dibuat'  => 'Menambahkan',
            'diubah'  => 'Mengubah',
            'dihapus' => 'Menghapus',
            default   => ucfirst($aksi),
        };

        return $verba . ' ' . $jenis . " '" . self::label($subjek) . "'";
    }

    /**
     * Label manusiawi sebuah record dari atribut nama/judul tiap model
     * (nama_koleksi, judul, nama_ruang, nama). Untuk model peminjaman,
     * label diambil dari nama item yang dipinjam lewat relasinya.
     * Fallback generik: "data #id".
     */
    public static function label(Model $subjek): string
    {
        foreach (['nama_koleksi', 'judul', 'nama_ruang', 'nama', 'name'] as $atribut) {
            $nilai = $subjek->getAttribute($atribut);
            if (! empty($nilai)) {
                return (string) $nilai;
            }
        }

        if (method_exists($subjek, 'koleksiMuseum') && ! empty($subjek->koleksiMuseum?->nama_koleksi)) {
            return (string) $subjek->koleksiMuseum->nama_koleksi;
        }

        if (method_exists($subjek, 'koleksiBuku') && ! empty($subjek->koleksiBuku?->judul)) {
            return (string) $subjek->koleksiBuku->judul;
        }

        if (method_exists($subjek, 'ruang') && ! empty($subjek->ruang?->nama_ruang)) {
            return (string) $subjek->ruang->nama_ruang;
        }

        return 'data #' . $subjek->getKey();
    }
}
