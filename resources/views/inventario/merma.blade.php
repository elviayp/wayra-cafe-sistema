@extends('layouts.panel')

@section('page_heading', 'Registrar Merma')
@section('page_subheading', 'Descuenta insumos vencidos, derramados o de muestra')

@section('page_content')

<div class="row justify-content-center">
    <div class="col-md-8">
        
        <!-- Tarjeta de Advertencia -->
        <div class="callout callout-warning mb-4 shadow-sm" style="border-left: 5px solid #ffc107; background-color: #fff; padding: 1rem; border-radius: 4px;">
            <h5 class="mb-1"><i class="fas fa-exclamation-triangle text-warning"></i> ¡Atención!</h5>
            <p class="mb-0 text-muted">Al registrar una merma, la cantidad seleccionada se restará automáticamente del stock actual del insumo. Esta acción no se puede deshacer.</p>
        </div>

        <div class="card card-danger card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-trash-alt mr-2"></i> Formulario de Merma</h3>
            </div>
            
            <form method="POST" action="{{ route('inventario.merma.guardar') }}">
                @csrf
                <div class="card-body">
                    
                    <div class="form-group mb-4">
                        <label class="font-weight-bold">Insumo afectado</label>
                        <select name="insumo_id" class="form-select" required id="selectInsumo">
                            <option value="">Selecciona un insumo...</option>
                            @foreach($insumos as $insumo)
                                <option value="{{ $insumo->id }}" data-stock="{{ $insumo->stock_actual }}" data-unidad="{{ $insumo->unidad_medida }}">
                                    {{ $insumo->nombre }} (Stock: {{ number_format($insumo->stock_actual, 2) }} {{ $insumo->unidad_medida }})
                                </option>
                            @endforeach
                        </select>
                        <small id="stockDisponible" class="text-muted mt-1 d-none">
                            <i class="fas fa-info-circle"></i> Stock disponible para descontar: <strong>0</strong>
                        </small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="font-weight-bold">Cantidad a descartar</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="cantidad" class="form-control" placeholder="0.00" required>
                                <div class="input-group-append">
                                    <span class="input-group-text" id="txtUnidad">Unidad</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <label class="font-weight-bold">Motivo de la merma</label>
                            <select name="motivo" class="form-select" required>
                                <option value="Vencimiento">Vencimiento / Caducidad</option>
                                <option value="Derrame / Rotura">Derrame / Rotura</option>
                                <option value="Muestra / Cortesía">Muestra / Cortesía</option>
                                <option value="Error de preparación">Error de preparación</option>
                                <option value="Otro">Otro motivo</option>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="{{ route('inventario.index') }}" class="btn btn-secondary px-4">
                        <i class="fas fa-arrow-left"></i> Volver al Inventario
                    </a>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="fas fa-check"></i> Confirmar Merma
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectInsumo = document.getElementById('selectInsumo');
        const stockDisponible = document.getElementById('stockDisponible');
        const txtUnidad = document.getElementById('txtUnidad');

        selectInsumo.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stock = selectedOption.getAttribute('data-stock');
            const unidad = selectedOption.getAttribute('data-unidad');

            if (stock !== null && stock !== "") {
                // Mostramos el stock
                stockDisponible.classList.remove('d-none');
                stockDisponible.querySelector('strong').textContent = parseFloat(stock).toFixed(2) + ' ' + unidad;
                
                // Actualizamos el texto de la unidad al lado del input
                txtUnidad.textContent = unidad;
            } else {
                stockDisponible.classList.add('d-none');
                txtUnidad.textContent = 'Unidad';
            }
        });
    });
</script>
@endpush