<?php

namespace App\Imports;

use App\Models\Kunjungan;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;


class KunjunganImport implements ToCollection
{
    public $imported = 0;
    public $skipped = 0;
    public $errors = [];

    /**
    * @param Collection $collection
    */
    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            return;
        }

        // Logic to determine headers usually handled by WithHeadingRow, 
        // but here we might need manual mapping if headers are complex
        // However, let's try to infer from the first row if we don't use WithHeadingRow
        // or just use index 0 if we use manual iteration over the collection.
        
        // Since we didn't use WithHeadingRow trait yet, the $rows contains everything including header.
        // Let's assume the first row is header.
        
        $headerRow = $rows->first();
        
        // Normalize header
        $header = $headerRow->map(function($h) {
            return strtolower(trim((string)$h));
        })->toArray();

        // Map header to column index
        $columnMap = [];
        $expectedColumns = ['tanggal', 'paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian', 'gratis'];
        
        foreach ($header as $index => $columnName) {
            // Handle variations of 'paud'
            if (in_array($columnName, ['paud', 'paud/ra/kb', 'paud / ra / kb', 'pa, ra, kb /paud', 'pa, ra, kb/paud', 'pa,ra,kb /paud', 'pa,ra,kb/paud'])) {
                $columnMap['paud'] = $index;
            } 
            // Handle other known columns
            elseif (in_array($columnName, $expectedColumns)) {
                $columnMap[$columnName] = $index;
            }
            // Unknown headers are simply ignored by not adding them to $columnMap
        }

        // Process rows (skip first row)
        $rows->slice(1)->each(function($row) use ($columnMap) {
            // Get raw array
            // $row is a Collection or array depending on import settings, usually Collection
            $rowData = $row->toArray(); // ensure array

            // Skip empty rows
            if (empty(array_filter($rowData))) return;

            // Check minimal requirement
            if (!isset($columnMap['tanggal'])) {
                $this->errors[] = "Header 'tanggal' tidak ditemukan";
                return false; // Stop if crucial header missing? Or just skip?
            }

            $tanggal = trim($rowData[$columnMap['tanggal']] ?? '');
            if (empty($tanggal)) return;

             // Handle Date
             // Excel dates might be numeric
             try {
                 $tanggalFormatted = null;
                 if (is_numeric($tanggal)) {
                     // Check if it's Excel serialized date
                     $tanggalFormatted = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggal)->format('Y-m-d');
                 } else {
                     // Try multiple text formats
                     $formats = ['Y-m-d', 'm/d/Y', 'd/m/Y', 'd-m-Y', 'Y/m/d'];
                     foreach ($formats as $format) {
                         try {
                             $parsed = \Carbon\Carbon::createFromFormat($format, $tanggal);
                             if ($parsed !== false) {
                                 $tanggalFormatted = $parsed->format('Y-m-d');
                                 break;
                             }
                         } catch (\Exception $e) {
                             // continue to next format
                         }
                     }
                     
                     if (!$tanggalFormatted) {
                         // fallback to strtotime
                         $strtotime = strtotime($tanggal);
                         if ($strtotime) {
                             $tanggalFormatted = date('Y-m-d', $strtotime);
                         } else {
                             // try with replaced slashes
                             $strtotime = strtotime(str_replace('/', '-', $tanggal));
                             if ($strtotime) {
                                 $tanggalFormatted = date('Y-m-d', $strtotime);
                             }
                         }
                     }
                 }

                 if (!$tanggalFormatted || $tanggalFormatted === '1970-01-01') {
                     throw new \Exception("Cannot be parsed");
                 }
             } catch (\Exception $e) {
                 $this->errors[] = "Format tanggal salah: $tanggal";
                 return;
             }

             // Check duplicate
             $exists = Kunjungan::where('tanggal', $tanggalFormatted)->exists();
             if ($exists) {
                 $this->skipped++;
                 return;
             }

             try {
                // Initialize Kunjungan array with default 0 so observer syncing behaves correctly
                $kunjungan = Kunjungan::create([
                    'tanggal' => $tanggalFormatted,
                    'paud' => 0,
                    'sd' => 0,
                    'smp' => 0,
                    'sma' => 0,
                    'wna' => 0,
                    'umum' => 0,
                    'penelitian' => 0,
                    'gratis' => 0,
                ]);

                $categoriesData = [
                    'paud' => (int) ($rowData[$columnMap['paud'] ?? -1] ?? 0),
                    'sd' => (int) ($rowData[$columnMap['sd'] ?? -1] ?? 0),
                    'smp' => (int) ($rowData[$columnMap['smp'] ?? -1] ?? 0),
                    'sma' => (int) ($rowData[$columnMap['sma'] ?? -1] ?? 0),
                    'wna' => (int) ($rowData[$columnMap['wna'] ?? -1] ?? 0),
                    'umum' => (int) ($rowData[$columnMap['umum'] ?? -1] ?? 0),
                    'penelitian' => (int) ($rowData[$columnMap['penelitian'] ?? -1] ?? 0),
                    'gratis' => (int) ($rowData[$columnMap['gratis'] ?? -1] ?? 0),
                ];

                // Populate via detail table for stability
                foreach ($categoriesData as $kategori => $jumlah) {
                    if ($jumlah > 0) {
                        \App\Models\KunjunganDetail::create([
                            'kunjungan_id' => $kunjungan->id,
                            'kategori'      => $kategori,
                            'institusi'     => 'Data Import', // Placeholder untuk import
                            'jumlah'        => $jumlah
                        ]);
                    }
                }

                $this->imported++;
             } catch (\Exception $e) {
                 $this->errors[] = "Error saving date $tanggalFormatted: " . $e->getMessage();
             }
        });
    }
}
