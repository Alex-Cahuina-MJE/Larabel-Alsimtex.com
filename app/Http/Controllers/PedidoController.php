<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PedidoController extends Controller
{
    /**
     * Obtener todos los pedidos (para admin)
     */
    public function index()
    {
        try {
            $pedidos = Pedido::with(['items.producto'])
                ->withCount('items as total_items')
                ->orderBy('fecha_pedido', 'DESC')
                ->get();

            return response()->json($pedidos);

        } catch (\Exception $e) {
            Log::error('Error al obtener pedidos:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error al obtener los pedidos'], 500);
        }
    }

    /**
     * Crear un nuevo pedido
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            Log::info('Pedido recibido:', $request->all());

            // Parsear campos JSON si llegan como string (por FormData)
            $datos_cliente = $this->parseJsonField($request->datos_cliente);
            $items = $this->parseJsonField($request->items);
            $direccion_envio = $this->parseJsonField($request->direccion_envio);

            // Validaciones
            if (!$datos_cliente || !$request->metodo_pago || !$items || count($items) === 0) {
                return response()->json(['error' => 'Faltan datos requeridos para crear el pedido'], 400);
            }

            // Validar dirección solo si es envío
            if ($request->tipo_entrega === 'envio' && !$direccion_envio) {
                return response()->json(['error' => 'La dirección de envío es requerida para entregas a domicilio'], 400);
            }

            // Generar número de pedido único
            $numeroPedido = 'PED-' . time() . '-' . rand(100, 999);

            // Obtener documento de pago si se subió
            $documentoPago = $request->hasFile('documento_pago') 
                ? '/uploads/documentos-pago/' . $request->file('documento_pago')->getClientOriginalName()
                : null;

            // Crear el pedido
            $pedido = Pedido::create([
                'numero_pedido' => $numeroPedido,
                'usuario_id' => $request->usuario_id ?? null,
                'datos_cliente' => $datos_cliente,
                'tipo_entrega' => $request->tipo_entrega ?? 'envio',
                'direccion_envio' => $direccion_envio,
                'metodo_pago' => $request->metodo_pago,
                'subtotal' => $request->subtotal ?? 0,
                'descuento' => $request->descuento ?? 0,
                'costo_envio' => $request->costo_envio ?? 0,
                'total' => $request->total,
                'estado' => $request->estado ?? 'pendiente',
                'documento_pago' => $documentoPago
            ]);

            // Insertar los items del pedido
            foreach ($items as $item) {
                PedidoItem::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'tipo' => $item['tipo'] ?? '',
                    'tamano' => $item['tamano'] ?? '',
                    'notas' => $item['notas'] ?? '',
                    'precio_total' => $item['precio_total'],
                    'descuento_aplicado' => $item['descuento_aplicado'] ?? 0
                ]);

                // Actualizar el stock del producto
                $producto = Producto::find($item['producto_id']);
                if ($producto && $producto->stock >= $item['cantidad']) {
                    $producto->stock -= $item['cantidad'];
                    $producto->save();
                } else {
                    throw new \Exception("Stock insuficiente para el producto ID {$item['producto_id']}");
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pedido creado exitosamente',
                'pedido' => [
                    'id' => $pedido->id,
                    'numero_pedido' => $pedido->numero_pedido,
                    'total' => $pedido->total,
                    'estado' => $pedido->estado,
                    'fecha_pedido' => $pedido->fecha_pedido
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear pedido:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Obtener un pedido por ID con sus items
     */
    public function show($id)
    {
        try {
            $pedido = Pedido::with(['items.producto'])->find($id);

            if (!$pedido) {
                return response()->json(['error' => 'Pedido no encontrado'], 404);
            }

            return response()->json($pedido);

        } catch (\Exception $e) {
            Log::error('Error al obtener pedido:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error al obtener el pedido'], 500);
        }
    }

    /**
     * Actualizar pedido
     */
    public function update(Request $request, $id)
    {
        try {
            $pedido = Pedido::find($id);

            if (!$pedido) {
                return response()->json(['error' => 'Pedido no encontrado'], 404);
            }

            $pedido->update($request->all());

            Log::info('Pedido actualizado:', ['pedido_id' => $pedido->id]);

            return response()->json([
                'success' => true,
                'message' => 'Pedido actualizado',
                'pedido' => $pedido
            ]);

        } catch (\Exception $e) {
            Log::error('Error al actualizar pedido:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error al actualizar el pedido'], 500);
        }
    }

    /**
     * Eliminar pedido
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $pedido = Pedido::with('items')->find($id);

            if (!$pedido) {
                return response()->json(['error' => 'Pedido no encontrado'], 404);
            }

            // Restaurar stock de los productos
            foreach ($pedido->items as $item) {
                $producto = Producto::find($item->producto_id);
                if ($producto) {
                    $producto->stock += $item->cantidad;
                    $producto->save();
                }
            }

            $pedido->delete();

            DB::commit();

            Log::info('Pedido eliminado:', ['pedido_id' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Pedido eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al eliminar pedido:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error al eliminar el pedido'], 500);
        }
    }

    /**
     * Actualizar estado del pedido
     */
    public function updateEstado(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'estado' => 'required|string|in:pendiente,procesando,enviado,entregado,cancelado'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 400);
            }

            $pedido = Pedido::find($id);

            if (!$pedido) {
                return response()->json(['error' => 'Pedido no encontrado'], 404);
            }

            $pedido->estado = $request->estado;
            $pedido->save();

            Log::info('Estado del pedido actualizado:', [
                'pedido_id' => $pedido->id,
                'nuevo_estado' => $pedido->estado
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Estado del pedido actualizado',
                'pedido' => $pedido
            ]);

        } catch (\Exception $e) {
            Log::error('Error al actualizar estado:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error al actualizar el estado'], 500);
        }
    }

    /**
     * Obtener pedidos por usuario
     */
    public function getPedidosPorUsuario($usuario_id)
    {
        try {
            $pedidos = Pedido::with(['items.producto'])
                ->where('usuario_id', $usuario_id)
                ->orderBy('fecha_pedido', 'DESC')
                ->get();

            return response()->json($pedidos);

        } catch (\Exception $e) {
            Log::error('Error al obtener pedidos del usuario:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error al obtener los pedidos'], 500);
        }
    }

    /**
     * Helper para parsear campos JSON
     */
    private function parseJsonField($field)
    {
        if (is_string($field)) {
            try {
                return json_decode($field, true);
            } catch (\Exception $e) {
                return null;
            }
        }
        return $field;
    }
}
