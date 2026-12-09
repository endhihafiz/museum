<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dokumen — Museum Kartini Jepara')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Georgia, 'Times New Roman', Times, serif;
            color: #111;
            margin: 0;
            padding: 24px;
            background: #fff;
            font-size: 14px;
            line-height: 1.6;
        }
        .print-toolbar { margin-bottom: 20px; }
        .print-toolbar button {
            font-family: Arial, Helvetica, sans-serif;
            background: #3d1f0e; color: #fff; border: 0; border-radius: 6px;
            padding: 8px 18px; cursor: pointer; font-size: 14px;
        }
        .kop-surat { text-align: center; border-bottom: 3px double #111; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat .kop-nama { font-size: 22px; font-weight: 700; letter-spacing: 1px; margin: 0; text-transform: uppercase; }
        .kop-surat .kop-sub { font-size: 13px; margin: 2px 0 0; }
        .judul-dokumen { text-align: center; font-size: 16px; font-weight: 700; text-transform: uppercase; margin: 0 0 4px; }
        .nomor-dokumen { text-align: center; margin: 0 0 18px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.data th, table.data td { text-align: left; padding: 4px 8px; vertical-align: top; }
        table.data th { width: 200px; font-weight: 700; }
        table.rekap { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 13px; }
        table.rekap th, table.rekap td { border: 1px solid #111; padding: 5px 6px; text-align: center; }
        table.rekap th { background: #f0e6d3; }
        table.rekap td:first-child, table.rekap th:first-child { text-align: left; }
        table.rekap tfoot td { font-weight: 700; }
        .ttd { width: 100%; margin-top: 36px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; padding: 0 16px; }
        .ttd .ruang-ttd { height: 72px; }
        .ttd .nama-ttd { font-weight: 700; text-decoration: underline; }
        .filter-form { font-family: Arial, Helvetica, sans-serif; margin-bottom: 20px; }
        .filter-form select, .filter-form input { padding: 6px 8px; font-size: 14px; }
        .filter-form button {
            background: #3d1f0e; color: #fff; border: 0; border-radius: 6px;
            padding: 7px 16px; cursor: pointer; font-size: 14px;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
            @page { margin: 18mm 16mm; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="print-toolbar no-print">
        <button type="button" class="no-print" onclick="window.print()">Cetak</button>
    </div>

    <div class="kop-surat">
        <p class="kop-nama">Museum Kartini Jepara</p>
        <p class="kop-sub">Dokumen Resmi Museum Kartini Jepara</p>
    </div>

    @hasSection('judul-dokumen')
        <h1 class="judul-dokumen">@yield('judul-dokumen')</h1>
    @endif

    @yield('content')
</body>
</html>
