@extends('layouts.panel')

@section('page_heading', 'Editar Insumo')

@section('page_content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header"><h3 class="card-title">Editando: {{ $insumo->nombre }}</h3></div>
            <form action="{{ route('inventario.update', $insumo->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label>Nombre del Insumo</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $insumo->nombre }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Categoría</label>
                        <select name="categoria_id" class="form-select" required>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" {{ $insumo->categoria_id == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label>Stock Actual</label>
                            <input type="number" step="0.01" name="stock_actual" class="form-control" value="{{ $insumo->stock_actual }}" required>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label>Stock Mínimo</label>
                            <input type="number" step="0.01" name="stock_minimo" class="form-control" value="{{ $insumo->stock_minimo }}" required>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label>Unidad de Medida</label>
                        <input type="text" name="unidad_medida" class="form-control" value="{{ $insumo->unidad_medida }}" required>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    <a href="{{ route('inventario.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection