<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogScanController;
use App\Http\Controllers\JenisTiketController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');

// Public routes for jenis tiket
Route::get('/jenis-tiket', [JenisTiketController::class, 'index']);

// Protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    // Dashboard routes
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/recent-tickets', [DashboardController::class, 'recentTickets']);
    
    // Tiket routes
    Route::apiResource('tiket', TiketController::class);
    Route::get('/tiket/{id}/print', [TiketController::class, 'getPrintData']);
    
    // Scan routes
    Route::post('/scan/keluar', [ScanController::class, 'scanKeluar']);
    Route::get('/scan/validate/{kode}', [ScanController::class, 'validateTiket']);
    
    // Laporan routes
    Route::get('/laporan/pendapatan', [LaporanController::class, 'pendapatan']);
    Route::get('/laporan/chart-data', [LaporanController::class, 'chartData']);
    Route::get('/laporan/export', [LaporanController::class, 'export']);
    
    // Log scan routes
    Route::apiResource('log-scan', LogScanController::class);
});

// Role-based middleware routes
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // Admin specific routes can be added here
    Route::get('/admin/stats', [DashboardController::class, 'adminStats']);
});