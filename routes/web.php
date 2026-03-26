<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    UnitController,
    ProductController,
    ItemtypeController,
    CategoryController,
    LanguageController,
    CustomerController,
    SalesController,
    ReportsController,
    DashboardController,
    PurchaseController,
    UserController,
    SupplierController
};
use App\Http\Controllers\Auth\LoginController;

// --- Public Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:60,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --- Protected Routes (Require Authentication) ---
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
    });

    // Unit Management
    Route::prefix('unit')->name('unit.')->group(function () {
        Route::get('/', [UnitController::class, 'index'])->name('index');
        Route::get('/add', [UnitController::class, 'create'])->name('add');
        Route::post('/', [UnitController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UnitController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UnitController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UnitController::class, 'destroy'])->name('destroy');
        Route::get('/show/{id}', [UnitController::class, 'show'])->name('show');
    });

    // Category Management
    Route::prefix('category')->name('category.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('destroy');
    });
    // Product Management
    Route::prefix('product')->name('product.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::post('/list', [ProductController::class, 'list'])->name('list');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/store', [ProductController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ProductController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [ProductController::class, 'destroy'])->name('destroy');
        Route::post('/upload', [ProductController::class, 'uploadTempImage'])->name('upload');
        Route::post('/cancel', [ProductController::class, 'cancelTempImage'])->name('cancel');
        Route::post('/data', [ProductController::class, 'show'])->name('data');
        Route::get('/import', [ProductController::class, 'importView'])->name('import.view');
        Route::post('/import', [ProductController::class, 'import'])->name('import');
        Route::get('/sample-download', [ProductController::class, 'downloadSample'])->name('sample');
    });

    // Customer Management
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/create', [CustomerController::class, 'create'])->name('create');
        Route::post('/store', [CustomerController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CustomerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CustomerController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CustomerController::class, 'destroy'])->name('destroy');
    });

    // Supplier Management
    Route::prefix('supplier')->name('supplier.')->group(function () {
        Route::get('/', [SupplierController::class, 'index'])->name('index');
        Route::get('/create', [SupplierController::class, 'create'])->name('create');
        Route::post('/store', [SupplierController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [SupplierController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SupplierController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [SupplierController::class, 'destroy'])->name('destroy');
    });

    // Sales & POS
    Route::get('/pos', [SalesController::class, 'create'])->name('pos.index');
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/', [SalesController::class, 'index'])->name('index');
        Route::get('/create', [SalesController::class, 'create'])->name('create');
        Route::post('/', [SalesController::class, 'store'])->name('store');
        Route::get('/{sale}/edit', [SalesController::class, 'edit'])->name('edit');
        Route::put('/{sale}', [SalesController::class, 'update'])->name('update');
        Route::delete('/{sale}', [SalesController::class, 'destroy'])->name('destroy');
        Route::get('/delivery', [SalesController::class, 'listDeliveries'])->name('printDelivery');
    });

    // Purchases
    Route::prefix('purchases')->name('purchases.')->group(function () {
        Route::get('/', [PurchaseController::class, 'index'])->name('index');
        Route::get('/create', [PurchaseController::class, 'create'])->name('create');
        Route::post('/', [PurchaseController::class, 'store'])->name('store');
        Route::get('/{sale}/edit', [PurchaseController::class, 'edit'])->name('edit');
        Route::put('/{sale}', [PurchaseController::class, 'update'])->name('update');
        Route::delete('/{sale}', [PurchaseController::class, 'destroy'])->name('destroy');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/stocks', [ReportsController::class, 'stocks'])->name('stocks');
        Route::get('/days', [ReportsController::class, 'days'])->name('days');
        Route::get('/products-by-category', [ReportsController::class, 'getProductsByCategory'])->name('getProductsByCategory');
        Route::get('/purchase', [ReportsController::class, 'purchaseReport'])->name('purchase');
        Route::get('/stockin-stockout', [ReportsController::class, 'stockin_stockout'])->name('stockin_stockout');
    });

    // Others
    Route::get('/itemtype', [ItemtypeController::class, 'index'])->name('itemtype.index');
});
