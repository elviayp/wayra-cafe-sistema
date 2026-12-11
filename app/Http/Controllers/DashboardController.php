<?php

namespace App\Http\Controllers;

use App\Models\{Mesa, Pedido, Producto, Insumo, Reserva, CajaChica};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = now()->toDateString();
        $cajaAbierta = CajaChica::where('estado_turno', 'abierto')->first();

        // Si hay caja abierta, contar ventas desde que abrió. Si no, ventas de hoy.
        $queryVentas = Pedido::where('estado', 'pagado');
        if ($cajaAbierta) {
            $queryVentas->where('created_at', '>=', $cajaAbierta->hora_apertura);
        } else {
            $queryVentas->whereDate('created_at', $hoy);
        }
        
        $ventasTurno = $queryVentas->get();

        $stats = [
            'ventas_hoy'        => (float) $ventasTurno->sum('total'),
            'pedidos_hoy'       => $ventasTurno->count(),
            'mesas_ocupadas'    => Mesa::where('estado', 'ocupada')->count(),
            'mesas_libres'      => Mesa::where('estado', 'libre')->count(),
            'mesas_totales'     => Mesa::count(),
            'reservas_hoy'      => Reserva::whereDate('fecha_hora', $hoy)->count(),
            'insumos_criticos'  => Insumo::whereColumn('stock_actual', '<=', 'stock_minimo')->count(),
            'productos_activos' => Producto::where('estado', true)->count(),
        ];

        $topProductos = DB::table('detalle_pedidos')
            ->join('productos', 'detalle_pedidos.producto_id', '=', 'productos.id')
            ->join('pedidos', 'detalle_pedidos.pedido_id', '=', 'pedidos.id')
            ->where('pedidos.estado', 'pagado')
            ->whereBetween('pedidos.created_at', [$cajaAbierta ? $cajaAbierta->hora_apertura : $hoy.' 00:00:00', now()])
            ->select('productos.nombre', DB::raw('SUM(detalle_pedidos.cantidad) as total_vendidos'))
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('total_vendidos')
            ->limit(5)
            ->get();

        $ultimosPedidos = Pedido::with(['mesa', 'user'])->latest()->limit(5)->get();
        $insumosCriticos = Insumo::whereColumn('stock_actual', '<=', 'stock_minimo')
            ->orderBy('stock_actual')->limit(5)->get();

        return view('dashboard', compact('stats', 'topProductos', 'ultimosPedidos', 'insumosCriticos', 'cajaAbierta'));
    }
}