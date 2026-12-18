{{-- Table Cell Component for Kunjungan --}}
@props(['value', 'category', 'tanggal', 'type' => 'regular'])

@if ($type === 'gratis')
    @if ($value > 0)
        <button class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold"
            onclick="openDetailCategory('{{ $tanggal }}', 'gratis')" data-bs-toggle="tooltip"
            title="Lihat detail Gratis">
            {{ $value }}
        </button>
    @else
        <span class="kunjungan-nol text-muted">{{ $value }}</span>
    @endif
@else
    @if ($value > 0)
        <button class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold"
            onclick="openDetailCategory('{{ $tanggal }}', '{{ $category }}')" data-bs-toggle="tooltip"
            title="Lihat detail {{ strtoupper($category) }}">
            {{ $value }}
        </button>
    @else
        <span class="kunjungan-nol text-muted">{{ $value }}</span>
    @endif
@endif
