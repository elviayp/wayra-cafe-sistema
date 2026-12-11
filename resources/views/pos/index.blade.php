@extends('layouts.panel')

@section('page_heading', 'Punto de Venta')
@section('page_subheading', 'Atendiendo: ' . $pedido->mesa->numero . ' (Pedido #' . $pedido->id . ')')

@section('page_content')
<div class="mb-4">
    <a href="{{ route('mesas.index') }}" class="btn btn-secondary btn-sm shadow-sm">
        <i class="fas fa-arrow-left mr-1"></i> Volver al Mapa
    </a>
</div>

<div class="row">
    <!-- Catálogo de Productos -->
    <div class="col-lg-8">
        @foreach($productos as $categoria => $items)
            <h5 class="text-danger font-weight-bold mt-4 mb-3 border-bottom pb-2">{{ $categoria }}</h5>
            <div class="row">
                @foreach($items as $producto)
                    <div class="col-6 col-md-4 mb-3">
                        <form method="POST" action="{{ route('pos.agregar', $pedido->id) }}" class="h-100">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                            <button type="submit" class="btn btn-light btn-block text-left shadow-sm border border-light h-100 d-flex flex-column justify-content-center" style="min-height: 90px; transition: 0.2s;">
                                <div class="font-weight-bold text-dark text-wrap" style="font-size: 1.1rem;">{{ $producto->nombre }}</div>
                                <div class="text-muted small mt-1">S/ {{ number_format($producto->precio, 2) }}</div>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <!-- Carrito de Compras (Sticky) -->
    <div class="col-lg-4">
        <div class="card card-primary card-outline shadow-sm sticky-top" style="top: 20px; height: calc(100vh - 120px); display: flex; flex-direction: column;">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-bold"><i class="fas fa-receipt text-primary mr-2"></i> Cuenta Actual</h3>
            </div>
            
            <!-- Lista de productos en el carrito -->
            <div class="card-body p-0" style="flex: 1; overflow-y: auto;">
                @if($pedido->detalles->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-shopping-basket fa-3x mb-3 text-secondary opacity-50"></i>
                        <h5>No hay productos agregados.</h5>
                        <p class="small">Haz clic en los productos de la izquierda.</p>
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($pedido->detalles as $detalle)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <div class="font-weight-bold text-dark">{{ $detalle->producto->nombre }}</div>
                                    <div class="text-muted small">{{ $detalle->cantidad }} x S/ {{ number_format($detalle->precio_unitario, 2) }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-weight-bold text-success" style="font-size: 1.1rem;">S/ {{ number_format($detalle->cantidad * $detalle->precio_unitario, 2) }}</div>
                                    <form method="POST" action="{{ route('pos.quitar', [$pedido->id, $detalle->id]) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Quitar producto">
                                            <i class="fas fa-trash"></i> Quitar
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Footer del carrito (Total y Cobro) -->
            @if(!$pedido->detalles->isEmpty())
            <div class="card-footer bg-white border-top pt-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted font-weight-bold">TOTAL</span>
                    <h3 class="mb-0 text-danger font-weight-bold">S/ {{ number_format($pedido->total, 2) }}</h3>
                </div>

                <form method="POST" action="{{ route('pos.cobrar', $pedido->id) }}">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted">Método de Pago</label>
                        <select name="metodo_pago" class="form-select form-control" required>
                            <option value="efectivo">💵 Efectivo</option>
                            <option value="tarjeta">💳 Tarjeta</option>
                            <option value="yape">📱 Yape</option>
                            <option value="plin">📱 Plin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg shadow-sm">
                        <i class="fas fa-cash-register mr-2"></i> Cobrar Pedido
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    /* Efecto hover en los botones de productos */
    .btn-light:hover {
        background-color: #f8f9fa !important;
        border-color: #007bff !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.1) !important;
    }
    .btn-light:hover .text-dark {
        color: #007bff !important;
    }
    /* Ocultar barra de scroll fea en el carrito */
    .card-body::-webkit-scrollbar {
        width: 6px;
    }
    .card-body::-webkit-scrollbar-thumb {
        background-color: #ccc;
        border-radius: 4px;
    }
</style>
@endpush