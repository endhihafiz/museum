<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Lokasi mysqldump
    |--------------------------------------------------------------------------
    |
    | Dipakai tombol Backup Database. Kosongkan untuk deteksi otomatis
    | (folder Laragon/XAMPP) lalu PATH; bila tetap tidak ditemukan, backup
    | otomatis memakai cadangan bawaan PHP. Isi hanya bila mysqldump ada
    | di lokasi khusus, contoh Windows:
    | C:/laragon/bin/mysql/mysql-8.0.30/bin/mysqldump.exe
    |
    */

    'mysqldump_path' => env('MYSQLDUMP_PATH'),

];
