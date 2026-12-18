{{--
    Panel filter periode + toolbar (satu panel) untuk halaman Peminjaman:
    baris chip periode, formulir rentang tanggal Dari/Sampai, kotak pencarian,
    dan pemilih jumlah per halaman. Ekspor Excel ada di menu <x-excel-menu>
    pada header halaman (seragam dengan halaman daftar lain).

    Prop:
      route            : awalan nama route modul, mis. "peminjaman-ruang"
      tab              : tab aktif halaman peminjaman (aktif/riwayat/semua)
      query            : parameter query tambahan yang dipertahankan chip periode
      search-placeholder : teks placeholder kotak pencarian
      search-max       : lebar maksimum kotak pencarian (default 320px)

    Slot:
      form-extra    : input tersembunyi tambahan di dalam formulir rentang tanggal
      toolbar-extra : kontrol tambahan di toolbar (mis. pemilih per halaman),
                      tampil di samping kotak pencarian
--}}
@props([
    'route',
    'tab',
    'query' => [],
    'searchPlaceholder' => '',
    'searchMax' => '320px',
])

@php
    $aktifMulai = request('start_date');
    $aktifSampai = request('end_date');
    $modeSemua = !request('start_date') && !request('end_date');
    $baseUrl = route($route . '.index');
    $semuaUrl = $baseUrl . ($query ? '?' . http_build_query($query) : '');
@endphp

<div class="card mb-4 border-0 shadow-sm">
    <div class="card-body">
        <x-periode-chips :base-url="$baseUrl" :semua-url="$semuaUrl" :query="$query" :mulai="$aktifMulai" :sampai="$aktifSampai" :semua="$modeSemua">
            <x-slot:badge>
                <x-periode-badge :mulai="$aktifMulai" :sampai="$aktifSampai" :semua="$modeSemua" />
            </x-slot:badge>
        </x-periode-chips>

        <hr class="my-3" style="opacity: 0.1;">

        <div class="d-flex flex-wrap align-items-end gap-3">
            <form action="{{ $baseUrl }}" method="GET" class="d-flex flex-wrap align-items-end gap-2">
                <div>
                    <label for="filterDari" class="form-label small fw-bold mb-1">Dari</label>
                    <input type="date" id="filterDari" class="form-control" name="start_date" value="{{ $aktifMulai }}">
                </div>
                <div>
                    <label for="filterSampai" class="form-label small fw-bold mb-1">Sampai</label>
                    <input type="date" id="filterSampai" class="form-control" name="end_date" value="{{ $aktifSampai }}">
                </div>
                @isset($formExtra)
                    {{ $formExtra }}
                @endisset
                <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i>Terapkan</button>
            </form>

            <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
                <div class="input-group" style="flex: 1 1 220px; max-width: {{ $searchMax }};">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0" id="searchInput"
                        placeholder="{{ $searchPlaceholder }}" onkeyup="searchTable()">
                </div>
                @isset($toolbarExtra)
                    {{ $toolbarExtra }}
                @endisset
            </div>
        </div>
    </div>
</div>
