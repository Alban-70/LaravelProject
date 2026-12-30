<?php

use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\ConseilController;
use App\Http\Controllers\JardinController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [CatalogueController::class, 'home'])->name('home');
Route::get('plantes', [CatalogueController::class, 'index'])->name('plantes.index');
Route::get('plantes/{plante}', [CatalogueController::class, 'show'])->name('plantes.show');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('jardin', [JardinController::class, 'index'])->name('jardin.index');
    Route::get('jardin/create', [JardinController::class, 'create'])->name('jardin.create');
    Route::post('jardin', [JardinController::class, 'store'])->name('jardin.store');
    Route::get('jardin/{plante}/edit', [JardinController::class, 'edit'])->name('jardin.edit');
    Route::put('jardin/{plante}', [JardinController::class, 'update'])->name('jardin.update');
    Route::delete('jardin/{plante}', [JardinController::class, 'destroy'])->name('jardin.destroy');
    Route::post('conseils', [ConseilController::class, 'store'])->name('conseils.store');
    Route::get('conseils/{conseil}/edit', [ConseilController::class, 'edit'])->name('conseils.edit');
    Route::put('conseils/{conseil}', [ConseilController::class, 'update'])->name('conseils.update');
    Route::delete('conseils/{conseil}', [ConseilController::class, 'destroy'])->name('conseils.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
