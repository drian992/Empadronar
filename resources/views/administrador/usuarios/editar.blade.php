@extends('layouts.principal')

@section('titulo', 'Editar usuario empadronado')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <h2 class="h4 fw-bold text-primary mb-3">Editar datos del usuario</h2>
                <p class="text-secondary">Modifique la información necesaria. Si no desea cambiar la contraseña, deje el campo en blanco.</p>
                <form action="{{ route('administrador.usuarios.actualizar', $usuario) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nombre_apellido" class="form-label">Nombre y apellido</label>
                        <input type="text" class="form-control" id="nombre_apellido" name="nombre_apellido" value="{{ old('nombre_apellido', $usuario->nombre_apellido) }}" required maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label for="cuil" class="form-label">CUIL</label>
                        <input type="text" class="form-control" id="cuil" name="cuil" value="{{ old('cuil', $usuario->cuil) }}" required pattern="^\d{11}$" inputmode="numeric" minlength="11" maxlength="11">
                    </div>
                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', optional($usuario->fecha_nacimiento)->format('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="domicilio" class="form-label">Domicilio</label>
                        <input type="text" class="form-control" id="domicilio" name="domicilio" value="{{ old('domicilio', $usuario->domicilio) }}" required maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label for="correo_electronico" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="correo_electronico" name="correo_electronico" value="{{ old('correo_electronico', $usuario->correo_electronico) }}" required maxlength="255">
                    </div>
                    <div class="mb-4">
                        <label for="contrasena" class="form-label">Nueva contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena" minlength="4">
                        <div class="form-text">Deje el campo vacío para mantener la contraseña actual.</div>
                    </div>
                    <div class="d-grid d-md-flex justify-content-md-end gap-3">
                        <a href="{{ route('administrador.usuarios.index') }}" class="btn btn-outline-secondary">Volver</a>
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection