<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiMasukController;
use App\Http\Controllers\TransaksiKeluarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;

Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('login', [LoginController::class, 'show'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.post');

Route::resource('barang', BarangController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
Route::resource('masuk', TransaksiMasukController::class)->only(['index', 'create', 'store']);
Route::resource('keluar', TransaksiKeluarController::class)->only(['index', 'create', 'store']);
Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('logout', function () {
    session()->flush();
    return redirect()->route('login');
})->name('logout');
