<?php

use App\Http\Controllers\KdsController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

// Rutas para el Kitchen Display System y Gestión de Comandas
Route::prefix('kds')->group(function () {
    Route::post('/order', [KdsController::class, 'storeOrder']);                       // CREAR (Simulación Caja)
    Route::get('/business/{businessId}', [KdsController::class, 'getActiveOrders']);   // LEER ACTIVOS (Pantalla Cocina)
    Route::get('/business/{businessId}/all', [KdsController::class, 'index']);         // LEER HISTORIAL (Panel Admin)
    Route::get('/order/{orderId}', [KdsController::class, 'show']);                    // LEER DETALLE (Individual)
    Route::post('/order/{orderId}/status', [KdsController::class, 'updateStatus']);    // ACTUALIZAR ESTADO (Cocina/Entrega)
    Route::delete('/order/{orderId}', [KdsController::class, 'destroy']);              // ELIMINAR (Cancelar Pedido)
});

// Ruta pública para la Web-App de seguimiento del Cliente (Escaneo de QR) [cite: 81]
Route::get('/order-tracking/{orderId}', function ($orderId) {
    $order = Order::select('id', 'order_number', 'status', 'ready_at', 'updated_at')
        ->findOrFail($orderId);
        
    return response()->json($order);
});