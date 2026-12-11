@extends('layouts.panel')

@section('page_heading', 'Cobros Pendientes')
@section('page_subheading', 'Pedidos abiertos listos para pagar')

@section('page_content')

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold mb-0">
            <i class="fas fa-receipt text-primary mr-2"></i> Mesas por Cobrar
        </h3>
        <a href="{{ route('caja.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Volver a Caja
        </a>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="pl-4 py-3">Mesa</th>
                        <th class="py-3">Atendido por</th>
                        <th class="py-3">Hora</th>
                        <th class="py-3 text-center">Consumo</th>
                        <th class="py-3">Total a Pagar</th>
                        <th class="text-center py-3" style="width: 300px;">Acciones de Cobro</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pedidos as $p)
                    <tr>
                        <td class="pl-4">
                            <h5 class="mb-0 font-weight-bold text-dark">{{ $p->mesa->numero }}</h5>
                            <small class="text-muted">Pedido #{{ $p->id }}</small>
                        </td>
                        <td>
                            <i class="fas fa-user-circle text-muted mr-1"></i> {{ $p->user->name }}
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1">
                                <i class="far fa-clock text-primary mr-1"></i> {{ $p->created_at->format('H:i A') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-info shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDetalle-{{ $p->id }}">
                                <i class="fas fa-eye mr-1"></i> Ver Detalle
                            </button>
                        </td>
                        <td>
                            <h4 class="mb-0 font-weight-bold text-success">S/ {{ number_format($p->total, 2) }}</h4>
                        </td>
                        <td class="text-center pr-4">
                            <form action="{{ route('caja.cobrar-pendiente', $p->id) }}" method="POST">
                                @csrf
                                <div class="input-group shadow-sm">
                                    <select name="metodo_pago" class="form-select form-select-sm" style="border-radius: 6px 0 0 6px;" required>
                                        <option value="efectivo">💵 Efectivo</option>
                                        <option value="tarjeta">💳 Tarjeta</option>
                                        <option value="yape">📱 Yape</option>
                                        <option value="plin">📱 Plin</option>
                                    </select>
                                    <button type="submit" class="btn btn-success btn-sm font-weight-bold px-3">
                                        <i class="fas fa-cash-register"></i> Cobrar
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-check-circle fa-4x mb-3 d-block text-success opacity-50"></i>
                            <h4>No hay pedidos pendientes de cobro.</h4>
                            <p class="mb-0">Todas las mesas están al día y libres.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODALES (Aquí abajo se ven perfectos)      -->
<!-- ========================================== -->
@foreach($pedidos as $p)
    <div class="modal fade" id="modalDetalle-{{ $p->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header bg-light border-bottom-0" style="border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-list text-primary mr-2"></i> Detalle: {{ $p->mesa->numero }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <table class="table table-sm table-borderless">
                        <thead class="border-bottom">
                            <tr>
                                <th class="text-muted">Cant.</th>
                                <th class="text-muted">Producto</th>
                                <th class="text-right text-muted">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($p->detalles as $d)
                            <tr>
                                <td class="font-weight-bold">{{ $d->cantidad }}</td>
                                <td>{{ $d->producto->nombre }}</td>
                                <td class="text-right">S/ {{ number_format($d->cantidad * $d->precio_unitario, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer bg-light border-top-0 d-flex justify-content-between" style="border-radius: 0 0 12px 12px;">
                    <span class="font-weight-bold text-muted">TOTAL:</span>
                    <h3 class="mb-0 font-weight-bold text-success">S/ {{ number_format($p->total, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection