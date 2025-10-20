@extends('layouts.principal')

@section('titulo', 'Sistema de Altas, Bajas y Modificaciones')

@section('contenido')
<div class="row align-items-center g-5">
    <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-primary mb-3">Sistema de Altas, Bajas y Modificaciones</h1>
        <p class="lead text-secondary">Administre el empadronamiento de vecinos de manera sencilla y ordenada. Registre nuevos usuarios y mantenga actualizada la base de datos con la ayuda del administrador del sistema.</p>
        <div class="d-flex flex-column flex-sm-row gap-3">
            <a href="{{ route('empadronamiento.crear') }}" class="btn btn-primary btn-lg">Registrar nuevo usuario</a>
            <a href="{{ route('administrador.ingresar') }}" class="btn btn-outline-primary btn-lg">Ingresar como administrador</a>
        </div>
    </div>
    <div class="col-lg-6 text-center">
        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=900&q=80" alt="Personas trabajando en equipo" class="img-fluid rounded-4 shadow-sm">
    </div>
</div>
@endsection