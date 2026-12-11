@extends('layouts.panel')

@section('page_heading', 'Editar Empleado')
@section('page_subheading', 'Actualiza los datos del personal')

@section('page_content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-edit mr-2"></i> Editando a: {{ $empleado->name }}</h3>
            </div>
            <form action="{{ route('empleados.update', $empleado->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Nombre completo</label>
                        <input type="text" name="name" class="form-control" value="{{ $empleado->name }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" value="{{ $empleado->email }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Nueva Contraseña (Opcional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Dejar en blanco para no cambiarla">
                        <small class="text-muted">Si escribes algo aquí, el empleado tendrá que usar esta nueva contraseña.</small>
                    </div>

                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection