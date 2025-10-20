@extends('layouts.principal')

@section('titulo', 'Acerca de este sistema')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <h2 class="h3 fw-bold text-primary mb-3">Acerca de</h2>
                <p>Este sistema de Altas, Bajas y Modificaciones fue diseñado para simplificar el proceso de empadronamiento de ciudadanos. Permite registrar nuevos usuarios, consultar la información existente y mantener los datos actualizados a través de un panel exclusivo para administradores.</p>
                <p>La solución está construida con <strong>Laravel</strong> y <strong>Bootstrap</strong>, lo que garantiza un entorno seguro, moderno y adaptable a distintos dispositivos. Está preparada para crecer y sumar nuevas funcionalidades como múltiples administradores, autenticación completa y reportes avanzados.</p>
                <p class="mb-0">Si tenés sugerencias o deseás colaborar con nuevas características, ¡serás bienvenido! Este proyecto es un punto de partida para crear soluciones municipales ágiles y centradas en las personas.</p>
            </div>
        </div>
    </div>
</div>
@endsection