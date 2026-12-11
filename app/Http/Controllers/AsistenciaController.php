<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AsistenciaController extends Controller
{
    public function index()
    {
        $asistencias = Asistencia::with('user')->orderBy('hora_entrada', 'desc')->paginate(15);
        return view('asistencias.index', compact('asistencias'));
    }

    // Método para forzar el cierre de un turno olvidado
    public function forzarSalida(Asistencia $asistencia)
    {
        if ($asistencia->hora_salida === null) {
            $asistencia->update([
                'hora_salida' => Carbon::now()
            ]);
            return back()->with('success', 'Turno cerrado forzosamente. Hora de salida registrada.');
        }

        return back()->withErrors(['error' => 'Este turno ya estaba cerrado.']);
    }
}