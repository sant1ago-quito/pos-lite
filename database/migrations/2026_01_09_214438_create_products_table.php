<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Código de barras o SKU
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2); // Precio de venta
            $table->decimal('cost', 10, 2)->default(0); // Costo (para calcular ganancia)
            $table->integer('stock')->default(0); // Stock actual
            $table->integer('min_stock')->default(5); // Alerta cuando llegue a este número
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
