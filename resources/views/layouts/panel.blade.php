<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wayra Café | @yield('title', 'Panel')</title>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- CARGAMOS ADMINTLE DE FORMA MANUAL PARA EVITAR EL MODO OSCURO -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc4/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 para notificaciones elegantes -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* PALETA WAYRA CAFÉ */
        :root {
            --wayra-dark: #343a40;
            --wayra-blue: #007bff;
            --wayra-bg: #f4f6f9;
            --wayra-text: #212529;
        }
        
        body { 
            font-family: 'Source Sans Pro', sans-serif !important; 
            background-color: var(--wayra-bg) !important; 
            color: var(--wayra-text) !important; 
        }
        .main-header, .app-header { background-color: #ffffff !important; border-bottom: 1px solid #dee2e6 !important; }
        .main-sidebar, .app-sidebar { background-color: var(--wayra-dark) !important; }
        .brand-link { border-bottom: 1px solid #4b545c !important; color: #fff !important; display: flex; align-items: center; }
        .nav-sidebar .nav-link { color: #c2c7d0 !important; }
        .nav-sidebar .nav-link.active { background-color: var(--wayra-blue) !important; color: #fff !important; border-radius: 4px; }
        .nav-sidebar .nav-link:hover { background-color: rgba(255,255,255,.1) !important; color: #fff !important; }
        
        .card { background-color: #fff !important; border: none !important; box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2) !important; }
        .card-header { background-color: transparent !important; border-bottom: 1px solid rgba(0,0,0,.125) !important; }
        .table { color: #212529 !important; }
        .table td, .table th { border-color: #dee2e6 !important; }
        
        /* Tarjetas KPI del Dashboard */
        .small-box { border-radius: 4px !important; }
        .small-box h3 { color: #fff !important; }
        .small-box p { color: rgba(255,255,255,0.8) !important; }
        .bg-warning h3, .bg-warning p { color: #1f2d3d !important; }

        /* Color morado para las reservas */
        .bg-purple { background-color: #6A1B9A !important; color: white !important; }
    </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">
    <!-- BARRA SUPERIOR -->
    <nav class="app-header navbar navbar-expand bg-white">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#">{{ auth()->user()->name }}</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- MENÚ LATERAL CON LOGO -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link">
                <!-- AQUÍ ESTÁ EL LOGO -->
                <img src="{{ asset('img/logo-wayra.jpeg') }}" alt="Logo Wayra" class="brand-image" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; margin-right: 10px; margin-left: 10px;">
                <span class="brand-text fw-bold">Wayra Café</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                    <li class="nav-header">OPERACIONES</li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('mesas.index') }}" class="nav-link {{ request()->routeIs('mesas.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chair"></i><p>Mapa de Mesas</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('caja.index') }}" class="nav-link {{ request()->routeIs('caja.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cash-register"></i><p>Caja y Turnos</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('caja.pendientes') }}" class="nav-link {{ request()->routeIs('caja.pendientes') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-money-bill-wave"></i><p>Cobrar Pedidos</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('inventario.index') }}" class="nav-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-boxes"></i><p>Inventario</p>
                        </a>
                    </li>
                    
                    @if(auth()->user()->email === 'admin@wayracafe.com')
                        <li class="nav-header">ADMINISTRACIÓN</li>
                        <li class="nav-item">
                            <a href="{{ route('empleados.index') }}" class="nav-link {{ request()->routeIs('empleados.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i><p>Empleados</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('asistencias.index') }}" class="nav-link {{ request()->routeIs('asistencias.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-clock"></i><p>Asistencias</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reportes.index') }}" class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-line"></i><p>Reportes</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reservas.index') }}" class="nav-link {{ request()->routeIs('reservas.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-calendar-alt"></i><p>Reservas</p>
                            </a>
                        </li>
                    @endif
                    
                    <li class="nav-item mt-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link w-100 text-left border-0 bg-transparent">
                                <i class="nav-icon fas fa-sign-out-alt text-danger"></i><p class="text-danger">Cerrar Sesión</p>
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">@yield('page_heading', 'Dashboard')</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item active">@yield('page_subheading', 'Gestión interna')</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                @yield('page_content')
            </div>
        </div>
    </main>
</div>

<!-- SCRIPTS DE ADMINTLE -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc4/dist/js/adminlte.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mensaje de Éxito
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Excelente!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif

        // Mensaje de Error
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ $errors->first() }}",
                toast: true,
                position: 'top-end',
                timer: 4000,
                showConfirmButton: false
            });
        @endif
    });
</script>

@stack('js')

</body>
</html>