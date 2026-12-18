<?php

namespace App\Exports;

use App\Exports\Concerns\StyledExport;
use App\Models\PeminjamanKoleksi;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PeminjamanKoleksiExport implements FromArray, WithTitle, WithStyles
{
    use StyledExport;

    protected $from;
    protected $to;
    protected $isTemplate;
    protected $status;

    public function __construct($from = null, $to = null, $isTemplate = false, $status = null)
    {
        $this->from = $from;
        $this->to = $to;
        $this->isTemplate = $isTemplate;
        $this->status = $status;
    }

    /**
     * @return array
     */
    public function array(): array
    {
        // Build array with headers
        $array = [
            ['Peminjam', 'Nama Koleksi', 'No. Registrasi', 'Tanggal Peminjaman', 'Tanggal Kembali'],
        ];

        if ($this->isTemplate) {
            $array[] = [
                'John Doe',
                'Koleksi A',
                'REG-001',
                \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime('2026-02-24')),
                \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime('2026-03-24')),
            ];
            return $array;
        }

        $query = PeminjamanKoleksi::query()->with(['peminjam', 'koleksiMuseum'])->orderBy('tanggal_peminjaman', 'asc');

        // Status mengikuti tab aktif di halaman index (aktif/riwayat)
        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->from) {
            $query->whereDate('tanggal_peminjaman', '>=', $this->from);
        }

        if ($this->to) {
            $query->whereDate('tanggal_peminjaman', '<=', $this->to);
        }

        $data = $query->get();

        // Add data rows
        foreach ($data as $item) {
            $array[] = [
                $item->peminjam?->nama,
                $item->koleksiMuseum?->nama_koleksi,
                $item->nomor_regis ?: $item->koleksiMuseum?->nomor_registrasi,
                \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($item->tanggal_peminjaman)),
                $item->tanggal_kembali ? \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($item->tanggal_kembali)) : null,
            ];
        }

        return $array;
    }

    public function title(): string
    {
        return $this->isTemplate ? 'Template Peminjaman Koleksi' : 'Peminjaman Koleksi';
    }

    public function styles($worksheet)
    {
        // Header: gaya tema museum bersama + bekukan baris header
        $this->applyMuseumHeader($worksheet, 'E');

        // Set column widths
        $worksheet->getColumnDimension('A')->setWidth(25);
        $worksheet->getColumnDimension('B')->setWidth(35);
        $worksheet->getColumnDimension('C')->setWidth(20);
        $worksheet->getColumnDimension('D')->setWidth(18);
        $worksheet->getColumnDimension('E')->setWidth(18);

        // Apply borders and format data rows
        $highestRow = $worksheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            $worksheet->getStyle('A' . $row . ':E' . $row)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            // Left align text columns
            $worksheet->getStyle('A' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $worksheet->getStyle('B' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $worksheet->getStyle('C' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);

            // Format date columns
            $worksheet->getStyle('D' . $row)->getNumberFormat()
                ->setFormatCode('m/d/yyyy');
            $worksheet->getStyle('E' . $row)->getNumberFormat()
                ->setFormatCode('m/d/yyyy');

            // Center align date columns
            $worksheet->getStyle('D' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $worksheet->getStyle('E' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Alternating row colors
            if ($row % 2 == 0) {
                $worksheet->getStyle('A' . $row . ':E' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('f3f4f6');
            }
        }
    }
}
