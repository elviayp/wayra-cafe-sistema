<?php

namespace App\Http\Controllers;

use App\Models\{Reserva, Mesa};
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with('mesa')->orderBy('fecha_hora', 'desc')->get();
        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        // Solo mostramos mesas que NO estén ocupadas
        $mesas = Mesa::where('estado', '!=', 'ocupada')->get();
        return view('reservas.create', compact('mesas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'fecha_hora' => 'required|date',
            'cantidad_personas' => 'required|integer|min:1',
            'mesa_id' => 'nullable|exists:mesas,id',
            'adelanto' => 'nullable|numeric|min:0',
        ]);

        // Validar si la mesa ya está reservada u ocupada
        if ($request->mesa_id) {
            $mesa = Mesa::find($request->mesa_id);
            if ($mesa->estado === 'ocupada' || $mesa->estado === 'reservada') {
                return back()->withErrors(['mesa_id' => 'Esta mesa ya está ocupada o reservada.'])->withInput();
            }
        }

        Reserva::create($request->all());

        // Si se asignó una mesa, cambiamos su estado a reservada
        if ($request->mesa_id) {
            $mesa = Mesa::find($request->mesa_id);
            $mesa->update(['estado' => 'reservada']);
        }

        return redirect()->route('reservas.index')->with('success', 'Reserva registrada con éxito.');
    }

    public function destroy(Reserva $reserva)
    {
        // Liberar la mesa si estaba reservada
        if ($reserva->mesa) {
            $reserva->mesa->update(['estado' => 'libre']);
        }
        $reserva->delete();
        return redirect()->route('reservas.index')->with('success', 'Reserva cancelada y mesa liberada.');
    }
}