<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // ID único de la categoría (puede ser entero o UUID)
            $table->uuid('business_id'); // Vinculado a la cafetería correspondiente 
            $table->string('name'); // Ejemplo: "Chatarra", "Postre", "Snacks"
            $table->string('slug'); // Para las URLs limpias en el Frontend (ej: "chatarra")
            $table->timestamps();

            // Si usas llaves foráneas estrictas:
            $table->foreign('business_id')->references('id')->on('businesses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
