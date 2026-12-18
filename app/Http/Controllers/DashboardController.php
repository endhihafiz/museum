<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Peminjam;
use App\Models\KoleksiBuku;
use App\Models\KoleksiMuseum;
use App\Models\PeminjamanBuku;
use App\Models\PeminjamanKoleksi;
use App\Models\PeminjamanRuang;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Kunjungan hari ini
        $hariIni          = Kunjungan::hariIni()->first();
        $kunjunganHariIni = $hariIni ? ($hariIni->total ?? 0) : 0;

        // Total semua kunjungan
        $totalKunjungan = Kunjungan::sum(
            DB::raw('COALESCE(paud,0) + COALESCE(sd,0) + COALESCE(smp,0) + COALESCE(sma,0)
                   + COALESCE(wna,0) + COALESCE(umum,0) + COALESCE(penelitian,0) + COALESCE(gratis,0)')
        );

        // Data chart total per hari (30 hari terakhir)
        $chartData = Kunjungan::where('tanggal', '>=', now()->subDays(29))
            ->orderBy('tanggal', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal'           => Carbon::parse($item->tanggal)->format('d M'),
                    'tanggal_formatted' => Carbon::parse($item->tanggal)->format('d M'),
                    'paud'              => $item->paud       ?? 0,
                    'sd'                => $item->sd         ?? 0,
                    'smp'               => $item->smp        ?? 0,
                    'sma'               => $item->sma        ?? 0,
                    'wna'               => $item->wna        ?? 0,
                    'umum'              => $item->umum        ?? 0,
                    'penelitian'        => $item->penelitian  ?? 0,
                    'total'             => $item->total       ?? 0,
                ];
            });

        // Data chart per kategori (30 hari terakhir) — flat array untuk JS
        $categoryChartData = collect();

        $kunjungans = Kunjungan::where('tanggal', '>=', now()->subDays(29))
            ->orderBy('tanggal', 'asc')
            ->get();

        $categories = [
            'PAUD/RA/KB' => 'paud',
            'SD'         => 'sd',
            'SMP'        => 'smp',
            'SMA'        => 'sma',
            'WNA'        => 'wna',
            'Umum'       => 'umum',
            'Penelitian' => 'penelitian',
        ];

        foreach ($kunjungans as $item) {
            $tgl = Carbon::parse($item->tanggal)->format('d M');
            foreach ($categories as $label => $field) {
                $val = $item->{$field} ?? 0;
                if ($val > 0) {
                    $categoryChartData->push([
                        'tanggal'  => $tgl,
                        'kategori' => $label,
                        'total'    => $val,
                    ]);
                }
            }
        }

        // Statistik operasional (F11)
        $totalKoleksiMuseum = KoleksiMuseum::count();
        $totalKoleksiBuku   = KoleksiBuku::count();
        $totalPeminjam      = Peminjam::count();

        $peminjamanRuangAktif   = PeminjamanRuang::where('status', 'dipinjam')->get();
        $peminjamanKoleksiAktif = PeminjamanKoleksi::where('status', 'dipinjam')->get();
        $peminjamanBukuAktif    = PeminjamanBuku::where('status', 'dipinjam')->get();

        $peminjamanAktifPerJenis = [
            'ruang'   => $peminjamanRuangAktif->count(),
            'koleksi' => $peminjamanKoleksiAktif->count(),
            'buku'    => $peminjamanBukuAktif->count(),
        ];
        $peminjamanAktif = array_sum($peminjamanAktifPerJenis);

        // Terlambat dihitung via method hariTerlambat() pada tiap model peminjaman aktif
        $peminjamanTerlambatPerJenis = [
            'ruang'   => $peminjamanRuangAktif->filter(fn ($item) => $item->hariTerlambat() > 0)->count(),
            'koleksi' => $peminjamanKoleksiAktif->filter(fn ($item) => $item->hariTerlambat() > 0)->count(),
            'buku'    => $peminjamanBukuAktif->filter(fn ($item) => $item->hariTerlambat() > 0)->count(),
        ];
        $peminjamanTerlambat = array_sum($peminjamanTerlambatPerJenis);

        return view('dashboard.index', [
            'kunjunganHariIni'            => $kunjunganHariIni,
            'totalKunjungan'              => $totalKunjungan,
            'chartData'                   => $chartData,
            'categoryChartData'           => $categoryChartData,
            'totalKoleksiMuseum'          => $totalKoleksiMuseum,
            'totalKoleksiBuku'            => $totalKoleksiBuku,
            'totalPeminjam'               => $totalPeminjam,
            'peminjamanAktif'             => $peminjamanAktif,
            'peminjamanAktifPerJenis'     => $peminjamanAktifPerJenis,
            'peminjamanTerlambat'        => $peminjamanTerlambat,
            'peminjamanTerlambatPerJenis' => $peminjamanTerlambatPerJenis,
        ]);
    }
}
