<?php

namespace App\Imports\Concerns;

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

/**
 * Parser tanggal bersama untuk kelas import: menerima serial tanggal
 * Excel (angka) maupun teks tanggal. Mengembalikan null bila gagal
 * di-parse — pemanggil wajib menghitung baris itu sebagai gagal,
 * jangan menggantinya dengan tanggal lain secara diam-diam.
 */
trait ParsesExcelDates
{
    protected function parseTanggalExcel($raw): ?Carbon
    {
        if (empty($raw)) {
            return null;
        }

        try {
            if (is_numeric($raw)) {
                return Carbon::instance(Date::excelToDateTimeObject((float) $raw));
            }

            return Carbon::parse(trim((string) $raw));
        } catch (\Exception $e) {
            return null;
        }
    }
}
