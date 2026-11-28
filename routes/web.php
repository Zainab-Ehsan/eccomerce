<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AuthController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $products = Product::with('category', 'inventory')
        ->where('is_active', true)
        ->latest()
        ->take(8)
        ->get();

    return view('home', compact('products'));
})->name('home');


Route::get('/products', function () {
    $products = Product::with('category', 'inventory')
        ->where('is_active', true)
        ->latest()
        ->paginate(12);

    return view('products.index', compact('products'));
})->name('products.index');


Route::get('/products/{product:slug}', function (Product $product) {
    abort_unless($product->is_active, 404);

    $product->load('category', 'inventory');

    return view('products.show', compact('product'));
})->name('products.show');



/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login page
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Login form submission
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    // Register page
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    // Register form submission
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});


// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');



/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Product CRUD
        Route::resource('products', ProductController::class);
    });