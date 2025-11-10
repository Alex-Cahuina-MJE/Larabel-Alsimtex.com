<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Obtener productos destacados (máximo 8)
        // estado = true significa disponible, estado = false significa no disponible
        $productos = Producto::where('estado', true)
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();
        
        // Obtener categorías únicas
        $categorias = Producto::select('categoria')
            ->distinct()
            ->whereNotNull('categoria')
            ->pluck('categoria');
        
        return view('home', compact('productos', 'categorias'));
    }
}
