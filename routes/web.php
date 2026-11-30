
<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\UnitKerjaController;
use App\Http\Controllers\Admin\LaporanKerusakanController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Staf\ScanQrController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('welcome');
})->name('home');

// Autentikasi Pengguna
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman Admin
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Inventaris
    Route::view('/dashboard', 'admin.dashboard')
        ->name('admin.dashboard');

    // Katalog Inventaris
    Route::view('/katalog', 'admin.katalog')
        ->name('admin.katalog');

    // Manajemen Unit Kerja
    Route::resource('unit-kerja', UnitKerjaController::class)
        ->except(['show'])
        ->parameters(['unit-kerja' => 'unitKerja'])
        ->names('admin.unit-kerja');

    // Manajemen Kategori Barang
    Route::resource('kategori', KategoriController::class)
        ->except(['show'])
        ->parameters(['kategori' => 'kategori'])
        ->names('admin.kategori');

    // Laporan Kerusakan Inventaris
    Route::get('/laporan-kerusakan', [LaporanKerusakanController::class, 'index'])
        ->name('admin.laporan-kerusakan');
});

// Halaman Staf
Route::prefix('staf')->middleware(['auth', 'role:staf'])->group(function () {

    // Barang Saya
    Route::view('/barang-saya', 'staf.barang-saya')
        ->name('staf.barang-saya');

    // Scan QR Code
    Route::get('/scan-qr', [ScanQrController::class, 'index'])
        ->name('staf.scan-qr');

    Route::post('/scan-qr', [ScanQrController::class, 'search'])
        ->name('staf.scan-qr.search');
});
