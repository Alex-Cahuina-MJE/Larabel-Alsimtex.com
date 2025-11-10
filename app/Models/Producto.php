<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio_base',
        'categoria',
        'subcategoria',
        'tamano',
        'imagenes',
        'imagen_principal',
        'stock',
        'estado',
        'descuento'
    ];
    
    protected $casts = [
        'precio_base' => 'decimal:2',
        'descuento' => 'decimal:2',
        'stock' => 'integer',
        'estado' => 'boolean',
        'imagenes' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    // Relaciones
    public function pedidoItems()
    {
        return $this->hasMany(PedidoItem::class, 'producto_id');
    }
    
    // Accessor para precio con descuento
    public function getPrecioConDescuentoAttribute()
    {
        return $this->precio_base * (1 - ($this->descuento / 100));
    }
    
    // Accessor para obtener el precio final a mostrar
    public function getPrecioAttribute()
    {
        return $this->descuento > 0 ? $this->precio_con_descuento : $this->precio_base;
    }
    
    // Accessor para URL de imagen
    public function getImagenUrlAttribute()
    {
        if ($this->imagen_principal) {
            return asset('storage/' . $this->imagen_principal);
        }
        return null;
    }
    
    // Accessor para verificar si está disponible
    public function getDisponibleAttribute()
    {
        return $this->estado && $this->stock > 0;
    }
    
    // Accessor para obtener el estado como texto
    public function getEstadoTextoAttribute()
    {
        if (!$this->estado) {
            return 'inactivo';
        }
        return $this->stock > 0 ? 'disponible' : 'agotado';
    }
}
