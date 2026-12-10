<?php

use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\ConseilController;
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
    Route::get('jardin/{id}/edit', [JardinController::class, 'edit'])->name('jardin.edit');
    Route::put('jardin/{id}', [JardinController::class, 'update'])->name('jardin.update');
    Route::delete('jardin/{id}', [JardinController::class, 'destroy'])->name('jardin.destroy');
    Route::get('conseils/create', [ConseilController::class, 'create'])->name('conseils.create');
    Route::post('conseils', [ConseilController::class, 'store'])->name('conseils.store');
    Route::get('conseils/{id}/edit', [ConseilController::class, 'edit'])->name('conseils.edit');
    Route::put('conseils/{id}', [ConseilController::class, 'update'])->name('conseils.update');
    Route::delete('conseils/{id}', [ConseilController::class, 'destroy'])->name('conseils.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
