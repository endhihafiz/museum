<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengunjung extends Model
{
    use HasFactory;

    protected $table = 'pengunjungs';
    protected $fillable = ['nama', 'email', 'no_hp', 'alamat'];

    // Relasi 1: Pengunjung -> PeminjamanRuang
    public function peminjamanRuangs()
    {
        return $this->hasMany(PeminjamanRuang::class, 'pengunjung_id');
    }

    // Relasi 2: Pengunjung -> PeminjamanKoleksi
    public function peminjamanKoleksis()
    {
        return $this->hasMany(PeminjamanKoleksi::class, 'pengunjung_id');
    }

    // Relasi 3: Pengunjung -> PeminjamanBuku
    public function peminjamanBukus()
    {
        return $this->hasMany(PeminjamanBuku::class, 'pengunjung_id');
    }
}
