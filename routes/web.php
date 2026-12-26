<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebiturController;
use App\Http\Controllers\PengajuanKurController;
use App\Http\Controllers\SkimKurController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('debitur', DebiturController::class)->except(['create', 'show']);

    Route::get('/pengajuan', [PengajuanKurController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [PengajuanKurController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanKurController::class, 'store'])->name('pengajuan.store');

    Route::middleware('role:admin')->group(function () {
        Route::resource('skim-kur', SkimKurController::class)->except(['create', 'show']);
    });
});