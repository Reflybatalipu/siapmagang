<?php

use App\Http\Controllers\Admin\AlternatifController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\MatriksController;
use App\Http\Controllers\Admin\RiwayatController;
use App\Http\Controllers\Admin\SinkronExcelController;
use App\Http\Controllers\PenilaianController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'mahasiswa.beranda')->name('beranda');
Route::view('/riwayat-saya', 'mahasiswa.riwayat')->name('riwayat.saya');

Route::controller(PenilaianController::class)->group(function () {
    Route::get('/mulai', 'mulai')->name('mulai');
    Route::post('/mulai', 'simpanSesi')->name('mulai.simpan');

    Route::get('/sesi/{sesi}/perbandingan', 'perbandingan')->name('perbandingan');
    Route::post('/sesi/{sesi}/perbandingan', 'simpanPerbandingan')->name('perbandingan.simpan');

    Route::get('/sesi/{sesi}/sesuaikan', 'sesuaikan')->name('sesuaikan');
    Route::post('/sesi/{sesi}/sesuaikan', 'simpanSesuaikan')->name('sesuaikan.simpan');

    Route::get('/hasil/{sesi}', 'hasil')->name('hasil');
});

// Untuk Power Query di Excel, dikunci dengan token
Route::controller(SinkronExcelController::class)->middleware('throttle:60,1')->group(function () {
    Route::get('/data/sesi.csv', 'sesi');
    Route::get('/data/skor.csv', 'skor');
});

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/masuk', [AuthController::class, 'form'])->name('login');
        Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:5,1')->name('admin.masuk');
    });

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');

        Route::controller(RiwayatController::class)->group(function () {
            Route::get('/riwayat', 'index')->name('riwayat');
            Route::get('/riwayat/ekspor', 'ekspor')->name('ekspor');
            Route::get('/riwayat/{sesi}', 'detail')->name('riwayat.detail');
        });

        Route::resource('tempat', AlternatifController::class)
            ->parameters(['tempat' => 'alternatif'])
            ->only(['index', 'create', 'store', 'edit', 'update']);

        Route::resource('matriks', MatriksController::class)
            ->parameters(['matriks' => 'kriteria'])
            ->only(['index', 'edit', 'update']);
    });
});
