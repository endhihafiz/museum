<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanKoleksi extends Model
{
    protected $fillable = [
        'peminjam_id',
        'koleksi_museum_id',
        'nomor_regis',
        'tanggal_peminjaman',
        'tanggal_kembali',
        'tanggal_kembali_aktual',
        'status',
    ];

    protected $casts = [
        'tanggal_peminjaman'   => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_kembali_aktual' => 'date',
    ];


    /**
     * Jumlah hari keterlambatan (0 bila tidak terlambat).
     * - Masih dipinjam: hari ini melewati tanggal_kembali (jatuh tempo).
     * - Sudah dikembalikan: tanggal_kembali_aktual melewati tanggal_kembali.
     */
    public function hariTerlambat(): int
    {
        if (! $this->tanggal_kembali) {
            return 0;
        }

        if ($this->status === 'dikembalikan') {
            if (! $this->tanggal_kembali_aktual) {
                return 0;
            }

            return $this->tanggal_kembali_aktual->greaterThan($this->tanggal_kembali)
                ? (int) $this->tanggal_kembali->diffInDays($this->tanggal_kembali_aktual)
                : 0;
        }

        return \Carbon\Carbon::today()->greaterThan($this->tanggal_kembali)
            ? (int) $this->tanggal_kembali->diffInDays(\Carbon\Carbon::today())
            : 0;
    }

    // Relasi ke Peminjam
    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class, 'peminjam_id');
    }

    // Relasi ke KoleksiMuseum
    public function koleksiMuseum()
    {
        return $this->belongsTo(KoleksiMuseum::class, 'koleksi_museum_id');
    }
}
