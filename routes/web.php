<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ReportController;

// DASHBOARD
Route::get('/', [RecommendationController::class, 'index'])->name('dashboard.index');

// DATA MENU
Route::resource('menu', MenuController::class);

// TRANSAKSI (Upload Excel)
Route::get('/transaksi/upload', [TransactionController::class, 'uploadForm'])->name('transaksi.upload.form');
Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
Route::post('/transaksi/upload', [TransactionController::class, 'uploadExcel'])->name('transaksi.upload');

// REKOMENDASI
Route::get('/rekomendasi', [RecommendationController::class, 'index'])->name('rekomendasi.index');
Route::get('/rekomendasi/generate', [RecommendationController::class, 'generate'])->name('rekomendasi.generate');

// HISTORI
Route::get('/rekomendasi/histori', [RecommendationController::class, 'histori'])->name('rekomendasi.histori');

// LAPORAN
Route::get('/laporan/penjualan', [ReportController::class, 'penjualan'])->name('laporan.penjualan');
Route::get('/laporan/export/{bulan}', [ReportController::class, 'exportCSV'])->name('laporan.export');
