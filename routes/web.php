<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MinumanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerProcess'])->name('register.process');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Route Resource (otomatis membuat semua route CRUD)
Route::resource('admin', AdminController::class);
Route::resource('minuman', MinumanController::class);
Route::resource('penjualan', PenjualanController::class);
Route::resource('detailpenjualan', DetailPenjualanController::class);

// Print Penjualan (letakkan SEBELUM resource agar tidak tertimpa)
Route::get('penjualan/{id}/print', [PenjualanController::class, 'print'])->name('penjualan.print');

// Detail Penjualan
Route::get('penjualan/{penjualan_id}/detail', [DetailPenjualanController::class, 'show'])->name('detailpenjualan.index');
Route::post('penjualan/{penjualan_id}/detail', [DetailPenjualanController::class, 'store'])->name('detailpenjualan.store');
Route::delete('penjualan/{penjualan_id}/detail/{id}', [DetailPenjualanController::class, 'destroy'])->name('detailpenjualan.destroy');
Route::put('penjualan/{penjualan_id}/diskon', [DetailPenjualanController::class, 'updateDiskon'])->name('detailpenjualan.updatediskon');

// Pembayaran
Route::get('penjualan/{penjualan_id}/pembayaran', [DetailPenjualanController::class, 'showPembayaran'])->name('detailpenjualan.pembayaran');
Route::post('penjualan/{penjualan_id}/pembayaran', [DetailPenjualanController::class, 'prosesPembayaran'])->name('detailpenjualan.prosesbayar');
// Tambahkan setelah route minuman resource
Route::post('minuman/{id}/tambahstok', [MinumanController::class, 'tambahStok'])->name('minuman.tambahstok');
