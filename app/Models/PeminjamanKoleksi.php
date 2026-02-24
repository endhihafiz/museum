<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanKoleksi extends Model
{
    protected $fillable = [
        'peminjam',
        'nama_koleksi',
        'nomor_regis',
        'tanggal_peminjaman',
        'tanggal_pengembalian',
    ];

    protected $casts = [
        'tanggal_peminjaman' => 'date',
        'tanggal_pengembalian' => 'date',
    ];
}
