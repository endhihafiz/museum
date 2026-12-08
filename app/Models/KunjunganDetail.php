<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class KunjunganDetail extends Model
{
    use HasFactory;

    protected $table = 'kunjungan_detail';

    protected $fillable = [
        'kunjungan_id',
        'kategori',
        'institusi',
        'jumlah',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Relasi ke Kunjungan
     */
    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    /**
     * Get top institusi by kategori
     */
    public static function topInstitusiByKategori($kategori, $limit = 10, $startDate = null, $endDate = null)
    {
        $query = self::select('institusi', DB::raw('SUM(jumlah) as total_kunjungan'), DB::raw('COUNT(*) as frekuensi_kunjungan'))
            ->where('kategori', $kategori)
            ->groupBy('institusi')
            ->orderBy('total_kunjungan', 'desc');

        if ($startDate && $endDate) {
            $query->whereHas('kunjungan', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal', [$startDate, $endDate]);
            });
        }

        return $query->limit($limit)->get();
    }

    /**
     * Get all institusi with statistics
     */
    public static function getAllInstitusiStats($startDate = null, $endDate = null)
    {
        $query = self::select(
            'kategori',
            'institusi',
            DB::raw('SUM(jumlah) as total_kunjungan'),
            DB::raw('COUNT(*) as frekuensi_kunjungan'),
            DB::raw('AVG(jumlah) as rata_rata_per_kunjungan')
        )
            ->groupBy('kategori', 'institusi')
            ->orderBy('kategori')
            ->orderBy('total_kunjungan', 'desc');

        if ($startDate && $endDate) {
            $query->whereHas('kunjungan', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal', [$startDate, $endDate]);
            });
        }

        return $query->get();
    }
}
