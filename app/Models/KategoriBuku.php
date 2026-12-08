<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    use HasFactory;

    protected $table = 'kategori_bukus';
    protected $fillable = ['nama'];

    // Relasi: KategoriBuku -> KoleksiBuku
    public function koleksiBukus()
    {
        return $this->hasMany(KoleksiBuku::class, 'kategori_id');
    }
}
