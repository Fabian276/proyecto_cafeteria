<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Asegura el aislamiento multi-sucursal (Sección 6.3)
            $table->foreignUuid('business_id')->nullable()->after('id')->constrained('businesses')->onDelete('cascade');
            $table->string('role')->default('caja')->after('password'); // admin, caja, cocina
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['business_id']);
            $table->dropColumn(['business_id', 'role']);
        });
    }
};