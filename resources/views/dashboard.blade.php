@extends('layouts.panel')

@section('page_heading', 'Panel de Control')
@section('page_subheading', 'Resumen general de Wayra Café')

@section('page_content')

<!-- AVISO DE CAJA -->
@if(!$cajaAbierta)
    <div class="alert alert-warning shadow-sm border-start border-warning border-4 mb-4">
        <h5 class="mb-1 text-dark font-weight-bold"><i class="fas fa-exclamation-triangle text-warning mr-2"></i> Caja Cerrada</h5>
        <p class="mb-0 text-dark">Para comenzar a registrar ventas, debes <a href="{{ route('caja.index') }}" class="font-weight-bold text-primary"><u>abrir la caja aquí</u></a>.</p>
    </div>
@else
    <div class="alert alert-success shadow-sm border-start border-success border-4 mb-4">
        <h5 class="mb-1 text-dark font-weight-bold"><i class="fas fa-check-circle text-success mr-2"></i> Caja Abierta</h5>
        <p class="mb-0 text-dark">Turno iniciado a las {{ $cajaAbierta->hora_apertura->format('H:i A') }}. Todo listo para vender.</p>
    </div>
@endif

<!-- TARJETAS KPI -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info shadow-sm">
            <div class="inner">
                <h3 class="font-weight-bold">S/ {{ number_format($stats['ventas_hoy'], 2) }}</h3>
                <p>Ventas del turno</p>
            </div>
            <div class="icon"><i class="fas fa-cash-register"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning shadow-sm">
            <div class="inner">
                <h3 class="font-weight-bold">{{ $stats['mesas_ocupadas'] }}/{{ $stats['mesas_totales'] }}</h3>
                <p class="text-dark">Mesas Ocupadas</p>
            </div>
            <div class="icon"><i class="fas fa-chair"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger shadow-sm">
            <div class="inner">
                <h3 class="font-weight-bold">{{ $stats['insumos_criticos'] }}</h3>
                <p>Insumos Críticos</p>
            </div>
            <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success shadow-sm">
            <div class="inner">
                <h3 class="font-weight-bold">{{ $stats['productos_activos'] }}</h3>
                <p>Productos Activos</p>
            </div>
            <div class="icon"><i class="fas fa-coffee"></i></div>
        </div>
    </div>
</div>

<!-- TABLAS INFERIORES -->
<div class="row mt-2">
    <!-- Top Productos -->
    <div class="col-md-6">
        <div class="card card-outline card-primary shadow-sm h-100">
            <div class="card-header bg-white">
                <h3 class="card-title font-weight-bold"><i class="fas fa-trophy text-warning mr-2"></i> Top 5 Productos</h3>
            </div>
            <div class="card-body p-0">
                @if($topProductos->isEmpty())
                    <p class="text-center text-muted py-5">Aún no hay ventas registradas en este turno.</p>
                @else
                    <table class="table table-striped mb-0">
                        <tbody>
                            @foreach($topProductos as $tp)
                            <tr>
                                <td class="align-middle font-weight-bold">{{ $tp->nombre }}</td>
                                <td class="text-right align-middle">
                                    <span class="badge bg-primary px-3 py-2" style="color: white !important; font-size: 0.9rem;">
                                        {{ $tp->total_vendidos }} uds.
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Últimos Pedidos -->
    <div class="col-md-6">
        <div class="card card-outline card-success shadow-sm h-100">
            <div class="card-header bg-white">
                <h3 class="card-title font-weight-bold"><i class="fas fa-receipt mr-2"></i> Últimos Pedidos</h3>
            </div>
            <div class="card-body p-0">
                @if($ultimosPedidos->isEmpty())
                    <p class="text-center text-muted py-5">No hay pedidos registrados aún.</p>
                @else
                    <table class="table table-striped mb-0">
                        <tbody>
                            @foreach($ultimosPedidos as $p)
                            <tr>
                                <td class="align-middle text-muted">#{{ $p->id }}</td>
                                <td class="align-middle font-weight-bold">{{ $p->mesa->numero ?? '—' }}</td>
                                <td class="align-middle">S/ {{ number_format($p->total, 2) }}</td>
                                <td class="text-right align-middle">
                                    @if($p->estado == 'pagado')
                                        <!-- Etiqueta Pagado: Letra blanca sobre fondo verde oscuro -->
                                        <span class="badge bg-success px-3 py-2" style="color: white !important; font-size: 0.85rem;">
                                            Pagado
                                        </span>
                                    @elseif($p->estado == 'abierto')
                                        <!-- Etiqueta Abierto: Letra oscura sobre fondo amarillo -->
                                        <span class="badge bg-warning px-3 py-2" style="color: #212529 !important; font-size: 0.85rem;">
                                            Abierto
                                        </span>
                                    @else
                                        <!-- Etiqueta Anulado -->
                                        <span class="badge bg-secondary px-3 py-2" style="color: white !important; font-size: 0.85rem;">
                                            Anulado
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection