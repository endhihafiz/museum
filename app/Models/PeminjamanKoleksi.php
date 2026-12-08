<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanKoleksi extends Model
{
    protected $fillable = [
        'pengunjung_id',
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

    // Relasi ke Pengunjung
    public function pengunjung()
    {
        return $this->belongsTo(Pengunjung::class, 'pengunjung_id');
    }

    // Relasi ke KoleksiMuseum
    public function koleksiMuseum()
    {
        return $this->belongsTo(KoleksiMuseum::class, 'koleksi_museum_id');
    }
}
