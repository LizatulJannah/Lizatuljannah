<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);      // GET semua data
Route::post('/mahasiswa', [MahasiswaController::class, 'store']);     // POST tambah data
Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show']);  // GET satu data
Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']); // PUT update data
Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy']); // DELETE hapus data
