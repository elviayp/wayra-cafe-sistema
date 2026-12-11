@extends('layouts.panel')

@section('page_heading', 'Nueva Reserva')

@section('page_content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('reservas.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nombre del Cliente</label>
                    <input type="text" name="nombre_cliente" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Fecha y Hora</label>
                    <input type="datetime-local" name="fecha_hora" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Cantidad de Personas</label>
                    <input type="number" name="cantidad_personas" class="form-control" min="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Asignar Mesa (Opcional)</label>
                    <select name="mesa_id" class="form-select">
                        <option value="">-- Sin asignar --</option>
                        @foreach($mesas as $mesa)
                            <option value="{{ $mesa->id }}">{{ $mesa->numero }} ({{ $mesa->estado }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Adelanto (S/)</label>
                    <input type="number" step="0.01" name="adelanto" class="form-control" value="0.00">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Reserva</button>
            <a href="{{ route('reservas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection