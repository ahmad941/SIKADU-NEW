<?php

use App\Http\Controllers\ActionController;
use App\Http\Controllers\ActionMasterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CounselingController;
use App\Http\Controllers\CounselingMasterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InterpretationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\WeighingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:administrator'])->group(function () {
    Route::resource('/users', UserController::class)->except(['show']);
    Route::resource('/master-penyuluhan', CounselingMasterController::class)->except(['show']);
    Route::resource('/master-tindakan', ActionMasterController::class)->except(['show']);
});

Route::middleware(['auth', 'role:administrator,kader'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('/klien', ClientController::class);

    Route::get('/pendaftaran', [VisitController::class, 'index'])->name('pendaftaran.index');
    Route::post('/pendaftaran', [VisitController::class, 'store'])->name('pendaftaran.store');
    Route::delete('/pendaftaran/{visit}', [VisitController::class, 'destroy'])->name('pendaftaran.destroy');

    Route::get('/penimbangan', [WeighingController::class, 'index'])->name('penimbangan.index');
    Route::get('/penimbangan/{visit}', [WeighingController::class, 'edit'])->name('penimbangan.edit');
    Route::put('/penimbangan/{visit}', [WeighingController::class, 'update'])->name('penimbangan.update');

    Route::get('/interpretasi', [InterpretationController::class, 'index'])->name('interpretasi.index');
    Route::get('/interpretasi/{visit}/kms', [InterpretationController::class, 'kms'])->name('interpretasi.kms');

    Route::get('/penyuluhan', [CounselingController::class, 'index'])->name('penyuluhan.index');
    Route::get('/penyuluhan/{visit}', [CounselingController::class, 'edit'])->name('penyuluhan.edit');
    Route::put('/penyuluhan/{visit}', [CounselingController::class, 'update'])->name('penyuluhan.update');

    Route::get('/tindakan', [ActionController::class, 'index'])->name('tindakan.index');
    Route::get('/tindakan/{visit}', [ActionController::class, 'edit'])->name('tindakan.edit');
    Route::put('/tindakan/{visit}', [ActionController::class, 'update'])->name('tindakan.update');

    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/bulanan/{visit}', [ReportController::class, 'printMonthly'])->name('laporan.bulanan');
    Route::get('/laporan/tahunan', [ReportController::class, 'printAnnual'])->name('laporan.tahunan');
});
