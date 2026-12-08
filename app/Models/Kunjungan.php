<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';

    protected $fillable = [
        'tanggal',
        'paud',
        'sd',
        'smp',
        'sma',
        'wna',
        'umum',
        'penelitian',
        'gratis',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Get total kunjungan
     */
    public function getTotalAttribute()
    {
        return $this->paud + $this->sd + $this->smp + $this->sma +
            $this->wna + $this->umum + $this->penelitian + $this->gratis;
    }

    /**
     * Scope untuk hari ini
     */
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', today());
    }

    /**
     * Scope untuk kunjungan gratis
     */
    public function scopeKunjunganGratis($query)
    {
        return $query->where('gratis', '>', 0);
    }

    /**
     * Scope untuk periode tertentu
     */
    public function scopePeriode($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal', [$startDate, $endDate]);
    }

    /**
     * Relasi ke detail kunjungan (institusi)
     */
    /**
     * Relasi ke detail kunjungan (institusi)
     */
    public function details()
    {
        return $this->hasMany(KunjunganDetail::class);
    }

    /**
     * Get details by kategori
     */
    public function detailsByKategori($kategori)
    {
        return $this->details()->where('kategori', $kategori)->get();
    }



    /**
     * Sync all category counts from details
     */
    public function syncAllCounts()
    {
        $this->paud = $this->details()->where('kategori', 'paud')->sum('jumlah');
        $this->sd = $this->details()->where('kategori', 'sd')->sum('jumlah');
        $this->smp = $this->details()->where('kategori', 'smp')->sum('jumlah');
        $this->sma = $this->details()->where('kategori', 'sma')->sum('jumlah');
        $this->wna = $this->details()->where('kategori', 'wna')->sum('jumlah');
        $this->umum = $this->details()->where('kategori', 'umum')->sum('jumlah');
        $this->penelitian = $this->details()->where('kategori', 'penelitian')->sum('jumlah');
        $this->gratis = $this->details()->where('kategori', 'gratis')->sum('jumlah');
        $this->save();
    }
}
