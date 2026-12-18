<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\KunjunganDetail;
use App\Services\KunjunganService;
use App\Exports\KunjunganExport;
use App\Imports\KunjunganImport;
use App\Http\Requests\StoreKunjunganRequest;
use App\Http\Requests\UpdateKunjunganRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil parameter tanggal dari request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Mode "Semua": tampilkan seluruh data tanpa filter periode
        $semuaPeriode = $request->input('periode') === 'semua';

        // Jika tidak ada filter, gunakan bulan saat ini sebagai default
        if (!$semuaPeriode && !$startDate && !$endDate) {
            $startDate = now()->startOfMonth()->format('Y-m-d');
            $endDate = now()->endOfMonth()->format('Y-m-d');
        }

        // Query data berdasarkan periode
        $query = Kunjungan::query()->orderBy('tanggal', 'desc');

        // Filter berdasarkan tanggal
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal', [$startDate, $endDate]);
        }

        // Pagination dengan items per page yang dinamis
        $perPage = $request->input('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 31, 50, 100]) ? $perPage : 10;
        $data = $query->paginate($perPage)->withQueryString();

        // Hitung summary stats dari semua data yang difilter (tanpa pagination)
        $allData = Kunjungan::query();
        if ($startDate && $endDate) {
            $allData->whereBetween('tanggal', [$startDate, $endDate]);
        }

        $totalHari = $allData->count();

        // Hitung total kunjungan dengan menjumlahkan semua kolom kategori
        $allDataClone = Kunjungan::query();
        if ($startDate && $endDate) {
            $allDataClone->whereBetween('tanggal', [$startDate, $endDate]);
        }

        $totalKunjungan = $allDataClone->sum(DB::raw('paud + sd + smp + sma + wna + umum + penelitian + gratis'));
        $averagePerDay = $totalHari > 0 ? round($totalKunjungan / $totalHari) : 0;

        return view('dashboard.kunjungan.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'semuaPeriode' => $semuaPeriode,
            'data' => $data,
            'totalHari' => $totalHari,
            'totalKunjungan' => $totalKunjungan,
            'averagePerDay' => $averagePerDay,
        ]);
    }

    public function statistik(Request $request)
    {
        // Mode "Semua": tampilkan seluruh data tanpa filter periode
        $semuaPeriode = $request->input('periode') === 'semua';

        // Default to current month if no dates provided
        $startDate = $semuaPeriode ? null : ($request->input('start_date') ?? now()->startOfMonth()->format('Y-m-d'));
        $endDate = $semuaPeriode ? null : ($request->input('end_date') ?? now()->endOfMonth()->format('Y-m-d'));
        $kategori = $request->input('kategori');

        // Query builder untuk detail kunjungan
        $query = KunjunganDetail::with('kunjungan');

        // Filter by date range bila periode dibatasi
        if ($startDate && $endDate) {
            $query->whereHas('kunjungan', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal', [$startDate, $endDate]);
            });
        }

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
            DB::raw('SUM(jumlah) as total_kunjungan'),
            DB::raw('COUNT(*) as frekuensi_kunjungan'),
            DB::raw('AVG(jumlah) as rata_rata_per_kunjungan'),
            DB::raw('MAX(created_at) as kunjungan_terakhir')
        )
            ->groupBy('kategori', 'institusi')
            ->orderBy('kategori')
            ->orderBy('total_kunjungan', 'desc')
            ->get();

        // Group by kategori
        $statistikPerKategori = $topInstitusi->groupBy('kategori');

        // Get summary statistics
        $totalInstitusi = $topInstitusi->unique('institusi')->count();
        $totalKunjungan = $topInstitusi->sum('frekuensi_kunjungan');
        $totalKunjungan = $topInstitusi->sum('total_kunjungan');

        return view('dashboard.kunjungan.statistik', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'semuaPeriode' => $semuaPeriode,
            'kategori' => $kategori,
            'statistikPerKategori' => $statistikPerKategori,
            'totalInstitusi' => $totalInstitusi,
            'totalKunjungan' => $totalKunjungan,
            'totalKunjungan' => $totalKunjungan,
        ]);
    }

    /**
     * Rekap Kunjungan Bulanan siap cetak (print view browser, F12).
     * Agregasi memakai kolom kategori pada tabel kunjungan yang sama
     * dengan index/statistik: paud, sd, smp, sma, wna, umum,
     * penelitian, gratis (accessor total pada model Kunjungan).
     */
    public function rekapBulanan(Request $request)
    {
        $bulan = (int) $request->input('bulan', now()->month);
        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) now()->month;
        }

        $tahun = (int) $request->input('tahun', now()->year);
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) now()->year;
        }

        $awalBulan  = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $akhirBulan = $awalBulan->copy()->endOfMonth();

        $kunjungans = Kunjungan::whereBetween('tanggal', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString(),
            ])
            ->orderBy('tanggal', 'asc')
            ->get();

        $kategoriKolom = [
            'PAUD/RA/KB' => 'paud',
            'SD'         => 'sd',
            'SMP'        => 'smp',
            'SMA'        => 'sma',
            'WNA'        => 'wna',
            'Umum'       => 'umum',
            'Penelitian' => 'penelitian',
            'Gratis'     => 'gratis',
        ];

        $totalPerKategori = [];
        foreach ($kategoriKolom as $kolom) {
            $totalPerKategori[$kolom] = (int) $kunjungans->sum($kolom);
        }
        $totalKeseluruhan = (int) $kunjungans->sum(fn ($item) => $item->total ?? 0);

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $namaPeriode = $awalBulan->locale('id')->translatedFormat('F Y');

        return view('dashboard.kunjungan.rekap-bulanan', compact(
            'kunjungans', 'kategoriKolom', 'totalPerKategori', 'totalKeseluruhan',
            'bulan', 'tahun', 'namaBulan', 'namaPeriode'
        ));
    }

    public function hariIni()
    {
        return view('dashboard.kunjungan.hari-ini');
    }

    /**
     * Store manual input data
     */
    public function store(StoreKunjunganRequest $request)
    {
        $validated = $request->validated();

        // Normalize data using service
        $validated = KunjunganService::normalizeData($validated);

        // Cek apakah sudah ada data untuk tanggal tersebut
        $existing = Kunjungan::whereDate('tanggal', $validated['tanggal'])->first();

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
            $kunjungan = Kunjungan::create([
                'tanggal' => $validated['tanggal'],
            ]);

            // Create detail institusi/rombongan jika ada
            if ($request->has('detail_kategori')) {
                $cats = $request->detail_kategori;
                $insts = $request->detail_institusi;
                $jums = $request->detail_jumlah;

                for ($i = 0; $i < count($cats); $i++) {
                    if (!empty($cats[$i]) && !empty($insts[$i]) && !empty($jums[$i])) {
                        KunjunganDetail::create([
                            'kunjungan_id' => $kunjungan->id,
                            'kategori'      => $cats[$i],
                            'institusi'     => $insts[$i],
                            'jumlah'        => $jums[$i]
                        ]);
                    }
                }
            }

            // Setelah details dibuat, kita pastikan input manual di-cover sebagai 'Perorangan'
            $kunjungan->refresh();
            $categories = ['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian', 'gratis'];
            foreach ($categories as $cat) {
                // Input manual dari form
                $intendedTotal = $validated[$cat] ?? 0; 
                // Total institusi yang di-input dari baris dinamis
                $detailsSum = $kunjungan->details()->where('kategori', $cat)->sum('jumlah');

                if ($intendedTotal > $detailsSum) {
                    // Tambahkan selisih sebagai Perorangan
                    $diff = $intendedTotal - $detailsSum;
                    KunjunganDetail::create([
                        'kunjungan_id' => $kunjungan->id,
                        'kategori'      => $cat,
                        'institusi'     => 'Perorangan',
                        'jumlah'        => $diff
                    ]);
                }
            }

            // Hitung ulang total masing-masing kategori berdasarkan detail
            $kunjungan->syncAllCounts();

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data kunjungan berhasil ditambahkan!'
                ]);
            }

            return back()->with('success', 'Data kunjungan berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error store kunjungan: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyimpan data'
                ], 500);
            }
            return back()->with('error', 'Gagal menyimpan data kunjungan: ' . $e->getMessage());
        }
    }

    /**
     * Update data
     */
    public function update(UpdateKunjunganRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $kunjungan = Kunjungan::findOrFail($id);

            $validated = $request->validated();
            $validated = KunjunganService::normalizeData($validated);

            // Karena input manual sudah diaktifkan lagi, 
            // kita mengupdate tanggal & memulihkan selisih perorangan
            $kunjungan->update([
                'tanggal' => $validated['tanggal']
            ]);

            $categories = ['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian', 'gratis'];
            foreach ($categories as $cat) {
                $intendedTotal = $validated[$cat] ?? 0;

                // Hitung total kunjungan dari institusi beneran (selain Perorangan dan Data Import)
                $sumInstitusi = $kunjungan->details()
                    ->where('kategori', $cat)
                    ->whereNotIn('institusi', ['Perorangan', 'Data Import'])
                    ->sum('jumlah');

                // Hapus record Perorangan atau Data Import saat ini, lalu bikin baru sesuai sisa input
                $kunjungan->details()
                    ->where('kategori', $cat)
                    ->whereIn('institusi', ['Perorangan', 'Data Import'])
                    ->delete();

                if ($intendedTotal > $sumInstitusi) {
                    KunjunganDetail::create([
                        'kunjungan_id' => $kunjungan->id,
                        'kategori'      => $cat,
                        'institusi'     => 'Perorangan',
                        'jumlah'        => $intendedTotal - $sumInstitusi
                    ]);
                }
            }

            $kunjungan->syncAllCounts();
            
            DB::commit();

            return back()->with('success', 'Data kunjungan berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error update kunjungan: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengupdate data kunjungan: ' . $e->getMessage());
        }
    }

    /**
     * Delete data
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $kunjungan = Kunjungan::findOrFail($id);

            // Hapus semua data kunjungan gratis detail (relasi cascade akan handle ini)
            // Hapus detail institusi untuk kunjungan ini
            KunjunganDetail::where('kunjungan_id', $kunjungan->id)->delete();

            // Hapus data kunjungan utama
            $kunjungan->delete();

            DB::commit();

            return back()->with('success', 'Data kunjungan dan data terkait berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error destroy kunjungan: ' . $e->getMessage());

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
            // Cari atau buat entry kunjungan untuk hari ini
            $kunjungan = KunjunganService::getOrCreateToday();

            // Tambahkan detail gratis dengan institusi
            KunjunganDetail::create([
                'kunjungan_id' => $kunjungan->id,
                'kategori' => 'gratis',
                'institusi' => $validated['institusi'],
                'jumlah' => $validated['jumlah'],
            ]);

            // Observer akan otomatis sync gratis count via KunjunganDetailObserver

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menambahkan {$validated['jumlah']} kunjungan gratis dari {$validated['institusi']}",
                'data' => $kunjungan->fresh()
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
            'id' => 'required|exists:kunjungan_detail,id',
        ]);

        DB::beginTransaction();
        try {
            $gratisDetail = KunjunganDetail::findOrFail($validated['id']);
            $kunjunganId = $gratisDetail->kunjungan_id;
            $jumlah = $gratisDetail->jumlah;
            $institusi = $gratisDetail->institusi;

            $gratisDetail->delete();

            // Sync gratis count
            $kunjungan = Kunjungan::find($kunjunganId);
            if ($kunjungan) {
                $kunjungan->syncAllCounts();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menghapus {$jumlah} kunjungan gratis dari {$institusi}",
                'data' => $kunjungan ? $kunjungan->fresh() : null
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
     * Update data kunjungan gratis
     */
    public function updateGratis(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|exists:kunjungan_detail,id',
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
            $gratisDetail = KunjunganDetail::findOrFail($validated['id']);
            $oldJumlah = $gratisDetail->jumlah;

            // Update detail
            $gratisDetail->update([
                'jumlah' => $validated['jumlah'],
            ]);

            // Update kunjungan table logic
            $kunjungan = $gratisDetail->kunjungan;
            if ($kunjungan) {
               $kunjungan->syncAllCounts();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data kunjungan gratis berhasil diupdate',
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
        $categories = implode(',', KunjunganService::getValidCategories());
        $validated = $request->validate([
            'kategori' => 'required|in:' . $categories,
            'jumlah' => 'required|integer|min:1',
        ]);

        $kategori = $validated['kategori'];
        $jumlah = $validated['jumlah'];

        // Cari atau buat data hari ini
        $kunjungan = KunjunganService::getOrCreateToday();

        // Increment kategori yang dipilih
        $kunjungan->increment($kategori, $jumlah);

        return response()->json([
            'success' => true,
            'message' => "Berhasil menambahkan {$jumlah} kunjungan {$kategori}",
            'data' => $kunjungan->fresh()
        ]);
    }

    /**
     * Quick increment with detail institusi (real-time add with detail)
     */
    public function quickIncrementWithDetail(Request $request)
    {
        $categories = implode(',', KunjunganService::getValidCategories());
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
            $kunjungan = KunjunganService::getOrCreateToday();

            // Increment kategori yang dipilih
            $kunjungan->increment($kategori, $jumlah);

            // Simpan detail institusi
            KunjunganDetail::create([
                'kunjungan_id' => $kunjungan->id,
                'kategori' => $kategori,
                'institusi' => $institusi,
                'jumlah' => $jumlah,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menambahkan {$jumlah} kunjungan dari {$institusi}",
                'data' => $kunjungan->fresh()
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
        $categories = implode(',', KunjunganService::getValidCategories());
        $validated = $request->validate([
            'kategori' => 'required|in:' . $categories,
            'jumlah' => 'required|integer|min:1',
        ]);

        $tanggal = today();
        $kategori = $validated['kategori'];
        $jumlah = $validated['jumlah'];

        // Cari data hari ini
        $kunjungan = Kunjungan::whereDate('tanggal', $tanggal)->first();

        if (!$kunjungan) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data untuk dikurangi'
            ], 400);
        }

        // Cek apakah nilai kategori cukup untuk dikurangi
        $nilaiSekarang = $kunjungan->$kategori;

        if ($nilaiSekarang < $jumlah) {
            return response()->json([
                'success' => false,
                'message' => "Nilai {$kategori} saat ini ({$nilaiSekarang}) tidak cukup untuk dikurangi {$jumlah}"
            ], 400);
        }

        // Decrement kategori yang dipilih
        $kunjungan->decrement($kategori, $jumlah);

        return response()->json([
            'success' => true,
            'message' => "Berhasil mengurangi {$jumlah} kunjungan {$kategori}",
            'data' => $kunjungan->fresh()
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
            $file = $request->file('file');
            
            // Simpan file sementara ke dalam folder storage agar tidak error (TemporaryFile:56)
            $filename = rand() . '_' . $file->getClientOriginalName();
            $file->storeAs('temp', $filename, 'local');
            $path = storage_path('app/temp/' . $filename);

            $import = new KunjunganImport();
            Excel::import($import, $path);

            // Hapus file sementara setelah selesai
            if (file_exists($path)) {
                unlink($path);
            }

            if ($import->imported > 0) {
                $message = "Berhasil import {$import->imported} data";
                if ($import->skipped > 0) {
                    $message .= ", {$import->skipped} data dilewati (duplikat)";
                }
                if (! empty($import->errors)) {
                    $message .= ", " . count($import->errors) . " baris gagal diproses";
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
        $filename = 'template_import_kunjungan.xlsx';

        // Create new Spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator('Museum System')
            ->setTitle('Template Import Kunjungan');

        $columns = ['Tanggal', 'PAUD/RA/KB', 'SD', 'SMP', 'SMA', 'WNA', 'Umum', 'Penelitian', 'Gratis'];

        // Write columns (header: gaya tema museum — teks putih tebal di
        // atas cokelat --museum-brown, sama seperti export lainnya)
        $col = 'A';
        foreach ($columns as $column) {
            $sheet->setCellValue($col . '1', $column);
            $sheet->getStyle($col . '1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '3D1F0E'],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]);
            $col++;
        }
        $sheet->freezePane('A2');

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
     * Export data kunjungan ke Excel (2 sheet: Kunjungan Umum + Detail Rombongan)
     */
    public function export(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $kategori = $request->kategori ?? null;

        // Generate filename with date range if filtered
        $filename = 'data_kunjungan';
        if ($startDate && $endDate) {
            $filename .= '_' . date('Ymd', strtotime($startDate)) . '-' . date('Ymd', strtotime($endDate));
        } else {
            $filename .= '_' . date('Ymd');
        }
        $filename .= '.xlsx';

        // Use new export class with multiple sheets
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\KunjunganExport($startDate, $endDate, $kategori),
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
        $query = KunjunganDetail::join('kunjungan', 'kunjungan_detail.kunjungan_id', '=', 'kunjungan.id');

        // Filter by date range
        if ($startDate && $endDate) {
            $query->whereBetween('kunjungan.tanggal', [$startDate, $endDate]);
        }

        // Filter by kategori
        if ($kategori) {
            $query->where('kunjungan_detail.kategori', $kategori);
        }

        // Exclude Data Import
        $query->where('kunjungan_detail.institusi', '!=', 'Data Import');

        // Get top institusi per kategori
        $topInstitusi = $query->select(
            'kunjungan_detail.kategori',
            'kunjungan_detail.institusi',
            DB::raw('SUM(kunjungan_detail.jumlah) as total_kunjungan'),
            DB::raw('COUNT(*) as frekuensi_kunjungan'),
            DB::raw('AVG(kunjungan_detail.jumlah) as rata_rata_per_kunjungan')
        )
            ->groupBy('kunjungan_detail.kategori', 'kunjungan_detail.institusi')
            ->orderBy('kunjungan_detail.kategori')
            ->orderBy('total_kunjungan', 'desc')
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
            ->setTitle('Statistik Rombongan Kunjungan Museum')
            ->setSubject('Statistik Rombongan')
            ->setDescription('Data statistik rombongan kunjungan museum per kategori');

        // Title styling
        $titleStyle = [
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '3D1F0E']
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
                'startColor' => ['rgb' => '3D1F0E']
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
                'startColor' => ['rgb' => '6B3A25']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ]
        ];

        $row = 1;

        // Add title
        $sheet->setCellValue('A' . $row, 'STATISTIK ROMBONGAN KUNJUNGAN MUSEUM');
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
            $formattedKategori = $kategoriName === 'paud' ? 'PAUD/RA/KB' : strtoupper($kategoriName);
            $sheet->setCellValue('A' . $row, $formattedKategori);
            $sheet->mergeCells('A' . $row . ':E' . $row);
            $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray($kategoriHeaderStyle);
            $sheet->getRowDimension($row)->setRowHeight(25);
            $row++;

            // Column headers
            $sheet->setCellValue('A' . $row, '#');
            $sheet->setCellValue('B' . $row, 'Nama Sekolah / Rombongan');
            $sheet->setCellValue('C' . $row, 'Total Kunjungan');
            $sheet->setCellValue('D' . $row, 'Frekuensi');
            $sheet->setCellValue('E' . $row, 'Rata-rata');
            $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray($headerStyle);
            $row++;

            // Data rows
            $no = 1;
            foreach ($items as $item) {
                $sheet->setCellValue('A' . $row, $no++);
                $sheet->setCellValue('B' . $row, $item->institusi);
                $sheet->setCellValue('C' . $row, $item->total_kunjungan ?? 0);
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

        $kunjungan = Kunjungan::whereDate('tanggal', $validated['tanggal'])->first();

        if (!$kunjungan) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $details = KunjunganDetail::where('kunjungan_id', $kunjungan->id)
            ->where('kategori', $validated['kategori'])
            ->orderBy('id', 'desc')
            ->get();
        $total = $kunjungan->{$validated['kategori']};

        return response()->json([
            'success' => true,
            'kunjungan_id' => $kunjungan->id,
            'tanggal' => $kunjungan->tanggal,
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

            $detail = KunjunganDetail::findOrFail($id);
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

            $detail = KunjunganDetail::findOrFail($id);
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
     * Get kunjungan data for a specific date (API endpoint)
     */
    public function getKunjunganByTanggal(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
        ]);

        $kunjungan = Kunjungan::whereDate('tanggal', $validated['tanggal'])->first();

        if (!$kunjungan) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'paud' => $kunjungan->paud ?? 0,
            'sd' => $kunjungan->sd ?? 0,
            'smp' => $kunjungan->smp ?? 0,
            'sma' => $kunjungan->sma ?? 0,
            'wna' => $kunjungan->wna ?? 0,
            'umum' => $kunjungan->umum ?? 0,
            'penelitian' => $kunjungan->penelitian ?? 0,
            'gratis' => $kunjungan->gratis ?? 0,
            'total' => $kunjungan->total ?? 0,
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

        $query = KunjunganDetail::with('kunjungan')
            ->where('kategori', $request->kategori)
            ->where('institusi', $request->institusi);

        if ($request->start_date && $request->end_date) {
            $query->whereHas('kunjungan', function ($q) use ($request) {
                $q->whereBetween('tanggal', [$request->start_date, $request->end_date]);
            });
        }

        $details = $query->get()->map(function ($detail) {
            return [
                'tanggal' => $detail->kunjungan ? $detail->kunjungan->tanggal->format('Y-m-d') : '-',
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
