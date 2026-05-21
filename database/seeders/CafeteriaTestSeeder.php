<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Str;

class CafeteriaTestSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear la Cafetería base (Sección 8.3)
        $business = Business::create([
            'id' => (string) Str::uuid(),
            'name' => 'Cafetería TecNM de Prueba',
            'plan_tier' => 'Pro', // Plan con analítica y gamificación activa
        ]);

        // 2. Crear un Cliente de prueba (Sección 4.2)
        $customer = Customer::create([
            'id' => (string) Str::uuid(),
            'name' => 'Fabián Tejeda',
            'email' => 'fabian.test@tecnm.edu.mx',
            'level' => 'Aficionado',
            'points' => 0,
            'current_streak' => 0,
        ]);

        // 3. Crear Productos en el menú (Sección 6.2)
        $producto1 = Product::create([
            'id' => (string) Str::uuid(),
            'business_id' => $business->id,
            'name' => 'Café Capuchino Grande',
            'price' => 45.00,
            'category' => 'bebida',
            'is_available' => true,
        ]);

        $producto2 = Product::create([
            'id' => (string) Str::uuid(),
            'business_id' => $business->id,
            'name' => 'Panini de Tres Quesos',
            'price' => 65.00,
            'category' => 'alimento',
            'is_available' => true,
        ]);

        // IMPRIMIR LOS IDS EN LA TERMINAL PARA COPIARLOS A POSTMAN
        $this->command->info('==================================================');
        $this->command->info('¡DATOS DE PRUEBA GENERADOS CON ÉXITO EN POSTGRES!');
        $this->command->info('==================================================');
        $this->command->info('BUSINESS_ID (Cafetería): ' . $business->id);
        $this->command->info('CUSTOMER_ID (Cliente):   ' . $customer->id);
        $this->command->info('PRODUCT_ID 1 (Capuchino): ' . $producto1->id);
        $this->command->info('PRODUCT_ID 2 (Panini):     ' . $producto2->id);
        $this->command->info('==================================================');
    }
}