<?php

namespace App\Exports;

use App\Exports\Concerns\StyledExport;
use App\Models\PerawatanKoleksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PerawatanKoleksiExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    use StyledExport;

    protected $koleksiMuseumId;
    protected $search;

    public function __construct($koleksiMuseumId = null, $search = null)
    {
        $this->koleksiMuseumId = $koleksiMuseumId;
        $this->search = $search;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = PerawatanKoleksi::query()->with('koleksiMuseum');

        // Filter mengikuti halaman index: koleksi tertentu dan pencarian
        if ($this->koleksiMuseumId) {
            $query->where('koleksi_museum_id', $this->koleksiMuseumId);
        }

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('jenis_perawatan', 'like', "%{$search}%")
                  ->orWhere('petugas', 'like', "%{$search}%")
                  ->orWhereHas('koleksiMuseum', function ($k) use ($search) {
                      $k->where('nama_koleksi', 'like', "%{$search}%");
                  });
            });
        }

        return $query->orderByDesc('tanggal_perawatan')->orderByDesc('id')->get()->map(function ($perawatan) {
            return collect([
                'tanggal_perawatan' => $perawatan->tanggal_perawatan?->format('d-m-Y'),
                'nama_koleksi' => $perawatan->koleksiMuseum?->nama_koleksi,
                'nomor_registrasi' => $perawatan->koleksiMuseum?->nomor_registrasi,
                'jenis_perawatan' => $perawatan->jenis_perawatan,
                'petugas' => $perawatan->petugas,
                'catatan' => $perawatan->catatan,
            ]);
        });
    }

    /**
     * Set the heading row
     */
    public function headings(): array
    {
        return [
            'Tanggal Perawatan',
            'Nama Koleksi',
            'Nomor Registrasi',
            'Jenis Perawatan',
            'Petugas',
            'Catatan'
        ];
    }

    /**
     * Set column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 18,     // Tanggal Perawatan
            'B' => 30,     // Nama Koleksi
            'C' => 20,     // Nomor Registrasi
            'D' => 22,     // Jenis Perawatan
            'E' => 20,     // Petugas
            'F' => 40,     // Catatan
        ];
    }

    /**
     * Style the sheet
     */
    public function styles($sheet)
    {
        // Header: gaya tema museum bersama + bekukan baris header
        $this->applyMuseumHeader($sheet, 'F');

        // Apply alignment to data rows
        $sheet->getStyle('A:F')->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true,
            ],
        ]);

        // Set height for header row
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Add borders to all cells with data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:F' . $lastRow)->applyFromArray([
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
                $sheet->getStyle('A' . $i . ':F' . $i)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F3F4F6'],
                    ],
                ]);
            }
        }

        return $sheet->getStyle('A:F');
    }
}
