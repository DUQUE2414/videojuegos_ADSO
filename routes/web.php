<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VideojuegoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('videojuegos.index'));

Route::middleware('auth')->group(function () {
    Route::resource('videojuegos', VideojuegoController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('can:manage-users')
        ->group(function () {
            Route::resource('users', UserController::class)->except(['show']);
        });
});

require __DIR__.'/auth.php';