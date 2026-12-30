<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Login (Guest)
Route::middleware(['guest', 'prevent-back'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Protected Admin Routes (dengan PreventBackHistory agar Logout 100% aman)
Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Utama / Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ==================== 10 DATA MASTER ====================
    Route::prefix('master')->name('master.')->group(function () {
        // 1. Bioskop
        Route::get('/bioskop', [MasterController::class, 'bioskopIndex'])->name('bioskop.index');
        Route::post('/bioskop', [MasterController::class, 'bioskopStore'])->name('bioskop.store');
        Route::put('/bioskop/{bioskop}', [MasterController::class, 'bioskopUpdate'])->name('bioskop.update');
        Route::delete('/bioskop/{bioskop}', [MasterController::class, 'bioskopDestroy'])->name('bioskop.destroy');

        // 2. Genre
        Route::get('/genre', [MasterController::class, 'genreIndex'])->name('genre.index');
        Route::post('/genre', [MasterController::class, 'genreStore'])->name('genre.store');
        Route::put('/genre/{genre}', [MasterController::class, 'genreUpdate'])->name('genre.update');
        Route::delete('/genre/{genre}', [MasterController::class, 'genreDestroy'])->name('genre.destroy');

        // 3. Studio
        Route::get('/studio', [MasterController::class, 'studioIndex'])->name('studio.index');
        Route::post('/studio', [MasterController::class, 'studioStore'])->name('studio.store');
        Route::put('/studio/{studio}', [MasterController::class, 'studioUpdate'])->name('studio.update');
        Route::delete('/studio/{studio}', [MasterController::class, 'studioDestroy'])->name('studio.destroy');

        // 4. Kursi (+ Generate Otomatis)
        Route::get('/kursi', [MasterController::class, 'kursiIndex'])->name('kursi.index');
        Route::post('/kursi', [MasterController::class, 'kursiStore'])->name('kursi.store');
        Route::post('/kursi/generate', [MasterController::class, 'kursiGenerate'])->name('kursi.generate');
        Route::put('/kursi/{kursi}', [MasterController::class, 'kursiUpdate'])->name('kursi.update');
        Route::delete('/kursi/{kursi}', [MasterController::class, 'kursiDestroy'])->name('kursi.destroy');

        // 5. Film
        Route::get('/film', [MasterController::class, 'filmIndex'])->name('film.index');
        Route::post('/film', [MasterController::class, 'filmStore'])->name('film.store');
        Route::put('/film/{film}', [MasterController::class, 'filmUpdate'])->name('film.update');
        Route::delete('/film/{film}', [MasterController::class, 'filmDestroy'])->name('film.destroy');

        // 6. Harga Tiket
        Route::get('/harga', [MasterController::class, 'hargaIndex'])->name('harga.index');
        Route::post('/harga', [MasterController::class, 'hargaStore'])->name('harga.store');
        Route::put('/harga/{harga}', [MasterController::class, 'hargaUpdate'])->name('harga.update');
        Route::delete('/harga/{harga}', [MasterController::class, 'hargaDestroy'])->name('harga.destroy');

        // 7. Jadwal Tayang
        Route::get('/jadwal', [MasterController::class, 'jadwalIndex'])->name('jadwal.index');
        Route::post('/jadwal', [MasterController::class, 'jadwalStore'])->name('jadwal.store');
        Route::put('/jadwal/{jadwal}', [MasterController::class, 'jadwalUpdate'])->name('jadwal.update');
        Route::delete('/jadwal/{jadwal}', [MasterController::class, 'jadwalDestroy'])->name('jadwal.destroy');

        // 8. Metode Pembayaran
        Route::get('/metode', [MasterController::class, 'metodeIndex'])->name('metode.index');
        Route::post('/metode', [MasterController::class, 'metodeStore'])->name('metode.store');
        Route::put('/metode/{metode}', [MasterController::class, 'metodeUpdate'])->name('metode.update');
        Route::delete('/metode/{metode}', [MasterController::class, 'metodeDestroy'])->name('metode.destroy');

        // 9. Promo
        Route::get('/promo', [MasterController::class, 'promoIndex'])->name('promo.index');
        Route::post('/promo', [MasterController::class, 'promoStore'])->name('promo.store');
        Route::put('/promo/{promo}', [MasterController::class, 'promoUpdate'])->name('promo.update');
        Route::delete('/promo/{promo}', [MasterController::class, 'promoDestroy'])->name('promo.destroy');

        // 10. User
        Route::get('/user', [MasterController::class, 'userIndex'])->name('user.index');
        Route::post('/user', [MasterController::class, 'userStore'])->name('user.store');
        Route::put('/user/{user}', [MasterController::class, 'userUpdate'])->name('user.update');
        Route::delete('/user/{user}', [MasterController::class, 'userDestroy'])->name('user.destroy');

        // 11. F&B / Concession
        Route::get('/fnb', [MasterController::class, 'fnbIndex'])->name('fnb.index');
        Route::post('/fnb', [MasterController::class, 'fnbStore'])->name('fnb.store');
        Route::put('/fnb/{fnb}', [MasterController::class, 'fnbUpdate'])->name('fnb.update');
        Route::delete('/fnb/{fnb}', [MasterController::class, 'fnbDestroy'])->name('fnb.destroy');
    });

    // ==================== DATA TRANSAKSI ====================
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', [TransaksiController::class, 'index'])->name('index');
        Route::get('/booking-reguler', [TransaksiController::class, 'createReguler'])->name('reguler');
        Route::get('/booking-vip', [TransaksiController::class, 'createVip'])->name('vip');
        Route::get('/jadwal/{jadwal}/kursi', [TransaksiController::class, 'kursiByJadwal'])->name('jadwal.kursi');
        Route::post('/', [TransaksiController::class, 'store'])->name('store');
        Route::put('/{transaksi}', [TransaksiController::class, 'update'])->name('update');
        Route::delete('/{transaksi}', [TransaksiController::class, 'destroy'])->name('destroy');
        Route::get('/{transaksi}/struk', [TransaksiController::class, 'struk'])->name('struk');
    });

    // ==================== DATA LAPORAN ====================
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});