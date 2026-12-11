<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\CajaChica;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    public function index()
    {
        // Verificar si hay una caja abierta
        $cajaAbierta = CajaChica::where('estado_turno', 'abierto')->exists();
        
        if (!$cajaAbierta) {
            return redirect()->route('caja.index')->withErrors(['error' => 'Debes abrir la caja antes de ver el mapa de mesas.']);
        }

        $mesasPiso1 = Mesa::with(['pedidoActivo'])->where('piso', 1)->orderBy('numero')->get();
        $mesasPiso2 = Mesa::with(['pedidoActivo'])->where('piso', 2)->orderBy('numero')->get();

        return view('mesas.index', compact('mesasPiso1', 'mesasPiso2'));
    }

    public function show(Mesa $mesa)
    {
        $pedidoActivo = $mesa->pedidoActivo()->with('detalles.producto')->first();
        return view('mesas.show', compact('mesa', 'pedidoActivo'));
    }

    public function actualizarEstado(Request $request, Mesa $mesa)
    {
        $request->validate([
            'estado' => 'required|in:libre,ocupada,por_cobrar,reservada',
        ]);
        $mesa->update(['estado' => $request->estado]);
        return back()->with('success', "Mesa {$mesa->numero} actualizada.");
    }

    public function abrir(Mesa $mesa)
    {
        // Verificar caja
        $cajaAbierta = CajaChica::where('estado_turno', 'abierto')->exists();
        if (!$cajaAbierta) {
            return redirect()->route('caja.index')->withErrors(['error' => 'Debes abrir la caja antes de tomar pedidos.']);
        }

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

        return redirect()->route('pos.index', $pedido->id);
    }
}