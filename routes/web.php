<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukKerajinanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukKerajinanController::class, 'home'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/produk/export-pdf', [ProdukKerajinanController::class, 'exportPdf'])->name('produk.pdf');
    Route::resource('produk', ProdukKerajinanController::class);
});