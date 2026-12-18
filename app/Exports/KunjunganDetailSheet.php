<?php

namespace App\Exports;

use App\Exports\Concerns\StyledExport;
use App\Models\KunjunganDetail;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

/**
 * Sheet 2: Data Detail Kunjungan (Rombongan/Negara, Jumlah, Waktu)
 */
class KunjunganDetailSheet implements FromArray, WithTitle, WithStyles
{
    use StyledExport;

    protected $startDate;
    protected $endDate;
    protected $kategori;

    public function __construct($startDate = null, $endDate = null, $kategori = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->kategori = $kategori;
    }

    public function array(): array
    {
        // Get detail kunjungan (kategori: paud, sd, smp, sma, wna, umum, penelitian)
        $queryDetail = KunjunganDetail::join('kunjungan', 'kunjungan_detail.kunjungan_id', '=', 'kunjungan.id');

        if ($this->startDate) {
            $queryDetail->whereDate('kunjungan.tanggal', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $queryDetail->whereDate('kunjungan.tanggal', '<=', $this->endDate);
        }

        if ($this->kategori) {
            $queryDetail->where('kunjungan_detail.kategori', $this->kategori);
        }

        $allDetails = $queryDetail->select(
            'kunjungan.tanggal',
            'kunjungan_detail.kategori',
            'kunjungan_detail.institusi',
            'kunjungan_detail.jumlah',
            'kunjungan_detail.created_at'
        )
            ->orderBy('kunjungan.tanggal', 'desc')
            ->orderBy('kunjungan_detail.kategori')
            ->orderBy('kunjungan_detail.created_at', 'desc')
            ->get();

        // Build array
        $array = [
            ['Tanggal', 'Kategori', 'Rombongan / Negara', 'Jumlah', 'Waktu'],
        ];

        // Add data rows
        foreach ($allDetails as $detail) {
            $array[] = [
                \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($detail->tanggal)),
                $detail->kategori === 'paud' ? 'PAUD/RA/KB' : strtoupper($detail->kategori),
                $detail->institusi ?? '-',
                $detail->jumlah,
                date('H:i:s', strtotime($detail->created_at)),
            ];
        }

        return $array;
    }

    public function title(): string
    {
        return 'Detail Kunjungan';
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
        $worksheet->getStyle('A1:E1')->applyFromArray($headerStyle);
        $worksheet->freezePane('A2');

        // Set column widths
        $worksheet->getColumnDimension('A')->setWidth(12);
        $worksheet->getColumnDimension('B')->setWidth(12);
        $worksheet->getColumnDimension('C')->setWidth(35);
        $worksheet->getColumnDimension('D')->setWidth(10);
        $worksheet->getColumnDimension('E')->setWidth(12);

        // Apply borders and center alignment to all data rows
        $highestRow = $worksheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            $worksheet->getStyle('A' . $row . ':E' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $worksheet->getStyle('A' . $row . ':E' . $row)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            // Left align institusi column
            $worksheet->getStyle('C' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);

            // Alternating row colors
            if ($row % 2 == 0) {
                $worksheet->getStyle('A' . $row . ':E' . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('f3f4f6');
            }

            // Format as date for data rows
            $worksheet->getStyle('A' . $row)->getNumberFormat()
                ->setFormatCode('m/d/yyyy');
        }
    }
}
