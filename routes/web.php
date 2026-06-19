<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CoaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriBahanBakuController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\EventController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'index'])->name('login');
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/reset', [DashboardController::class, 'reset'])->middleware('checkLogin');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('checkLogin');
Route::get('/jurnal', [LaporanController::class, 'jurnal'])->name('laporan.jurnal')->middleware('checkLogin');
Route::get('/jurnal/pdf', [LaporanController::class, 'jurnalPdf'])->name('laporan.jurnal.pdf')->middleware('checkLogin');
Route::get('/kartu-stok', [LaporanController::class, 'kartuStok'])->name('laporan.kartu-stok')->middleware('checkLogin');
Route::get('/kartu-stok/pdf', [LaporanController::class, 'kartuStokPdf'])->name('laporan.kartu-stok.pdf')->middleware('checkLogin');
Route::get('/user', [UserController::class, 'index'])->middleware('checkLogin');
Route::get('/user/create', [UserController::class, 'create']);
Route::post('/user/store', [UserController::class, 'store']);
Route::get('/user/edit/{id_user}', [UserController::class, 'edit']);
Route::put('/user/update/{id_user}', [UserController::class, 'update']);
Route::resource('coa', CoaController::class)->middleware('checkLogin');
Route::resource('kat-bahan-baku', KategoriBahanBakuController::class)->middleware('checkLogin');
Route::resource('bahan-baku', BahanBakuController::class)->middleware('checkLogin');
Route::resource('pemasok', PemasokController::class)->middleware('checkLogin');
Route::resource('mitra', MitraController::class)->middleware('checkLogin');
Route::resource('menu', MenuController::class)->middleware('checkLogin');
Route::resource('event', EventController::class)->middleware('checkLogin');
Route::resource('stok-masuk', StokMasukController::class)->only(['index', 'create', 'store'])->middleware('checkLogin');
Route::resource('stok-keluar', StokKeluarController::class)->only(['index', 'create', 'store'])->middleware('checkLogin');
Route::get('/stok-keluar/{id}', [StokKeluarController::class, 'show'])->name('stok-keluar.show');

