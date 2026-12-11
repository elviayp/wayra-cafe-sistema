<?php

use App\Http\Controllers\{AuthController, DashboardController, MesaController, PosController, InventarioController, EmpleadoController, ReporteController, ReservaController, CajaController, AsistenciaController};
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// SI ENTRAN A LA RAÍZ, SIEMPRE PEDIR LOGIN
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Mesas
    Route::get('/mesas', [MesaController::class, 'index'])->name('mesas.index');
    Route::get('/mesas/{mesa}', [MesaController::class, 'show'])->name('mesas.show');
    Route::get('/mesas/{mesa}/abrir', [MesaController::class, 'abrir'])->name('mesas.abrir');
    Route::patch('/mesas/{mesa}/estado', [MesaController::class, 'actualizarEstado'])->name('mesas.estado');
    
    // POS
    Route::post('/pos/abrir/{mesa}', [PosController::class, 'abrir'])->name('pos.abrir');
    Route::get('/pos/{pedido}', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/{pedido}/agregar', [PosController::class, 'agregar'])->name('pos.agregar');
    Route::delete('/pos/{pedido}/quitar/{detalle}', [PosController::class, 'quitar'])->name('pos.quitar');
    Route::post('/pos/{pedido}/cobrar', [PosController::class, 'cobrar'])->name('pos.cobrar');
    Route::get('/pos/{pedido}/ticket', [PosController::class, 'ticket'])->name('pos.ticket');

        // Inventario
    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::get('/inventario/create', [InventarioController::class, 'create'])->name('inventario.create');
    Route::post('/inventario', [InventarioController::class, 'store'])->name('inventario.store');
    Route::get('/inventario/{insumo}/edit', [InventarioController::class, 'edit'])->name('inventario.edit');
    Route::put('/inventario/{insumo}', [InventarioController::class, 'update'])->name('inventario.update');
    Route::delete('/inventario/{insumo}', [InventarioController::class, 'destroy'])->name('inventario.destroy');
    Route::get('/inventario/merma', [InventarioController::class, 'createMerma'])->name('inventario.merma');
    Route::post('/inventario/merma', [InventarioController::class, 'storeMerma'])->name('inventario.merma.guardar');

    // Empleados
    Route::resource('empleados', EmpleadoController::class);

    // Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    // Reservas
    Route::resource('reservas', ReservaController::class);

    // Caja y Turnos
    Route::get('/caja', [CajaController::class, 'index'])->name('caja.index');
    Route::post('/caja/abrir', [CajaController::class, 'abrir'])->name('caja.abrir');
    Route::post('/caja/cerrar', [CajaController::class, 'cerrar'])->name('caja.cerrar');

        // Asistencias
    Route::get('/asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
    Route::post('/asistencias/{asistencia}/forzar-salida', [AsistenciaController::class, 'forzarSalida'])->name('asistencias.forzar'); // <-- NUEVA

    Route::get('/caja/pendientes', [CajaController::class, 'pendientes'])->name('caja.pendientes');
    Route::post('/caja/pendientes/{pedido}/cobrar', [CajaController::class, 'cobrarPendiente'])->name('caja.cobrar-pendiente');
    Route::post('/caja/pendientes/{pedido}/anular', [CajaController::class, 'anularPedido'])->name('caja.anular-pendiente'); // <-- NUEVA
    });