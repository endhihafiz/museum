<?php

namespace App\Exports;

use App\Exports\Concerns\StyledExport;
use App\Models\PeminjamanBuku;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PeminjamanBukuExport implements FromArray, WithTitle, WithStyles
{
    use StyledExport;

    protected $from;
    protected $to;
    protected $status;
    protected $search;

    public function __construct($from = null, $to = null, $status = null, $search = null)
    {
        $this->from = $from;
        $this->to = $to;
        $this->status = $status;
        $this->search = $search;
    }

    /**
     * @return array
     */
    public function array(): array
    {
        // Build array with headers
        $array = [
            ['Peminjam', 'Judul Buku', 'Tanggal Peminjaman', 'Tanggal Kembali', 'Tanggal Kembali Aktual', 'Status', 'Keterlambatan'],
        ];

        $query = PeminjamanBuku::query()->with(['peminjam', 'koleksiBuku'])->orderBy('tanggal_pinjam', 'asc');

        // Filter mengikuti halaman index: pencarian, status, dan periode
        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('peminjam', function ($qp) use ($search) {
                    $qp->where('nama', 'like', "%{$search}%");
                })->orWhereHas('koleksiBuku', function ($qb) use ($search) {
                    $qb->where('judul', 'like', "%{$search}%");
                });
            });
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->from) {
            $query->whereDate('tanggal_pinjam', '>=', $this->from);
        }

        if ($this->to) {
            $query->whereDate('tanggal_pinjam', '<=', $this->to);
        }

        $data = $query->get();

        // Add data rows
        foreach ($data as $item) {
            $terlambat = $item->hariTerlambat();
            $array[] = [
                $item->peminjam?->nama,
                $item->koleksiBuku?->judul,
                $item->tanggal_pinjam ? Date::PHPToExcel($item->tanggal_pinjam->getTimestamp()) : null,
                $item->tanggal_kembali ? Date::PHPToExcel($item->tanggal_kembali->getTimestamp()) : null,
                $item->tanggal_kembali_aktual ? Date::PHPToExcel($item->tanggal_kembali_aktual->getTimestamp()) : null,
                $item->status === 'dikembalikan' ? 'Dikembalikan' : 'Dipinjam',
                $terlambat > 0 ? "Terlambat {$terlambat} hari" : '-',
            ];
        }

        return $array;
    }

    public function title(): string
    {
        return 'Peminjaman Buku';
    }

    public function styles($worksheet)
    {
        // Header: gaya tema museum bersama + bekukan baris header
        $this->applyMuseumHeader($worksheet, 'G');

        // Set column widths
        $worksheet->getColumnDimension('A')->setWidth(25);
        $worksheet->getColumnDimension('B')->setWidth(35);
        $worksheet->getColumnDimension('C')->setWidth(18);
        $worksheet->getColumnDimension('D')->setWidth(18);
        $worksheet->getColumnDimension('E')->setWidth(20);
        $worksheet->getColumnDimension('F')->setWidth(14);
        $worksheet->getColumnDimension('G')->setWidth(16);

        // Apply borders and format data rows
        $highestRow = $worksheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            $worksheet->getStyle('A' . $row . ':G' . $row)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            // Left align text columns
            $worksheet->getStyle('A' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $worksheet->getStyle('B' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);

            // Format date columns
            foreach (['C', 'D', 'E'] as $col) {
                $worksheet->getStyle($col . $row)->getNumberFormat()
                    ->setFormatCode('m/d/yyyy');
                $worksheet->getStyle($col . $row)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }

            // Center align status & keterlambatan
            $worksheet->getStyle('F' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $worksheet->getStyle('G' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Alternating row colors
            if ($row % 2 == 0) {
                $worksheet->getStyle('A' . $row . ':G' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('f3f4f6');
            }
        }
    }
}
