<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\UnitKerjaController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman utama
// - Admin   : langsung ke dashboard inventaris
// - Staf    : tetap di sini (sesi aktif, menunggu modul staf PBI-13 / PBI-21)
// - Tamu    : ke halaman login
// Penting: staf TIDAK di-redirect ke /login agar tidak terjebak loop
//          dengan middleware 'guest' yang mengirim pengguna terautentikasi kembali ke '/'
Route::get('/', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    // Staf terautentikasi atau tamu: tampilkan welcome view bawaan Laravel
    // yang sudah tersedia di proyek (resources/views/welcome.blade.php)
    return view('welcome');
})->name('home');

// Autentikasi Pengguna (PBI-03)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman Admin (Proteksi PBI-04: hanya pengguna terautentikasi dengan peran admin)
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Inventaris
    Route::view('/dashboard', 'admin.dashboard')
        ->name('admin.dashboard');

    // Katalog Inventaris
    Route::view('/katalog', 'admin.katalog')
        ->name('admin.katalog');

    // Manajemen Unit Kerja (PBI-07)
    Route::resource('unit-kerja', UnitKerjaController::class)
        ->except(['show'])
        ->parameters(['unit-kerja' => 'unitKerja'])
        ->names('admin.unit-kerja');

    // Manajemen Kategori Barang (PBI-08)
    Route::resource('kategori', KategoriController::class)
        ->except(['show'])
        ->parameters(['kategori' => 'kategori'])
        ->names('admin.kategori');
});
