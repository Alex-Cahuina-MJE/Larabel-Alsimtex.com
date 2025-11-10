<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pedido_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pedido_id')->nullable();
            $table->unsignedBigInteger('producto_id')->nullable();
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            $table->string('tipo', 100)->nullable();
            $table->string('tamano', 50)->nullable();
            $table->text('notas')->nullable();
            $table->decimal('precio_total', 10, 2);
            $table->decimal('descuento_aplicado', 5, 2)->default(0);
            
            $table->foreign('pedido_id')->references('id')->on('pedidos')->onDelete('cascade');
            $table->foreign('producto_id')->references('id')->on('productos');
        });
        
        // Crear índices
        DB::statement('CREATE INDEX idx_pedido_items_pedido ON pedido_items(pedido_id)');
        DB::statement('CREATE INDEX idx_pedido_items_producto ON pedido_items(producto_id)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido_items');
    }
};
