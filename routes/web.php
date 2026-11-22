<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// =========================
// HALAMAN UTAMA
// =========================

Route::get('/', function () {
    return redirect()->route('login');
});


// =========================
// LOGIN
// =========================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


// =========================
// ROUTE PENGGUNA LOGIN
// =========================

Route::middleware('auth')->group(function () {

    // =========================
    // DASHBOARD BERDASARKAN ROLE
    // =========================

    Route::get('/dashboard', function (Request $request) {

        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('kasir.dashboard');

    })->name('dashboard');


    // =========================
    // PROFIL PENGGUNA
    // ADMIN DAN PETUGAS
    // =========================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');


    // =========================
    // FITUR KHUSUS ADMIN
    // =========================

    Route::middleware('admin')->group(function () {

        // Dashboard Admin
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');


        // Manajemen Pengguna
        Route::resource('users', UserController::class);


        // Kategori Produk
        Route::resource('categories', CategoryController::class);


        // Manajemen Produk Admin
        Route::resource('products', ProductController::class)
            ->except(['index', 'show']);


        // =========================
        // RIWAYAT AKTIVITAS
        // =========================

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');


        // =========================
        // AI BUSINESS ASSISTANT
        // =========================

        Route::get('/ai-assistant', [AiAssistantController::class, 'index'])
            ->name('ai.index');

        Route::post('/ai-assistant/analyze', [AiAssistantController::class, 'analyze'])
            ->name('ai.analyze');

        Route::get('/ai-assistant/history/{aiRecommendation}', [AiAssistantController::class, 'show'])
            ->name('ai.show');

        Route::post('/ai-assistant/chat', [AiAssistantController::class, 'chat'])
            ->name('ai.chat');


        // =========================
        // LAPORAN
        // =========================

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');


        // =========================
        // PEMBATALAN TRANSAKSI
        // =========================

        Route::patch('/sales/{sale}/cancel', [SaleController::class, 'cancel'])
            ->name('sales.cancel');


        // =========================
        // HAPUS DATA PELANGGAN
        // KHUSUS ADMIN
        // =========================

        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
            ->name('customers.destroy');

    });


    // =========================
    // FITUR KHUSUS PETUGAS
    // =========================

    Route::middleware('kasir')->group(function () {

        // Dashboard Petugas
        Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])
            ->name('kasir.dashboard');

    });


    // =========================
    // DATA PELANGGAN
    // ADMIN DAN PETUGAS
    // =========================

    Route::resource('customers', CustomerController::class)
        ->except(['destroy']);


    // =========================
    // DATA PRODUK
    // ADMIN DAN PETUGAS
    // =========================

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->name('products.show');


    // =========================
    // PERSEDIAAN
    // ADMIN DAN PETUGAS
    // =========================

    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index');

    Route::get('/inventory/history', [InventoryController::class, 'history'])
        ->name('inventory.history');


    // =========================
    // STOK MASUK
    // ADMIN DAN PETUGAS
    // =========================

    Route::get('/inventory/stock-in', [InventoryController::class, 'createStockIn'])
        ->name('inventory.stock-in.create');

    Route::post('/inventory/stock-in', [InventoryController::class, 'storeStockIn'])
        ->name('inventory.stock-in.store');


    // =========================
    // STOK KELUAR
    // ADMIN DAN PETUGAS
    // =========================

    Route::get('/inventory/stock-out', [InventoryController::class, 'createStockOut'])
        ->name('inventory.stock-out.create');

    Route::post('/inventory/stock-out', [InventoryController::class, 'storeStockOut'])
        ->name('inventory.stock-out.store');


    // =========================
    // TRANSAKSI PENJUALAN
    // ADMIN DAN PETUGAS
    // =========================

    Route::resource('sales', SaleController::class)
        ->only(['index', 'create', 'store', 'show']);


    // =========================
    // LOGOUT
    // =========================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
