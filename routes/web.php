<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\FloorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;   
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ChatController;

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

    // -------------------------
    // Product routes (projects)
    // -------------------------
    Route::prefix('product')->group(function () {
        Route::get('/add', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/store', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/list', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/view/{id}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/edit/{id}', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::post('/update/{id}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/delete/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    });

    // -------------------------
    // Floor routes
    // -------------------------
    Route::prefix('floor')->group(function () {
        Route::get('/create', [FloorController::class, 'create'])->name('floors.create');
        Route::post('/store', [FloorController::class, 'store'])->name('floors.store');
        Route::get('/list', [FloorController::class, 'index'])->name('floors.index');
        Route::get('/view/{id}', [FloorController::class, 'show'])->name('floors.show');
        Route::get('/edit/{id}', [FloorController::class, 'edit'])->name('floors.edit');
        Route::post('/update/{id}', [FloorController::class, 'update'])->name('floors.update');
        Route::delete('/delete/{id}', [FloorController::class, 'destroy'])->name('floors.destroy');
    });

    // -------------------------
    // Product routes
    // -------------------------
    Route::prefix('products')->group(function () {
        Route::get('/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/store', [ProductController::class, 'store'])->name('products.store');
        Route::get('/', [ProductController::class, 'index'])->name('products.index');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::get('/{id}', [ProductController::class, 'show'])->name('products.show');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // -------------------------
    // Inventory routes
    // -------------------------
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

    // -------------------------
    // Inventory AJAX routes
    // -------------------------
    Route::get('/inventory/ajax/products', function (\Illuminate\Http\Request $request) {
        $ids = $request->query('ids', []);
        if (!is_array($ids)) {  
            $ids = explode(',', $ids);
        }
        return \App\Models\Product::whereIn('id', $ids)
            ->select('id', 'name', 'type', 'dp_percentage', 'possession_percentage',
                'no_of_installments', 'installment_plan', 'max_rental_percentage',
                'min_rental_percentage', 'expiry_date', 'is_active')
            ->get();
    });

    // -------------------------
    // Inventory Report routes
    // -------------------------
    Route::get('/inventory-report', [InventoryController::class, 'report'])->name('inventory.report');
    Route::get('/inventory-report-qb', [InventoryController::class, 'reportQB'])->name('inventory.report.qb');

    // ============================================
    // COMPLETE CHAT MODULE ROUTES - UPDATED
    // ============================================
    
    // Chat main routes
    Route::prefix('chat')->group(function () {
        // Page routes
        Route::get('/', [ChatController::class, 'index'])->name('chat.index');
        Route::get('/room/{id}', [ChatController::class, 'showRoom'])->name('chat.room');
        
        // Room chat API routes
        Route::post('/send', [ChatController::class, 'sendMessage'])->name('chat.send');
        Route::post('/join/{roomId}', [ChatController::class, 'joinRoom'])->name('chat.join');
        Route::post('/leave', [ChatController::class, 'leaveRoom'])->name('chat.leave');
        Route::get('/online/{roomId}', [ChatController::class, 'getOnlineUsers'])->name('chat.online');
        Route::post('/ping', [ChatController::class, 'ping'])->name('chat.ping');
        
        // Test routes
        Route::get('/test-api', [ChatController::class, 'test'])->name('chat.test');
        
        // ========================================
        // NEW PRIVATE CHAT ROUTES (User-to-User)
        // ========================================
        
        // Get all users with online/offline status
        Route::get('/users', [ChatController::class, 'getAllUsers'])->name('chat.users');
        
        // Get conversation with specific user
        Route::get('/conversation/{userId}', [ChatController::class, 'getConversation'])->name('chat.conversation');
        
        // Send private message to user
        Route::post('/private/send', [ChatController::class, 'sendPrivateMessage'])->name('chat.private.send');
        
        // Mark messages as read
        Route::post('/mark-read', [ChatController::class, 'markAsRead'])->name('chat.mark-read');
        
        // Get unread message count
        Route::get('/unread-count', [ChatController::class, 'getUnreadCount'])->name('chat.unread');
        
        // Search users
        Route::get('/search', [ChatController::class, 'searchUsers'])->name('chat.search');
        
        // Get user online status
        Route::get('/status/{userId}', [ChatController::class, 'getUserStatus'])->name('chat.status');
    });

}); // ← This closes the main auth middleware group