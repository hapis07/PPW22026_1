<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\IuranController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GoogleController;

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

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes([
    'register' => false,
    'reset' => false,
]);

// Rute SSO Google ( tamu yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// Rute menandai notifikasi sudah dibaca
Route::post('/notifikasi/baca-semua', [GoogleController::class, 'bacaSemuaNotifikasi'])
    ->middleware('auth')
    ->name('notifikasi.baca');
    
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/iuran', [IuranController::class, 'index'])->name('iuran.index');
Route::get('/iuran/create', [IuranController::class, 'create'])->name('iuran.create');
Route::post('/iuran', [IuranController::class, 'store'])->name('iuran.store');
Route::get('/iuran/{id}/edit', [IuranController::class, 'edit'])->name('iuran.edit');
Route::post('/iuran/{id}', [IuranController::class, 'update'])->name('iuran.update');
Route::post('/iuran/delete/{id}', [IuranController::class, 'destroy'])->name('iuran.destroy');
Route::get('/iuran/search', [IuranController::class, 'search'])->name('iuran.search');
Route::get('/iuran/bayar/{id}', [IuranController::class, 'bayar'])->name('iuran.bayar');
Route::post('/iuran/bayar/{id}', [IuranController::class, 'proses_bayar'])->name('iuran.proses_bayar');

// Rute Galeri Publik
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/detail-galeri/{seo}', [GaleriController::class, 'detail'])->name('galeri.detail');

// Rute Khusus Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/users', function () {
        return "Halaman Kelola Data User Khusus Admin";
    })->name('admin.users');
    
    Route::resource('users', UserController::class);
    Route::resource('pembayaran', PembayaranController::class);
    Route::get('/galeri/create', [GaleriController::class, 'create'])->name('galeri.create');
    Route::post('/galeri', [GaleriController::class, 'store'])->name('galeri.store');
    Route::get('/galeri/{id}/edit', [GaleriController::class, 'edit'])->name('galeri.edit');
    Route::put('/galeri/{id}', [GaleriController::class, 'update'])->name('galeri.update');
    Route::delete('/galeri/{id}', [GaleriController::class, 'destroy'])->name('galeri.destroy');
});