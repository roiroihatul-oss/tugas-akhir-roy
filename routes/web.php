<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MateriController;

Route::get('/', function () { 
    return view('home'); 
})->name('home');

Route::get('/materi', function () {
    return view('materi');
})->name('materi');

Route::get('/kuis', function () { 
    return view('kuis'); 
})->name('kuis');

Route::get('/materi', [MateriController::class, 'showAksara'])->name('materi');

Route::get('/kuis', function () { 
    return "Halaman Kuis"; 
})->name('kuis');

Route::get('/kuis', [MateriController::class, 'showKuis'])->name('kuis');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Jalur Proteksi Admin (Harus Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});