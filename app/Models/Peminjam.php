<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    use HasFactory;

    protected $table = 'peminjams';
    protected $fillable = ['nama', 'email', 'no_hp', 'alamat', 'instansi'];

    // Relasi 1: Peminjam -> PeminjamanRuang
    public function peminjamanRuangs()
    {
        return $this->hasMany(PeminjamanRuang::class, 'peminjam_id');
    }

    // Relasi 2: Peminjam -> PeminjamanKoleksi
    public function peminjamanKoleksis()
    {
        return $this->hasMany(PeminjamanKoleksi::class, 'peminjam_id');
    }

    // Relasi 3: Peminjam -> PeminjamanBuku
    public function peminjamanBukus()
    {
        return $this->hasMany(PeminjamanBuku::class, 'peminjam_id');
    }
}
