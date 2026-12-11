<?php

namespace App\Services;

use App\Models\{Pedido, Producto, Receta, Insumo, Mesa, DetallePedido};
use Illuminate\Support\Facades\DB;
use Exception;

class PedidoService
{
    public function abrirMesa(Mesa $mesa): Pedido
    {
        $pedido = $mesa->pedidoActivo;
        if (!$pedido) {
            $pedido = Pedido::create([
                'mesa_id' => $mesa->id,
                'user_id' => auth()->id(),
                'total'   => 0,
                'estado'  => 'abierto',
            ]);
            $mesa->update(['estado' => 'ocupada']);
        }
        return $pedido;
    }

    public function agregarProducto(Pedido $pedido, Producto $producto, int $cantidad = 1): void
    {
        if ($pedido->estado !== 'abierto') {
            throw new Exception('El pedido ya está cerrado.');
        }

        $detalle = $pedido->detalles()->where('producto_id', $producto->id)->first();

        if ($detalle) {
            $detalle->increment('cantidad', $cantidad);
        } else {
            $pedido->detalles()->create([
                'producto_id'     => $producto->id,
                'cantidad'        => $cantidad,
                'precio_unitario' => $producto->precio,
            ]);
        }

        $this->recalcularTotal($pedido);
    }

    public function quitarProducto(Pedido $pedido, DetallePedido $detalle): void
    {
        if ($detalle->cantidad > 1) {
            $detalle->decrement('cantidad');
        } else {
            $detalle->delete();
        }
        $this->recalcularTotal($pedido);
    }

    private function recalcularTotal(Pedido $pedido): void
    {
        $total = $pedido->detalles()->sum(DB::raw('cantidad * precio_unitario'));
        $pedido->update(['total' => $total]);
    }

    public function cobrarPedido(Pedido $pedido, string $metodoPago): void
    {
        if ($pedido->detalles()->count() === 0) {
            throw new Exception('No se puede cobrar un pedido vacío.');
        }

        DB::transaction(function () use ($pedido, $metodoPago) {
            foreach ($pedido->detalles as $detalle) {
                $recetas = Receta::where('producto_id', $detalle->producto_id)->get();
                foreach ($recetas as $receta) {
                    $insumo = Insumo::lockForUpdate()->find($receta->insumo_id);
                    if ($insumo) {
                        $cantidadDescontar = $receta->cantidad_requerida * $detalle->cantidad;
                        $insumo->decrement('stock_actual', $cantidadDescontar);
                    }
                }
            }

            $pedido->update([
                'estado' => 'pagado',
                'metodo_pago' => $metodoPago
            ]);

            $pedido->mesa->update(['estado' => 'libre']);
        });
    }
}