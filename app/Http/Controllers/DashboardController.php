<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pengunjung;
use App\Models\KoleksiMuseum;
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
            'PAUD'       => 'paud',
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

        return view('dashboard.index', [
            'kunjunganHariIni'  => $kunjunganHariIni,
            'totalKunjungan'    => $totalKunjungan,
            'chartData'         => $chartData,
            'categoryChartData' => $categoryChartData,
        ]);
    }
}
