@extends('layouts.panel')

@section('page_heading', 'Ticket de Venta')
@section('page_subheading', 'Pedido #' . $pedido->id)

@section('page_content')

@php
    // CORRECCIÓN: Buscamos el archivo .jpeg porque así se llama en tu carpeta
    $logoPath = public_path('img/logo-wayra.jpeg'); 
    $logoBase64 = '';
    
    if (file_exists($logoPath)) {
        $logoData = file_get_contents($logoPath);
        // CORRECCIÓN: El tipo MIME debe ser image/jpeg
        $logoBase64 = 'data:image/jpeg;base64,' . base64_encode($logoData);
    }
@endphp

<div class="row justify-content-center">
    <div class="col-md-5">
        
        <!-- ÁREA DEL TICKET (Lo que se ve en pantalla) -->
        <div class="card shadow-sm border-0" id="ticketImprimible">
            <div class="card-body text-center">
                
                <!-- AQUÍ SE MUESTRA EL LOGO -->
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo" style="width: 80px; height: 80px; object-fit: contain; margin-bottom: 10px;">
                @endif
                
                <h3 class="mb-0">Wayra Café</h3>
                <p class="text-muted small">Av. Principal 123 - Lima<br>RUC: 12345678901</p>
                <hr>
                <div class="text-left small mb-3">
                    <div><strong>Fecha:</strong> {{ $pedido->updated_at->format('d/m/Y H:i') }}</div>
                    <div><strong>Mesa:</strong> {{ $pedido->mesa->numero }}</div>
                    <div><strong>Cajero:</strong> {{ $pedido->user->name }}</div>
                    <div><strong>Pago:</strong> {{ strtoupper($pedido->metodo_pago) }}</div>
                </div>
                <hr>
                <table class="table table-sm text-left small">
                    <thead>
                        <tr><th>Cant.</th><th>Producto</th><th class="text-right">Total</th></tr>
                    </thead>
                    <tbody>
                        @foreach($pedido->detalles as $d)
                        <tr>
                            <td>{{ $d->cantidad }}</td>
                            <td>{{ $d->producto->nombre }}</td>
                            <td class="text-right">S/ {{ number_format($d->cantidad * $d->precio_unitario, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <hr>
                <h4 class="text-right font-weight-bold">TOTAL: S/ {{ number_format($pedido->total, 2) }}</h4>
                <hr>
                <p class="small text-muted mb-0">¡Gracias por su visita!</p>
            </div>
        </div>

        <!-- BOTONES (No se imprimen) -->
        <div class="card-footer text-center bg-white d-print-none mt-3 border-0">
            <button onclick="imprimirTicket()" class="btn btn-primary shadow-sm px-4">
                <i class="fas fa-print mr-2"></i> Imprimir Ticket
            </button>
            <a href="{{ route('mesas.index') }}" class="btn btn-secondary shadow-sm ml-2 px-4">Volver al Mapa</a>
        </div>
        
    </div>
</div>
@endsection

@push('js')
<script>
    function imprimirTicket() {
        var contenido = document.getElementById('ticketImprimible').innerHTML;
        
        var iframe = document.createElement('iframe');
        iframe.style.position = 'absolute';
        iframe.style.width = '0px';
        iframe.style.height = '0px';
        iframe.style.border = 'none';
        document.body.appendChild(iframe);

        var doc = iframe.contentWindow.document;
        doc.open();
        doc.write(`
            <html>
            <head>
                <title>Ticket - Wayra Café</title>
                <style>
                    @page { margin: 10mm; }
                    body { 
                        font-family: 'Courier New', Courier, monospace; 
                        font-size: 14px; 
                        color: #000; 
                        background: #fff;
                        margin: 0;
                        padding: 0;
                    }
                    .ticket-wrapper {
                        max-width: 320px;
                        margin: 0 auto;
                    }
                    .text-center { text-align: center; }
                    .text-left { text-align: left; }
                    .text-right { text-align: right; }
                    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                    th { border-bottom: 1px solid #000; padding-bottom: 5px; text-align: left; font-size: 13px; }
                    td { border-bottom: 1px dashed #ccc; padding: 8px 0; font-size: 13px; }
                    hr { border-top: 1px dashed #000; border-bottom: none; margin: 10px 0; }
                    h3 { font-size: 22px; margin: 5px 0; }
                    h4 { font-size: 18px; margin: 5px 0; }
                    p { margin: 3px 0; }
                    img { width: 90px; height: auto; margin-bottom: 10px; }
                    .small { font-size: 13px; }
                    .text-muted { color: #444; }
                </style>
            </head>
            <body>
                <div class="ticket-wrapper">
                    ${contenido}
                </div>
            </body>
            </html>
        `);
        doc.close();

        iframe.contentWindow.focus();
        
        setTimeout(function() {
            iframe.contentWindow.print();
        }, 500);
        
        setTimeout(function() {
            document.body.removeChild(iframe);
        }, 1500);
    }
</script>
@endpush