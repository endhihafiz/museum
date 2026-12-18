{{--
    Menu dropdown "Excel" bersama untuk toolbar halaman daftar.
    Menggabungkan tombol Impor / Ekspor / Unduh Template yang sebelumnya
    tersebar (header, panel filter, modal impor) menjadi satu tombol kecil
    di samping tombol utama Tambah. Item hanya tampil bila prop-nya diisi,
    jadi halaman tanpa fitur Excel tertentu tidak mendapat fitur baru.

    Prop:
      import-target  : pemilih modal impor yang sudah ada, mis. "#importModal"
                       (item Impor membuka modal itu, form/route tidak berubah)
      export-url     : URL route ekspor (parameter filter diteruskan pemanggil)
      export-onclick : handler JS ekspor yang sudah ada, mis. "exportExcel()"
                       (dipakai bila ekspor bukan tautan langsung)
      template-url   : URL route unduh template
      *-label        : label item menu (bawaan: Impor / Ekspor / Unduh Template)

    Contoh:
        <x-excel-menu class="me-2" import-target="#importModal"
            :export-url="route('koleksi-buku.export', request()->only(['kategori_id']))"
            :template-url="route('koleksi-buku.template')" />
--}}
@props([
    'importTarget' => null,
    'exportUrl' => null,
    'exportOnclick' => null,
    'templateUrl' => null,
    'importLabel' => 'Impor',
    'exportLabel' => 'Ekspor',
    'templateLabel' => 'Unduh Template',
])

@if ($importTarget || $exportUrl || $exportOnclick || $templateUrl)
    @php $menuId = 'excel-menu-' . \Illuminate\Support\Str::random(6); @endphp
    <div {{ $attributes->merge(['class' => 'dropdown d-inline-block excel-menu']) }}>
        <button type="button" class="btn excel-menu-btn dropdown-toggle" id="{{ $menuId }}"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-file-excel me-1"></i>Excel
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="{{ $menuId }}">
            @if ($importTarget)
                <li>
                    <button type="button" class="dropdown-item" data-bs-toggle="modal"
                        data-bs-target="{{ $importTarget }}">
                        <i class="fas fa-file-import me-2"></i>{{ $importLabel }}
                    </button>
                </li>
            @endif
            @if ($exportUrl)
                <li>
                    <a class="dropdown-item" href="{{ $exportUrl }}">
                        <i class="fas fa-file-export me-2"></i>{{ $exportLabel }}
                    </a>
                </li>
            @elseif ($exportOnclick)
                <li>
                    <button type="button" class="dropdown-item" onclick="{{ $exportOnclick }}">
                        <i class="fas fa-file-export me-2"></i>{{ $exportLabel }}
                    </button>
                </li>
            @endif
            @if ($templateUrl)
                @if ($importTarget || $exportUrl || $exportOnclick)
                    <li><hr class="dropdown-divider"></li>
                @endif
                <li>
                    <a class="dropdown-item" href="{{ $templateUrl }}">
                        <i class="fas fa-download me-2"></i>{{ $templateLabel }}
                    </a>
                </li>
            @endif
        </ul>
    </div>
@endif
