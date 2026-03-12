<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/barang', [BarangController::class, 'index']);

Route::get('/barang/create', [BarangController::class, 'create']);

Route::post('/barang', [BarangController::class, 'store']);
// Menampilkan halaman form edit
Route::get('/barang/{id}/edit', [BarangController::class, 'edit']);
// Memproses pembaruan data (Update)
Route::put('/barang/{id}', [BarangController::class, 'update']);
// Memproses penghapusan data (Delete)
Route::delete('/barang/{id}', [BarangController::class, 'destroy']);