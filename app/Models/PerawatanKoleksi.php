<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerawatanKoleksi extends Model
{
    use HasFactory;

    protected $table = 'perawatan_koleksis';
    protected $fillable = ['koleksi_museum_id', 'tanggal_perawatan', 'jenis_perawatan', 'petugas', 'catatan'];

    protected $casts = [
        'tanggal_perawatan' => 'date',
    ];

    // Relasi: PerawatanKoleksi -> KoleksiMuseum
    public function koleksiMuseum()
    {
        return $this->belongsTo(KoleksiMuseum::class, 'koleksi_museum_id');
    }
}
