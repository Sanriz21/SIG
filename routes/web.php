<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route login & logout (tidak perlu auth)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua route berikut wajib login
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('beranda');
    })->name('beranda');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/peta', function () {
        return view('peta');
    });

    Route::get('/faq', function () {
        return view('faq');
    });

    Route::get('/cari-terdekat', function () {
        return view('cari-terdekat');
    });

    Route::get('/kelola', function () {
        return view('kelola');
    });

    Route::get('/call-center', function () {
        return view('call-center');
    });
});