<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents; // La comentamos temporalmente por si los eventos bloquean la lógica
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Esto crea el usuario administrador base de Laravel
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 🟢 ESTA ES LA LÍNEA MÁGICA: Llamamos a tu seeder para que cree la cafetería, el menú y el cliente
        $this->call(CafeteriaTestSeeder::class);
    }
}