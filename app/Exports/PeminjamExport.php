<?php

namespace App\Exports;

use App\Exports\Concerns\StyledExport;
use App\Models\Peminjam;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PeminjamExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    use StyledExport;

    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Peminjam::query();

        // Filter mengikuti halaman index: pencarian nama, email, no HP, alamat
        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('nama')->get()->map(function ($peminjam) {
            return collect([
                'nama' => $peminjam->nama,
                'instansi' => $peminjam->instansi,
                'email' => $peminjam->email,
                'no_hp' => $peminjam->no_hp,
                'alamat' => $peminjam->alamat,
            ]);
        });
    }

    /**
     * Set the heading row
     */
    public function headings(): array
    {
        return [
            'Nama',
            'Instansi',
            'Email',
            'No HP',
            'Alamat'
        ];
    }

    /**
     * Set column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 25,     // Nama
            'B' => 25,     // Instansi
            'C' => 28,     // Email
            'D' => 16,     // No HP
            'E' => 40,     // Alamat
        ];
    }

    /**
     * Style the sheet
     */
    public function styles($sheet)
    {
        // Header: gaya tema museum bersama + bekukan baris header
        $this->applyMuseumHeader($sheet, 'E');

        // Apply alignment to data rows
        $sheet->getStyle('A:E')->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true,
            ],
        ]);

        // Set height for header row
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Add borders to all cells with data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:E' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
        ]);

        // Alternate row colors
        for ($i = 2; $i <= $lastRow; $i++) {
            if ($i % 2 == 0) {
                $sheet->getStyle('A' . $i . ':E' . $i)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F3F4F6'],
                    ],
                ]);
            }
        }

        return $sheet->getStyle('A:E');
    }
}
