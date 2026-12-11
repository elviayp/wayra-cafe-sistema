@extends('layouts.panel')

@section('page_heading', 'Cierre de Caja y Reportes')
@section('page_subheading', 'Documento oficial de ventas')

@section('page_content')

<!-- BOTÓN DE IMPRIMIR (Oculto al imprimir) -->
<div class="mb-3 d-print-none">
    <button onclick="imprimirReporte()" class="btn btn-primary btn-lg shadow-sm">
        <i class="fas fa-print mr-2"></i> Imprimir Reporte
    </button>
    <a href="{{ route('reportes.index') }}" class="btn btn-secondary btn-lg ml-2 shadow-sm">
        <i class="fas fa-sync-alt mr-2"></i> Actualizar
    </a>
</div>

<!-- FILTRO DE FECHAS (Oculto al imprimir) -->
<div class="card mb-4 shadow-sm d-print-none">
    <div class="card-body">
        <form method="GET" action="{{ route('reportes.index') }}" class="row align-items-end">
            <div class="col-md-4">
                <label class="font-weight-bold">Desde:</label>
                <input type="datetime-local" name="desde" 
                       value="{{ \Carbon\Carbon::parse($desde)->format('Y-m-d\TH:i') }}" 
                       class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="font-weight-bold">Hasta:</label>
                <input type="datetime-local" name="hasta" 
                       value="{{ \Carbon\Carbon::parse($hasta)->format('Y-m-d\TH:i') }}" 
                       class="form-control" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100 shadow-sm">
                    <i class="fas fa-search"></i> Generar Reporte
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ÁREA DEL DOCUMENTO (Lo único que se imprime) -->
<div class="card shadow-sm border-0" id="documentoImprimible">
    <div class="card-body p-5">
        
        <!-- Encabezado de la Factura -->
        <div class="text-center mb-4 border-bottom pb-3">
            <h1 class="font-weight-bold mb-0" style="font-family: 'Montserrat', sans-serif;">☕ WAYRA CAFÉ</h1>
            <p class="text-muted mb-0">Av. Principal 123 - Lima, Perú</p>
            <p class="text-muted mb-0">RUC: 12345678901 | Teléfono: 999 888 777</p>
            <hr>
            <h3 class="font-weight-bold mt-3">REPORTE DE CIERRE DE CAJA</h3>
            <p class="mb-0"><strong>Periodo:</strong> {{ \Carbon\Carbon::parse($desde)->format('d/m/Y H:i') }} al {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y H:i') }}</p>
            @if($turnoActivo)
                <p class="mb-0"><strong>Cajero a Cargo:</strong> {{ auth()->user()->name }}</p>
            @endif
        </div>

        <!-- Resumen de Caja -->
        <div class="row mb-4">
            <div class="col-6">
                <h5 class="font-weight-bold border-bottom pb-2">RESUMEN GENERAL</h5>
                <p class="mb-1"><strong>Total Pedidos:</strong> {{ $cantidadPedidos }}</p>
                <p class="mb-1"><strong>Monto Inicial:</strong> S/ {{ $turnoActivo ? number_format($turnoActivo->monto_inicial, 2) : '0.00' }}</p>
                <p class="mb-1"><strong>Ventas del Turno:</strong> S/ {{ number_format($totalVentas, 2) }}</p>
                <h4 class="font-weight-bold mt-2 text-success">TOTAL EN CAJA: S/ {{ number_format(($turnoActivo ? $turnoActivo->monto_inicial : 0) + $totalVentas, 2) }}</h4>
            </div>
            <div class="col-6">
                <h5 class="font-weight-bold border-bottom pb-2">DESGLOSE POR PAGO</h5>
                <p class="mb-1"><strong>Efectivo 💵:</strong> S/ {{ number_format($efectivo, 2) }}</p>
                <p class="mb-1"><strong>Tarjeta 💳:</strong> S/ {{ number_format($tarjeta, 2) }}</p>
                <p class="mb-1"><strong>Yape 📱:</strong> S/ {{ number_format($yape, 2) }}</p>
                <p class="mb-1"><strong>Plin 📱:</strong> S/ {{ number_format($plin, 2) }}</p>
            </div>
        </div>

        <!-- Tabla de Transacciones -->
        <h5 class="font-weight-bold border-bottom pb-2 mt-4">DETALLE DE TRANSACCIONES</h5>
        <table class="table table-sm table-bordered mt-3">
            <thead class="bg-light">
                <tr>
                    <th>N°</th>
                    <th>Fecha/Hora</th>
                    <th>Mesa</th>
                    <th>Cajero</th>
                    <th>Método</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $v)
                <tr>
                    <td>#{{ $v->id }}</td>
                    <td>{{ $v->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $v->mesa->numero ?? '—' }}</td>
                    <td>{{ $v->user->name }}</td>
                    <td>{{ strtoupper($v->metodo_pago) }}</td>
                    <td class="text-right">S/ {{ number_format($v->total, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No hay ventas en este rango de fechas.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="font-weight-bold bg-light">
                    <td colspan="5" class="text-right">TOTAL GENERAL:</td>
                    <td class="text-right">S/ {{ number_format($totalVentas, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Pie de Firma -->
        <div class="row mt-5 pt-5">
            <div class="col-6 text-center">
                <div class="border-top pt-2 w-75 mx-auto">
                    <p class="mb-0">Firma del Cajero</p>
                    <p class="small text-muted">{{ auth()->user()->name }}</p>
                </div>
            </div>
            <div class="col-6 text-center">
                <div class="border-top pt-2 w-75 mx-auto">
                    <p class="mb-0">Firma del Administrador</p>
                    <p class="small text-muted">Wayra Café</p>
                </div>
            </div>
        </div>

        <!-- Mensaje final -->
        <div class="text-center mt-4 text-muted small">
            <p>Documento generado automáticamente por el Sistema de Gestión Wayra Café - {{ date('Y') }}</p>
        </div>

    </div>
</div>

@endsection

@push('js')
<script>
    function imprimirReporte() {
        // Capturamos solo el contenido de la factura (sin el menú ni la barra)
        var contenido = document.getElementById('documentoImprimible').innerHTML;
        
        // Abrimos una nueva ventana pequeña
        var ventana = window.open('', '_blank', 'width=800,height=700');
        
        // Escribimos el HTML limpio con los estilos de Bootstrap
        ventana.document.write(`
            <html>
            <head>
                <title>Reporte Cierre de Caja - Wayra Café</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    body { padding: 30px; font-family: sans-serif; background: white; color: #333; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f4f4f4; }
                    .text-center { text-align: center; }
                    .text-right { text-align: right; }
                    .text-success { color: #28a745; }
                    .text-muted { color: #6c757d; }
                    .border-bottom { border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; }
                    h1, h2, h3, h4, h5 { margin-top: 0; margin-bottom: 10px; }
                    .row { display: flex; flex-wrap: wrap; margin-right: -15px; margin-left: -15px; }
                    .col-6 { flex: 0 0 50%; max-width: 50%; padding: 0 15px; }
                    .mt-5 { margin-top: 3rem !important; }
                    .pt-5 { padding-top: 3rem !important; }
                    .w-75 { width: 75% !important; }
                    .mx-auto { margin-right: auto !important; margin-left: auto !important; }
                    .mb-0 { margin-bottom: 0 !important; }
                    .mb-1 { margin-bottom: 0.25rem !important; }
                    .mb-4 { margin-bottom: 1.5rem !important; }
                    .mt-4 { margin-top: 1.5rem !important; }
                    .mt-3 { margin-top: 1rem !important; }
                    .mt-2 { margin-top: 0.5rem !important; }
                    .pb-2 { padding-bottom: 0.5rem !important; }
                    .pb-3 { padding-bottom: 1rem !important; }
                    .small { font-size: 80%; }
                    hr { margin-top: 1rem; margin-bottom: 1rem; border: 0; border-top: 1px solid rgba(0,0,0,.1); }
                </style>
            </head>
            <body onload="window.print()">
                ${contenido}
            </body>
            </html>
        `);
        
        ventana.document.close();
    }
</script>
@endpush