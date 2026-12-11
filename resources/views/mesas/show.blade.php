@extends('layouts.panel')

@section('page_heading', 'Mesa: ' . $mesa->numero)
@section('page_subheading', 'Detalle del pedido actual · Estado: ' . strtoupper($mesa->estado))

@section('page_content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-receipt mr-2"></i>Consumo de la Mesa</h3>
            </div>
            <div class="card-body p-0">
                @if($pedidoActivo && $pedidoActivo->detalles->count() > 0)
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Cantidad</th>
                                <th>Producto</th>
                                <th>P. Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pedidoActivo->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->cantidad }}</td>
                                <td>{{ $detalle->producto->nombre }}</td>
                                <td>S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                                <td>S/ {{ number_format($detalle->cantidad * $detalle->precio_unitario, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-right font-weight-bold">TOTAL:</td>
                                <td class="font-weight-bold text-danger" style="font-size: 1.2rem;">
                                    S/ {{ number_format($pedidoActivo->total, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-chair fs-1 text-muted mb-3"></i>
                        <h5 class="text-muted">Esta mesa no tiene un pedido activo.</h5>
                    </div>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('mesas.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver al Mapa
                </a>
                @if($pedidoActivo)
                    <a href="{{ route('pos.index', $pedidoActivo->id) }}" class="btn btn-primary float-right">
                        <i class="fas fa-plus"></i> Agregar más productos
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-cogs mr-2"></i>Acciones de la Mesa</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('mesas.estado', $mesa->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="form-group mb-3">
                        <label>Cambiar Estado</label>
                        <select name="estado" class="form-select">
                            <option value="libre" {{ $mesa->estado === 'libre' ? 'selected' : '' }}>Libre</option>
                            <option value="ocupada" {{ $mesa->estado === 'ocupada' ? 'selected' : '' }}>Ocupada</option>
                            <option value="por_cobrar" {{ $mesa->estado === 'por_cobrar' ? 'selected' : '' }}>Por Cobrar</option>
                            <option value="reservada" {{ $mesa->estado === 'reservada' ? 'selected' : '' }}>Reservada</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 mb-2">Actualizar Estado</button>
                </form>

                @if($pedidoActivo)
                    <hr>
                    <form action="{{ route('pos.cobrar', $pedidoActivo->id) }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label>Método de Pago</label>
                            <select name="metodo_pago" class="form-select" required>
                                <option value="efectivo">Efectivo</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="yape">Yape</option>
                                <option value="plin">Plin</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg">
                            <i class="fas fa-cash-register"></i> Cobrar Mesa
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection