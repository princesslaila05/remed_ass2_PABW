<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LokasiSensorController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login'); 
});

// Dashboard berbeda untuk Admin & User
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role == 'admin') {
            return view('dashboard.admin'); 
        } else {
            return view('dashboard.user'); 
        }
    })->name('dashboard');
});

// Profile (login required)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ADMIN ONLY - Lokasi Sensor
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/lokasi-sensor', [LokasiSensorController::class, 'index'])->name('lokasi-sensor.index');
    Route::post('/lokasi-sensor', [LokasiSensorController::class, 'store'])->name('lokasi-sensor.store');
    Route::get('/lokasi-sensor/{id}/edit', [LokasiSensorController::class, 'edit'])->name('lokasi-sensor.edit');
    Route::put('/lokasi-sensor/{id}', [LokasiSensorController::class, 'update'])->name('lokasi-sensor.update');
    Route::delete('/lokasi-sensor/{id}', [LokasiSensorController::class, 'destroy'])->name('lokasi-sensor.destroy');
});

// ADMIN & USER - Laporan
Route::middleware(['auth'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{id}/edit', [LaporanController::class, 'edit'])->name('laporan.edit');
    Route::post('/laporan/{id}', [LaporanController::class, 'update'])->name('laporan.update');
    Route::delete('/laporan/{id}', [LaporanController::class, 'destroy'])->name('laporan.destroy');
});

require __DIR__.'/auth.php';