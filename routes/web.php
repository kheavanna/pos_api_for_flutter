<?php
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ItemtypeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;


// ផ្លូវសម្រាប់ចូល (Login) និងចាកចេញ (Logout)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:60,1');
Route::post('/logout', [LoginController::class, 'logout'])                      ->name('logout');
// ផ្លូវការពារដោយ auth (តម្រូវឱ្យចូលជាអ្នកគ្រប់គ្រង)
Route::middleware('auth')->group(function(){
    Route::get('/', [DashboardController::class, 'index'])                      ->name('dashboard.index');
    // User Routes
    Route::get('/users', [UserController::class, 'index'])                      ->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])              ->name('users.create');
    Route::post('/users', [UserController::class, 'store'])                     ->name('users.store');
    Route::get('/users/edit/{id}', [UserController::class, 'edit'])             ->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])                ->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])            ->name('users.destroy');

    // Unit Routes
    Route::get('/unit', [UnitController::class, 'index'])                        ->name('unit.index');
    Route::get('/unit/add', [UnitController::class, 'create'])                   ->name('unit.add');
    Route::post('/unit', [UnitController::class, 'store'])                       ->name('unit.store');
    Route::get('/unit/edit/{id}', [UnitController::class, 'edit'])               ->name('unit.edit');
    Route::put('/unit/{id}', [UnitController::class, 'update'])                  ->name('unit.update');
    Route::delete('/unit/delete/{id}', [UnitController::class, 'destroy'])       ->name('unit.destroy');
    Route::get('/unit/show/{id}', [UnitController::class, 'show'])               ->name('unit.show');

    // Itemtype Routes
    Route::get('/itemtype', [ItemtypeController::class, 'index'])                 ->name('itemtype.index');

    // Category Routes
    Route::get('/category', [CategoryController::class, 'index'])                 ->name('category.index');
    Route::get('/category/create', [CategoryController::class, 'create'])         ->name('category.create');
    Route::post('/category', [CategoryController::class, 'store'])                ->name('category.store');
    Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])        ->name('category.edit');
    Route::put('/category/{id}', [CategoryController::class, 'update'])           ->name('category.update');
    Route::delete('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // Product Routes
    Route::post('product/list', [ProductController::class, 'list'])               ->name('product.list');
    Route::get('product', [ProductController::class, 'index'])                    ->name('product.index');
    Route::get('product/create', [ProductController::class, 'create'])            ->name('product.create');
    Route::post('product', [ProductController::class, 'store'])                   ->name('product.store');
    Route::get('product/edit/{id}', [ProductController::class, 'edit'])           ->name('product.edit');
    Route::post('product/update/{id}', [ProductController::class, 'update'])      ->name('product.update');
    Route::post('product/destroy', [ProductController::class, 'destroy'])         ->name('product.destroy');
    Route::post('product/upload', [ProductController::class, 'upload'])           ->name('product.upload');
    Route::post('product/cancel', [ProductController::class, 'cancel'])           ->name('product.cancel');
    Route::post('product/data', [ProductController::class, 'data'])               ->name('product.data');
    // Language Routes
    Route::get('/language/{locale}', [LanguageController::class, 'switch'])       ->name('language.switch');

    // Customer Routes
    Route::get('/customer', [CustomerController::class, 'index'])                 ->name('customer.index');
    Route::get('/customer/create', [CustomerController::class, 'create'])         ->name('customer.create');
    Route::post('/customer/store', [CustomerController::class, 'store'])          ->name('customer.store');
    Route::get('/customer/edit/{id}', [CustomerController::class, 'edit'])         ->name('customer.edit');
    Route::put('/customers/{id}', [CustomerController::class, 'update'])           ->name('customer.update');
    Route::delete('/customer/delete/{id}', [CustomerController::class, 'destroy']) ->name('customer.destroy');
    // Sales Routes
    Route::get('/pos', [SalesController::class, 'create'])                         ->name('pos.index');
    Route::get('/sales', [SalesController::class, 'index'])                        ->name('sales.index');
    Route::get('/sales/create', [SalesController::class, 'create'])                ->name('sales.create');
    Route::post('/sales', [SalesController::class, 'store'])                       ->name('sales.store');
    Route::get('/sales/{sale}/edit', [SalesController::class, 'edit'])             ->name('sales.edit');
    Route::put('/sales/{sale}', [SalesController::class, 'update'])                ->name('sales.update');
    Route::delete('/sales/{sale}', [SalesController::class, 'destroy'])            ->name('sales.destroy');
    //print delivery
    Route::get('/sales/delivery', [SalesController::class, 'listDeliveries'])      ->name('sales.printDelivery');
    // Reports Routes
    Route::get('/reports', [ReportsController::class, 'index'])                    ->name('reports.index');
    Route::get('/reports/stocks', [ReportsController::class, 'stocks'])            ->name('reports.stocks');
    Route::get('/reports/days', [ReportsController::class, 'days'])                ->name('reports.days');
    Route::get('/reports/products-by-category', [ReportsController::class, 'getProductsByCategory'])     ->name('reports.getProductsByCategory');
    Route::get('reports/products-by-category', [ReportsController::class, 'getProductsByCategory'])      ->name('reports.getProductsByCategory');
    Route::get('reports/purchase', [ReportsController::class, 'purchaseReport'])                         ->name('reports.purchase');
    Route::get('reports/stockin-stockout', [ReportsController::class, 'stockin_stockout'])               ->name('reports.stockin_stockout');
    // Supplier Routes
    Route::get('/supplier', [SupplierController::class, 'index'])                 ->name('supplier.index');
    Route::get('/supplier/create', [SupplierController::class, 'create'])         ->name('supplier.create');
    Route::post('/supplier/store', [SupplierController::class, 'store'])          ->name('supplier.store');
    Route::get('/supplier/edit/{id}', [SupplierController::class, 'edit'])         ->name('supplier.edit');
    Route::put('/supplier/{id}', [SupplierController::class, 'update'])           ->name('supplier.update');
    Route::delete('/supplier/delete/{id}', [SupplierController::class, 'destroy']) ->name('supplier.destroy');
    //purchases Route
    Route::get('/purchases', [PurchaseController::class, 'index'])                        ->name('purchases.index');
    Route::get('/purchases/create', [PurchaseController::class, 'create'])                ->name('purchases.create');
    Route::post('/purchases', [PurchaseController::class, 'store'])                       ->name('purchases.store');
    Route::get('/purchases/{sale}/edit', [PurchaseController::class, 'edit'])             ->name('purchases.edit');
    Route::put('/purchases/{sale}', [PurchaseController::class, 'update'])                ->name('purchases.update');
    Route::delete('/purchases/{sale}', [PurchaseController::class, 'destroy'])            ->name('purchases.destroy');
});
