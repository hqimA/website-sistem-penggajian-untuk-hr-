<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Cek Apakah Aplikasi Sedang Dalam Mode Perawatan (Maintenance)
|--------------------------------------------------------------------------
|
| Jika aplikasi sedang dalam mode perawatan / demo melalui perintah "down",
| kita akan memuat file ini agar konten yang sudah di-render sebelumnya dapat 
| ditampilkan sebagai gantinya, daripada menjalankan framework yang bisa 
| menyebabkan error/exception.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Registrasi Auto Loader
|--------------------------------------------------------------------------
|
| Composer menyediakan pemuat kelas (class loader) otomatis yang praktis 
| dan dibuat secara otomatis untuk aplikasi ini. Kita hanya perlu memanfaatkannya! 
| Kita tinggal memanggilnya (require) ke dalam script ini agar kita tidak perlu 
| memuat kelas-kelas kita secara manual.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Jalankan Aplikasi
|--------------------------------------------------------------------------
|
| Setelah kita memiliki aplikasi, kita bisa menangani permintaan yang masuk menggunakan
| kernel HTTP aplikasi. Kemudian, kita akan mengirimkan respons kembali
| ke browser klien ini, sehingga mereka bisa menikmati aplikasi kita..
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
