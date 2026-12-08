@extends('layouts.print')

@section('title', 'Rekap Kunjungan Bulanan — Museum Kartini Jepara')
@section('judul-dokumen', 'Rekap Kunjungan Bulanan')

@section('content')
    <p class="nomor-dokumen">Periode: {{ $namaPeriode }}</p>

    <form method="GET" action="{{ route('kunjungan.rekap-bulanan') }}" class="filter-form no-print">
        <label for="bulan">Bulan</label>
        <select name="bulan" id="bulan">
            @foreach($namaBulan as $angka => $nama)
                <option value="{{ $angka }}" @selected($angka === $bulan)>{{ $nama }}</option>
            @endforeach
        </select>
        <label for="tahun">Tahun</label>
        <input type="number" name="tahun" id="tahun" value="{{ $tahun }}" min="2000" max="2100" style="width:100px">
        <button type="submit">Tampilkan</button>
    </form>

    <table class="rekap">
        <thead>
            <tr>
                <th>Tanggal</th>
                @foreach($kategoriKolom as $label => $kolom)
                    <th>{{ $label }}</th>
                @endforeach
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kunjungans as $item)
                <tr>
                    <td>{{ $item->tanggal?->locale('id')->translatedFormat('j F Y') }}</td>
                    @foreach($kategoriKolom as $label => $kolom)
                        <td>{{ number_format($item->{$kolom} ?? 0) }}</td>
                    @endforeach
                    <td>{{ number_format($item->total ?? 0) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($kategoriKolom) + 2 }}">Tidak ada data kunjungan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td>Total per Kategori</td>
                @foreach($kategoriKolom as $label => $kolom)
                    <td>{{ number_format($totalPerKategori[$kolom] ?? 0) }}</td>
                @endforeach
                <td>{{ number_format($totalKeseluruhan ?? 0) }}</td>
            </tr>
        </tfoot>
    </table>

    <p>Total keseluruhan kunjungan bulan {{ $namaPeriode }}: <strong>{{ number_format($totalKeseluruhan ?? 0) }} orang</strong>.</p>

    <table class="ttd">
        <tr>
            <td></td>
            <td>
                Jepara, {{ now()->locale('id')->translatedFormat('j F Y') }}<br>
                Petugas Museum
                <div class="ruang-ttd"></div>
                <div class="nama-ttd">{{ auth()->user()?->name ?? '-' }}</div>
                <div>Petugas Museum</div>
            </td>
        </tr>
    </table>
@endsection
