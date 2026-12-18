<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoleksiMuseum extends Model
{
    use HasFactory;

    protected $table = 'koleksi_museums';
    protected $fillable = ['nama_koleksi', 'kategori_id', 'tahun', 'deskripsi', 'status', 'status_sebelum_dipinjam', 'nomor_registrasi', 'foto', 'kondisi', 'lokasi_simpan', 'asal_perolehan'];

    // Relasi: KoleksiMuseum -> KategoriKoleksi
    public function kategori()
    {
        return $this->belongsTo(KategoriKoleksi::class, 'kategori_id');
    }

    // Relasi: KoleksiMuseum -> PeminjamanKoleksi
    public function peminjamanKoleksis()
    {
        return $this->hasMany(PeminjamanKoleksi::class, 'koleksi_museum_id');
    }

    // Relasi: KoleksiMuseum -> PerawatanKoleksi
    public function perawatanKoleksis()
    {
        return $this->hasMany(PerawatanKoleksi::class, 'koleksi_museum_id');
    }

    /**
     * Sinkronkan status koleksi dengan data peminjaman koleksi:
     * - Masih ada peminjaman berstatus 'dipinjam' -> status koleksi 'dipinjam',
     *   dan status sebelumnya (mis. 'dipamerkan') disimpan di
     *   status_sebelum_dipinjam.
     * - Tidak ada lagi peminjaman aktif dan status saat ini 'dipinjam'
     *   -> status kembali ke status_sebelum_dipinjam, atau 'disimpan'
     *   bila status sebelumnya tidak tercatat (data lama).
     * Status lain yang diatur manual tidak diubah selama tidak ada
     * peminjaman aktif.
     */
    public function sinkronkanStatusPeminjaman(): void
    {
        $masihDipinjam = $this->peminjamanKoleksis()
            ->where('status', 'dipinjam')
            ->exists();

        if ($masihDipinjam) {
            if ($this->status !== 'dipinjam') {
                $this->update([
                    'status' => 'dipinjam',
                    'status_sebelum_dipinjam' => $this->status,
                ]);
            }
        } elseif ($this->status === 'dipinjam') {
            $this->update([
                'status' => $this->status_sebelum_dipinjam ?: 'disimpan',
                'status_sebelum_dipinjam' => null,
            ]);
        }
    }
}
