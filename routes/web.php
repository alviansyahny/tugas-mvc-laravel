<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController; // Wajib dipanggil di atas

// Route halaman depan (tetap)
Route::get('/', function () {
    return view('frontend.index');
});

// Route admin sekarang diarahkan ke Controller
Route::get('/panel', [DashboardController::class, 'index']);