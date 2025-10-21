@extends('layouts.principal')

@section('titulo', 'Panel de usuarios empadronados')

@section('contenido')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="h3 fw-bold text-primary mb-0">Usuarios empadronados</h2>
        <p class="text-secondary mb-0">Desde aquí puede revisar, modificar, eliminar o restaurar registros.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('empadronamiento.crear') }}" class="btn btn-outline-primary">
            <i class="bi bi-person-plus"></i> Nuevo registro
        </a>
        <a href="{{ route('administrador.usuarios.exportar') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Exportar listado
        </a>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Nombre y apellido</th>
                        <th scope="col">CUIL</th>
                        <th scope="col">Fecha de nacimiento</th>
                        <th scope="col">Domicilio</th>
                        <th scope="col">Correo electrónico</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($usuariosActivos as $usuario)
                    <tr>
                        <td>{{ $usuario->nombre_apellido }}</td>
                        <td>{{ $usuario->cuil }}</td>
                        <td>{{ optional($usuario->fecha_nacimiento)->format('d/m/Y') }}</td>
                        <td>{{ $usuario->domicilio }}</td>
                        <td>{{ $usuario->correo_electronico }}</td>
                        <td class="text-end">
                            <div class="btn-group" role="group">
                                <a href="{{ route('administrador.usuarios.editar', $usuario) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form action="{{ route('administrador.usuarios.eliminar', $usuario) }}" method="POST" onsubmit="return confirm('¿Confirma que desea eliminar este registro?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-secondary">No hay usuarios empadronados registrados aún.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($usuariosEliminados->isNotEmpty())
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h3 class="h5 mb-0">Usuarios eliminados</h3>
            <span class="badge text-bg-secondary">{{ $usuariosEliminados->count() }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Nombre y apellido</th>
                            <th scope="col">CUIL</th>
                            <th scope="col">Correo electrónico</th>
                            <th scope="col">Eliminado el</th>
                            <th scope="col" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($usuariosEliminados as $usuarioEliminado)
                        <tr>
                            <td>{{ $usuarioEliminado->nombre_apellido }}</td>
                            <td>{{ $usuarioEliminado->cuil }}</td>
                            <td>{{ $usuarioEliminado->correo_electronico }}</td>
                            <td>{{ optional($usuarioEliminado->deleted_at)->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <form action="{{ route('administrador.usuarios.restaurar', $usuarioEliminado->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Confirma que desea restaurar este registro?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success">Restaurar</button>
                                    </form>
                                    <form action="{{ route('administrador.usuarios.borrar', $usuarioEliminado->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Confirma que desea eliminarlo de forma definitiva?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection

@push('estilos')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush