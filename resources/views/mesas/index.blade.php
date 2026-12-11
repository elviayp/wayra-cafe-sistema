@extends('layouts.panel')

@section('page_heading', 'Mapa de Mesas')
@section('page_subheading', 'Estado en tiempo real del salón y terraza')

@section('page_content')

<div class="card mb-4">
    <div class="card-body">
        <strong class="mr-3"><i class="fas fa-info-circle"></i> Leyenda:</strong>
        <span class="badge badge-success">Libre</span>
        <span class="badge badge-danger">Ocupada</span>
        <span class="badge badge-warning">Por cobrar</span>
        <span class="badge" style="background-color: #6A1B9A; color: white;">Reservada</span>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-building mr-2"></i>Piso 1 · Salón</h3></div>
            <div class="card-body">
                <div class="row">
                    @foreach($mesasPiso1 as $mesa)
                        <div class="col-4 col-md-3 mb-2">
                            @include('mesas._card', ['mesa' => $mesa])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-tree mr-2"></i>Piso 2 · Terraza</h3></div>
            <div class="card-body">
                <div class="row">
                    @foreach($mesasPiso2 as $mesa)
                        <div class="col-4 col-md-3 mb-2">
                            @include('mesas._card', ['mesa' => $mesa])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.querySelectorAll('.mesa-card').forEach(card => {
    card.addEventListener('click', () => {
        const id = card.dataset.mesaId;
        const estado = card.dataset.mesaEstado;
        
        if (estado === 'libre') {
            // Si está libre, abrimos un nuevo pedido en el POS
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/pos/abrir/${id}`;
            form.innerHTML = '@csrf';
            document.body.appendChild(form);
            form.submit();
        } else {
            // Si está ocupada, reservada o por cobrar, vamos a los detalles de la mesa
            window.location.href = `/mesas/${id}`;
        }
    });
});
</script>
@endpush