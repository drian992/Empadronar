<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class AutenticarAdministrador
{
    public function handle(Request $request, Closure $next): RedirectResponse|Response
    {
        $sesion = $request->session();

        $administradorAutenticado = $sesion->has('administrador_autenticado')
            && $sesion->get('administrador_autenticado') === true;

        if (!$administradorAutenticado) {
            return Redirect::route('administrador.ingresar')
                ->with('alerta', [
                    'tipo' => 'danger',
                    'mensaje' => 'Debe iniciar sesión como administrador para acceder a esta sección.',
                ]);
        }

        return $next($request);
    }
}