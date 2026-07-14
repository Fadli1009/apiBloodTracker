<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GolonganDarahController;
use App\Http\Controllers\Api\LokasiDonorController;
use App\Http\Controllers\Api\NotifikasiController;
use App\Http\Controllers\Api\OrganizationController;
use App\Http\Controllers\Api\PermintaanDaruratController;
use App\Http\Controllers\Api\ResponDonorController;
use App\Http\Controllers\Api\RiwayatDonorController;
use App\Http\Controllers\Api\StokDarahController;
use App\Http\Controllers\Api\UserRoleController;
use App\Http\Controllers\Api\ValidasiLogController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/me', [AuthController::class, 'me']);

Route::middleware('auth:api')->group(function () {
    Route::apiResource('permintaan-darurat', PermintaanDaruratController::class);
    Route::apiResource('respon-donor', ResponDonorController::class);
    Route::get('riwayat-donor', [RiwayatDonorController::class, 'index']);
    Route::get('riwayat-donor/{riwayat_donor}', [RiwayatDonorController::class, 'show']);
    Route::apiResource('notifikasi', NotifikasiController::class)->only(['index', 'show', 'update']);

    Route::middleware('role:admin_master,petugas,admin_organization')->group(function () {
        Route::post('riwayat-donor', [RiwayatDonorController::class, 'store']);
        Route::post('validasi-log', [ValidasiLogController::class, 'store']);
    });

    Route::apiResource('lokasi-donor', LokasiDonorController::class);
    Route::apiResource('golongan-darah', GolonganDarahController::class)->only(['index', 'show']);
    Route::get('stok-darah/organization/{organizationId?}', [StokDarahController::class, 'showStockByOrganization']);
    Route::apiResource('stok-darah', StokDarahController::class)->only(['index', 'show']);
    Route::middleware('role:admin_master')->group(function () {
        Route::apiResource('organisasi', OrganizationController::class);
        Route::apiResource('golongan-darah', GolonganDarahController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('stok-darah', StokDarahController::class)->only(['store', 'update', 'destroy']);
        Route::get('validasi-log', [ValidasiLogController::class, 'index']);
        Route::get('validasi-log/{validasi_log}', [ValidasiLogController::class, 'show']);
        Route::put('users/{id}/role', [UserRoleController::class, 'update']);
        Route::put('update-status-organisasi/{id}', [OrganizationController::class, 'updateStatus']);
    });
});
