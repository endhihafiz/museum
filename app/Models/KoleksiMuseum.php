<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoleksiMuseum extends Model
{
    use HasFactory;

    protected $table = 'koleksi_museums';
    protected $fillable = ['nama_koleksi', 'kategori', 'tahun', 'deskripsi', 'status'];

    // Relasi: KoleksiMuseum -> PeminjamanKoleksi
    public function peminjamanKoleksis()
    {
        return $this->hasMany(PeminjamanKoleksi::class, 'koleksi_museum_id');
    }
}
