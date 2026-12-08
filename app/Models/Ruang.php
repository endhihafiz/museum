<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    use HasFactory;

    protected $table = 'ruangs';
    protected $fillable = ['nama_ruang', 'kapasitas', 'lokasi'];

    // Relasi: Ruang -> PeminjamanRuang
    public function peminjamanRuangs()
    {
        return $this->hasMany(PeminjamanRuang::class, 'ruang_id');
    }
}
