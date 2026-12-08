<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Exception\ProcessStartFailedException;
use Symfony\Component\Process\Process;

class BackupController extends Controller
{
    /**
     * F9: Backup database satu klik (khusus admin).
     *
     * Urutan cara membuat dump:
     * 1. mysqldump dari MYSQLDUMP_PATH (bila diatur di .env),
     * 2. mysqldump yang terdeteksi otomatis di lokasi umum Laragon/XAMPP,
     * 3. mysqldump dari PATH,
     * 4. cadangan terakhir: dump ditulis murni dengan PHP lewat koneksi
     *    database aplikasi, jadi tombol ini tetap bekerja di komputer
     *    mana pun meskipun mysqldump tidak ditemukan sama sekali.
     *
     * Password database tidak pernah masuk argumen perintah maupun isi
     * file dump: untuk mysqldump diteruskan lewat environment MYSQL_PWD.
     * File hasil dump diunduh lalu dihapus otomatis setelah terkirim.
     */
    public function store()
    {
        $connection = config('database.connections.mysql');

        $database = $connection['database'] ?? null;

        if (empty($database)) {
            return redirect()->back()
                ->with('error', 'Nama database belum dikonfigurasi, backup tidak dapat dibuat.');
        }

        $fileName = 'backup-museum-' . now()->format('Ymd-His') . '.sql';
        $tempDir  = storage_path('app/temp');
        $filePath = $tempDir . DIRECTORY_SEPARATOR . $fileName;

        File::ensureDirectoryExists($tempDir);

        $mysqldump = $this->cariMysqldump();

        if ($mysqldump !== null) {
            $error = $this->dumpDenganMysqldump($mysqldump, $connection, $filePath);

            if ($error !== null) {
                return $error;
            }
        } else {
            try {
                $this->dumpDenganPhp($database, $filePath);
            } catch (\Exception $e) {
                return redirect()->back()
                    ->with('error', 'Backup gagal: mysqldump tidak ditemukan di komputer ini dan cadangan bawaan PHP juga gagal membuat dump database. ' . $e->getMessage());
            }
        }

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/sql',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Cari executable mysqldump dengan urutan: override .env, lokasi umum
     * Laragon/XAMPP di Windows, lalu PATH. Mengembalikan path/nama
     * executable, atau null bila tidak ditemukan sama sekali.
     */
    private function cariMysqldump(): ?string
    {
        // 1. Override eksplisit dari .env (MYSQLDUMP_PATH).
        $override = config('backup.mysqldump_path');

        if (! empty($override) && is_file($override)) {
            return $override;
        }

        // 2. Deteksi otomatis lokasi umum di Windows (Laragon & XAMPP).
        //    Pola Laragon mencakup folder mysql-8.x maupun mariadb-*.
        $pola = [
            'C:/laragon/bin/mysql/*/bin/mysqldump.exe',
            'C:/xampp/mysql/bin/mysqldump.exe',
        ];

        foreach ($pola as $pattern) {
            $ditemukan = glob($pattern) ?: [];

            // Utamakan folder versi tertinggi bila ada beberapa versi.
            rsort($ditemukan, SORT_STRING);

            foreach ($ditemukan as $kandidat) {
                if (is_file($kandidat)) {
                    return $kandidat;
                }
            }
        }

        // 3. Terakhir: andalkan PATH (perilaku lama, untuk mesin yang
        //    PATH-nya sudah terkonfigurasi atau server Linux).
        return $this->mysqldumpDiPath() ? 'mysqldump' : null;
    }

    /**
     * Cek apakah mysqldump tersedia lewat PATH sistem.
     */
    private function mysqldumpDiPath(): bool
    {
        $perintah = PHP_OS_FAMILY === 'Windows' ? 'where mysqldump' : 'command -v mysqldump';

        $process = Process::fromShellCommandline($perintah, null, null, null, 10);

        try {
            $process->run();
        } catch (\Exception $e) {
            return false;
        }

        return $process->isSuccessful() && trim($process->getOutput()) !== '';
    }

    /**
     * Buat dump memakai mysqldump. Mengembalikan null bila sukses, atau
     * response redirect berisi pesan error bila gagal.
     */
    private function dumpDenganMysqldump(string $mysqldump, array $connection, string $filePath)
    {
        $process = new Process(
            [
                $mysqldump,
                '--host=' . ($connection['host'] ?? '127.0.0.1'),
                '--port=' . ($connection['port'] ?? '3306'),
                '--user=' . ($connection['username'] ?? 'root'),
                '--single-transaction',
                '--no-tablespaces',
                $connection['database'],
            ],
            null,
            ['MYSQL_PWD' => (string) ($connection['password'] ?? '')],
            null,
            300
        );

        try {
            $process->run();
        } catch (ProcessStartFailedException $e) {
            return redirect()->back()
                ->with('error', 'Backup gagal: program mysqldump tidak berhasil dijalankan. ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Backup gagal dijalankan: ' . $e->getMessage());
        }

        if (! $process->isSuccessful()) {
            return redirect()->back()
                ->with('error', 'Backup gagal: mysqldump tidak berhasil membuat dump database. ' . trim($process->getErrorOutput()));
        }

        File::put($filePath, $process->getOutput());

        return null;
    }

    /**
     * Cadangan terakhir bila mysqldump tidak ditemukan sama sekali:
     * tulis dump murni dengan PHP lewat koneksi database aplikasi
     * (DROP + CREATE TABLE, lalu INSERT per tabel).
     */
    private function dumpDenganPhp(string $database, string $filePath): void
    {
        $pdo = DB::connection('mysql')->getPdo();

        $header  = '-- Backup database ' . $database . PHP_EOL;
        $header .= '-- Dibuat: ' . now()->format('Y-m-d H:i:s') . ' (cadangan bawaan PHP, mysqldump tidak ditemukan)' . PHP_EOL;
        $header .= '-- --------------------------------------------------------' . PHP_EOL . PHP_EOL;
        $header .= 'SET FOREIGN_KEY_CHECKS=0;' . PHP_EOL . PHP_EOL;

        File::put($filePath, $header);

        foreach (DB::select('SHOW FULL TABLES') as $baris) {
            $kolom = array_values((array) $baris);
            $tabel = $kolom[0];
            $jenis = $kolom[1] ?? 'BASE TABLE';

            $namaAman = str_replace('`', '``', $tabel);

            $create = DB::select('SHOW CREATE TABLE `' . $namaAman . '`');
            $createSql = array_values((array) $create[0])[1];

            $out  = 'DROP TABLE IF EXISTS `' . $namaAman . '`;' . PHP_EOL;
            $out .= $createSql . ';' . PHP_EOL . PHP_EOL;

            // Data hanya untuk tabel biasa (bukan VIEW), ditulis per
            // potongan 100 baris agar file besar tidak menumpuk di memori.
            if ($jenis === 'BASE TABLE') {
                $batch = [];

                foreach (DB::table($tabel)->cursor() as $row) {
                    $values = [];

                    foreach ((array) $row as $value) {
                        if ($value === null) {
                            $values[] = 'NULL';
                        } elseif (is_string($value) && str_contains($value, "\0")) {
                            // Data biner ditulis sebagai literal heksadesimal.
                            $values[] = "X'" . bin2hex($value) . "'";
                        } else {
                            $values[] = $pdo->quote((string) $value);
                        }
                    }

                    $batch[] = '(' . implode(', ', $values) . ')';

                    if (count($batch) >= 100) {
                        $out .= 'INSERT INTO `' . $namaAman . '` VALUES ' . implode(', ', $batch) . ';' . PHP_EOL;
                        $batch = [];
                    }
                }

                if ($batch !== []) {
                    $out .= 'INSERT INTO `' . $namaAman . '` VALUES ' . implode(', ', $batch) . ';' . PHP_EOL;
                }

                $out .= PHP_EOL;
            }

            File::append($filePath, $out);
        }

        File::append($filePath, 'SET FOREIGN_KEY_CHECKS=1;' . PHP_EOL);
    }
}
