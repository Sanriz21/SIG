<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('beranda');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});


Route::get('/peta', function () {
    return view('peta');
});

Route::get('/faq', function () {
    return view('faq');
});

Route::get('/cari-terdekat', function () {
    return view('cari-terdekat');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/kelola', function () {
        return view('kelola');
    });
    Route::get('/call-center', function () {
        return view('call-center');
    });
});