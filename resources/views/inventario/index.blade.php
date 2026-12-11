@extends('layouts.panel')

@section('page_heading', 'Inventario y Almacén')
@section('page_subheading', 'Control de insumos por categoría')

@section('page_content')

<!-- Tarjetas de Resumen -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="small-box bg-success shadow-sm">
            <div class="inner">
                <h3>{{ $totalInsumos }}</h3>
                <p>Total de Insumos</p>
            </div>
            <div class="icon"><i class="fas fa-boxes"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-warning shadow-sm">
            <div class="inner">
                <h3>{{ $stockBajo }}</h3>
                <p>Por Reponer (Stock Bajo)</p>
            </div>
            <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-danger shadow-sm">
            <div class="inner">
                <h3>{{ $agotados }}</h3>
                <p>Insumos Agotados</p>
            </div>
            <div class="icon"><i class="fas fa-times-circle"></i></div>
        </div>
    </div>
</div>

<!-- Barra de Búsqueda y Botones -->
<div class="card mb-4 shadow-sm">
    <div class="card-body d-flex justify-content-between align-items-center">
        <form method="GET" action="{{ route('inventario.index') }}" class="d-flex w-50">
            <input type="text" name="buscar" class="form-control mr-2" placeholder="Buscar insumo por nombre..." value="{{ $buscar }}">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            @if($buscar)
                <a href="{{ route('inventario.index') }}" class="btn btn-secondary ml-2">Limpiar</a>
            @endif
        </form>
        
        <div>
            <a href="{{ route('inventario.create') }}" class="btn btn-success shadow-sm mr-2">
                <i class="fas fa-plus mr-1"></i> Nuevo Insumo
            </a>
            <a href="{{ route('inventario.merma') }}" class="btn btn-danger shadow-sm">
                <i class="fas fa-minus-circle mr-1"></i> Registrar Merma
            </a>
        </div>
    </div>
</div>

<!-- Pestañas por Categoría -->
<div class="card shadow-sm">
    <div class="card-header bg-white border-bottom p-0">
        <ul class="nav nav-tabs nav-fill" id="inventarioTabs" role="tablist">
            @foreach($categorias as $index => $categoria)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $index === 0 ? 'active' : '' }} font-weight-bold" 
                            id="tab-{{ $categoria->id }}" 
                            data-bs-toggle="tab" 
                            data-bs-target="#content-{{ $categoria->id }}" 
                            type="button" role="tab">
                        {{ $categoria->nombre }}
                    </button>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="card-body p-0">
        <div class="tab-content" id="inventarioTabsContent">
            @foreach($categorias as $index => $categoria)
                <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" 
                     id="content-{{ $categoria->id }}" role="tabpanel">
                    
                    <table class="table table-striped table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="pl-4">Insumo</th>
                                <th>Stock Actual</th>
                                <th>Stock Mínimo</th>
                                <th class="text-center">Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categoria->insumos as $insumo)
                            <tr>
                                <td class="pl-4 font-weight-bold align-middle">{{ $insumo->nombre }}</td>
                                <td class="align-middle font-weight-bold" style="font-size: 1.1rem;">
                                    {{ number_format($insumo->stock_actual, 2) }} 
                                    <small class="text-muted">{{ $insumo->unidad_medida }}</small>
                                </td>
                                <td class="align-middle text-muted">{{ number_format($insumo->stock_minimo, 2) }}</td>
                                <td class="text-center align-middle">
                                    @if($insumo->stock_actual <= 0)
                                        <span class="badge bg-danger px-3 py-2" style="color: white !important;">CRÍTICO</span>
                                    @elseif($insumo->stock_actual <= $insumo->stock_minimo)
                                        <span class="badge bg-warning px-3 py-2" style="color: #212529 !important;">PRECAUCIÓN</span>
                                    @else
                                        <span class="badge bg-success px-3 py-2" style="color: white !important;">SUFICIENTE</span>
                                    @endif
                                </td>
                                <td class="text-center align-middle">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('inventario.edit', $insumo->id) }}" class="btn btn-sm btn-primary shadow-sm" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form id="delete-form-insumo-{{ $insumo->id }}" action="{{ route('inventario.destroy', $insumo->id) }}" method="POST" class="m-0">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger shadow-sm" onclick="confirmarEliminar({{ $insumo->id }}, '{{ $insumo->nombre }}')" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-box-open fa-2x mb-3 d-block text-secondary opacity-50"></i>
                                    No hay insumos en esta categoría.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- HISTORIAL DE MERMAS -->
<div class="card mt-5 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-bold"><i class="fas fa-history mr-2"></i> Últimas Mermas Registradas</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Insumo</th>
                    <th>Cantidad</th>
                    <th>Motivo</th>
                    <th>Registrado por</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mermas as $m)
                <tr>
                    <td class="align-middle">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                    <td class="align-middle font-weight-bold">{{ $m->insumo->nombre }}</td>
                    <td class="align-middle text-danger font-weight-bold">
                        -{{ number_format($m->cantidad, 2) }} {{ $m->insumo->unidad_medida }}
                    </td>
                    <td class="align-middle">{{ $m->motivo }}</td>
                    <td class="align-middle">{{ $m->user->name }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No se han registrado mermas aún.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('js')
<script>
    function confirmarEliminar(id, nombre) {
        Swal.fire({
            title: '¿Eliminar insumo?',
            html: "Vas a eliminar <strong>" + nombre + "</strong> del inventario.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash mr-1"></i> Sí, eliminar',
            cancelButtonText: 'Cancelar',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-insumo-' + id).submit();
            }
        })
    }
</script>
@endpush