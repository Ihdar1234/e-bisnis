<?php

use App\Http\Controllers\RetribusiController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PemanfaatanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\DkpController;


Route::get('/', function () {
    return view('welcome');
});




Route::get('/retribusi', [RetribusiController::class, 'index'])->name('index');
Route::post('/simpan-transaksi', [RetribusiController::class, 'store'])->name('transaksi.store');




Route::get('/parkir', [DaftarController::class, 'index'])->name('coba');
Route::post('/bayar', [DaftarController::class, 'store'])->name('bayar.store');



Route::get('/tarif', [DkpController::class, 'index'])->name('lia');



// Route Halaman Utama
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('show');

Route::get('/pemanfaatan', [PemanfaatanController::class, 'index'])->name('lihat');