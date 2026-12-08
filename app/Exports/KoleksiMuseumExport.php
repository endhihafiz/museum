<?php

namespace App\Exports;

use App\Exports\Concerns\StyledExport;
use App\Models\KoleksiMuseum;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class KoleksiMuseumExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    use StyledExport;

    protected $search;
    protected $kategori;
    protected $status;

    public function __construct($search = null, $kategori = null, $status = null)
    {
        $this->search = $search;
        $this->kategori = $kategori;
        $this->status = $status;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = KoleksiMuseum::query()->with('kategori');

        // Filter mengikuti halaman index: pencarian, kategori, dan status
        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_koleksi', 'like', "%{$search}%")
                  ->orWhereHas('kategori', function ($qk) use ($search) {
                      $qk->where('nama', 'like', "%{$search}%");
                  })
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // $this->kategori berisi id kategori (kategori_id)
        if ($this->kategori) {
            $query->where('kategori_id', $this->kategori);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->orderBy('nama_koleksi')->get()->map(function ($koleksi) {
            return collect([
                'nomor_registrasi' => $koleksi->nomor_registrasi,
                'nama_koleksi' => $koleksi->nama_koleksi,
                // Nama kategori ditampilkan lewat relasi master data
                'kategori' => $koleksi->kategori?->nama,
                'kondisi' => $koleksi->kondisi,
                'lokasi_simpan' => $koleksi->lokasi_simpan,
                'asal_perolehan' => $koleksi->asal_perolehan,
                'status' => $koleksi->status ? ucfirst($koleksi->status) : null,
            ]);
        });
    }

    /**
     * Set the heading row
     */
    public function headings(): array
    {
        return [
            'Nomor Registrasi',
            'Nama Koleksi',
            'Kategori',
            'Kondisi',
            'Lokasi Simpan',
            'Asal Perolehan',
            'Status'
        ];
    }

    /**
     * Set column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 20,     // Nomor Registrasi
            'B' => 30,     // Nama Koleksi
            'C' => 18,     // Kategori
            'D' => 15,     // Kondisi
            'E' => 20,     // Lokasi Simpan
            'F' => 20,     // Asal Perolehan
            'G' => 14,     // Status
        ];
    }

    /**
     * Style the sheet
     */
    public function styles($sheet)
    {
        // Header: gaya tema museum bersama + bekukan baris header
        $this->applyMuseumHeader($sheet, 'G');

        // Apply alignment to data rows
        $sheet->getStyle('A:G')->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true,
            ],
        ]);

        // Set height for header row
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Add borders to all cells with data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:G' . $lastRow)->applyFromArray([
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
                $sheet->getStyle('A' . $i . ':G' . $i)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F3F4F6'],
                    ],
                ]);
            }
        }

        return $sheet->getStyle('A:G');
    }
}
