<?php

namespace App\Http\Controllers;

use App\Models\Pengunjung;
use App\Models\PengunjungDetail;
use App\Services\PengunjungService;
use App\Exports\PengunjungExport;
use App\Imports\PengunjungImport;
use App\Http\Requests\StorePengunjungRequest;
use App\Http\Requests\UpdatePengunjungRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class PengunjungController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil parameter tanggal dari request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Jika tidak ada filter, gunakan bulan saat ini sebagai default
        if (!$startDate && !$endDate) {
            $startDate = now()->startOfMonth()->format('Y-m-d');
            $endDate = now()->endOfMonth()->format('Y-m-d');
        }

        // Query data berdasarkan periode
        $query = Pengunjung::query()->orderBy('tanggal', 'desc');

        // Filter berdasarkan tanggal
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal', [$startDate, $endDate]);
        }

        // Pagination dengan items per page yang dinamis
        $perPage = $request->input('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 31, 50, 100]) ? $perPage : 10;
        $data = $query->paginate($perPage)->withQueryString();

        // Hitung summary stats dari semua data yang difilter (tanpa pagination)
        $allData = Pengunjung::query();
        if ($startDate && $endDate) {
            $allData->whereBetween('tanggal', [$startDate, $endDate]);
        }

        $totalHari = $allData->count();

        // Hitung total pengunjung dengan menjumlahkan semua kolom kategori
        $allDataClone = Pengunjung::query();
        if ($startDate && $endDate) {
            $allDataClone->whereBetween('tanggal', [$startDate, $endDate]);
        }

        $totalPengunjung = $allDataClone->sum(DB::raw('paud + sd + smp + sma + wna + umum + penelitian + gratis'));
        $averagePerDay = $totalHari > 0 ? round($totalPengunjung / $totalHari) : 0;

        return view('dashboard.pengunjung.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'data' => $data,
            'totalHari' => $totalHari,
            'totalPengunjung' => $totalPengunjung,
            'averagePerDay' => $averagePerDay,
        ]);
    }

    public function statistik(Request $request)
    {
        // Default to current month if no dates provided
        $startDate = $request->input('start_date') ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->input('end_date') ?? now()->endOfMonth()->format('Y-m-d');
        $kategori = $request->input('kategori');

        // Query builder untuk detail pengunjung
        $query = PengunjungDetail::with('pengunjung');

        // Filter by date range (always applied since we have default dates)
        $query->whereHas('pengunjung', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('tanggal', [$startDate, $endDate]);
        });

        // Filter by kategori
        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        // Exclude Data Import
        $query->where('institusi', '!=', 'Data Import');

        // Get top institusi per kategori
        $topInstitusi = $query->select(
            'kategori',
            'institusi',
            DB::raw('SUM(jumlah) as total_pengunjung'),
            DB::raw('COUNT(*) as frekuensi_kunjungan'),
            DB::raw('AVG(jumlah) as rata_rata_per_kunjungan'),
            DB::raw('MAX(created_at) as kunjungan_terakhir')
        )
            ->groupBy('kategori', 'institusi')
            ->orderBy('kategori')
            ->orderBy('total_pengunjung', 'desc')
            ->get();

        // Group by kategori
        $statistikPerKategori = $topInstitusi->groupBy('kategori');

        // Get summary statistics
        $totalInstitusi = $topInstitusi->unique('institusi')->count();
        $totalKunjungan = $topInstitusi->sum('frekuensi_kunjungan');
        $totalPengunjung = $topInstitusi->sum('total_pengunjung');

        return view('dashboard.pengunjung.statistik', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'kategori' => $kategori,
            'statistikPerKategori' => $statistikPerKategori,
            'totalInstitusi' => $totalInstitusi,
            'totalKunjungan' => $totalKunjungan,
            'totalPengunjung' => $totalPengunjung,
        ]);
    }

    public function hariIni()
    {
        return view('dashboard.pengunjung.hari-ini');
    }

    /**
     * Store manual input data
     */
    public function store(StorePengunjungRequest $request)
    {
        $validated = $request->validated();

        // Normalize data using service
        $validated = PengunjungService::normalizeData($validated);

        // Cek apakah sudah ada data untuk tanggal tersebut
        $existing = Pengunjung::whereDate('tanggal', $validated['tanggal'])->first();

        if ($existing) {
            // Return JSON for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data untuk tanggal ' . date('d-m-Y', strtotime($validated['tanggal'])) . ' sudah ada!'
                ], 422);
            }
            return back()->with('error', 'Data untuk tanggal ' . date('d-m-Y', strtotime($validated['tanggal'])) . ' sudah ada!');
        }

        DB::beginTransaction();
        try {
            // Buat record utama
            $pengunjung = Pengunjung::create([
                'tanggal' => $validated['tanggal'],
            ]);

            // Create detail institusi/rombongan jika ada
            if ($request->has('detail_kategori')) {
                $cats = $request->detail_kategori;
                $insts = $request->detail_institusi;
                $jums = $request->detail_jumlah;

                for ($i = 0; $i < count($cats); $i++) {
                    if (!empty($cats[$i]) && !empty($insts[$i]) && !empty($jums[$i])) {
                        PengunjungDetail::create([
                            'pengunjung_id' => $pengunjung->id,
                            'kategori'      => $cats[$i],
                            'institusi'     => $insts[$i],
                            'jumlah'        => $jums[$i]
                        ]);
                    }
                }
            }

            // Setelah details dibuat, kita pastikan input manual di-cover sebagai 'Perorangan'
            $pengunjung->refresh();
            $categories = ['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian', 'gratis'];
            foreach ($categories as $cat) {
                // Input manual dari form
                $intendedTotal = $validated[$cat] ?? 0; 
                // Total institusi yang di-input dari baris dinamis
                $detailsSum = $pengunjung->details()->where('kategori', $cat)->sum('jumlah');

                if ($intendedTotal > $detailsSum) {
                    // Tambahkan selisih sebagai Perorangan
                    $diff = $intendedTotal - $detailsSum;
                    PengunjungDetail::create([
                        'pengunjung_id' => $pengunjung->id,
                        'kategori'      => $cat,
                        'institusi'     => 'Perorangan',
                        'jumlah'        => $diff
                    ]);
                }
            }

            // Hitung ulang total masing-masing kategori berdasarkan detail
            $pengunjung->syncAllCounts();

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data pengunjung berhasil ditambahkan!'
                ]);
            }

            return back()->with('success', 'Data pengunjung berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error store pengunjung: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyimpan data'
                ], 500);
            }
            return back()->with('error', 'Gagal menyimpan data pengunjung: ' . $e->getMessage());
        }
    }

    /**
     * Update data
     */
    public function update(UpdatePengunjungRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $pengunjung = Pengunjung::findOrFail($id);

            $validated = $request->validated();
            $validated = PengunjungService::normalizeData($validated);

            // Karena input manual sudah diaktifkan lagi, 
            // kita mengupdate tanggal & memulihkan selisih perorangan
            $pengunjung->update([
                'tanggal' => $validated['tanggal']
            ]);

            $categories = ['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian', 'gratis'];
            foreach ($categories as $cat) {
                $intendedTotal = $validated[$cat] ?? 0;

                // Hitung total pengunjung dari institusi beneran (selain Perorangan dan Data Import)
                $sumInstitusi = $pengunjung->details()
                    ->where('kategori', $cat)
                    ->whereNotIn('institusi', ['Perorangan', 'Data Import'])
                    ->sum('jumlah');

                // Hapus record Perorangan atau Data Import saat ini, lalu bikin baru sesuai sisa input
                $pengunjung->details()
                    ->where('kategori', $cat)
                    ->whereIn('institusi', ['Perorangan', 'Data Import'])
                    ->delete();

                if ($intendedTotal > $sumInstitusi) {
                    PengunjungDetail::create([
                        'pengunjung_id' => $pengunjung->id,
                        'kategori'      => $cat,
                        'institusi'     => 'Perorangan',
                        'jumlah'        => $intendedTotal - $sumInstitusi
                    ]);
                }
            }

            $pengunjung->syncAllCounts();
            
            DB::commit();

            return back()->with('success', 'Data pengunjung berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error update pengunjung: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengupdate data pengunjung: ' . $e->getMessage());
        }
    }

    /**
     * Delete data
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $pengunjung = Pengunjung::findOrFail($id);

            // Hapus semua data pengunjung gratis detail (relasi cascade akan handle ini)
            // Hapus detail institusi untuk pengunjung ini
            PengunjungDetail::where('pengunjung_id', $pengunjung->id)->delete();

            // Hapus data pengunjung utama
            $pengunjung->delete();

            DB::commit();

            return back()->with('success', 'Data pengunjung dan data terkait berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error destroy pengunjung: ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Quick add gratis (real-time)
     */
    public function quickAddGratis(Request $request)
    {
        $validated = $request->validate([
            'institusi' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            // Cari atau buat entry pengunjung untuk hari ini
            $pengunjung = PengunjungService::getOrCreateToday();

            // Tambahkan detail gratis dengan institusi
            PengunjungDetail::create([
                'pengunjung_id' => $pengunjung->id,
                'kategori' => 'gratis',
                'institusi' => $validated['institusi'],
                'jumlah' => $validated['jumlah'],
            ]);

            // Observer akan otomatis sync gratis count via PengunjungDetailObserver

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menambahkan {$validated['jumlah']} pengunjung gratis dari {$validated['institusi']}",
                'data' => $pengunjung->fresh()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error quickAddGratis: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Quick minus gratis (delete gratis entry)
     */
    public function quickMinusGratis(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:pengunjung_detail,id',
        ]);

        DB::beginTransaction();
        try {
            $gratisDetail = PengunjungDetail::findOrFail($validated['id']);
            $pengunjungId = $gratisDetail->pengunjung_id;
            $jumlah = $gratisDetail->jumlah;
            $institusi = $gratisDetail->institusi;

            $gratisDetail->delete();

            // Sync gratis count
            $pengunjung = Pengunjung::find($pengunjungId);
            if ($pengunjung) {
                $pengunjung->syncAllCounts();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menghapus {$jumlah} pengunjung gratis dari {$institusi}",
                'data' => $pengunjung ? $pengunjung->fresh() : null
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error quickMinusGratis: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update data pengunjung gratis
     */
    public function updateGratis(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|exists:pengunjung_detail,id',
                'jumlah' => 'required|integer|min:1',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Get the record
            $gratisDetail = PengunjungDetail::findOrFail($validated['id']);
            $oldJumlah = $gratisDetail->jumlah;

            // Update detail
            $gratisDetail->update([
                'jumlah' => $validated['jumlah'],
            ]);

            // Update pengunjung table logic
            $pengunjung = $gratisDetail->pengunjung;
            if ($pengunjung) {
               $pengunjung->syncAllCounts();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data pengunjung gratis berhasil diupdate',
                'data' => $gratisDetail->fresh()
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            Log::error('Error updateGratis - Not Found: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updateGratis: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Quick increment for specific category (real-time add)
     */
    public function quickIncrement(Request $request)
    {
        $categories = implode(',', PengunjungService::getValidCategories());
        $validated = $request->validate([
            'kategori' => 'required|in:' . $categories,
            'jumlah' => 'required|integer|min:1',
        ]);

        $kategori = $validated['kategori'];
        $jumlah = $validated['jumlah'];

        // Cari atau buat data hari ini
        $pengunjung = PengunjungService::getOrCreateToday();

        // Increment kategori yang dipilih
        $pengunjung->increment($kategori, $jumlah);

        return response()->json([
            'success' => true,
            'message' => "Berhasil menambahkan {$jumlah} pengunjung {$kategori}",
            'data' => $pengunjung->fresh()
        ]);
    }

    /**
     * Quick increment with detail institusi (real-time add with detail)
     */
    public function quickIncrementWithDetail(Request $request)
    {
        $categories = implode(',', PengunjungService::getValidCategories());
        $validated = $request->validate([
            'kategori' => 'required|in:' . $categories,
            'jumlah' => 'required|integer|min:1',
            'institusi' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $kategori = $validated['kategori'];
            $jumlah = $validated['jumlah'];
            $institusi = $validated['institusi'];

            // Cari atau buat data hari ini
            $pengunjung = PengunjungService::getOrCreateToday();

            // Increment kategori yang dipilih
            $pengunjung->increment($kategori, $jumlah);

            // Simpan detail institusi
            PengunjungDetail::create([
                'pengunjung_id' => $pengunjung->id,
                'kategori' => $kategori,
                'institusi' => $institusi,
                'jumlah' => $jumlah,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menambahkan {$jumlah} pengunjung dari {$institusi}",
                'data' => $pengunjung->fresh()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error quick add with detail: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data'
            ], 500);
        }
    }

    /**
     * Quick decrement for specific category (real-time minus)
     */
    public function quickDecrement(Request $request)
    {
        $categories = implode(',', PengunjungService::getValidCategories());
        $validated = $request->validate([
            'kategori' => 'required|in:' . $categories,
            'jumlah' => 'required|integer|min:1',
        ]);

        $tanggal = today();
        $kategori = $validated['kategori'];
        $jumlah = $validated['jumlah'];

        // Cari data hari ini
        $pengunjung = Pengunjung::whereDate('tanggal', $tanggal)->first();

        if (!$pengunjung) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data untuk dikurangi'
            ], 400);
        }

        // Cek apakah nilai kategori cukup untuk dikurangi
        $nilaiSekarang = $pengunjung->$kategori;

        if ($nilaiSekarang < $jumlah) {
            return response()->json([
                'success' => false,
                'message' => "Nilai {$kategori} saat ini ({$nilaiSekarang}) tidak cukup untuk dikurangi {$jumlah}"
            ], 400);
        }

        // Decrement kategori yang dipilih
        $pengunjung->decrement($kategori, $jumlah);

        return response()->json([
            'success' => true,
            'message' => "Berhasil mengurangi {$jumlah} pengunjung {$kategori}",
            'data' => $pengunjung->fresh()
        ]);
    }

    /**
     * Import from Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            $import = new PengunjungImport();
            Excel::import($import, $request->file('file'));

            if ($import->imported > 0) {
                $message = "Berhasil import {$import->imported} data";
                if ($import->skipped > 0) {
                    $message .= ", {$import->skipped} data dilewati (duplikat)";
                }
                return back()->with('success', $message);
            } else {
                return back()->with('error', 'Tidak ada data yang diimport. Periksa format file Anda.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import data: ' . $e->getMessage());
        }
    }

    /**
     * Export template CSV
     */
    public function downloadTemplate()
    {
        $filename = 'template_import_pengunjung.xlsx';

        // Create new Spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator('Museum System')
            ->setTitle('Template Import Pengunjung');

        $columns = ['Tanggal', 'PA, RA, KB /Paud', 'SD', 'SMP', 'SMA', 'WNA', 'Umum', 'Penelitian', 'Gratis'];

        // Write columns
        $col = 'A';
        foreach ($columns as $column) {
            $sheet->setCellValue($col . '1', $column);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }

        // Use standard Excel date representation untuk sample
        $excelDate = \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(strtotime('2026-02-24'));
        $sheet->setCellValue('A2', $excelDate);
        
        $sampleData = ['10', '20', '15', '25', '5', '30', '8', '12'];
        $col = 'B';
        foreach ($sampleData as $data) {
            $sheet->setCellValue($col . '2', $data);
            $col++;
        }
        
        // Atur format kolom A (Tanggal) menggunakan format m/d/yyyy agar Excel mendeteksinya sebagai Date natively
        $sheet->getStyle('A2:A1000')->getNumberFormat()
            ->setFormatCode('m/d/yyyy');
        
        // Auto-size columns
        foreach (range('A', 'I') as $colId) {
            $sheet->getColumnDimension($colId)->setAutoSize(true);
        }

        // Center align text
        $sheet->getStyle('A1:I1000')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:I1000')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    /**
     * Export data pengunjung ke Excel (2 sheet: Pengunjung Umum + Detail Institusi)
     */
    public function export(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $kategori = $request->kategori ?? null;

        // Generate filename with date range if filtered
        $filename = 'data_pengunjung';
        if ($startDate && $endDate) {
            $filename .= '_' . date('Ymd', strtotime($startDate)) . '-' . date('Ymd', strtotime($endDate));
        } else {
            $filename .= '_' . date('Ymd');
        }
        $filename .= '.xlsx';

        // Use new export class with multiple sheets
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PengunjungExport($startDate, $endDate, $kategori),
            $filename
        );
    }

    /**
     * Export detail institusi ke Excel
     */
    public function exportInstitusi(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $kategori = $request->kategori;

        // Query dengan JOIN untuk lebih reliable
        $query = PengunjungDetail::join('pengunjung', 'pengunjung_detail.pengunjung_id', '=', 'pengunjung.id');

        // Filter by date range
        if ($startDate && $endDate) {
            $query->whereBetween('pengunjung.tanggal', [$startDate, $endDate]);
        }

        // Filter by kategori
        if ($kategori) {
            $query->where('pengunjung_detail.kategori', $kategori);
        }

        // Exclude Data Import
        $query->where('pengunjung_detail.institusi', '!=', 'Data Import');

        // Get top institusi per kategori
        $topInstitusi = $query->select(
            'pengunjung_detail.kategori',
            'pengunjung_detail.institusi',
            DB::raw('SUM(pengunjung_detail.jumlah) as total_pengunjung'),
            DB::raw('COUNT(*) as frekuensi_kunjungan'),
            DB::raw('AVG(pengunjung_detail.jumlah) as rata_rata_per_kunjungan')
        )
            ->groupBy('pengunjung_detail.kategori', 'pengunjung_detail.institusi')
            ->orderBy('pengunjung_detail.kategori')
            ->orderBy('total_pengunjung', 'desc')
            ->get();

        // Group by kategori
        $statistikPerKategori = $topInstitusi->groupBy('kategori');

        // Generate filename
        $filename = 'statistik_institusi';
        if ($startDate && $endDate) {
            $filename .= '_' . date('Ymd', strtotime($startDate)) . '-' . date('Ymd', strtotime($endDate));
        } else {
            $filename .= '_' . date('Ymd');
        }
        $filename .= '.xlsx';

        // Create new Spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator('Museum System')
            ->setTitle('Statistik Institusi Pengunjung Museum')
            ->setSubject('Statistik Institusi')
            ->setDescription('Data statistik institusi pengunjung museum per kategori');

        // Title styling
        $titleStyle = [
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1e40af']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ]
        ];

        // Header styling
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '10b981']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];

        // Kategori header style
        $kategoriHeaderStyle = [
            'font' => [
                'bold' => true,
                'size' => 13,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1e40af']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ]
        ];

        $row = 1;

        // Add title
        $sheet->setCellValue('A' . $row, 'STATISTIK INSTITUSI PENGUNJUNG MUSEUM');
        $sheet->mergeCells('A' . $row . ':E' . $row);
        $sheet->getStyle('A' . $row)->applyFromArray($titleStyle);
        $sheet->getRowDimension($row)->setRowHeight(30);
        $row++;

        // Add period info if available
        if ($startDate && $endDate) {
            $periodeText = 'Periode: ' . date('d F Y', strtotime($startDate)) . ' - ' . date('d F Y', strtotime($endDate));
            $sheet->setCellValue('A' . $row, $periodeText);
            $sheet->mergeCells('A' . $row . ':E' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray([
                'font' => ['bold' => true, 'size' => 11],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ]);
            $row++;
        }

        $row++; // Empty row

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(40);
        $sheet->getColumnDimension('C')->setWidth(18);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);

        // Loop through each kategori
        foreach ($statistikPerKategori as $kategoriName => $items) {
            // Kategori header
            $formattedKategori = $kategoriName === 'paud' ? 'PA, RA, KB /Paud' : strtoupper($kategoriName);
            $sheet->setCellValue('A' . $row, $formattedKategori);
            $sheet->mergeCells('A' . $row . ':E' . $row);
            $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray($kategoriHeaderStyle);
            $sheet->getRowDimension($row)->setRowHeight(25);
            $row++;

            // Column headers
            $sheet->setCellValue('A' . $row, '#');
            $sheet->setCellValue('B' . $row, 'Nama Institusi');
            $sheet->setCellValue('C' . $row, 'Total Pengunjung');
            $sheet->setCellValue('D' . $row, 'Frekuensi');
            $sheet->setCellValue('E' . $row, 'Rata-rata');
            $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray($headerStyle);
            $row++;

            // Data rows
            $no = 1;
            foreach ($items as $item) {
                $sheet->setCellValue('A' . $row, $no++);
                $sheet->setCellValue('B' . $row, $item->institusi);
                $sheet->setCellValue('C' . $row, $item->total_pengunjung ?? 0);
                $sheet->setCellValue('D' . $row, ($item->frekuensi_kunjungan ?? 0) . 'x');
                $sheet->setCellValue('E' . $row, number_format($item->rata_rata_per_kunjungan ?? 0, 1));

                // Center align
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                // Add borders
                $sheet->getStyle('A' . $row . ':E' . $row)->getBorders()->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                // Alternating row colors
                if ($no % 2 == 0) {
                    $sheet->getStyle('A' . $row . ':E' . $row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('f3f4f6');
                }

                $row++;
            }

            $row++; // Empty row between categories
        }

        // Create writer and output
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        // Set headers for download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Get details by category and date
     */
    public function getDetailsByCategory(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|in:paud,sd,smp,sma,wna,umum,penelitian,gratis',
        ]);

        $pengunjung = Pengunjung::whereDate('tanggal', $validated['tanggal'])->first();

        if (!$pengunjung) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $details = PengunjungDetail::where('pengunjung_id', $pengunjung->id)
            ->where('kategori', $validated['kategori'])
            ->orderBy('id', 'desc')
            ->get();
        $total = $pengunjung->{$validated['kategori']};

        return response()->json([
            'success' => true,
            'pengunjung_id' => $pengunjung->id,
            'tanggal' => $pengunjung->tanggal,
            'kategori' => $validated['kategori'],
            'total' => $total,
            'details' => $details
        ]);
    }

    /**
     * Update detail institusi
     */
    public function updateDetail(Request $request, $id)
    {
        $validated = $request->validate([
            'institusi' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'kategori' => 'nullable|in:paud,sd,smp,sma,wna,umum,penelitian,gratis',
        ]);

        DB::beginTransaction();
        try {
            $kategori = $validated['kategori'] ?? $request->input('kategori');

            $detail = PengunjungDetail::findOrFail($id);
            $detail->update([
                'institusi' => $validated['institusi'],
                'jumlah' => $validated['jumlah'],
            ]);

            // Observer akan otomatis sync kategori count

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Detail berhasil diupdate!'
                ]);
            }

            return back()->with('success', 'Detail berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updateDetail: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengupdate detail: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengupdate detail: ' . $e->getMessage());
        }
    }

    /**
     * Delete detail institusi
     */
    public function deleteDetail(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $kategori = $request->input('kategori');

            $detail = PengunjungDetail::findOrFail($id);
            $detail->delete();

            // Observer akan otomatis sync kategori count

            DB::commit();

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Detail berhasil dihapus!'
                ]);
            }

            return back()->with('success', 'Detail berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleteDetail: ' . $e->getMessage());

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus detail: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal menghapus detail: ' . $e->getMessage());
        }
    }

    /**
     * Get pengunjung data for a specific date (API endpoint)
     */
    public function getPengunjungByTanggal(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
        ]);

        $pengunjung = Pengunjung::whereDate('tanggal', $validated['tanggal'])->first();

        if (!$pengunjung) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'paud' => $pengunjung->paud ?? 0,
            'sd' => $pengunjung->sd ?? 0,
            'smp' => $pengunjung->smp ?? 0,
            'sma' => $pengunjung->sma ?? 0,
            'wna' => $pengunjung->wna ?? 0,
            'umum' => $pengunjung->umum ?? 0,
            'penelitian' => $pengunjung->penelitian ?? 0,
            'gratis' => $pengunjung->gratis ?? 0,
            'total' => $pengunjung->total ?? 0,
        ]);
    }

    /**
     * Get detail list of a specific institusi in a specific category during a duration
     */
    public function getStatistikDetail(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string',
            'institusi' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $query = PengunjungDetail::with('pengunjung')
            ->where('kategori', $request->kategori)
            ->where('institusi', $request->institusi);

        if ($request->start_date && $request->end_date) {
            $query->whereHas('pengunjung', function ($q) use ($request) {
                $q->whereBetween('tanggal', [$request->start_date, $request->end_date]);
            });
        }

        $details = $query->get()->map(function ($detail) {
            return [
                'tanggal' => $detail->pengunjung ? $detail->pengunjung->tanggal->format('Y-m-d') : '-',
                'jumlah' => $detail->jumlah,
                'id' => $detail->id
            ];
        })->sortByDesc('tanggal')->values();

        return response()->json([
            'success' => true,
            'data' => $details
        ]);
    }
}
