{{--
    Baris chip preset periode (Semua, Hari Ini, Kemarin, 7/30 Hari Terakhir,
    Bulan Ini, Bulan Lalu, Tahun Ini) — dipakai bersama oleh panel filter
    Riwayat Kunjungan, Statistik Rombongan, dan ketiga halaman Peminjaman.

    Prop:
      base-url  : URL dasar halaman (tanpa query string)
      semua-url : href lengkap untuk chip "Semua" (tiap halaman membangunnya sendiri)
      query     : parameter query tambahan yang dipertahankan di semua tautan chip
      mulai     : tanggal awal aktif (Y-m-d) atau null
      sampai    : tanggal akhir aktif (Y-m-d) atau null
      semua     : true bila mode "semua periode" sedang aktif

    Lencana keterangan periode di kanan baris diisi lewat slot bernama "badge"
    (tiap halaman dapat memakai <x-periode-badge> atau markup sendiri).
--}}
@props([
    'baseUrl',
    'semuaUrl',
    'query' => [],
    'mulai' => null,
    'sampai' => null,
    'semua' => false,
])

@php
    $hariIni = \Carbon\Carbon::today();
    $presetPeriode = [
        'Hari Ini' => [$hariIni->format('Y-m-d'), $hariIni->format('Y-m-d')],
        'Kemarin' => [$hariIni->copy()->subDay()->format('Y-m-d'), $hariIni->copy()->subDay()->format('Y-m-d')],
        '7 Hari Terakhir' => [$hariIni->copy()->subDays(6)->format('Y-m-d'), $hariIni->format('Y-m-d')],
        '30 Hari Terakhir' => [$hariIni->copy()->subDays(29)->format('Y-m-d'), $hariIni->format('Y-m-d')],
        'Bulan Ini' => [$hariIni->copy()->startOfMonth()->format('Y-m-d'), $hariIni->copy()->endOfMonth()->format('Y-m-d')],
        'Bulan Lalu' => [$hariIni->copy()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d'), $hariIni->copy()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d')],
        'Tahun Ini' => [$hariIni->copy()->startOfYear()->format('Y-m-d'), $hariIni->copy()->endOfYear()->format('Y-m-d')],
    ];
@endphp

<div class="d-flex flex-wrap align-items-center gap-2">
    <span class="fw-bold me-1"><i class="fas fa-filter me-1"></i>Periode:</span>
    <a href="{{ $semuaUrl }}" class="btn btn-sm rounded-pill {{ $semua ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
    @foreach ($presetPeriode as $labelPreset => $rentangPreset)
        <a href="{{ $baseUrl }}?{{ http_build_query(array_merge(['start_date' => $rentangPreset[0], 'end_date' => $rentangPreset[1]], $query)) }}"
            class="btn btn-sm rounded-pill {{ !$semua && $mulai === $rentangPreset[0] && $sampai === $rentangPreset[1] ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $labelPreset }}</a>
    @endforeach
    @isset($badge)
        {{ $badge }}
    @endisset
</div>
