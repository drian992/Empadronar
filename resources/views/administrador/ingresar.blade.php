@extends('layouts.principal')

@section('titulo', 'Ingreso de administrador')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <h2 class="h4 fw-bold text-primary mb-3 text-center">Ingreso del administrador</h2>
                <p class="text-secondary text-center mb-4">Utilice las credenciales provistas para acceder al panel de administración.</p>
                <form method="POST" action="{{ route('administrador.autenticar') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="correo_electronico" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="correo_electronico" name="correo_electronico" value="{{ old('correo_electronico', config('administrador.correo')) }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Ingresar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection