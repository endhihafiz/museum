<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    use HasFactory;

    protected $table = 'ruangs';
    protected $fillable = ['nama_ruang', 'kapasitas', 'lokasi', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    // Relasi: Ruang -> PeminjamanRuang
    public function peminjamanRuangs()
    {
        return $this->hasMany(PeminjamanRuang::class, 'ruang_id');
    }

    /**
     * Peminjaman aktif (status 'dipinjam') yang rentang jadwalnya mencakup
     * hari ini: tanggal_pinjam <= hari ini <= tanggal_kembali.
     * tanggal_kembali kosong diperlakukan sebagai satu hari (tanggal_pinjam),
     * sama seperti aturan bentrok jadwal F13.
     */
    public function peminjamanAktifHariIni()
    {
        $hariIni = Carbon::today()->toDateString();

        return $this->peminjamanRuangs()
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_pinjam', '<=', $hariIni)
            ->whereRaw('COALESCE(tanggal_kembali, tanggal_pinjam) >= ?', [$hariIni]);
    }

    /**
     * Status tampil ruang saat ini (dihitung, tidak disimpan):
     * - Nonaktif        : admin menonaktifkan ruang (kolom aktif = false)
     * - Sedang Dipinjam : ada peminjaman aktif yang mencakup hari ini
     * - Tersedia        : selain itu
     *
     * Di halaman daftar, flag dihitung efisien lewat
     * withExists('peminjamanAktifHariIni as sedang_dipinjam') pada query;
     * tanpa itu, method ini menjalankan query exists() sendiri.
     *
     * @return array{kode: string, label: string, kelas: string}
     */
    public function statusSaatIni(): array
    {
        if (! $this->aktif) {
            return ['kode' => 'nonaktif', 'label' => 'Nonaktif', 'kelas' => 'badge-tema-abu'];
        }

        $sedangDipinjam = $this->getAttribute('sedang_dipinjam_exists')
            ?? $this->peminjamanAktifHariIni()->exists();

        if ($sedangDipinjam) {
            return ['kode' => 'dipinjam', 'label' => 'Sedang Dipinjam', 'kelas' => 'badge-tema-peringatan'];
        }

        return ['kode' => 'tersedia', 'label' => 'Tersedia', 'kelas' => 'badge-tema-positif'];
    }
}
