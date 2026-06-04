<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminWebController;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// ───── Admin Web Panel ─────
Route::prefix('admin')->name('admin.')->group(function () {

    // Login (guest only)
    Route::middleware('guest')->group(function () {
        Route::get('/login',  [AdminWebController::class, 'loginForm'])->name('login');
        Route::post('/login', [AdminWebController::class, 'login'])->name('login.post');
    });

    // Protected (must be logged in as admin)
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminWebController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [AdminWebController::class, 'dashboard'])->name('dashboard');

        // Film CRUD
        Route::get('/films',               [AdminWebController::class, 'filmIndex'])->name('films.index');
        Route::get('/films/create',        [AdminWebController::class, 'filmCreate'])->name('films.create');
        Route::post('/films',              [AdminWebController::class, 'filmStore'])->name('films.store');
        Route::get('/films/{id}/edit',     [AdminWebController::class, 'filmEdit'])->name('films.edit');
        Route::put('/films/{id}',          [AdminWebController::class, 'filmUpdate'])->name('films.update');
        Route::delete('/films/{id}',       [AdminWebController::class, 'filmDestroy'])->name('films.destroy');
        Route::post('/films/{id}/toggle',  [AdminWebController::class, 'filmToggle'])->name('films.toggle');

        // User Management
        Route::get('/users',               [AdminWebController::class, 'userIndex'])->name('users.index');
        Route::post('/users/{id}/ban',     [AdminWebController::class, 'userBan'])->name('users.ban');
        Route::post('/users/{id}/unban',   [AdminWebController::class, 'userUnban'])->name('users.unban');
        Route::delete('/users/{id}',       [AdminWebController::class, 'userDelete'])->name('users.delete');
    });
});
