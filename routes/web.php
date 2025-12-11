<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

if(file_exists(__DIR__.'/auth.php')){
    require __DIR__.'/auth.php';
}

// Public routes
Route::get('/', [ItemController::class, 'index'])->name('home');
Route::get('/dashboard', [ItemController::class, 'index'])->name('dashboard');
Route::get('/search', [ItemController::class, 'search'])->name('items.search');

// Protected routes (require login) - MUST COME BEFORE DYNAMIC ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
});

// Dynamic routes - MUST COME AFTER SPECIFIC ROUTES
Route::get('/items/{id}', [ItemController::class, 'show'])->name('items.show');