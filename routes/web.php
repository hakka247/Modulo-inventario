<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryMaterialController;
use App\Http\Controllers\InventoryLocationController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\SupplierMaterialController;
use App\Http\Controllers\WarehouseController;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Página principal
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // Páginas generales
    Route::get('/storage', fn () => view('dashboard'))->name('storage');
    Route::get('/sales', fn () => view('dashboard'))->name('sales');
    Route::get('/project-management', fn () => view('dashboard'))->name('project-management');
    Route::get('/resource-human', fn () => view('dashboard'))->name('resource-human');

    // Módulo Inventario - Vistas personalizadas
    Route::get('/inventario', [ProductController::class, 'index'])->name('general');
    Route::get('/producto', [ProductController::class, 'index'])->name('producto');
    Route::get('/productoindex', [ProductController::class, 'index'])->name('productoindex');
    Route::get('/storagesahboard', [ProductController::class, 'storagesahboard'])->name('storagesahboard');


    // Módulo Inventario - Productos (CRUD manual)
    Route::get('/modulo_inventario/products', [ProductController::class, 'index'])->name('modulo_inventario.products.index');
    Route::get('/modulo_inventario/products/create', [ProductController::class, 'create'])->name('modulo_inventario.products.create');
    Route::post('/modulo_inventario/products', [ProductController::class, 'store'])->name('modulo_inventario.products.store');
    Route::get('/modulo_inventario/products/{product}/edit', [ProductController::class, 'edit'])->name('modulo_inventario.products.edit');
    Route::put('/modulo_inventario/products/{product}', [ProductController::class, 'update'])->name('modulo_inventario.products.update');
    Route::delete('/modulo_inventario/products/{product}', [ProductController::class, 'destroy'])->name('modulo_inventario.products.destroy');

    // Módulo Inventario - Categorías (CRUD manual)
    Route::get('/modulo_inventario/categories', [CategoryController::class, 'index'])->name('modulo_inventario.categories.index');
    Route::get('/modulo_inventario/categories/create', [CategoryController::class, 'create'])->name('modulo_inventario.categories.create');
    Route::post('/modulo_inventario/categories', [CategoryController::class, 'store'])->name('modulo_inventario.categories.store');
    Route::get('/modulo_inventario/categories/{category}/edit', [CategoryController::class, 'edit'])->name('modulo_inventario.categories.edit');
    Route::put('/modulo_inventario/categories/{category}', [CategoryController::class, 'update'])->name('modulo_inventario.categories.update');
    Route::delete('/modulo_inventario/categories/{category}', [CategoryController::class, 'destroy'])->name('modulo_inventario.categories.destroy');

    // Módulo Inventario - Proveedores (CRUD manual)
    Route::get('/modulo_inventario/suppliers', [SupplierController::class, 'index'])->name('modulo_inventario.suppliers.index');
    Route::get('/modulo_inventario/suppliers/create', [SupplierController::class, 'create'])->name('modulo_inventario.suppliers.create');
    Route::post('/modulo_inventario/suppliers', [SupplierController::class, 'store'])->name('modulo_inventario.suppliers.store');
    Route::get('/modulo_inventario/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('modulo_inventario.suppliers.edit');
    Route::put('/modulo_inventario/suppliers/{supplier}', [SupplierController::class, 'update'])->name('modulo_inventario.suppliers.update');
    Route::delete('/modulo_inventario/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('modulo_inventario.suppliers.destroy');

    // Módulo Inventario - Categorías de Materiales
    Route::get('/modulo_inventario/categoriesmaterial', [CategoryMaterialController::class, 'index'])->name('modulo_inventario.categoriesmaterial.index');
    Route::get('/modulo_inventario/categoriesmaterial/create', [CategoryMaterialController::class, 'create'])->name('modulo_inventario.categoriesmaterial.create');
    Route::post('/modulo_inventario/categoriesmaterial', [CategoryMaterialController::class, 'store'])->name('modulo_inventario.categoriesmaterial.store');
    Route::get('/modulo_inventario/categoriesmaterial/{category}/edit', [CategoryMaterialController::class, 'edit'])->name('modulo_inventario.categoriesmaterial.edit');
    Route::put('/modulo_inventario/categoriesmaterial/{category}', [CategoryMaterialController::class, 'update'])->name('modulo_inventario.categoriesmaterial.update');
    Route::delete('/modulo_inventario/categoriesmaterial/{category}', [CategoryMaterialController::class, 'destroy'])->name('modulo_inventario.categoriesmaterial.destroy');
    Route::get('/modulo_inventario/categoriesmaterial', [CategoryMaterialController::class, 'index'])->name('modulo_inventario.categoriesmaterial.index');
    Route::prefix('modulo_inventario')->name('modulo_inventario.')->group(function () {
    Route::resource('categoriesmaterial', CategoryMaterialController::class);});

    
    // Módulo Inventario - Locaciones de Inventario
    Route::get('/modulo_inventario/locacionesinventario', [InventoryLocationController::class, 'index'])->name('modulo_inventario.locacionesinventario.index');
    Route::get('/modulo_inventario/locacionesinventario/create', [InventoryLocationController::class, 'create'])->name('modulo_inventario.locacionesinventario.create');
    Route::post('/modulo_inventario/locacionesinventario', [InventoryLocationController::class, 'store'])->name('modulo_inventario.locacionesinventario.store');
    Route::get('/modulo_inventario/locacionesinventario/{location}/edit', [InventoryLocationController::class, 'edit'])->name('modulo_inventario.locacionesinventario.edit');
    Route::put('/modulo_inventario/locacionesinventario/{location}', [InventoryLocationController::class, 'update'])->name('modulo_inventario.locacionesinventario.update');
    Route::delete('/modulo_inventario/locacionesinventario/{location}', [InventoryLocationController::class, 'destroy'])->name('modulo_inventario.locacionesinventario.destroy');

    // Módulo Inventario - Material
    Route::get('/modulo_inventario/material', [MaterialController::class, 'index'])->name('modulo_inventario.material.index');
    Route::get('/modulo_inventario/material/create', [MaterialController::class, 'create'])->name('modulo_inventario.material.create');
    Route::post('/modulo_inventario/material', [MaterialController::class, 'store'])->name('modulo_inventario.material.store');
    Route::get('/modulo_inventario/material/{material}/edit', [MaterialController::class, 'edit'])->name('modulo_inventario.material.edit');
    Route::put('/modulo_inventario/material/{material}', [MaterialController::class, 'update'])->name('modulo_inventario.material.update');
    Route::delete('/modulo_inventario/material/{material}', [MaterialController::class, 'destroy'])->name('modulo_inventario.material.destroy');

    // Módulo Inventario - Proveedores de Material
    Route::get('/modulo_inventario/suppliersmaterial', [SupplierMaterialController::class, 'index'])->name('modulo_inventario.suppliersmaterial.index');
    Route::get('/modulo_inventario/suppliersmaterial/create', [SupplierMaterialController::class, 'create'])->name('modulo_inventario.suppliersmaterial.create');
    Route::post('/modulo_inventario/suppliersmaterial', [SupplierMaterialController::class, 'store'])->name('modulo_inventario.suppliersmaterial.store');
    Route::get('/modulo_inventario/suppliersmaterial/{supplier}/edit', [SupplierMaterialController::class, 'edit'])->name('modulo_inventario.suppliersmaterial.edit');
    Route::put('/modulo_inventario/suppliersmaterial/{supplier}', [SupplierMaterialController::class, 'update'])->name('modulo_inventario.suppliersmaterial.update');
    Route::delete('/modulo_inventario/suppliersmaterial/{supplier}', [SupplierMaterialController::class, 'destroy'])->name('modulo_inventario.suppliersmaterial.destroy');

    // Módulo Inventario - Almacenes
    Route::get('/modulo_inventario/warehouses', [WarehouseController::class, 'index'])->name('modulo_inventario.warehouses.index');
    Route::get('/modulo_inventario/warehouses/create', [WarehouseController::class, 'create'])->name('modulo_inventario.warehouses.create');
    Route::post('/modulo_inventario/warehouses', [WarehouseController::class, 'store'])->name('modulo_inventario.warehouses.store');
    Route::get('/modulo_inventario/warehouses/{warehouse}/edit', [WarehouseController::class, 'edit'])->name('modulo_inventario.warehouses.edit');
    Route::put('/modulo_inventario/warehouses/{warehouse}', [WarehouseController::class, 'update'])->name('modulo_inventario.warehouses.update');
    Route::delete('/modulo_inventario/warehouses/{warehouse}', [WarehouseController::class, 'destroy'])->name('modulo_inventario.warehouses.destroy');

    // Recursos RESTful (por si usas con resource)
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('quotes', QuoteController::class);
});

// Vistas personalizadas fuera del middleware (si no requieren login)
Route::get('/categoires', [CategoryController::class, 'categories'])->name('categories');
Route::get('/proveedor', [SupplierController::class, 'proveedor'])->name('proveedor');
