@extends('layouts.panel')

@section('page_heading', 'Gestión de Empleados')
@section('page_subheading', 'Administra el personal de Wayra Café')

@section('page_content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <a href="{{ route('empleados.create') }}" class="btn btn-primary shadow-sm px-3">
        <i class="fas fa-plus mr-2"></i> Nuevo Empleado
    </a>
    <span class="text-muted">Total de empleados: <strong>{{ $empleados->total() }}</strong></span>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="pl-4 py-3">ID</th>
                    <th class="py-3">Nombre</th>
                    <th class="py-3">Correo Electrónico</th>
                    <th class="py-3">Registro</th>
                    <th class="text-center py-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($empleados as $emp)
                <tr>
                    <td class="pl-4 align-middle font-weight-bold">#{{ $emp->id }}</td>
                    <td class="align-middle">
                        <div class="font-weight-bold text-dark">{{ $emp->name }}</div>
                        @if($emp->id === auth()->id())
                            <span class="badge badge-success mt-1">Tú (En sesión)</span>
                        @endif
                    </td>
                    <td class="align-middle">{{ $emp->email }}</td>
                    <td class="align-middle">{{ $emp->created_at->format('d/m/Y') }}</td>
                    <td class="text-center align-middle">
                        
                        <!-- Contenedor con gap-2 para separar los botones -->
                        <div class="d-flex justify-content-center gap-2">
                            
                            <!-- Botón Editar -->
                            <a href="{{ route('empleados.edit', $emp->id) }}" class="btn btn-sm btn-primary shadow-sm px-3">
                                <i class="fas fa-edit"></i> Editar
                            </a>

                            <!-- Botón Eliminar -->
                            @if($emp->id !== auth()->id())
                            <form id="delete-form-{{ $emp->id }}" action="{{ route('empleados.destroy', $emp->id) }}" method="POST" class="m-0">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger shadow-sm px-3" onclick="eliminarEmpleado({{ $emp->id }}, '{{ $emp->name }}')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                            @endif
                            
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="fas fa-users fa-3x mb-3 d-block text-secondary"></i>
                        <h5>No hay empleados registrados aún.</h5>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white border-top">
        {{ $empleados->links() }}
    </div>
</div>
@endsection

@push('css')
<style>
    /* Forzar la separación entre botones */
    .gap-2 {
        gap: 0.75rem !important;
    }
    
    /* Efecto 3D en los botones */
    .btn-primary, .btn-danger {
        transition: all 0.3s ease;
        border-radius: 6px;
        font-weight: 600;
    }
    .btn-primary:hover, .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2) !important;
    }
</style>
@endpush

@push('js')
<script>
    function eliminarEmpleado(id, nombre) {
        Swal.fire({
            title: '¿Estás seguro?',
            html: "Vas a eliminar al empleado: <br><strong>" + nombre + "</strong>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash mr-1"></i> Sí, eliminar',
            cancelButtonText: 'Cancelar',
            customClass: {
                confirmButton: 'btn btn-danger btn-lg mx-2',
                cancelButton: 'btn btn-secondary btn-lg mx-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endpush