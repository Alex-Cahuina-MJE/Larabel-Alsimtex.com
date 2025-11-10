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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_pedido', 100)->unique();
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->json('datos_cliente');
            $table->json('direccion_envio')->nullable();
            $table->string('metodo_pago', 50);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('costo_envio', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->string('estado', 50)->default('pendiente');
            $table->timestamp('fecha_pedido')->useCurrent();
            $table->timestamp('fecha_actualizacion')->useCurrent();
            $table->text('notas')->nullable();
            $table->string('tipo_entrega', 20)->default('envio');
            $table->string('documento_pago', 255)->nullable();
            
            $table->foreign('usuario_id')->references('id')->on('usuarios');
        });
        
        // Crear índices
        DB::statement('CREATE INDEX idx_pedidos_estado ON pedidos(estado)');
        DB::statement('CREATE INDEX idx_pedidos_fecha ON pedidos(fecha_pedido)');
        DB::statement('CREATE INDEX idx_pedidos_usuario ON pedidos(usuario_id)');
        DB::statement('CREATE INDEX idx_pedidos_numero ON pedidos(numero_pedido)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
