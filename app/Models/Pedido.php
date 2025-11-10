<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    
    public $timestamps = false;
    
    const CREATED_AT = 'fecha_pedido';
    const UPDATED_AT = 'fecha_actualizacion';
    
    protected $fillable = [
        'numero_pedido',
        'usuario_id',
        'datos_cliente',
        'direccion_envio',
        'metodo_pago',
        'subtotal',
        'descuento',
        'costo_envio',
        'total',
        'estado',
        'notas',
        'tipo_entrega',
        'documento_pago'
    ];
    
    protected $casts = [
        'datos_cliente' => 'array',
        'direccion_envio' => 'array',
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'costo_envio' => 'decimal:2',
        'total' => 'decimal:2',
        'fecha_pedido' => 'datetime',
        'fecha_actualizacion' => 'datetime',
    ];
    
    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
    
    public function items()
    {
        return $this->hasMany(PedidoItem::class, 'pedido_id');
    }
}
