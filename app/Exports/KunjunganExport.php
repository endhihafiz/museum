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
