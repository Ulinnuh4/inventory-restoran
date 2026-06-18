<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\LaporanAnalisisController;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes(['register' => false]);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');

    Route::get('/bahan-baku', [BahanBakuController::class, 'index'])
        ->name('bahan-baku.index');

    Route::get('/stok-masuk', [StokMasukController::class, 'index'])
        ->name('stok-masuk.index');

    Route::get('/stok-keluar', [StokKeluarController::class, 'index'])
        ->name('stok-keluar.index');

    Route::get('/prediksi', [PrediksiController::class, 'index'])
        ->name('prediksi.index');

    Route::middleware('role:kapten')->group(function () {
        Route::get('/stok-masuk/create', [StokMasukController::class, 'create'])
            ->name('stok-masuk.create');

        Route::post('/stok-masuk', [StokMasukController::class, 'store'])
            ->name('stok-masuk.store');

        Route::delete('/stok-masuk/{stokMasuk}', [StokMasukController::class, 'destroy'])
            ->name('stok-masuk.destroy');

        Route::get('/stok-keluar/create', [StokKeluarController::class, 'create'])
            ->name('stok-keluar.create');

        Route::post('/stok-keluar', [StokKeluarController::class, 'store'])
            ->name('stok-keluar.store');

        Route::delete('/stok-keluar/{stokKeluar}', [StokKeluarController::class, 'destroy'])
            ->name('stok-keluar.destroy');
    });

    Route::middleware('role:manajer')->group(function () {
        Route::get('/bahan-baku/create', [BahanBakuController::class, 'create'])
            ->name('bahan-baku.create');

        Route::post('/bahan-baku', [BahanBakuController::class, 'store'])
            ->name('bahan-baku.store');

        Route::get('/bahan-baku/{bahanBaku}/edit', [BahanBakuController::class, 'edit'])
            ->name('bahan-baku.edit');

        Route::put('/bahan-baku/{bahanBaku}', [BahanBakuController::class, 'update'])
            ->name('bahan-baku.update');

        Route::delete('/bahan-baku/{bahanBaku}', [BahanBakuController::class, 'destroy'])
            ->name('bahan-baku.destroy');

        Route::resource('users', UserController::class)->except(['show']);

        Route::get('/laporan', [LaporanAnalisisController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/export-pdf', [LaporanAnalisisController::class, 'exportPdf'])
            ->name('laporan.export.pdf');

        Route::get('/laporan/export-excel', [LaporanAnalisisController::class, 'exportExcel'])
            ->name('laporan.export.excel');
    });
});