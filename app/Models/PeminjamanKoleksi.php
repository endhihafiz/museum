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
        'tanggal_pengembalian',
        'status',
    ];

    protected $casts = [
        'tanggal_peminjaman'   => 'date',
        'tanggal_pengembalian' => 'date',
    ];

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
