<?php

use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanKerusakanController;
use App\Http\Controllers\Admin\LaporanPenemuanController;
use App\Http\Controllers\Admin\MutasiBarangController;
use App\Http\Controllers\Admin\NotifikasiController as AdminNotifikasiController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\StafController;
use App\Http\Controllers\Admin\UnitKerjaController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Publik\InformasiBarangPublikController;
use App\Http\Controllers\Staf\BarangController as StafBarangController;
use App\Http\Controllers\Staf\DashboardController as StafDashboardController;
use App\Http\Controllers\Staf\LaporanKerusakanController as StafLaporanKerusakanController;
use App\Http\Controllers\Staf\LaporanPenemuanController as StafLaporanPenemuanController;
use App\Http\Controllers\Staf\NotifikasiController as StafNotifikasiController;
use App\Http\Controllers\Staf\ScanQrController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('staf.scan-qr');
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

// Halaman Publik Pindai / Cari Barang QR (Tanpa Login)
Route::get('/scan', [
    InformasiBarangPublikController::class,
    'showScanPage',
])->name('publik.scan');

Route::post('/scan', [
    InformasiBarangPublikController::class,
    'searchScan',
])
    ->middleware('throttle:20,1')
    ->name('publik.scan.search');

// Informasi Barang Publik melalui QR Code
Route::get('/qr/{qr_token}', [
    InformasiBarangPublikController::class,
    'show',
])->name('publik.barang.show');

// Pengiriman Laporan Penemuan Publik
Route::post('/qr/{qr_token}/laporan-penemuan', [
    InformasiBarangPublikController::class,
    'storeLaporanPenemuan',
])
    ->middleware('throttle:5,1')
    ->name('publik.barang.laporan-penemuan');

// Halaman Sukses Laporan Penemuan
Route::get('/qr/{qr_token}/laporan-penemuan/{laporan_id}/sukses', [
    InformasiBarangPublikController::class,
    'showLaporanPenemuanSukses',
])->name('publik.barang.laporan-penemuan-sukses');

// Pengiriman Laporan Kerusakan Publik
Route::post('/qr/{qr_token}/laporan-kerusakan', [
    InformasiBarangPublikController::class,
    'storeLaporanKerusakan',
])
    ->middleware('throttle:5,1')
    ->name('publik.barang.laporan-kerusakan');

// Halaman Sukses Laporan Kerusakan
Route::get('/qr/{qr_token}/laporan-kerusakan/{laporan_id}/sukses', [
    InformasiBarangPublikController::class,
    'showLaporanSukses',
])->name('publik.barang.laporan-sukses');

// Halaman Admin
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Inventaris
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

        // Edit Profil
Route::get('/profil', [AuthController::class, 'editProfile'])
    ->name('admin.profil.edit');

Route::put('/profil', [AuthController::class, 'updateProfile'])
    ->name('admin.profil.update');

    // Katalog Inventaris
    Route::get('/katalog', [BarangController::class, 'index'])
        ->name('admin.katalog');

    // QR Code Barang
    Route::get('/barang/{barang}/qr', [QrCodeController::class, 'show'])
        ->name('admin.barang.qr');

    // Tambah Barang
    Route::get('/barang/create', [BarangController::class, 'create'])
        ->name('admin.barang.create');

    Route::post('/barang', [BarangController::class, 'store'])
        ->name('admin.barang.store');

    // Edit Barang
    Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])
        ->name('admin.barang.edit');

    Route::put('/barang/{barang}', [BarangController::class, 'update'])
        ->name('admin.barang.update');

    // Hapus Barang
    Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])
        ->name('admin.barang.destroy');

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

    // Manajemen Akun Staf
    Route::resource('staf', StafController::class)
        ->except(['show'])
        ->parameters(['staf' => 'staf'])
        ->names('admin.staf');

    // Mutasi Barang antar-Unit Kerja
    Route::get('/mutasi-barang', [MutasiBarangController::class, 'index'])
        ->name('admin.mutasi-barang.index');
    Route::get('/mutasi-barang/create', [MutasiBarangController::class, 'create'])
        ->name('admin.mutasi-barang.create');
    Route::post('/mutasi-barang', [MutasiBarangController::class, 'store'])
        ->name('admin.mutasi-barang.store');

    // Laporan Penemuan Barang
    Route::get('/laporan-penemuan', [LaporanPenemuanController::class, 'index'])
        ->name('admin.laporan-penemuan');
    Route::get('/laporan-penemuan/{laporanPenemuan}', [LaporanPenemuanController::class, 'show'])
        ->name('admin.laporan-penemuan.show');
    Route::patch('/laporan-penemuan/{laporanPenemuan}/status', [LaporanPenemuanController::class, 'updateStatus'])
        ->name('admin.laporan-penemuan.status');

    // Laporan Kerusakan Inventaris
    Route::get('/laporan-kerusakan', [LaporanKerusakanController::class, 'index'])
        ->name('admin.laporan-kerusakan');
    Route::get('/laporan-kerusakan/{laporanKerusakan}', [LaporanKerusakanController::class, 'show'])
        ->name('admin.laporan-kerusakan.show');
    Route::patch('/laporan-kerusakan/{laporanKerusakan}/status', [LaporanKerusakanController::class, 'updateStatus'])
        ->name('admin.laporan-kerusakan.status');

    // Notifikasi Admin
    Route::get('/notifikasi', [AdminNotifikasiController::class, 'index'])
        ->name('admin.notifikasi.index');
    Route::post('/notifikasi/baca-semua', [AdminNotifikasiController::class, 'markAllAsRead'])
        ->name('admin.notifikasi.read-all');
    Route::post('/notifikasi/{notification}/baca', [AdminNotifikasiController::class, 'markAsRead'])
        ->name('admin.notifikasi.read');
});

// Halaman Staf
Route::prefix('staf')->middleware(['auth', 'role:staf'])->group(function () {

    // Dashboard Staf
    Route::get('/dashboard', [StafDashboardController::class, 'index'])
        ->name('staf.dashboard');

    // Detail Barang dari QR Code (Internal Staf)
    Route::get('/barang/{token}', [StafBarangController::class, 'show'])
        ->name('barang.qr.show');

    // Daftar Seluruh Inventaris (Read-Only - UC-11)
    Route::get('/inventaris', [StafBarangController::class, 'katalog'])
        ->name('staf.inventaris.index');

    // Barang Saya
    Route::get('/barang-saya', [StafBarangController::class, 'index'])
        ->name('staf.barang-saya');

    // Unduh QR Code Barang Tanggung Jawab Staf
    Route::get('/barang/{barang}/qr', [StafBarangController::class, 'downloadQr'])
        ->name('staf.barang.qr');

    // Scan QR Code
    Route::get('/scan-qr', [ScanQrController::class, 'index'])
        ->name('staf.scan-qr');

    // Pencarian Barang melalui Hasil Scan QR
    Route::post('/scan-qr', [ScanQrController::class, 'search'])
        ->name('staf.scan-qr.search');

    // Riwayat Laporan Penemuan Barang Tanggung Jawab / Unit Kerja Staf
    Route::get('/laporan-penemuan', [StafLaporanPenemuanController::class, 'index'])
        ->name('staf.laporan-penemuan');
    Route::get('/laporan-penemuan/{laporanPenemuan}', [StafLaporanPenemuanController::class, 'show'])
        ->name('staf.laporan-penemuan.show');
    Route::patch('/laporan-penemuan/{laporanPenemuan}/status', [StafLaporanPenemuanController::class, 'updateStatus'])
        ->name('staf.laporan-penemuan.status');

    // Riwayat Laporan Kerusakan Barang Tanggung Jawab / Unit Kerja Staf
    Route::get('/laporan-kerusakan', [StafLaporanKerusakanController::class, 'index'])
        ->name('staf.laporan-kerusakan');
    Route::get('/laporan-kerusakan/{laporanKerusakan}', [StafLaporanKerusakanController::class, 'show'])
        ->name('staf.laporan-kerusakan.show');
    Route::patch('/laporan-kerusakan/{laporanKerusakan}/status', [StafLaporanKerusakanController::class, 'updateStatus'])
        ->name('staf.laporan-kerusakan.status');

    // Notifikasi Staf
    Route::get('/notifikasi', [StafNotifikasiController::class, 'index'])
        ->name('staf.notifikasi.index');
    Route::post('/notifikasi/baca-semua', [StafNotifikasiController::class, 'markAllAsRead'])
        ->name('staf.notifikasi.read-all');
    Route::post('/notifikasi/{notification}/baca', [StafNotifikasiController::class, 'markAsRead'])
        ->name('staf.notifikasi.read');

    // Edit Profil Staf
    Route::get('/profil', [AuthController::class, 'editProfile'])
        ->name('staf.profil.edit');

    Route::put('/profil', [AuthController::class, 'updateProfile'])
        ->name('staf.profil.update');
});
