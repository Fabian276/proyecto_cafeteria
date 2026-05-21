<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class KdsController extends Controller
{
    /**
     * 1. LEER (Read Activos) - Obtener los pedidos activos para la pantalla de cocina (KDS).
     * Usa el índice optimizado (business_id + status)[cite: 268].
     */
    public function getActiveOrders($businessId)
    {
        $orders = Order::where('business_id', $businessId)
            ->whereIn('status', ['recibido', 'en_cocina', 'listo'])
            ->with('items.product') // Carga los productos de golpe (evita problema N+1)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($orders);
    }

    /**
     * 2. ACTUALIZAR (Update) - Flujo de estado de la comanda (Caja -> Cocina -> Listo).
     * Captura las métricas exactas del tiempo de preparación[cite: 76, 82].
     */
    public function updateStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|in:en_cocina,listo,entregado'
        ]);

        $order = Order::with('logistic')->findOrFail($orderId);
        $status = $request->status;

        if ($status === 'en_cocina') {
            $order->kitchen_started_at = Carbon::now();
        } elseif ($status === 'listo') {
            $order->ready_at = Carbon::now();
        } elseif ($status === 'entregado') {
            $order->delivered_at = Carbon::now();
            
            // LÓGICA DE GAMIFICACIÓN: Validar retiro puntual al entregar [cite: 68, 186]
            if ($order->customer_id && $order->logistic) {
                $logistic = $order->logistic;
                
                // Calculamos cuántos minutos reales pasaron desde que estuvo "listo" hasta que se entregó
                $minutosReales = $order->ready_at->diffInMinutes($order->delivered_at);
                $logistic->actual_minutes = $minutosReales;

                // Si retiró antes o justo en el tiempo estimado por el sistema
                if ($minutosReales <= $logistic->estimated_minutes) {
                    $logistic->is_punctual = true;
                    
                    // Sumar puntos de recompensa al cliente [cite: 190]
                    $customer = $order->customer;
                    $customer->increment('points', 50); // Ejemplo: 50 puntos por puntualidad
                    
                    // Validar si sube de nivel [cite: 190]
                    if ($customer->points >= 500 && $customer->level === 'Aficionado') {
                        $customer->level = 'Conocedor';
                    } elseif ($customer->points >= 1500 && $customer->level === 'Conocedor') {
                        $customer->level = 'Maestro';
                    }
                    $customer->save();
                }
                $logistic->save();
            }
        }

        $order->status = $status;
        $order->save();

        return response()->json([
            'message' => "Pedido actualizado a {$status} con éxito.",
            'order' => $order
        ]);
    }

    /**
     * 3. CREAR (Create) - Una nueva comanda (Simulación de la Caja).
     * Registra la orden, calcula la comisión del 1.5% y genera el registro logístico[cite: 474].
     */
    public function storeOrder(Request $request)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request) {
            // Calcular el número consecutivo del día para esa cafetería
            $hoy = Carbon::today();
            $consecutivo = Order::where('business_id', $request->business_id)
                ->whereDate('created_at', $hoy)
                ->count() + 1;

            // Crear la orden base
            $order = Order::create([
                'id' => (string) Str::uuid(),
                'business_id' => $request->business_id,
                'customer_id' => $request->customer_id,
                'order_number' => $consecutivo,
                'status' => 'recibido',
                'total_price' => 0.00,
                'technical_commission' => 0.00,
            ]);

            $totalAcumulado = 0;

            // Registrar productos con precio histórico (3FN)
            foreach ($request->items as $item) {
                $producto = Product::findOrFail($item['product_id']);
                $subtotal = $producto->price * $item['quantity'];
                $totalAcumulado += $subtotal;

                $order->items()->create([
                    'product_id' => $producto->id,
                    'quantity' => $item['quantity'],
                    'price_at_purchase' => $producto->price,
                ]);
            }

            // Calcular comisión técnica si el pedido viene de un cliente web (1.5%) [cite: 474]
            $comision = $request->customer_id ? ($totalAcumulado * 0.015) : 0.00;

            $order->update([
                'total_price' => $totalAcumulado,
                'technical_commission' => $comision,
            ]);

            // Crear el registro de control de retiro [cite: 190]
            $order->logistic()->create([
                'customer_id' => $request->customer_id ?? null,
                'estimated_minutes' => 10, // 10 minutos estándar de preparación
                'is_punctual' => false,
            ]);

            return response()->json([
                'message' => '¡Comanda creada con éxito!',
                'order' => $order->load('items')
            ], 201);
        }); // <-- Aquí estaba el error fijado, ahora cierra correctamente la función anónima y el DB::transaction
    }

    /**
     * 4. LEER (Read Historial) - Listar todas las comandas históricas de un negocio.
     */
    public function index($businessId)
    {
        $orders = Order::where('business_id', $businessId)
            ->with(['items.product', 'customer'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }

    /**
     * 5. LEER (Read Individual) - Mostrar los detalles de una sola comanda específica[cite: 63].
     */
    public function show($orderId)
    {
        $order = Order::with(['items.product', 'logistic', 'customer'])->findOrFail($orderId);
        return response()->json($order);
    }

    /**
     * 6. ELIMINAR (Delete) - Cancelar o eliminar una comanda del sistema.
     */
    public function destroy($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->delete();

        return response()->json([
            'message' => 'La comanda ha sido eliminada/cancelada correctamente del sistema.'
        ]);
    }
}