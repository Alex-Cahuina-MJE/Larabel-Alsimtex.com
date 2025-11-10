<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    /**
     * Obtener todos los productos con filtros
     */
    public function index(Request $request)
    {
        try {
            $query = Producto::query();

            // Filtros
            if ($request->has('categoria')) {
                $query->where('categoria', $request->categoria);
            }

            if ($request->has('subcategoria')) {
                $query->where('subcategoria', $request->subcategoria);
            }

            if ($request->has('estado')) {
                $query->where('estado', $request->estado === 'true');
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nombre', 'ILIKE', "%{$search}%")
                      ->orWhere('descripcion', 'ILIKE', "%{$search}%");
                });
            }

            $productos = $query->orderBy('id', 'ASC')->get();

            return response()->json([
                'success' => true,
                'count' => $productos->count(),
                'productos' => $productos
            ]);

        } catch (\Exception $e) {
            Log::error('Error obteniendo productos:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear nuevo producto
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:200',
                'precio_base' => 'required|numeric|min:0',
                'categoria' => 'required|string|max:100',
                'subcategoria' => 'nullable|string|max:100',
                'descripcion' => 'nullable|string',
                'tamano' => 'nullable|string|max:50',
                'imagenes' => 'nullable|array',
                'imagen_principal' => 'nullable|string|max:255',
                'stock' => 'nullable|integer|min:0',
                'estado' => 'nullable|boolean',
                'descuento' => 'nullable|numeric|min:0|max:100'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => $validator->errors()->first()
                ], 400);
            }

            $producto = Producto::create([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'precio_base' => $request->precio_base,
                'categoria' => $request->categoria,
                'subcategoria' => $request->subcategoria,
                'tamano' => $request->tamano,
                'imagenes' => $request->imagenes,
                'imagen_principal' => $request->imagen_principal,
                'stock' => $request->stock ?? 0,
                'estado' => $request->estado ?? true,
                'descuento' => $request->descuento ?? 0
            ]);

            Log::info('✅ Producto creado:', ['nombre' => $producto->nombre]);

            return response()->json([
                'success' => true,
                'message' => 'Producto creado exitosamente',
                'producto' => $producto
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creando producto:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener un producto por ID
     */
    public function show($id)
    {
        try {
            $producto = Producto::find($id);

            if (!$producto) {
                return response()->json([
                    'success' => false,
                    'error' => 'Producto no encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'producto' => $producto
            ]);

        } catch (\Exception $e) {
            Log::error('Error obteniendo producto:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar producto
     */
    public function update(Request $request, $id)
    {
        try {
            $producto = Producto::find($id);

            if (!$producto) {
                return response()->json([
                    'success' => false,
                    'error' => 'Producto no encontrado'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'nombre' => 'sometimes|required|string|max:200',
                'precio_base' => 'sometimes|required|numeric|min:0',
                'categoria' => 'sometimes|required|string|max:100',
                'subcategoria' => 'nullable|string|max:100',
                'descripcion' => 'nullable|string',
                'tamano' => 'nullable|string|max:50',
                'imagenes' => 'nullable|array',
                'imagen_principal' => 'nullable|string|max:255',
                'stock' => 'nullable|integer|min:0',
                'estado' => 'nullable|boolean',
                'descuento' => 'nullable|numeric|min:0|max:100'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => $validator->errors()->first()
                ], 400);
            }

            $producto->update($request->all());

            Log::info('✅ Producto actualizado:', ['nombre' => $producto->nombre]);

            return response()->json([
                'success' => true,
                'message' => 'Producto actualizado exitosamente',
                'producto' => $producto
            ]);

        } catch (\Exception $e) {
            Log::error('Error actualizando producto:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar producto
     */
    public function destroy($id)
    {
        try {
            $producto = Producto::find($id);

            if (!$producto) {
                return response()->json([
                    'success' => false,
                    'error' => 'Producto no encontrado'
                ], 404);
            }

            $nombre = $producto->nombre;
            $producto->delete();

            Log::info('✅ Producto eliminado:', ['nombre' => $nombre]);

            return response()->json([
                'success' => true,
                'message' => 'Producto eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            Log::error('Error eliminando producto:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cambiar estado del producto
     */
    public function toggleEstado($id)
    {
        try {
            $producto = Producto::find($id);

            if (!$producto) {
                return response()->json([
                    'success' => false,
                    'error' => 'Producto no encontrado'
                ], 404);
            }

            $producto->estado = !$producto->estado;
            $producto->save();

            Log::info('✅ Estado del producto cambiado:', [
                'nombre' => $producto->nombre,
                'estado' => $producto->estado
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Estado del producto actualizado',
                'producto' => $producto
            ]);

        } catch (\Exception $e) {
            Log::error('Error cambiando estado:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener categorías únicas
     */
    public function getCategorias()
    {
        try {
            $categorias = Producto::whereNotNull('categoria')
                ->distinct()
                ->orderBy('categoria')
                ->pluck('categoria');

            return response()->json([
                'success' => true,
                'categorias' => $categorias
            ]);

        } catch (\Exception $e) {
            Log::error('Error obteniendo categorías:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener subcategorías únicas
     */
    public function getSubcategorias(Request $request)
    {
        try {
            $query = Producto::whereNotNull('subcategoria');

            if ($request->has('categoria')) {
                $query->where('categoria', $request->categoria);
            }

            $subcategorias = $query->distinct()
                ->orderBy('subcategoria')
                ->pluck('subcategoria');

            return response()->json([
                'success' => true,
                'subcategorias' => $subcategorias
            ]);

        } catch (\Exception $e) {
            Log::error('Error obteniendo subcategorías:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener tamaños únicos
     */
    public function getTamanos(Request $request)
    {
        try {
            $query = Producto::whereNotNull('tamano');

            if ($request->has('categoria')) {
                $query->where('categoria', $request->categoria);
            }

            $tamanos = $query->distinct()
                ->orderBy('tamano')
                ->pluck('tamano');

            return response()->json([
                'success' => true,
                'tamanos' => $tamanos
            ]);

        } catch (\Exception $e) {
            Log::error('Error obteniendo tamaños:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
