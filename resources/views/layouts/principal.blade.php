<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Sistema de Altas, Bajas y Modificaciones')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1 0 auto;
        }
        footer {
            background-color: #0d6efd;
            color: #fff;
        }
    </style>
    @stack('estilos')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('inicio') }}">ABM Empadronamiento</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('inicio') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('empadronamiento.crear') }}">Registro de usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('administrador.ingresar') }}">Ingreso del administrador</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('acerca') }}">Acerca de</a>
                </li>
                @if(session('administrador_autenticado'))
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="menuAdministrador" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ session('administrador_nombre', 'Administrador') }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="menuAdministrador">
                            <li>
                                <a class="dropdown-item" href="{{ route('administrador.usuarios.index') }}">Panel de usuarios</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('administrador.cerrarSesion') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>
<main class="py-4">
    <div class="container">
        @include('compartido.alerta')
        @yield('contenido')
    </div>
</main>
<footer class="py-3">
    <div class="container text-center small">
        <span>Desarrollado para prácticas de programación - {{ date('Y') }} - Versión 1.0</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>