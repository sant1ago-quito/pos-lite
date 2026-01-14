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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['entrada', 'salida']); // Entrada = compra/ajuste, Salida = venta
            $table->integer('quantity'); // Cantidad del movimiento
            $table->integer('previous_stock'); // Stock antes del movimiento
            $table->integer('new_stock'); // Stock después del movimiento
            $table->text('notes')->nullable(); // Notas: "Compra a proveedor", "Venta", "Merma", etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
