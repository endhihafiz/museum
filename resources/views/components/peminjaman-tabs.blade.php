{{--
    Tab status peminjaman (Sedang Dipinjam / Riwayat / Semua) beserta lencana
    jumlah terlambat pada tab aktif. Dipakai bersama oleh ketiga halaman
    index Peminjaman (Ruang, Koleksi, Buku).

    Prop:
      route           : nama route index modul, mis. "peminjaman-ruang.index"
      tab             : tab yang sedang aktif (aktif/riwayat/semua)
      jumlah-terlambat: jumlah peminjaman terlambat untuk lencana di tab aktif
--}}
@props([
    'route',
    'tab',
    'jumlahTerlambat' => 0,
])

@php
    $paramTab = request()->except(['tab', 'status', 'page']);
    $daftarTab = [
        'aktif'   => ['label' => 'Sedang Dipinjam', 'ikon' => 'fas fa-clock'],
        'riwayat' => ['label' => 'Riwayat', 'ikon' => 'fas fa-history'],
        'semua'   => ['label' => 'Semua', 'ikon' => 'fas fa-list'],
    ];
@endphp
<ul class="nav nav-tabs tab-peminjaman mb-3">
    @foreach ($daftarTab as $kunciTab => $infoTab)
        <li class="nav-item">
            <a class="nav-link {{ $tab === $kunciTab ? 'active' : '' }}" href="{{ route($route) }}?{{ http_build_query(array_merge($paramTab, ['tab' => $kunciTab])) }}">
                <i class="{{ $infoTab['ikon'] }} me-1"></i>{{ $infoTab['label'] }}
                @if ($kunciTab === 'aktif' && $jumlahTerlambat > 0)
                    <span class="badge badge-tema-bahaya ms-1">{{ $jumlahTerlambat }} terlambat</span>
                @endif
            </a>
        </li>
    @endforeach
</ul>
