<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MerkController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PenyewaanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('beranda'));

// ========================
// BACKEND AUTH & LOGIN
// ========================
Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend']);
Route::post('backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])->name('backend.beranda')->middleware('auth');

// ========================
// BACKEND USER
// ========================
Route::resource('backend/user', UserController::class, ['as' => 'backend'])->middleware('auth');
Route::get('backend/laporan/formuser', [UserController::class, 'formUser'])->name('backend.laporan.formuser')->middleware('auth');
Route::post('backend/laporan/cetakuser', [UserController::class, 'cetakUser'])->name('backend.laporan.cetakuser')->middleware('auth');

// ========================
// BACKEND MERK
// ========================
Route::resource('backend/merk', MerkController::class, ['as' => 'backend'])->middleware('auth');
Route::get('backend/laporan/formmerk', [MerkController::class, 'formMerk'])->name('backend.laporan.formmerk')->middleware('auth');
Route::post('backend/laporan/cetakmerk', [MerkController::class, 'cetakMerk'])->name('backend.laporan.cetakmerk')->middleware('auth');

// ========================
// BACKEND MOBIL
// ========================
Route::resource('backend/mobil', MobilController::class, ['as' => 'backend'])->middleware('auth');
Route::post('foto-mobil/store', [MobilController::class, 'storeFoto'])->name('backend.foto_mobil.store')->middleware('auth');
Route::delete('foto-mobil/{id}', [MobilController::class, 'destroyFoto'])->name('backend.foto_mobil.destroy')->middleware('auth');
Route::get('backend/laporan/formmobil', [MobilController::class, 'formMobil'])->name('backend.laporan.formmobil')->middleware('auth');
Route::post('backend/laporan/cetakmobil', [MobilController::class, 'cetakMobil'])->name('backend.laporan.cetakmobil')->middleware('auth');

// ========================
// BACKEND PENYEWA
// ========================
Route::resource('backend/penyewa', PenyewaController::class, ['as' => 'backend'])->middleware('auth');
Route::post('foto-penyewa/store', [PenyewaController::class, 'storeFoto'])->name('backend.foto_penyewa.store')->middleware('auth');
Route::delete('foto-penyewa/{id}', [PenyewaController::class, 'destroyFoto'])->name('backend.foto_penyewa.destroy')->middleware('auth');
Route::get('backend/laporan/formpenyewa', [PenyewaController::class, 'formPenyewa'])->name('backend.laporan.formpenyewa')->middleware('auth');
Route::post('backend/laporan/cetakpenyewa', [PenyewaController::class, 'cetakPenyewa'])->name('backend.laporan.cetakpenyewa')->middleware('auth');

// ========================
// BACKEND PENYEWAAN
// ========================
Route::resource('backend/penyewaan', PenyewaanController::class, ['as' => 'backend'])->middleware('auth');

// Tambahan route khusus penyewaan (form & laporan)
Route::get('backend/penyewaan/form', [PenyewaanController::class, 'form'])->name('backend.penyewaan.form')->middleware('auth');
Route::get('backend/laporan/formpenyewaan', [PenyewaanController::class, 'form'])->name('backend.laporan.formpenyewaan')->middleware('auth');
Route::post('backend/laporan/cetakpenyewaan', [PenyewaanController::class, 'cetakPenyewaan'])->name('backend.laporan.cetakpenyewaan')->middleware('auth');

// ========================
// BACKEND CUSTOMER
// ========================
Route::resource('backend/customer', CustomerController::class, ['as' => 'backend'])->middleware('auth');
Route::get('backend/v_customer/detail/{id}', [CustomerController::class, 'show'])->name('backend.customer.detail');
Route::get('backend/v_customer/edit/{id}', [CustomerController::class, 'edit'])->name('backend.customer.edit');
Route::put('backend/v_customer/update/{id}', [CustomerController::class, 'update'])->name('backend.customer.update');
Route::delete('backend/v_customer/delete/{id}', [CustomerController::class, 'destroy'])->name('backend.customer.delete');

// ========================
// FRONTEND BERANDA & UMUM
// ========================
Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/mobil/detail/{id}', [MobilController::class, 'detail'])->name('mobil.detail');
Route::get('/mobil/all', [MobilController::class, 'mobilAll'])->name('mobil.all');

// ========================
// FRONTEND PENYEWAAN / PEMESANAN
// ========================
Route::get('/penyewaan', [PenyewaanController::class, 'penyewaan'])->name('penyewaan.brosur');
Route::get('/sewa/create/{mobil_id}', [PenyewaanController::class, 'showSewaForm'])->name('sewa.create');
Route::post('/pesanan/store', [PenyewaanController::class, 'storeSewa'])->name('pesanan.store');
Route::get('/pembayaran/{penyewaan_id}', [PenyewaanController::class, 'showPembayaran'])->name('pembayaran.show');

// ========================
// WISHLIST
// ========================
Route::get('/wishlist', [PenyewaanController::class, 'wishlist'])->name('wishlist.index');
Route::post('/wishlist/tambah', [PenyewaanController::class, 'tambahWishlist'])->name('wishlist.tambah');
Route::get('/wishlist/hapus/{mobil_id}', [PenyewaanController::class, 'hapusWishlist'])->name('wishlist.hapus');

// ========================
// FRONTEND CUSTOMER ACCOUNT
// ========================
Route::middleware('is.customer')->group(function () {
    Route::get('/customer/akun/{id}', [CustomerController::class, 'akun'])->name('customer.akun');
    Route::put('/customer/updateakun/{id}', [CustomerController::class, 'updateAkun'])->name('customer.updateakun');
    Route::post('/logout', [CustomerController::class, 'logout'])->name('logout');
});

// ========================
// FRONTEND HISTORI / INVOICE
// ========================
Route::get('/histori-penyewaan', [PenyewaanController::class, 'showHistory'])->name('penyewaan.histori');
Route::get('/invoice/{penyewaan_id}', [PenyewaanController::class, 'showInvoice'])->name('invoice.show');

// ========================
// GOOGLE LOGIN
// ========================
Route::get('/auth/redirect', [CustomerController::class, 'redirect'])->name('auth.redirect');
Route::get('/auth/google/callback', [CustomerController::class, 'callback'])->name('auth.callback');
