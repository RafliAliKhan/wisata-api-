<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WisataController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FavoriteController;

// 🔁 Tes koneksi API
Route::get('/tes', function () {
    return response()->json(['message' => 'tes OK']);
});

// 🔐 Auth (tidak perlu token)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// 📸 Wisata: Lihat semua dan tambah (tanpa auth jika diinginkan)
Route::get('/wisata', [WisataController::class, 'index']);
Route::post('/wisata', [WisataController::class, 'store']); // Tambah wisata
Route::post('/wisata', [WisataController::class, 'store']);
Route::put('/wisata/{id}', [WisataController::class, 'update']);
Route::delete('/wisata/{id}', [WisataController::class, 'destroy']);

// 🔐 Semua endpoint berikut butuh token (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // 📌 Update dengan method spoofing (Flutter pakai _method: PUT)
    Route::post('/wisata/{id}', [WisataController::class, 'update']); // ✨ penting untuk update dari Flutter
    Route::get('/wisata/{id}', [WisataController::class, 'show']);

    // ❤️ Favorite fitur
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy']);

    // 🚪 Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
