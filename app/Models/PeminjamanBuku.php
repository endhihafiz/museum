<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanBuku extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_bukus';
    protected $fillable = ['pengunjung_id', 'koleksi_buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'status'];

    protected $casts = [
        'tanggal_pinjam'  => 'date',
        'tanggal_kembali' => 'date',
    ];

    // Relasi ke Pengunjung
    public function pengunjung()
    {
        return $this->belongsTo(Pengunjung::class, 'pengunjung_id');
    }

    // Relasi ke KoleksiBuku
    public function koleksiBuku()
    {
        return $this->belongsTo(KoleksiBuku::class, 'koleksi_buku_id');
    }
}
