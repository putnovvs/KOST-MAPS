<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\KosController;

// 1. GUEST & REDIRECT UTAMA (SELALU KE LOGIN)
Route::get('/', function () {
    if (Auth::check()) {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
    return redirect()->route('login');
});

// 2. AUTH GUEST (LOGIN & REGISTER)
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/login', [KosController::class, 'storeLogin'])->name('login.post');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    Route::post('/register', [KosController::class, 'storeRegister'])->name('register.post');
});

// 3. LOGOUT
Route::post('/logout', [KosController::class, 'logout'])->name('logout');

// 4. PROFIL & PASSWORD (BERLAKU ALL ROLE)
Route::middleware(['auth'])->group(function () {
    Route::put('/profil/update', [KosController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [KosController::class, 'updatePassword'])->name('password.update');
});

// 5. PORTAL MAHASISWA
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/dashboard-mahasiswa', [KosController::class, 'dashboardMahasiswa'])->name('mahasiswa.dashboard');
    Route::get('/cari-kost', [KosController::class, 'cariMahasiswa'])->name('mahasiswa.cari');
    Route::get('/favorit', [KosController::class, 'favoritMahasiswa'])->name('mahasiswa.favorit');
    Route::get('/profil', [KosController::class, 'profilMahasiswa'])->name('mahasiswa.profil');
    Route::get('/kos/{id}', [KosController::class, 'show'])->name('kos.detail');
});

// 6. PORTAL PEMILIK KOST
Route::middleware(['auth', 'role:pemilik'])->group(function () {
    Route::get('/pemilik', [KosController::class, 'dashboardPemilik'])->name('pemilik.dashboard');
    Route::get('/pemilik/data-kost', [KosController::class, 'dataKostPemilik'])->name('pemilik.datakost');
    Route::get('/pemilik/detail/{id}', [KosController::class, 'detailPemilik'])->name('pemilik.detail');
    Route::get('/pemilik/tambah', [KosController::class, 'formTambahKos'])->name('pemilik.tambah');
    Route::post('/pemilik/store', [KosController::class, 'storeKos'])->name('pemilik.store');
    Route::get('/pemilik/store', function () {
        return redirect()->route('pemilik.tambah');
    });

    // Edit, Update, Delete, & Toggle Status Kamar 1-Klik
    Route::get('/pemilik/edit/{id}', [KosController::class, 'editKos'])->name('pemilik.edit');
    Route::put('/pemilik/update/{id}', [KosController::class, 'updateKos'])->name('pemilik.update');
    Route::delete('/pemilik/delete/{id}', [KosController::class, 'destroyKos'])->name('pemilik.destroy');
    Route::patch('/pemilik/toggle-status/{id}', [KosController::class, 'toggleStatusKamar'])->name('pemilik.toggleStatus');

    Route::get('/pemilik/pengajuan', [KosController::class, 'pengajuanPemilik'])->name('pemilik.pengajuan');
    Route::get('/pemilik/profil', [KosController::class, 'profilPemilik'])->name('pemilik.profil');
});

// 7. PORTAL ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [KosController::class, 'dashboardAdmin'])->name('admin.dashboard');
    Route::get('/admin/persetujuan', [KosController::class, 'persetujuanAdmin'])->name('admin.persetujuan');
    Route::get('/admin/verifikasi/{id}/{status}', [KosController::class, 'verifikasiKos'])->name('admin.verifikasi');
    Route::get('/admin/data-pengguna', [KosController::class, 'dataPenggunaAdmin'])->name('admin.datapengguna');
    Route::get('/admin/laporan', [KosController::class, 'laporanAdmin'])->name('admin.laporan');
    Route::get('/admin/pengaturan', [KosController::class, 'pengaturanAdmin'])->name('admin.pengaturan');
});