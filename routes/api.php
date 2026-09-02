<?php

use App\Http\Controllers\KdsController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// =========================================================================
/* MÓDULO 1: Kitchen Display System (KDS) y Gestión de Comandas */
// =========================================================================
Route::prefix('kds')->group(function () {
    Route::post('/order', [KdsController::class, 'storeOrder']);                       // 1. CREAR COMANDA (Simulación Caja)
    Route::get('/business/{businessId}', [KdsController::class, 'getActiveOrders']);   // 4. LEER ACTIVOS (Pantalla Cocina)
    Route::get('/business/{businessId}/all', [KdsController::class, 'index']);         // 14. HISTORIAL COMPLETO (Panel Admin)
    Route::get('/order/{orderId}', [KdsController::class, 'show']);                    // LEER DETALLE (Individual)
    Route::put('/order/{orderId}/status', [KdsController::class, 'updateStatus']);    // 🟢 2. ACTUALIZAR ESTADO (Corregido a PUT)
    Route::delete('/order/{orderId}', [KdsController::class, 'destroy']);              // 3. ELIMINAR/CANCELAR COMANDA
});

// =========================================================================
/* MÓDULO 2: Gestión de Clientes y Fidelización (Gamificación) */
// =========================================================================
Route::post('/customers', [CustomerController::class, 'register']);      // 5. Crear
Route::get('/customers', [CustomerController::class, 'index']);         // 6. Leer Todos
Route::get('/customers/{id}', [CustomerController::class, 'show']);      // 7. Leer Individual
Route::put('/customers/{id}', [CustomerController::class, 'update']);    // 8. Editar 
Route::delete('/customers/{id}', [CustomerController::class, 'destroy']); // 9. Eliminar

// =========================================================================
/* MÓDULO 3: Aplicación del Cliente (Seguimiento del Pedido) */
// =========================================================================
Route::get('/order-tracking/{orderId}', function ($orderId) {
    $order = Order::select('id', 'order_number', 'status', 'ready_at', 'updated_at')
        ->findOrFail($orderId);
    return response()->json($order);
}); // 15. Seguimiento de Pedido

// =========================================================================
/* MÓDULO 4: Gestión del Menú (Platillos y Bebidas) */
// =========================================================================
Route::post('/products', [ProductController::class, 'store']);       // 10. Agregar platillo
Route::get('/products', [ProductController::class, 'index']);         // 11. Ver menú completo
Route::put('/products/{id}', [ProductController::class, 'update']);    // 12. Editar precio/disponibilidad
Route::delete('/products/{id}', [ProductController::class, 'destroy']); // 13. Borrar del menú

// =========================================================================
/* MÓDULO 5: Categorías Dinámicas del Menú */
// =========================================================================
Route::post('/categories', [CategoryController::class, 'store']); // 16. Crear
Route::get('/categories/business/{businessId}', [CategoryController::class, 'index']); // 17. Ver Todas
Route::put('/categories/{id}', [CategoryController::class, 'update']); // 18. Actualizar
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']); // 19. Eliminar