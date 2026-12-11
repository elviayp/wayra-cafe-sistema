@extends('layouts.panel')

@section('page_heading', 'Gestión de Reservas')
@section('page_subheading', 'Control de pedidos anticipados y salón')

@section('page_content')
<div class="mb-4">
    <a href="{{ route('reservas.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nueva Reserva
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Teléfono</th>
                    <th>Fecha y Hora</th>
                    <th>Personas</th>
                    <th>Mesa</th>
                    <th>Adelanto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservas as $r)
                <tr>
                    <td>{{ $r->nombre_cliente }}</td>
                    <td>{{ $r->telefono }}</td>
                    <td>{{ $r->fecha_hora->format('d/m/Y H:i') }}</td>
                    <td>{{ $r->cantidad_personas }}</td>
                    <td>{{ $r->mesa->numero ?? 'Sin asignar' }}</td>
                    <td>S/ {{ number_format($r->adelanto, 2) }}</td>
                    <td>
                        <form action="{{ route('reservas.destroy', $r->id) }}" method="POST" onsubmit="return confirm('¿Cancelar reserva?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">No hay reservas registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection