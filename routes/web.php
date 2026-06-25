<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataPanganController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\AuthController;


// Ganti rute halaman utama
Route::get('/', [PrediksiController::class, 'halamanDepan'])->name('home');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'cek.admin'])->group(function () {
    Route::get('/admin/dashboard', [DataPanganController::class, 'dashboard']);
    
    // 1. Kelola Data
    Route::get('/admin/kelola-data', [DataPanganController::class, 'kelolaData']);
    // Pemrosesan Integrasi Data Pangan
    Route::post('/admin/kelola-data', [DataPanganController::class, 'tambahData']);
    Route::put('/admin/kelola-data/{id}', [DataPanganController::class, 'ubahData']);
    Route::delete('/admin/kelola-data/{id}', [DataPanganController::class, 'hapusData']);
    Route::post('/admin/kelola-data/hapus-massal', [DataPanganController::class, 'hapusMassal']);
    // Otomatisasi Pembersihan Data Ganda
    Route::post('/admin/kelola-data/hapus-duplikat', [DataPanganController::class, 'hapusDuplikat']);
    
    // 2. Upload Dataset
    Route::get('/admin/upload-csv', [DataPanganController::class, 'index']);
    Route::post('/admin/upload-csv', [DataPanganController::class, 'import']);
    
    // 3. Training Model
    // Ganti rute proses training yang lama dengan dua rute baru ini
    Route::get('/admin/training', [DataPanganController::class, 'trainingModel']);
    Route::get('/admin/training/stream', [DataPanganController::class, 'streamTraining']);
    Route::post('/admin/training/simpan-hasil', [DataPanganController::class, 'simpanHasil']);
    Route::delete('/admin/training/bersihkan', [App\Http\Controllers\DataPanganController::class, 'bersihkanRiwayat']);
    Route::delete('/admin/training/hapus/{id}', [App\Http\Controllers\DataPanganController::class, 'hapusRiwayat']);
    
    // 4. Evaluasi Model
    Route::get('/admin/evaluasi', [DataPanganController::class, 'evaluasiModel']);
});

// Rute Antarmuka EWS
Route::get('/ews', [PrediksiController::class, 'index']);
Route::get('/ews/grafik', [PrediksiController::class, 'halamanGrafik']);

// Rute Pemrosesan Algoritma (Integrasi Digital)
Route::post('/ews/predict', [PrediksiController::class, 'cekPrediksi']);
Route::post('/ews/input-harian', [PrediksiController::class, 'inputHarian']);
Route::post('/ews/grafik-data', [PrediksiController::class, 'getDataGrafik']);

// Rute Pembersihan Otomatis
Route::delete('/ews/history/clear', [PrediksiController::class, 'hapusRiwayat']);

