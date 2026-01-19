<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route untuk guest (belum login)
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Route yang memerlukan authentication (sudah login)
Route::middleware(['auth.check'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/jadwal', [AuthController::class, 'jadwal'])->name('jadwal');
    Route::get('/driver-online', [AuthController::class, 'driverOnline'])->name('driver-online');
    Route::get('/paket-offroad', [AuthController::class, 'paketOffroad'])->name('paket-offroad');
    Route::get('/data-driver', [AuthController::class, 'dataDriver'])->name('data-driver');
    Route::get('/orderan-masuk', [AuthController::class, 'orderanMasuk'])->name('orderan-masuk');
    Route::get('/pengaturan', [AuthController::class, 'pengaturan'])->name('pengaturan');
    
    // Pengaturan routes
    Route::post('/pengaturan/profile', [AuthController::class, 'updateProfile'])->name('pengaturan.profile');
    Route::post('/pengaturan/avatar', [AuthController::class, 'uploadAvatar'])->name('pengaturan.avatar');
    Route::delete('/pengaturan/avatar', [AuthController::class, 'deleteAvatar'])->name('pengaturan.avatar.delete');
    Route::post('/pengaturan/password', [AuthController::class, 'updatePassword'])->name('pengaturan.password');
    
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('change-password.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
