<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\TindakanController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\LaporanController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Master Data
Route::resource('pasien', PasienController::class)->except(['show']);
Route::resource('dokter', DokterController::class)->except(['show']);
Route::resource('tindakan', TindakanController::class)->except(['show']);
Route::resource('obat', ObatController::class)->except(['show']);

// Transaksi
Route::resource('registrasi', RegistrasiController::class)->only(['index', 'create', 'store', 'show']);

// Billing
Route::get('billing/create/{registrasi}', [BillingController::class, 'create'])->name('billing.create');
Route::post('billing/store/{registrasi}', [BillingController::class, 'store'])->name('billing.store');
Route::get('billing/{billing}', [BillingController::class, 'show'])->name('billing.show');

// Laporan
Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
