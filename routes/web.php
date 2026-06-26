<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TempatSampahController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanController;

Route::get('/', [LoginController::class, 'formLogin'])->name('login');
Route::post('/login', [LoginController::class, 'prosesLogin'])->name('login.proses');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/cek-pembayaran', [PembayaranController::class, 'cekForm'])->name('cek.pembayaran');
Route::post('/cek-pembayaran', [PembayaranController::class, 'cekHasil'])->name('cek.pembayaran.hasil');

Route::resource('tempat-sampah', TempatSampahController::class);
Route::resource('pembayaran', PembayaranController::class);
Route::resource('laporan', LaporanController::class);