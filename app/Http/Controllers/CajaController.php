<?php

namespace App\Http\Controllers;

use App\Models\CajaChica;
use App\Models\Pedido;
use App\Models\Asistencia;
use App\Services\PedidoService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CajaController extends Controller
{
    public function index()
    {
        $turnoActivo = CajaChica::where('estado_turno', 'abierto')->latest()->first();
        return view('caja.index', compact('turnoActivo'));
    }

    public function pendientes()
    {
        $pedidos = Pedido::where('estado', 'abierto')
            ->with('mesa', 'user', 'detalles.producto')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('caja.pendientes', compact('pedidos'));
    }

    public function cobrarPendiente(Request $request, Pedido $pedido)
    {
        $request->validate([
            'metodo_pago' => 'required|in:efectivo,tarjeta,yape,plin'
        ]);

        try {
            $service = new PedidoService();
            $service->cobrarPedido($pedido, $request->metodo_pago);
            
            // CAMBIO AQUÍ: Redirigimos al ticket en lugar de volver a la lista
            return redirect()->route('pos.ticket', $pedido->id)->with('success', 'Pedido cobrado y mesa liberada.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // NUEVO MÉTODO: Anular un pedido abierto
    public function anularPedido(Pedido $pedido)
    {
        try {
            DB::transaction(function () use ($pedido) {
                // Cambiamos el estado del pedido a anulado
                $pedido->update(['estado' => 'anulado']);
                
                // Liberamos la mesa
                if ($pedido->mesa) {
                    $pedido->mesa->update(['estado' => 'libre']);
                }
            });

            return redirect()->route('caja.pendientes')->with('success', 'Pedido anulado correctamente y mesa liberada.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al anular el pedido: ' . $e->getMessage()]);
        }
    }

    public function abrir(Request $request)
    {
        $request->validate([
            'monto_inicial' => 'required|numeric|min:0',
            'descripcion' => 'required|string|max:255'
        ]);

        if (CajaChica::where('estado_turno', 'abierto')->exists()) {
            return back()->withErrors(['error' => 'Ya hay un turno de caja abierto.']);
        }

        CajaChica::create([
            'user_id' => auth()->id(),
            'monto' => $request->monto_inicial,
            'descripcion' => $request->descripcion,
            'hora_apertura' => Carbon::now(),
            'monto_inicial' => $request->monto_inicial,
            'estado_turno' => 'abierto'
        ]);

        return redirect()->route('caja.index')->with('success', '¡Turno abierto! La caja ha iniciado.');
    }

    public function cerrar(Request $request)
    {
        $turno = CajaChica::where('estado_turno', 'abierto')->latest()->first();
        
        if (!$turno) {
            return back()->withErrors(['error' => 'No hay un turno abierto.']);
        }

        $ventasTurno = Pedido::where('created_at', '>=', $turno->hora_apertura)
            ->where('estado', 'pagado')
            ->sum('total');

        $turno->update([
            'hora_cierre' => Carbon::now(),
            'monto_final' => $turno->monto_inicial + $ventasTurno,
            'estado_turno' => 'cerrado'
        ]);

        $asistencia = Asistencia::where('user_id', auth()->id())->whereNull('hora_salida')->latest()->first();
        if ($asistencia) {
            $asistencia->update(['hora_salida' => Carbon::now()]);
        }

        return redirect()->route('caja.index')->with('success', '¡Turno cerrado exitosamente!');
    }
}