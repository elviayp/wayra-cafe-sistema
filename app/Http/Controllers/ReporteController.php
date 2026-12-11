<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\CajaChica;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function __construct()
    {
        if (auth()->check() && auth()->user()->email !== 'admin@wayracafe.com') {
            abort(403, 'No tienes permiso para ver los reportes.');
        }
    }

    public function index(Request $request)
    {
        $turnoActivo = CajaChica::where('estado_turno', 'abierto')->latest()->first();
        
        // Obtenemos las fechas de los inputs
        $desdeInput = $request->input('desde');
        $hastaInput = $request->input('hasta');

        if ($desdeInput && $hastaInput) {
            // Si vienen del formulario, extraemos solo el día (ignoramos la hora para evitar problemas de zona horaria)
            $fechaDesde = Carbon::parse($desdeInput)->startOfDay()->toDateTimeString();
            $fechaHasta = Carbon::parse($hastaInput)->endOfDay()->toDateTimeString();
            
            $desde = $desdeInput;
            $hasta = $hastaInput;
        } else {
            // Si es la primera carga, mostramos todo el día de hoy
            $fechaDesde = now()->startOfDay()->toDateTimeString();
            $fechaHasta = now()->endOfDay()->toDateTimeString();
            
            $desde = now()->format('Y-m-d\TH:i');
            $hasta = now()->format('Y-m-d\TH:i');
        }

        // Buscamos las ventas en ese rango de días
        $ventas = Pedido::with('mesa', 'user')
            ->whereBetween('created_at', [$fechaDesde, $fechaHasta])
            ->where('estado', 'pagado')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalVentas = $ventas->sum('total');
        $cantidadPedidos = $ventas->count();

        $efectivo = $ventas->where('metodo_pago', 'efectivo')->sum('total');
        $tarjeta = $ventas->where('metodo_pago', 'tarjeta')->sum('total');
        $yape = $ventas->where('metodo_pago', 'yape')->sum('total');
        $plin = $ventas->where('metodo_pago', 'plin')->sum('total');

        return view('reportes.index', compact(
            'ventas', 'desde', 'hasta', 'totalVentas', 'cantidadPedidos', 
            'efectivo', 'tarjeta', 'yape', 'plin', 'turnoActivo'
        ));
    }
}