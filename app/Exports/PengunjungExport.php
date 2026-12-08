<?php

namespace App\Exports;

use App\Models\Kunjungan;
use App\Models\KunjunganDetail;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Facades\DB;

class KunjunganExport implements WithMultipleSheets
{
    protected $startDate;
    protected $endDate;
    protected $kategori;

    public function __construct($startDate = null, $endDate = null, $kategori = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->kategori = $kategori;
    }

    public function sheets(): array
    {
        return [
            new KunjunganGeneralSheet($this->startDate, $this->endDate),
            new KunjunganDetailSheet($this->startDate, $this->endDate, $this->kategori),
        ];
    }
}

/**
 * Sheet 1: Data Kunjungan Umum
 */
class KunjunganGeneralSheet implements FromArray, WithTitle, WithStyles
{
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
            ['Tanggal', 'PA, RA, KB /Paud', 'SD', 'SMP', 'SMA', 'WNA', 'Umum', 'Penelitian', 'Gratis', 'Total'],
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
                'startColor' => ['rgb' => '3b82f6']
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

/**
 * Sheet 2: Data Detail Kunjungan (Institusi/Negara, Jumlah, Waktu)
 */
class KunjunganDetailSheet implements FromArray, WithTitle, WithStyles
{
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
            ['Tanggal', 'Kategori', 'Institusi / Negara', 'Jumlah', 'Waktu'],
        ];

        // Add data rows
        foreach ($allDetails as $detail) {
            $array[] = [
                \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime($detail->tanggal)),
                $detail->kategori === 'paud' ? 'PA, RA, KB /Paud' : strtoupper($detail->kategori),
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
                'startColor' => ['rgb' => '3b82f6']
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
