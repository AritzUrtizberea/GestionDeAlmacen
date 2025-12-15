<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProveedorController; // <-- AÑADIR
use App\Http\Controllers\ProveedorProductoController; // <-- AÑADIR
use Illuminate\Support\Facades\Route;

// Redirección de la raíz (opcional, si quieres que 'admin' sea tu home)
Route::get('/', function () {
    return redirect()->route('proveedores.index'); // Redirige a la lista de proveedores
});


// Rutas CRUD para Categorías
Route::resource('categories', CategoriaController::class);

// Rutas CRUD para Productos
Route::resource('products', ProductoController::class);

// Catálogo de Categorías y Productos (asumo que esta ruta ya funciona)
Route::get('/catalogo', [CategoriaController::class, 'indexConProductos'])->name('catalogo.index');

// Ruta para ver la información del usuario (asumo que 'users.show' ya existe)
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');


// --- RUTAS DE PROVEEDORES (NUEVO) ---
// CRUD principal de Proveedores
Route::resource('proveedores', ProveedorController::class);

// Recursos anidados para la relación Proveedor-Producto (tu catálogo de gestión)
// Esto crea las rutas:
// GET    /proveedores/{proveedor}/productos           -> index (ver catálogo de ese proveedor)
// POST   /proveedores/{proveedor}/productos           -> store (vincular un producto a ese proveedor)
// DELETE /proveedores/{proveedor}/productos/{producto} -> destroy (desvincular un producto de ese proveedor)
Route::resource('proveedores.productos', ProveedorProductoController::class)->only(['index', 'store', 'destroy']);
Route::get('/catalogo', [CategoriaController::class, 'indexConProductos'])->name('catalogo.index');