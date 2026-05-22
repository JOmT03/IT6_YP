<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminDashboardController;

Route::get('/', function () {
    if (auth()->check()) return redirect()->route('products.index');
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/menu', [ProductController::class, 'index'])->name('products.index');

    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    Route::get('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/order/save-draft', [OrderController::class, 'saveDraft'])->name('orders.saveDraft');
    Route::post('/order/submit', [OrderController::class, 'submit'])->name('orders.submit');

    Route::get('/orders/{id}/success', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');

    Route::post('/order/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/order/update-item', [OrderController::class, 'updateItem'])->name('orders.updateItem');
    Route::post('/order/remove-item', [OrderController::class, 'removeItem'])->name('orders.removeItem');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::post('/order/approve', [AdminController::class, 'approve'])->name('orders.approve');
        Route::post('/order/reject', [AdminController::class, 'reject'])->name('orders.reject');
        Route::post('/order/update-status', [AdminController::class, 'updateStatus'])->name('orders.updateStatus');

        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
        Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
        Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
        Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');
        Route::patch('/products/{id}/toggle', [AdminController::class, 'toggleAvailability'])->name('products.toggle');
      Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        });