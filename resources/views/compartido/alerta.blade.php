@if(session('alerta'))
    @php($alerta = session('alerta'))
    <div class="alert alert-{{ $alerta['tipo'] ?? 'info' }} alert-dismissible fade show" role="alert">
        {{ $alerta['mensaje'] ?? '' }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Se encontraron errores en la carga del formulario:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif