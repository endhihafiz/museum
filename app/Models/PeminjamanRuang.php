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
        'tanggal_kembali_aktual',
        'dasar_peminjaman',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam'  => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_kembali_aktual' => 'date',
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

    /**
     * F13: Apakah ada peminjaman AKTIF ('dipinjam') lain untuk ruang yang
     * sama yang rentang tanggalnya tumpang tindih dengan rentang yang
     * diminta? Aturan ini dipakai bersama oleh form (PeminjamanRuangController)
     * dan import Excel (PeminjamanRuangImport) agar keduanya tidak bisa berbeda.
     * Rentang memakai tanggal_pinjam s/d tanggal_kembali (jatuh tempo);
     * tanggal_kembali kosong diperlakukan sebagai satu hari (tanggal_pinjam).
     * Kondisi overlap: existing.tanggal_pinjam <= requested.tanggal_kembali
     * DAN existing.tanggal_kembali >= requested.tanggal_pinjam.
     * Peminjaman berstatus 'dikembalikan' diabaikan.
     */
    public static function adaBentrok(int $ruangId, string $tanggalPinjam, ?string $tanggalKembali, ?int $kecualiId = null): bool
    {
        $akhirDiminta = $tanggalKembali ?? $tanggalPinjam;

        return static::where('ruang_id', $ruangId)
            ->where('status', 'dipinjam')
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->whereDate('tanggal_pinjam', '<=', $akhirDiminta)
            ->where(function ($q) use ($tanggalPinjam) {
                $q->whereDate('tanggal_kembali', '>=', $tanggalPinjam)
                    ->orWhere(function ($q2) use ($tanggalPinjam) {
                        // Baris lama tanpa tanggal_kembali: dianggap hanya
                        // memakai ruang pada hari tanggal_pinjam-nya.
                        $q2->whereNull('tanggal_kembali')
                            ->whereDate('tanggal_pinjam', '>=', $tanggalPinjam);
                    });
            })
            ->exists();
    }


    /**
     * Jumlah hari keterlambatan (0 bila tidak terlambat).
     * - Masih dipinjam: hari ini melewati tanggal_kembali (jatuh tempo).
     * - Sudah dikembalikan: tanggal_kembali_aktual melewati tanggal_kembali.
     */
    public function hariTerlambat(): int
    {
        if (! $this->tanggal_kembali) {
            return 0;
        }

        if ($this->status === 'dikembalikan') {
            if (! $this->tanggal_kembali_aktual) {
                return 0;
            }

            return $this->tanggal_kembali_aktual->greaterThan($this->tanggal_kembali)
                ? (int) $this->tanggal_kembali->diffInDays($this->tanggal_kembali_aktual)
                : 0;
        }

        return \Carbon\Carbon::today()->greaterThan($this->tanggal_kembali)
            ? (int) $this->tanggal_kembali->diffInDays(\Carbon\Carbon::today())
            : 0;
    }

    // Helper: nama peminjam dari relasi atau fallback ke kolom lama
    public function getNamaPeminjamDisplayAttribute(): string
    {
        return $this->peminjam?->nama ?? $this->nama_peminjam ?? '-';
    }
}
