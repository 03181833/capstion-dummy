<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\FloorController;

Route::get('/', function () {
    return view('dashboard');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::prefix('product')->group(function () {
    Route::get('/add', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/store', [ProjectController::class, 'store'])->name('projects.store');

    // Listing / CRUD routes
    Route::get('/list', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/view/{id}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/edit/{id}', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::post('/update/{id}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/delete/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');
});




Route::prefix('floor')->group(function () {
    Route::get('/create', [FloorController::class, 'create'])->name('floors.create');
    Route::post('/store', [FloorController::class, 'store'])->name('floors.store');

    Route::get('/list', [FloorController::class, 'index'])->name('floors.index');
    Route::get('/view/{id}', [FloorController::class, 'show'])->name('floors.show');
    Route::get('/edit/{id}', [FloorController::class, 'edit'])->name('floors.edit');
    Route::post('/update/{id}', [FloorController::class, 'update'])->name('floors.update');
    Route::delete('/delete/{id}', [FloorController::class, 'destroy'])->name('floors.destroy');
});




