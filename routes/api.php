<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\PaymentController;
// Webhook Midtrans (tidak perlu login)

// ═══════════════════════════════════════════
//  PUBLIC ROUTES (tidak perlu login)
// ═══════════════════════════════════════════
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Film - baca saja (public)
Route::get('/films',      [FilmController::class, 'index']);
Route::get('/films/{id}', [FilmController::class, 'show']);

// Cek tiket by kode (untuk scan)
Route::get('/tickets/{code}', [BookingController::class, 'checkByCode']);

// Reviews - baca saja (public)
Route::get('/films/{id}/reviews', [ReviewController::class, 'index']);
Route::post('/payment/notification', [PaymentController::class, 'notification']);

// ═══════════════════════════════════════════
//  USER ROUTES (harus login / pakai token)
// ═══════════════════════════════════════════
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout',    [AuthController::class, 'logout']);
    Route::get('/me',         [AuthController::class, 'me']);
    Route::put('/me',         [AuthController::class, 'updateProfile']);

    // Bookings (tiket)
    Route::get('/bookings',       [BookingController::class, 'index']);
    Route::post('/bookings',      [BookingController::class, 'store']);
    Route::get('/bookings/{id}',  [BookingController::class, 'show']);

    // Reviews
    Route::post('/films/{id}/reviews',      [ReviewController::class, 'store']);
    Route::get('/films/{id}/my-review',     [ReviewController::class, 'myReview']);

    // Payment Midtrans
    Route::post('/payment/charge',       [PaymentController::class, 'charge']);
    Route::post('/payment/confirm/{id}', [PaymentController::class, 'confirm']);
    Route::post('/payment/cancel/{id}',  [PaymentController::class, 'cancel']);
    
});

// ═══════════════════════════════════════════
//  ADMIN ROUTES (harus login + role admin)
// ═══════════════════════════════════════════
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/stats', [AdminController::class, 'stats']);

    // Film CRUD
    Route::post('/films',        [FilmController::class, 'store']);
    Route::put('/films/{id}',    [FilmController::class, 'update']);
    Route::delete('/films/{id}', [FilmController::class, 'destroy']);

    // User Management
    Route::get('/users',                   [AdminController::class, 'listUsers']);
    Route::get('/users/{id}',              [AdminController::class, 'showUser']);
    Route::put('/users/{id}',              [AdminController::class, 'updateUser']);
    Route::delete('/users/{id}',           [AdminController::class, 'deleteUser']);
    Route::post('/users/{id}/ban',         [AdminController::class, 'banUser']);
    Route::post('/users/{id}/unban',       [AdminController::class, 'unbanUser']);

    // Booking Management
    Route::get('/bookings',                         [AdminController::class, 'listBookings']);
    Route::put('/bookings/{id}/status',             [AdminController::class, 'updateBookingStatus']);
});
