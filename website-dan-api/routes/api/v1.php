<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BerandaController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\PembayaranController;
use App\Http\Controllers\Api\V1\TipeController;
use App\Http\Controllers\Api\V1\UnitController;
use App\Http\Controllers\Api\V1\VerifikasiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);

    Route::post('/login', [AuthController::class, 'login']);

    Route::post('/pembayaran', [PembayaranController::class, 'update']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/verifikasi', [VerifikasiController::class, 'store']);

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/user', [AuthController::class, 'show']);

        Route::get('/beranda', BerandaController::class);

        Route::get('/tipe/{tipe}', [TipeController::class, 'show']);

        Route::get('/unit/{unit}', [UnitController::class, 'show']);

        Route::post('/unit/{unit}/booking', [BookingController::class, 'store']);

        Route::get('/booking', [BookingController::class, 'index']);

        Route::get('/booking/{booking}', [BookingController::class, 'show']);

        Route::post('/booking/{booking}/pembayaran', [PembayaranController::class, 'store']);

        Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show']);

    });

});
