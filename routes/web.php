<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiakadController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

// ================= 1. RUTE HALAMAN (VIEW) =================

Route::get('/', function () {
    return view('formlogin');
});

Route::get('/login', function () {
    return view('formlogin');
});

Route::get('/portal', function () {
    return view('portal');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/dashboard-dosen', function () {
    return view('dashboard-dosen');
});

Route::get('/data-master', function () {
    return view('data-master');
});

Route::get('/penjadwalan', function () {
    return view('penjadwalan');
});

Route::get('/krs', function () {
    return view('krs');
});

Route::get('/khs', function () {
    return view('khs');
});

Route::get('/nilai-dosen', function () {
    return view('nilai-dosen');
});

Route::get('/modul-sim', function () {
    return view('modulSIM');
});

Route::get('/modul-preview', function () {
    return view('modul-preview');
});

Route::get('/layout', function () {
    return view('layout');
});


// ================= 2. RUTE API DATABASE MYSQL =================

Route::prefix('api')->withoutMiddleware([ValidateCsrfToken::class])->group(function () {
    Route::get('/all-data', [SiakadController::class, 'getAllData']);

    // CRUD Mahasiswa
    Route::post('/mahasiswa', [SiakadController::class, 'storeMahasiswa']);
    Route::put('/mahasiswa/{nim}', [SiakadController::class, 'updateMahasiswa']);
    Route::delete('/mahasiswa/{nim}', [SiakadController::class, 'deleteMahasiswa']);

    // CRUD Dosen
    Route::post('/dosen', [SiakadController::class, 'storeDosen']);
    Route::put('/dosen/{nidn}', [SiakadController::class, 'updateDosen']);
    Route::delete('/dosen/{nidn}', [SiakadController::class, 'deleteDosen']);

    // CRUD Mata Kuliah
    Route::post('/matkul', [SiakadController::class, 'storeMatkul']);
    Route::post('/matkul/delete', [SiakadController::class, 'deleteMatkul']);

    // KRS & Persetujuan Dosen PA
    Route::post('/krs/save', [SiakadController::class, 'saveKrs']);
    Route::post('/krs/status', [SiakadController::class, 'updateStatusKrs']);

    // Nilai DPNA & Pembayaran UKT
    Route::post('/nilai/save', [SiakadController::class, 'saveNilai']);
    Route::post('/ukt/update', [SiakadController::class, 'updateUkt']);

    // Reset Data Awal & Sinkronisasi Otomatis
    Route::post('/reset-seeder', [SiakadController::class, 'resetSeeder']);
    Route::post('/sync/{table}', [SiakadController::class, 'syncTable']);
});