<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\FloorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
// -------------------------
//  Public auth routes
// -------------------------
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// logout (POST)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// -------------------------
//  Protected routes
// -------------------------
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', function () {
        return view('dashboard');
    })->name('home');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Product routes (protected)
    Route::prefix('product')->group(function () {
        Route::get('/add', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/store', [ProjectController::class, 'store'])->name('projects.store');

        Route::get('/list', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/view/{id}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/edit/{id}', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::post('/update/{id}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/delete/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    });

    // Floor routes (protected)
    Route::prefix('floor')->group(function () {
        Route::get('/create', [FloorController::class, 'create'])->name('floors.create');
        Route::post('/store', [FloorController::class, 'store'])->name('floors.store');

        Route::get('/list', [FloorController::class, 'index'])->name('floors.index');
        Route::get('/view/{id}', [FloorController::class, 'show'])->name('floors.show');
        Route::get('/edit/{id}', [FloorController::class, 'edit'])->name('floors.edit');
        Route::post('/update/{id}', [FloorController::class, 'update'])->name('floors.update');
        Route::delete('/delete/{id}', [FloorController::class, 'destroy'])->name('floors.destroy');
    });

   // Product routes
Route::prefix('products')->group(function () {
    Route::get('/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/', [ProductController::class, 'index'])->name('products.index');

    // Edit & Update
    Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');


    // Delete
    Route::delete('/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});


Route::prefix('inventory')->group(function () {
    Route::get('/add', [InventoryController::class, 'create'])->name('inventories.create');
    Route::post('/store', [InventoryController::class, 'store'])->name('inventories.store');
    Route::get('/list', [InventoryController::class, 'index'])->name('inventories.index');
    Route::get('/view/{id}', [InventoryController::class, 'show'])->name('inventories.show');
    Route::get('/edit/{id}', [InventoryController::class, 'edit'])->name('inventories.edit');
    Route::post('/update/{id}', [InventoryController::class, 'update'])->name('inventories.update');
    Route::delete('/delete/{id}', [InventoryController::class, 'destroy'])->name('inventories.destroy');

    // AJAX for floors
    Route::get('/ajax/floors/{projectId}', [InventoryController::class, 'getFloors']);
});

// AJAX: get product JSON by id (used by inventory create page)
// AJAX: return multiple products by ids (query param ids[]=1&ids[]=2 or ids[]=1,2)
Route::get('/inventory/ajax/products', function (\Illuminate\Http\Request $request) {
    $ids = $request->query('ids', $request->query('ids') ? $request->query('ids') : []);
    if (!is_array($ids)) {
        // if passed as comma list, convert to array
        $ids = explode(',', $ids);
    }
    return \App\Models\Product::whereIn('id', $ids)
        ->select('id','name','type','dp_percentage','possession_percentage',
            'no_of_installments','installment_plan','max_rental_percentage',
            'min_rental_percentage','expiry_date','is_active')
        ->get();
});
Route::get('/inventory-report', [InventoryController::class, 'report'])
    ->name('inventory.report');


});
