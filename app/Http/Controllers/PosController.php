<?php

namespace App\Http\Controllers;

use App\Models\{Mesa, Producto, Pedido, DetallePedido};
use App\Services\PedidoService;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function __construct(private PedidoService $service) {}

    public function abrir(Mesa $mesa)
    {
        $pedido = $this->service->abrirMesa($mesa);
        return redirect()->route('pos.index', $pedido->id);
    }

    public function index(Pedido $pedido)
    {
        if ($pedido->estado !== 'abierto') {
            return redirect()->route('mesas.index')->withErrors(['error' => 'Este pedido ya fue cobrado.']);
        }

        $pedido->load('detalles.producto', 'mesa');
        $productos = Producto::where('estado', true)->orderBy('categoria')->get()->groupBy('categoria');

        return view('pos.index', compact('pedido', 'productos'));
    }

    public function agregar(Request $request, Pedido $pedido)
    {
        $request->validate(['producto_id' => 'required|exists:productos,id']);
        $producto = Producto::findOrFail($request->producto_id);

        try {
            $this->service->agregarProducto($pedido, $producto);
            return back()->with('success', 'Producto agregado.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function quitar(Pedido $pedido, DetallePedido $detalle)
    {
        try {
            $this->service->quitarProducto($pedido, $detalle);
            return back()->with('success', 'Producto eliminado.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function cobrar(Request $request, Pedido $pedido)
    {
        $request->validate([
            'metodo_pago' => 'required|in:efectivo,tarjeta,yape,plin'
        ]);

        try {
            $this->service->cobrarPedido($pedido, $request->metodo_pago);
            // REDIRIGE AL TICKET EN VEZ DEL MAPA
            return redirect()->route('pos.ticket', $pedido->id)->with('success', '¡Venta cobrada con éxito!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // NUEVO MÉTODO PARA MOSTRAR EL TICKET
    public function ticket(Pedido $pedido)
    {
        $pedido->load('detalles.producto', 'mesa', 'user');
        return view('pos.ticket', compact('pedido'));
    }
}