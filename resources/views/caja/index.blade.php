@extends('layouts.panel')

@section('page_heading', 'Caja y Turnos')
@section('page_subheading', 'Apertura y cierre de caja del día')

@section('page_content')

@if($turnoActivo)
    <!-- Turno Abierto -->
    <div class="row">
        <div class="col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>ABIERTO</h3>
                    <p>Turno iniciado a las {{ $turnoActivo->hora_apertura->format('H:i A') }}</p>
                </div>
                <div class="icon"><i class="fas fa-lock-open"></i></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>S/ {{ number_format($turnoActivo->monto_inicial, 2) }}</h3>
                    <p>Monto inicial en caja</p>
                </div>
                <div class="icon"><i class="fas fa-coins"></i></div>
            </div>
        </div>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-body text-center">
            <h4 class="mb-4">¿Terminaste tu turno?</h4>
            <form action="{{ route('caja.cerrar') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-lg px-5" onclick="return confirm('¿Estás seguro de cerrar la caja? Ya no podrás registrar ventas hasta abrir un nuevo turno.')">
                    <i class="fas fa-lock mr-2"></i> Cerrar Caja del Turno
                </button>
            </form>
        </div>
    </div>

@else
    <!-- No hay turno activo -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="callout callout-info mb-4 shadow-sm">
                <h5><i class="fas fa-info-circle"></i> Caja Cerrada</h5>
                <p class="mb-0">Actualmente no hay un turno abierto. Para comenzar a registrar ventas, debes abrir la caja indicando el monto inicial.</p>
            </div>

            <div class="card card-primary card-outline shadow-sm">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cash-register mr-2"></i> Abrir Turno / Caja</h3>
                </div>
                <form action="{{ route('caja.abrir') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Monto Inicial en Caja (S/)</label>
                            <input type="number" step="0.01" name="monto_inicial" class="form-control" placeholder="Ej. 100.00" required>
                            <small class="text-muted">Ingresa el dinero en efectivo con el que empiezas el día.</small>
                        </div>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Descripción / Turno</label>
                            <input type="text" name="descripcion" class="form-control" placeholder="Ej. Turno Mañana" required>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-lock-open mr-2"></i> Abrir Caja e Iniciar Turno
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@endsection