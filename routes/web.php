<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiodataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('biodata.index');
});

// Modul Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Modul Biodata — seluruh rute dilindungi middleware auth
Route::middleware('auth')->group(function () {
    Route::resource('biodata', BiodataController::class)
        ->parameters(['biodata' => 'biodata']);
});
