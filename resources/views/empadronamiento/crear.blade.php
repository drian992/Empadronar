@extends('layouts.principal')

@section('titulo', 'Registro de usuarios empadronados')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <h2 class="h3 fw-bold text-primary mb-3">Formulario de empadronamiento</h2>
                <p class="text-secondary">Complete los datos solicitados para registrar a un nuevo ciudadano. Todos los campos son obligatorios.</p>
                <form action="{{ route('empadronamiento.guardar') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre_apellido" class="form-label">Nombre y apellido</label>
                        <input type="text" class="form-control" id="nombre_apellido" name="nombre_apellido" value="{{ old('nombre_apellido') }}" required maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label for="cuil" class="form-label">CUIL</label>
                        <input type="text" class="form-control" id="cuil" name="cuil" value="{{ old('cuil') }}" required pattern="^\d{11}$" inputmode="numeric" minlength="11" maxlength="11">
                        <div class="form-text">Ingrese los 11 dígitos sin guiones ni espacios.</div>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="domicilio" class="form-label">Domicilio</label>
                        <input type="text" class="form-control" id="domicilio" name="domicilio" value="{{ old('domicilio') }}" required maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label for="correo_electronico" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="correo_electronico" name="correo_electronico" value="{{ old('correo_electronico') }}" required maxlength="255">
                    </div>
                    <div class="mb-4">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena" required minlength="4">
                        <div class="form-text">Se recomienda utilizar una contraseña segura.</div>
                    </div>
                    <div class="d-grid d-md-flex justify-content-md-end gap-3">
                        <a href="{{ route('inicio') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Registrar empadronamiento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection