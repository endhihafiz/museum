<?php

namespace App\Exports;

use App\Models\PeminjamanKoleksi;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PeminjamanKoleksiExport implements FromArray, WithTitle, WithStyles
{
    protected $from;
    protected $to;
    protected $isTemplate;

    public function __construct($from = null, $to = null, $isTemplate = false)
    {
        $this->from = $from;
        $this->to = $to;
        $this->isTemplate = $isTemplate;
    }

    /**
     * @return array
     */
    public function array(): array
    {
        // Build array with headers
        $array = [
            ['Peminjam', 'Nama Koleksi', 'Nomor Regis', 'Tanggal Peminjaman', 'Tanggal Pengembalian'],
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

        $query = PeminjamanKoleksi::query()->orderBy('tanggal_peminjaman', 'asc');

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
                $item->peminjam,
                $item->nama_koleksi,
                $item->nomor_regis,
                \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($item->tanggal_peminjaman)),
                $item->tanggal_pengembalian ? \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($item->tanggal_pengembalian)) : null,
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
        // Header styling
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '10b981']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];

        // Apply header style to first row
        $worksheet->getStyle('A1:E1')->applyFromArray($headerStyle);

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
