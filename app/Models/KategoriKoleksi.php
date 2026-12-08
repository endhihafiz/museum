<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriKoleksi extends Model
{
    use HasFactory;

    protected $table = 'kategori_koleksis';
    protected $fillable = ['nama'];

    // Relasi: KategoriKoleksi -> KoleksiMuseum
    public function koleksiMuseums()
    {
        return $this->hasMany(KoleksiMuseum::class, 'kategori_id');
    }
}
