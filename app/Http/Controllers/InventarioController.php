<?php

namespace App\Http\Controllers;

use App\Models\{Insumo, Categoria, Merma};
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar');

        $categorias = Categoria::with(['insumos' => function($query) use ($buscar) {
            if ($buscar) {
                $query->where('nombre', 'like', "%{$buscar}%");
            }
            $query->orderBy('stock_actual', 'asc');
        }])->get();

        $totalInsumos = Insumo::count();
        $stockBajo = Insumo::whereColumn('stock_actual', '<=', 'stock_minimo')->where('stock_actual', '>', 0)->count();
        $agotados = Insumo::where('stock_actual', '<=', 0)->count();
        $mermas = Merma::with(['insumo', 'user'])->orderBy('created_at', 'desc')->take(10)->get();

        return view('inventario.index', compact('categorias', 'buscar', 'totalInsumos', 'stockBajo', 'agotados', 'mermas'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('inventario.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'stock_actual' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'unidad_medida' => 'required|string|max:50',
        ]);

        Insumo::create($request->all());

        return redirect()->route('inventario.index')->with('success', 'Insumo creado correctamente.');
    }

    public function edit(Insumo $insumo)
    {
        $categorias = Categoria::all();
        return view('inventario.edit', compact('insumo', 'categorias'));
    }

    public function update(Request $request, Insumo $insumo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'stock_actual' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'unidad_medida' => 'required|string|max:50',
        ]);

        $insumo->update($request->all());

        return redirect()->route('inventario.index')->with('success', 'Insumo actualizado correctamente.');
    }

    public function destroy(Insumo $insumo)
    {
        $insumo->delete();
        return redirect()->route('inventario.index')->with('success', 'Insumo eliminado correctamente.');
    }

    public function createMerma()
    {
        $insumos = Insumo::orderBy('nombre')->get();
        return view('inventario.merma', compact('insumos'));
    }

    public function storeMerma(Request $request)
    {
        $request->validate([
            'insumo_id' => 'required|exists:insumos,id',
            'cantidad'  => 'required|numeric|min:0.01',
            'motivo'    => 'required|string|max:255',
        ]);

        $insumo = Insumo::findOrFail($request->insumo_id);

        if ($request->cantidad > $insumo->stock_actual) {
            return back()->withErrors(['cantidad' => 'No puedes registrar una merma mayor al stock actual.'])->withInput();
        }

        Merma::create([
            'insumo_id' => $insumo->id,
            'user_id'   => auth()->id(),
            'cantidad'  => $request->cantidad,
            'motivo'    => $request->motivo,
        ]);

        $insumo->decrement('stock_actual', $request->cantidad);

        return redirect()->route('inventario.index')->with('success', 'Merma registrada y stock actualizado.');
    }
}