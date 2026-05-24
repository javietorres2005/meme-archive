<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MemeController::class, 'index'])->name('inicio');

Route::get('/memes', [MemeController::class, 'index'])->name('memes.index');

Route::middleware('auth')->group(function () {
    Route::get('/memes/create', [MemeController::class, 'create'])->name('memes.create');
    Route::post('/memes', [MemeController::class, 'store'])->name('memes.store');

    Route::get('/memes/{meme}/edit', [MemeController::class, 'edit'])->name('memes.edit');
    Route::put('/memes/{meme}', [MemeController::class, 'update'])->name('memes.update');

    Route::delete('/memes/{meme}', [MemeController::class, 'destroy'])->name('memes.destroy');

    Route::get('/dashboard', function () {
        return redirect()->route('memes.index');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/memes/{meme}', [MemeController::class, 'show'])->name('memes.show');

require __DIR__.'/auth.php';