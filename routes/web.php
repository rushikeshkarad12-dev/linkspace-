<?php

use App\Http\Controllers\LinkController;
use App\Http\Controllers\PublicProfileController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::get('/u/{username}', [PublicProfileController::class, 'show'])->name('public.profile');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [LinkController::class, 'index'])->name('dashboard');

    Route::post('/links', [LinkController::class, 'store'])->name('links.store');
    Route::put('/links/{link}', [LinkController::class, 'update'])->name('links.update');
    Route::delete('/links/{link}', [LinkController::class, 'destroy'])->name('links.destroy');
});

require __DIR__.'/settings.php';
