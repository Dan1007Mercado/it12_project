<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Welcome/Home Page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Authentication Routes
Route::middleware('guest')->group(function () {
    // Login Routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Registration Routes (with master admin verification)
    Route::get('/register', [LoginController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [LoginController::class, 'register']);
    
    // Forgot Password Routes
    Route::get('/forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [LoginController::class, 'forgotPassword'])->name('password.email');
    
    // Reset Password Routes
    Route::get('/reset-password/{token}', [LoginController::class, 'showResetPasswordForm'])->name('password.reset');
    // Note: You'll need to add a resetPassword method in LoginController for POST route
});

// Logout Route (accessible only when authenticated)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes - Require Authentication
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Customers
    Route::resource('customers', CustomerController::class);
    
    // API routes for AJAX customer search
    Route::prefix('api')->group(function () {
        Route::get('/customers/search', [CustomerController::class, 'search'])->name('api.customers.search');
    });
    
    // Orders
    Route::resource('orders', OrderController::class);
    
    // Additional Order Routes
    Route::get('/walkin', [OrderController::class, 'createWalkin'])->name('orders.walkin');
    Route::post('/walkin', [OrderController::class, 'storeWalkin'])->name('orders.walkin.store');
    Route::post('/orders/{id}/complete', [OrderController::class, 'complete'])->name('orders.complete');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    
    // Customer creation from order form
    Route::post('/orders/customer/store-from-order', [OrderController::class, 'storeCustomerFromOrder'])
        ->name('orders.storeCustomerFromOrder');
    
    // Deliveries
    Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
    Route::get('/deliveries/{order}', [DeliveryController::class, 'show'])->name('deliveries.show');
    Route::post('/deliveries/{id}/complete', [DeliveryController::class, 'complete'])->name('deliveries.complete');
    Route::post('/deliveries/{id}/cancel', [DeliveryController::class, 'cancel'])->name('deliveries.cancel');
    
    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{id}', [InventoryController::class, 'show'])->name('inventory.show');
    Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{id}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
    
    // Additional inventory routes
    Route::get('/inventory/{id}/adjust', [InventoryController::class, 'showAdjustForm'])->name('inventory.adjust');
    Route::post('/inventory/adjust', [InventoryController::class, 'adjustStore'])->name('inventory.adjust.store');
    Route::get('/inventory-low-stock', [InventoryController::class, 'lowStock'])->name('inventory.low-stock');
    Route::get('/inventory/export', [InventoryController::class, 'export'])->name('inventory.export');
    
    // Reports
    Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
    Route::get('/reports/delivery', [ReportController::class, 'deliveryReport'])->name('reports.delivery');
    Route::get('/reports/customer', [ReportController::class, 'customerReport'])->name('reports.customer');
    Route::get('/reports/inventory', [ReportController::class, 'inventoryReport'])->name('reports.inventory');
    
    // Report exports
    Route::get('/reports/sales/export', [ReportController::class, 'exportSalesReport'])->name('reports.sales.export');
    Route::get('/reports/delivery/export', [ReportController::class, 'exportDeliveryReport'])->name('reports.delivery.export');
    Route::get('/reports/customer/export', [ReportController::class, 'exportCustomerReport'])->name('reports.customer.export');
    Route::get('/reports/inventory/export', [ReportController::class, 'exportInventoryReport'])->name('reports.inventory.export');
    
    // User Management (if you want to add later)
    // Route::get('/users', [UserController::class, 'index'])->name('users.index');
    // Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    // Route::post('/users', [UserController::class, 'store'])->name('users.store');
    // Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    // Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    // Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    // Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
});

// Fallback Route (404 page)
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});