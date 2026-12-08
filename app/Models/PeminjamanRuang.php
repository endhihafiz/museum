<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanRuang extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_ruang';

    protected $fillable = [
        'peminjam_id',
        'ruang_id',
        'nama_peminjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'dasar_peminjaman',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam'  => 'date',
        'tanggal_kembali' => 'date',
    ];

    // Relasi ke Peminjam
    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class, 'peminjam_id');
    }

    // Relasi ke Ruang
    public function ruang()
    {
        return $this->belongsTo(Ruang::class, 'ruang_id');
    }

    // Helper: nama peminjam dari relasi atau fallback ke kolom lama
    public function getNamaPeminjamDisplayAttribute(): string
    {
        return $this->peminjam?->nama ?? $this->nama_peminjam ?? '-';
    }
}
