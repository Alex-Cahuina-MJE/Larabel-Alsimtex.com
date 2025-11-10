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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->decimal('precio_base', 10, 2);
            $table->string('categoria', 100);
            $table->string('subcategoria', 100)->nullable();
            $table->string('tamano', 50)->nullable();
            $table->json('imagenes')->nullable();
            $table->string('imagen_principal', 255)->nullable();
            $table->integer('stock')->default(0);
            $table->boolean('estado')->default(true);
            $table->decimal('descuento', 5, 2)->default(0.00);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
        
        // Crear índices
        DB::statement('CREATE INDEX idx_productos_categoria ON productos(categoria)');
        DB::statement('CREATE INDEX idx_productos_estado ON productos(estado)');
        DB::statement('CREATE INDEX idx_productos_stock ON productos(stock)');
        DB::statement('CREATE INDEX idx_productos_tamano ON productos(tamano)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
