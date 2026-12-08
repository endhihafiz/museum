<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Exception\ProcessStartFailedException;
use Symfony\Component\Process\Process;

class BackupController extends Controller
{
    /**
     * F9: Backup database satu klik (khusus admin).
     *
     * Membuat dump MySQL memakai mysqldump dengan kredensial dari
     * konfigurasi database aplikasi. Password hanya diteruskan lewat
     * environment MYSQL_PWD, tidak pernah masuk argumen perintah.
     * File hasil dump diunduh lalu dihapus otomatis setelah terkirim.
     */
    public function store()
    {
        $connection = config('database.connections.mysql');

        $host     = $connection['host'] ?? '127.0.0.1';
        $port     = $connection['port'] ?? '3306';
        $username = $connection['username'] ?? 'root';
        $password = $connection['password'] ?? '';
        $database = $connection['database'] ?? null;

        if (empty($database)) {
            return redirect()->back()
                ->with('error', 'Nama database belum dikonfigurasi, backup tidak dapat dibuat.');
        }

        $fileName = 'backup-museum-' . now()->format('Ymd-His') . '.sql';
        $tempDir  = storage_path('app/temp');
        $filePath = $tempDir . DIRECTORY_SEPARATOR . $fileName;

        File::ensureDirectoryExists($tempDir);

        $process = new Process(
            [
                'mysqldump',
                '--host=' . $host,
                '--port=' . $port,
                '--user=' . $username,
                '--single-transaction',
                '--no-tablespaces',
                $database,
            ],
            null,
            ['MYSQL_PWD' => (string) $password],
            null,
            300
        );

        try {
            $process->run();
        } catch (ProcessStartFailedException $e) {
            return redirect()->back()
                ->with('error', 'Backup gagal: program mysqldump tidak ditemukan di server. Pastikan MySQL/MariaDB (mis. dari Laragon) terpasang dan mysqldump tersedia di PATH.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Backup gagal dijalankan: ' . $e->getMessage());
        }

        if (! $process->isSuccessful()) {
            return redirect()->back()
                ->with('error', 'Backup gagal: mysqldump tidak berhasil membuat dump database. ' . trim($process->getErrorOutput()));
        }

        File::put($filePath, $process->getOutput());

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/sql',
        ])->deleteFileAfterSend(true);
    }
}
