<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoleksiBuku extends Model
{
    use HasFactory;

    protected $table = 'koleksi_buku';

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'kategori_id',
        'jumlah_halaman',
        'deskripsi',
        'stok',
        'kondisi'
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'jumlah_halaman' => 'integer',
        'stok' => 'integer',
    ];

    // Relasi: KoleksiBuku -> KategoriBuku
    public function kategori()
    {
        return $this->belongsTo(KategoriBuku::class, 'kategori_id');
    }

    public function peminjamanBukus()
    {
        return $this->hasMany(PeminjamanBuku::class, 'koleksi_buku_id');
    }
}
