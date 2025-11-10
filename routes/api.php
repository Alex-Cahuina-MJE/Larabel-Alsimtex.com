<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ContactoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Contacto (pública)
Route::post('/contacto', [ContactoController::class, 'enviarMensaje']);

// Rutas de productos públicas
Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/{id}', [ProductoController::class, 'show']);
Route::get('/productos/categorias/list', [ProductoController::class, 'getCategorias']);
Route::get('/productos/subcategorias/list', [ProductoController::class, 'getSubcategorias']);
Route::get('/productos/tamanos/list', [ProductoController::class, 'getTamanos']);

// Rutas protegidas (requieren autenticación)
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::get('/profile', [AuthController::class, 'getProfile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Productos (admin)
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::put('/productos/{id}', [ProductoController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);
    Route::patch('/productos/{id}/toggle-estado', [ProductoController::class, 'toggleEstado']);
    
    // Pedidos
    Route::get('/pedidos', [PedidoController::class, 'index']);
    Route::post('/pedidos', [PedidoController::class, 'store']);
    Route::get('/pedidos/{id}', [PedidoController::class, 'show']);
    Route::put('/pedidos/{id}', [PedidoController::class, 'update']);
    Route::delete('/pedidos/{id}', [PedidoController::class, 'destroy']);
    Route::patch('/pedidos/{id}/estado', [PedidoController::class, 'updateEstado']);
    Route::get('/pedidos/usuario/{usuario_id}', [PedidoController::class, 'getPedidosPorUsuario']);
});

// Ruta de health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API Alsimtex Laravel funcionando',
        'timestamp' => now()
    ]);
});
