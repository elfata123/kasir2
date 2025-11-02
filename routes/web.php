<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProdukController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware('auth');

Route::get('/kasir/dashboard', function () {
    return view('kasir.dashboard');
})->name('kasir.dashboard')->middleware('auth');


Route::get('/', [AuthController::class, 'roleSelect'])->name('select.role');

//login role nya wak
Route::get('/login/{role}', [AuthController::class, 'showLogin'])->name('login.role');
Route::post('/login/{role}', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/kasir/struk/{id}', [KasirController::class, 'print'])->name('kasir.struk');
Route::get('/kasir/riwayat/{id}/cetak', [TransaksiController::class, 'cetakStruk'])->name('kasir.riwayat.cetak');



Route::middleware('auth')->group(function() {
    Route::get('/kasir/dashboard', [KasirController::class, 'index'])->name('kasir.dashboard');
    Route::post('/kasir/transaksi', [KasirController::class, 'store'])->name('kasir.transaksi.store');
});

Route::prefix('kasir')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [TransaksiController::class, 'index'])->name('kasir.dashboard');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('kasir.transaksi.store');
    Route::get('/riwayat', [TransaksiController::class, 'riwayat'])->name('kasir.riwayat');
    Route::get('/riwayat/{id}', [TransaksiController::class, 'show'])->name('kasir.riwayat.show');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/admin/laporan/cetak', [LaporanController::class, 'cetakPdf'])->name('admin.laporan.cetak');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/admin/produk', [ProdukController::class, 'index'])->name('admin.produk.index');
    Route::get('/admin/produk/create', [ProdukController::class, 'create'])->name('admin.produk.create');
    Route::post('/admin/produk', [ProdukController::class, 'store'])->name('admin.produk.store');
    Route::get('/admin/produk/{id}/edit', [ProdukController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/admin/produk/{id}', [ProdukController::class, 'update'])->name('admin.produk.update');
    Route::delete('/admin/produk/{id}', [ProdukController::class, 'destroy'])->name('admin.produk.destroy');
});
