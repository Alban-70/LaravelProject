<?php

use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\JardinController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [CatalogueController::class, 'index'])->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('jardin', [JardinController::class, 'index'])->name('jardin.index');
    Route::post('jardin', [JardinController::class, 'store'])->name('jardin.store');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
