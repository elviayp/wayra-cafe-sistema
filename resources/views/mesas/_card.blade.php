@php
    $colores = [
        'libre' => 'bg-success',
        'ocupada' => 'bg-danger',
        'por_cobrar' => 'bg-warning text-dark',
        'reservada' => 'bg-purple'
    ];
    $colorClass = $colores[$mesa->estado] ?? 'bg-secondary';

    // Lógica de redirección directa
    $url = $mesa->estado === 'libre' 
        ? route('mesas.abrir', $mesa->id) 
        : route('mesas.show', $mesa->id);
        
    // Buscar si la mesa tiene una reserva activa (para mostrar el nombre)
    $reservaActiva = null;
    if($mesa->estado === 'reservada') {
        $reservaActiva = \App\Models\Reserva::where('mesa_id', $mesa->id)
            ->where('fecha_hora', '>=', now()->subHours(2)) // Tolerancia de 2 horas
            ->orderBy('fecha_hora', 'asc')
            ->first();
    }
@endphp

<a href="{{ $url }}" class="text-decoration-none">
    <div class="mesa-card {{ $colorClass }} text-white rounded shadow-sm p-3 text-center mb-3" 
         style="cursor:pointer; transition: 0.2s; min-height: 100px; display: flex; flex-direction: column; justify-content: center;">
        
        <h4 class="mb-0 font-weight-bold" style="{{ $mesa->estado === 'por_cobrar' ? 'color:#333;' : '' }}">{{ $mesa->numero }}</h4>
        <small class="text-uppercase" style="{{ $mesa->estado === 'por_cobrar' ? 'color:#333;' : '' }}">{{ $mesa->estado }}</small>
        
        {{-- Mostrar total si está ocupada --}}
        @if($mesa->estado !== 'libre' && $mesa->pedidoActivo)
            <div class="mt-2 pt-2 border-top" style="border-color: rgba(255,255,255,0.3) !important;">
                <span class="badge badge-light font-weight-bold" style="font-size: 0.9rem;">
                    S/ {{ number_format($mesa->pedidoActivo->total, 2) }}
                </span>
            </div>
        @endif

        {{-- Mostrar el nombre de la reserva si está reservada --}}
        @if($mesa->estado === 'reservada' && $reservaActiva)
            <div class="mt-2 pt-2 border-top" style="border-color: rgba(255,255,255,0.3) !important;">
                <small class="d-block text-white" style="font-size: 0.75rem; opacity: 0.9;">
                    <i class="fas fa-user mr-1"></i> {{ $reservaActiva->nombre_cliente }}
                </small>
            </div>
        @endif
    </div>
</a>