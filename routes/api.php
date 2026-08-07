<?php

use App\Http\Controllers\HidranController;
use Illuminate\Support\Facades\Route;

Route::get('/hidran-terdekat', [HidranController::class, 'terdekat']);
Route::apiResource('hidran', HidranController::class);