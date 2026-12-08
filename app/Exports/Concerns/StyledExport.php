<?php

namespace App\Exports\Concerns;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * Gaya bersama untuk semua export Excel agar tampilan seragam
 * mengikuti tema museum (lihat resources/css/app.css).
 */
trait StyledExport
{
    /** Warna utama tema: --museum-brown di resources/css/app.css. */
    protected function museumBrown(): string
    {
        return '3D1F0E';
    }

    /** Warna pendukung tema: --museum-brown-mid di resources/css/app.css. */
    protected function museumBrownMid(): string
    {
        return '6B3A25';
    }

    /**
     * Style standar baris header: teks putih tebal, rata tengah,
     * di atas latar cokelat museum, dengan border tipis.
     */
    protected function museumHeaderStyle(): array
    {
        return [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => $this->museumBrown()],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => $this->museumBrown()],
                ],
            ],
        ];
    }

    /**
     * Terapkan style header pada baris $headerRow (kolom A s.d. $lastColumn),
     * atur tinggi baris, lalu bekukan panel tepat di bawah baris header
     * agar header tetap terlihat saat data di-scroll.
     */
    protected function applyMuseumHeader($sheet, string $lastColumn, int $headerRow = 1): void
    {
        $sheet->getStyle("A{$headerRow}:{$lastColumn}{$headerRow}")
            ->applyFromArray($this->museumHeaderStyle());
        $sheet->getRowDimension($headerRow)->setRowHeight(25);
        $sheet->freezePane('A' . ($headerRow + 1));
    }
}
