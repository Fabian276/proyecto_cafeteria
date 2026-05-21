<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TABLA DE COMANDAS (ÓRDENES)
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('business_id')->constrained('businesses')->onDelete('cascade');
            $table->foreignUuid('customer_id')->nullable()->constrained('customers')->onDelete('set null');
            $table->integer('order_number'); // Número diario consecutivo para el mostrador
            $table->string('status')->default('recibido'); // recibido, en_cocina, listo, entregado
            $table->decimal('total_price', 8, 2);
            $table->decimal('technical_commission', 8, 2)->default(0.00); // 1.5% del pedido web (Sección 8.3)
            
            // Tiempos de Auditoría Logística (KPIs de Eficiencia - Sección 9)
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('kitchen_started_at')->nullable(); // Cuando entra al KDS
            $table->timestamp('ready_at')->nullable(); // Cuando cocina termina la bebida
            $table->timestamp('delivered_at')->nullable(); // Entrega al cliente
            $table->timestamp('updated_at')->useCurrent();

            // ÍNDICES DE RENDIMIENTO (Sección 5.4)
            $table->index(['business_id', 'status']); // Para que el KDS cargue instantáneamente
            $table->index(['delivered_at', 'created_at']); // Para los reportes de analítica
        });

        // 2. DETALLE DE LA ORDEN (PRODUCTOS DENTRO DE CADA COMANDA)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignUuid('product_id')->constrained('products')->onDelete('restrict');
            $table->integer('quantity');
            $table->decimal('price_at_purchase', 8, 2); // Histórico por si cambia el precio del menú
            $table->timestamps();
        });

        // 3. LOGÍSTICA DE RETIRO PUNTUAL
        Schema::create('customer_logistics', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignUuid('order_id')->constrained('orders')->onDelete('cascade');
            $table->integer('estimated_minutes'); // Tiempo promedio prometido
            $table->integer('actual_minutes')->nullable(); // Tiempo real medido
            $table->boolean('is_punctual')->default(false); // Determina si se lleva la recompensa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_logistics');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};