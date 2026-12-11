@extends('layouts.panel')

@section('page_heading', 'Control de Asistencia')
@section('page_subheading', 'Registro de entradas y salidas del personal')

@section('page_content')

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title"><i class="fas fa-clock text-primary mr-2"></i> Registro de Horarios</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="pl-4 py-3">Empleado</th>
                    <th class="py-3">Fecha</th>
                    <th class="py-3">Hora de Entrada</th>
                    <th class="py-3">Hora de Salida</th>
                    <th class="py-3">Total Horas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($asistencias as $a)
                <tr>
                    <td class="pl-4 align-middle font-weight-bold">{{ $a->user->name }}</td>
                    <td class="align-middle">{{ $a->hora_entrada->format('d/m/Y') }}</td>
                    
                    <!-- Hora de Entrada -->
                    <td class="align-middle">
                        <span class="badge bg-success px-3 py-2" style="font-size: 0.9rem; color: white !important;">
                            <i class="fas fa-sign-in-alt mr-1"></i> {{ $a->hora_entrada->format('H:i A') }}
                        </span>
                    </td>
                    
                    <!-- Hora de Salida -->
                    <td class="align-middle">
                        @if($a->hora_salida)
                            <span class="badge bg-danger px-3 py-2" style="font-size: 0.9rem; color: white !important;">
                                <i class="fas fa-sign-out-alt mr-1"></i> {{ $a->hora_salida->format('H:i A') }}
                            </span>
                        @else
                            <div class="d-flex flex-column align-items-start">
                                <span class="badge bg-warning px-3 py-2 mb-1" style="font-size: 0.9rem; color: #212529 !important;">
                                    <i class="fas fa-hourglass-half mr-1"></i> En turno...
                                </span>
                                <!-- BOTÓN PARA FORZAR SALIDA (CON SWEETALERT) -->
                                <form id="form-forzar-{{ $a->id }}" action="{{ route('asistencias.forzar', $a->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-1 shadow-sm" onclick="confirmarCierre({{ $a->id }}, '{{ $a->user->name }}')">
                                        <i class="fas fa-stop-circle mr-1"></i> Cerrar turno
                                    </button>
                                </form>
                            </div>
                        @endif
                    </td>
                    
                    <!-- Total Horas -->
                    <td class="align-middle">
                        @if($a->hora_salida)
                            @php
                                $minutosTotales = $a->hora_entrada->diffInMinutes($a->hora_salida);
                                $horas = floor($minutosTotales / 60);
                                $minutos = $minutosTotales % 60;
                            @endphp
                            <span class="font-weight-bold text-dark">
                                @if($horas > 0)
                                    {{ $horas }} hrs 
                                @endif
                                {{ $minutos }} min
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="fas fa-clock fa-3x mb-3 d-block text-secondary"></i>
                        <h5>No hay registros de asistencia aún.</h5>
                        <p>Cierra sesión y vuelve a entrar para generar un registro.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white border-top">
        {{ $asistencias->links() }}
    </div>
</div>

@endsection

@push('js')
<script>
    function confirmarCierre(id, nombre) {
        Swal.fire({
            title: '¿Cerrar turno?',
            html: "Se registrará la hora de salida actual para <br><strong>" + nombre + "</strong>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-stop-circle mr-1"></i> Sí, cerrar turno',
            cancelButtonText: 'Cancelar',
            customClass: {
                confirmButton: 'btn btn-danger btn-lg mx-2',
                cancelButton: 'btn btn-secondary btn-lg mx-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-forzar-' + id).submit();
            }
        })
    }
</script>
@endpush