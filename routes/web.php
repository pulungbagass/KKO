<?php

use App\Http\Controllers\AddEvent;
use App\Http\Controllers\AddAngota;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\Penerimaan;
use App\Http\Controllers\KategoriBar;
use App\Http\Controllers\Pendaftaran;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NavController;
use App\Http\Middleware\CheckAdminRole;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Galeri;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Status;
use App\Http\Controllers\Manajer;
use App\Http\Middleware\AdminSessionTimeout;
use App\Http\Middleware\RoleSPadminOnly;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Struktur modular dan terorganisir untuk routing aplikasi komunitas.
*/

// === AUTH ===
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'loginForm')->name('login');
    Route::post('/login', 'login');
    Route::get('/register', 'registerForm')->name('register');
    Route::post('/register', 'register');
    Route::post('/logout', 'logout')->name('logout');
});

// === NAVIGASI UTAMA ===




// === FORMULIR PENDAFTARAN MAGANG ===
Route::controller(Pendaftaran::class)->group(function () {
    Route::get('/formulir/pendaftaran', 'formulir')->name('pendaftaran.formulir');
    Route::post('/formulir/pendaftaran', 'store')->name('pendaftaran.store');
});

// === FORMULIR ANGGOTA KKO ===
Route::middleware('auth')->group(function () {
    Route::get('/formulir/angota', [AddAngota::class, 'index'])->name('addangota.form');
    Route::post('/formulir/angota/store', [AddAngota::class, 'store'])->name('addAngota');
});

// === EVENT PUBLIK ===
Route::controller(AddEvent::class)->group(function () {
    Route::get('/event/berlangsung', 'berlangsung')->name('event.berlangsung');
    Route::get('/event/akan-datang', 'akanDatang')->name('event.akanDatang');
    Route::get('/event/sudah-selesai', 'sudahSelesai')->name('event.sudahSelesai');
});
Route::controller(Status::class)->group(function () {
    Route::get('/cek-status',  'form')->name('status.form');
    Route::post('/cek-status',  'check')->name('status.check');
});

// === PROFILE ===
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});



// === DASHBOARD ADMIN ===
Route::middleware(['auth', AdminSessionTimeout::class, CheckAdminRole::class])->group(function () {

    // Dashboard
    Route::get('/admin', [Dashboard::class, 'index'])->name('dashboard');

    // Data Pendaftar
    Route::prefix('pendaftar')->group(function () {
        Route::get('/data', [Pendaftaran::class, 'viewMagang'])->name('data');
        Route::get('/{id}', [Pendaftaran::class, 'detail'])->name('pendaftar.detail');
        Route::delete('/{id}', [Pendaftaran::class, 'destroy'])->name('pendaftar.delete');
    });

    // Data Event
    Route::prefix('admin')->group(function () {
        Route::get('/addevent', [AddEvent::class, 'index'])->name('addevent.form');
        Route::post('/addevent', [AddEvent::class, 'store'])->name('addevent');
    });

    Route::prefix('events')->group(function () {
        Route::get('/{id}', [AddEvent::class, 'detail'])->name('events.detail');
        Route::put('/{id}/update', [AddEvent::class, 'update'])->name('events.update');
        Route::delete('/{id}', [AddEvent::class, 'destroy'])->name('events.destroy');
    });

    Route::get('/data/event', [AddEvent::class, 'viewEvent'])->name('data.event');

    // Data Anggota KKO
    Route::prefix('kko')->group(function () {
        Route::get('/{id}', [AddAngota::class, 'detail'])->name('kko.detail');
        Route::delete('/{id}', [AddAngota::class, 'destroy'])->name('kko.destroy');
    });

    // Data Anggota KKO
    Route::get('/data/kko', [AddAngota::class, 'viewKKOdata'])->name('data.kko');

    // Penerimaan KKO & Magang
    Route::patch('/kko/status/{id}/{status}', [AddAngota::class, 'updateStatus'])->name('kko.status');
    Route::patch('/pendaftar/status/{id}/{status}', [Penerimaan::class, 'updateStatusMagang'])->name('pendaftar.status');

    Route::get('/data/penerimaan/kko', [Penerimaan::class, 'viewKKOpenerimaan'])->name('penerimaan.kko');
    Route::get('/data/penerimaan/magang', [Penerimaan::class, 'viewMagangpenerimaan'])->name('penerimaan.magang');

    // Galeri
    Route::prefix('galeri')->group(function () {
        Route::get('/data', [Galeri::class, 'data'])->name('galeri.data');
        Route::get('/create', [Galeri::class, 'create'])->name('galeri.create');
        Route::post('/', [Galeri::class, 'store'])->name('galeri.store');
        Route::get('/{id}', [Galeri::class, 'show'])->name('galeri.show');
        Route::put('/{id}', [Galeri::class, 'update'])->name('galeri.update');
        Route::delete('/{id}', [Galeri::class, 'destroy'])->name('galeri.destroy');
        Route::delete('/gambar/{id}', [Galeri::class, 'hapusGambar'])->name('galeri.hapus');
    });


    
});


Route::prefix('manager')->middleware(['auth', AdminSessionTimeout::class, RoleSPadminOnly::class])->group(function () {
    // Management
    Route::prefix('manager')->group(function () {
        Route::get('/', [Manajer::class, 'index'])->name('manager.index');
        Route::get('/user', [Manajer::class, 'user'])->name('manager.user');
        Route::delete('/user/{id}', [Manajer::class, 'destroy'])->name('user.delete');
        Route::get('/user/detail/{id}', [Manajer::class, 'detail'])->name('user.detail');
        Route::patch('/user/update-role/{id}', [Manajer::class, 'updateRole'])->name('user.updateRole');
        Route::delete('/log/clear', [Manajer::class, 'clear'])->name('log.clear');
    });
});



Route::controller(NavController::class)->group(function () {
    Route::get('/', 'index')->name('nav.index');
    Route::get('/acara', 'acara')->name('nav.acara');
    Route::get('/acara/{id}', 'detail_acara')->name('nav.acara.detail');
    Route::get('/galeri', 'galeri')->name('nav.galeri');
    Route::get('/profile_KKO', 'profileKKO')->name('nav.profileKKO');
    Route::get('/download', 'download')->name('nav.download');
    Route::get('/download/legalitas', 'legalitas')->name('nav.legalitas');
    Route::get('/arkas', 'arkas')->name('nav.arkas');
    Route::get('/kontak', 'kontak')->name('nav.kontak');
    Route::get('/formulir', 'formulir')->middleware('auth')->name('nav.formulir');
});

// === KATEGORI GALERI ===
Route::controller(KategoriBar::class)->group(function () {
    Route::get('/kategori/{kategori}', 'showKategori')->name('kategori.show');
});
