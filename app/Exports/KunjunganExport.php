<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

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
