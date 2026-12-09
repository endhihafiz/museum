{{--
    Lencana keterangan periode aktif di ujung kanan baris chip periode.
    Menampilkan "Periode: Semua Data", rentang tanggal, atau salah satu
    batas tanggal (Dari/Sampai) sesuai keadaan filter.
--}}
@props([
    'mulai' => null,
    'sampai' => null,
    'semua' => false,
])

@if ($semua)
    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto"><i class="fas fa-calendar-alt me-1"></i>Periode: Semua Data</span>
@elseif ($mulai && $sampai)
    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto"><i class="fas fa-calendar-alt me-1"></i>Periode: {{ \Carbon\Carbon::parse($mulai)->locale('id')->translatedFormat('j F Y') }} - {{ \Carbon\Carbon::parse($sampai)->locale('id')->translatedFormat('j F Y') }}</span>
@elseif ($mulai)
    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto"><i class="fas fa-calendar-alt me-1"></i>Periode: Dari {{ \Carbon\Carbon::parse($mulai)->locale('id')->translatedFormat('j F Y') }}</span>
@elseif ($sampai)
    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto"><i class="fas fa-calendar-alt me-1"></i>Periode: Sampai {{ \Carbon\Carbon::parse($sampai)->locale('id')->translatedFormat('j F Y') }}</span>
@endif
