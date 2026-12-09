{{--
    Kartu statistik dashboard: ikon, label, nilai besar, dan teks kecil di bawahnya.
    Isi slot adalah teks kecil (stat-sub), boleh berisi ikon/HTML sebaris.

    Pemakaian:
        <x-stat-card col="col-6 col-md-6" color="brown" icon="fa-calendar-day"
            label="Kunjungan Hari Ini" :value="$kunjunganHariIni ?? 0">
            <i class="fas fa-arrow-up me-1"></i>orang
        </x-stat-card>

    Prop "color" adalah akhiran class tema kartu (stat-brown, stat-gold, dst.).
    Prop "href" (opsional): bila diisi, seluruh kartu menjadi tautan ke URL itu.
--}}
@props([
    'color',
    'icon',
    'label',
    'value',
    'col' => 'col-6 col-md-4 col-lg',
    'href' => null,
])

<div class="{{ $col }}">
    @if ($href)
        <a href="{{ $href }}" class="stat-card-link">
    @endif
    <div class="stat-card stat-{{ $color }} shadow-sm">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="stat-icon"><i class="fas {{ $icon }}"></i></div>
        </div>
        <div class="stat-label">{{ $label }}</div>
        <div class="stat-value">{{ $value }}</div>
        <div class="stat-sub">{{ $slot }}</div>
    </div>
    @if ($href)
        </a>
    @endif
</div>
