<?php

namespace App\Exports;

use App\Exports\Concerns\StyledExport;
use App\Models\PeminjamanRuang;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PeminjamanRuangExport implements FromArray, WithTitle, WithStyles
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
     * Kolom terakhir sheet: template import punya kolom lebih banyak
     * (memuat Ruang & Tanggal Kembali yang wajib untuk import).
     */
    protected function lastColumn(): string
    {
        return $this->isTemplate ? 'F' : 'D';
    }

    /**
     * @return array
     */
    public function array(): array
    {
        // Mode template: header mengikuti kontrak PeminjamanRuangImport
        // + satu baris contoh. Kolom Peminjam & Ruang diisi NAMA dari
        // master data; import mencocokkannya kembali ke FK.
        if ($this->isTemplate) {
            return [
                ['Peminjam', 'Ruang', 'Tanggal Peminjaman', 'Tanggal Kembali', 'Dasar Peminjaman', 'Keterangan'],
                [
                    'John Doe',
                    'Ruang Kartini',
                    Date::PHPToExcel(strtotime('2026-02-24')),
                    Date::PHPToExcel(strtotime('2026-02-25')),
                    'Surat Dinas 123',
                    'Kegiatan Rapat',
                ],
            ];
        }

        $query = PeminjamanRuang::query()->with('peminjam')->orderBy('tanggal_pinjam', 'asc');

        // Status mengikuti tab aktif di halaman index (aktif/riwayat)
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

        // Build array with headers
        $array = [
            ['Tanggal Peminjaman', 'Peminjam', 'Dasar Peminjaman', 'Keterangan'],
        ];

        // Add data rows
        foreach ($data as $item) {
            $array[] = [
                $item->tanggal_pinjam ? $item->tanggal_pinjam->format('d-m-Y') : null,
                // Nama dari relasi Peminjam (fallback kolom lama) — data dari UI
                // hanya mengisi peminjam_id, jadi jangan baca kolom mentahnya.
                $item->nama_peminjam_display,
                $item->dasar_peminjaman,
                $item->keterangan ?? '-',
            ];
        }

        // Add summary row if data exists
        if ($data->count() > 0) {
            $array[] = [];
            $array[] = [
                'TOTAL',
                $data->count() . ' data',
                '',
                '',
            ];
        }

        return $array;
    }

    public function title(): string
    {
        return $this->isTemplate ? 'Template Peminjaman Ruang' : 'Peminjaman Ruang';
    }

    public function styles($worksheet)
    {
        $last = $this->lastColumn();

        // Header: gaya tema museum bersama + bekukan baris header
        $this->applyMuseumHeader($worksheet, $last);

        // Set column widths
        if ($this->isTemplate) {
            $worksheet->getColumnDimension('A')->setWidth(25);
            $worksheet->getColumnDimension('B')->setWidth(20);
            $worksheet->getColumnDimension('C')->setWidth(18);
            $worksheet->getColumnDimension('D')->setWidth(18);
            $worksheet->getColumnDimension('E')->setWidth(30);
            $worksheet->getColumnDimension('F')->setWidth(35);
        } else {
            $worksheet->getColumnDimension('A')->setWidth(18);
            $worksheet->getColumnDimension('B')->setWidth(25);
            $worksheet->getColumnDimension('C')->setWidth(30);
            $worksheet->getColumnDimension('D')->setWidth(35);
        }

        // Apply borders and center alignment to all data rows
        $highestRow = $worksheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            $worksheet->getStyle('A' . $row . ':' . $last . $row)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            // Kolom teks panjang boleh membungkus (Dasar Peminjaman, Keterangan)
            $worksheet->getStyle('A' . $row . ':' . $last . $row)->getAlignment()->setWrapText(true);

            if (! $this->isTemplate) {
                // Center align tanggal column
                $worksheet->getStyle('A' . $row)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Style summary row (TOTAL)
                if ($worksheet->getCell('A' . $row)->getValue() === 'TOTAL') {
                    $worksheet->getStyle('A' . $row . ':' . $last . $row)->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'e5e7eb']
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER
                        ],
                    ]);
                }
            } else {
                // Format kolom tanggal pada baris contoh template
                $worksheet->getStyle('C' . $row)->getNumberFormat()->setFormatCode('yyyy-mm-dd');
                $worksheet->getStyle('D' . $row)->getNumberFormat()->setFormatCode('yyyy-mm-dd');
            }

            // Alternating row colors
            if ($row % 2 == 0 && $worksheet->getCell('A' . $row)->getValue() !== 'TOTAL') {
                $worksheet->getStyle('A' . $row . ':' . $last . $row)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('f3f4f6');
            }
        }
    }
}
