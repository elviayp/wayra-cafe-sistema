@extends('layouts.panel')

@section('page_heading', 'Nuevo Insumo')

@section('page_content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-success card-outline shadow-sm">
            <div class="card-header"><h3 class="card-title">Registrar Insumo</h3></div>
            <form action="{{ route('inventario.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label>Nombre del Insumo</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Categoría</label>
                        <select name="categoria_id" class="form-select" required>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label>Stock Actual</label>
                            <input type="number" step="0.01" name="stock_actual" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label>Stock Mínimo</label>
                            <input type="number" step="0.01" name="stock_minimo" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label>Unidad de Medida</label>
                        <input type="text" name="unidad_medida" class="form-control" placeholder="Ej. kg, litros, unidades" required>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <button type="submit" class="btn btn-success">Guardar Insumo</button>
                    <a href="{{ route('inventario.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection