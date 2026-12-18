<?php

namespace App\Exports;

use App\Exports\Concerns\StyledExport;
use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

/**
 * Sheet 1: Data Kunjungan Umum
 */
class KunjunganGeneralSheet implements FromArray, WithTitle, WithStyles
{
    use StyledExport;

    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function array(): array
    {
        $query = Kunjungan::query()->orderBy('tanggal', 'desc');

        // Apply date filter if provided
        if ($this->startDate) {
            $query->whereDate('tanggal', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('tanggal', '<=', $this->endDate);
        }

        $data = $query->get();

        // Build array with headers
        $array = [
            ['Tanggal', 'PAUD/RA/KB', 'SD', 'SMP', 'SMA', 'WNA', 'Umum', 'Penelitian', 'Gratis', 'Total'],
        ];

        // Add data rows
        foreach ($data as $item) {
            $array[] = [
                \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($item->tanggal)),
                $item->paud,
                $item->sd,
                $item->smp,
                $item->sma,
                $item->wna,
                $item->umum,
                $item->penelitian,
                $item->gratis,
                $item->total,
            ];
        }

        // Add summary row if data exists
        if ($data->count() > 0) {
            $array[] = [];
            $array[] = [
                'TOTAL',
                $data->sum('paud'),
                $data->sum('sd'),
                $data->sum('smp'),
                $data->sum('sma'),
                $data->sum('wna'),
                $data->sum('umum'),
                $data->sum('penelitian'),
                $data->sum('gratis'),
                $data->sum('total'),
            ];
        }

        return $array;
    }

    public function title(): string
    {
        return 'Kunjungan Umum';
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
                'startColor' => ['rgb' => $this->museumBrown()]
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
        $worksheet->getStyle('A1:J1')->applyFromArray($headerStyle);
        $worksheet->freezePane('A2');

        // Set column widths
        $worksheet->getColumnDimension('A')->setWidth(15);
        for ($col = 'B'; $col <= 'J'; $col++) {
            $worksheet->getColumnDimension($col)->setWidth(12);
        }

        // Apply borders and center alignment to all data rows
        $highestRow = $worksheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            $worksheet->getStyle('A' . $row . ':J' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $worksheet->getStyle('A' . $row . ':J' . $row)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            // Style summary row (TOTAL)
            if ($worksheet->getCell('A' . $row)->getValue() === 'TOTAL') {
                $worksheet->getStyle('A' . $row . ':J' . $row)->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'e5e7eb']
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER
                    ],
                ]);
            } else {
                 // Format as date for data rows
                 $worksheet->getStyle('A' . $row)->getNumberFormat()
                 ->setFormatCode('m/d/yyyy');
            }
        }
    }
}
