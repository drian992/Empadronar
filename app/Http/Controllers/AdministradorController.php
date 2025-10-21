<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use App\Models\Usuario;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdministradorController extends Controller
{
    public function formularioIngreso(): View
    {
        $this->sincronizarAdministradorPorDefecto();

        return view('administrador.ingresar');
    }

    public function autenticar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'correo_electronico' => ['required', 'email'],
            'contrasena' => ['required', 'string'],
        ]);

        $credenciales = config('administrador');

        if ($datos['correo_electronico'] !== $credenciales['correo'] || $datos['contrasena'] !== $credenciales['contrasena']) {
            return Redirect::back()->withInput($request->only('correo_electronico'))->with('alerta', [
                'tipo' => 'danger',
                'mensaje' => 'Las credenciales ingresadas no son válidas.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('administrador_autenticado', true);
        $request->session()->put('administrador_nombre', $credenciales['nombre']);

        $this->sincronizarAdministradorPorDefecto();

        return Redirect::route('administrador.usuarios.index')->with('alerta', [
            'tipo' => 'success',
            'mensaje' => 'Bienvenido, acceso concedido al panel de administración.',
        ]);
    }

    public function cerrarSesion(Request $request): RedirectResponse
    {
        $request->session()->forget(['administrador_autenticado', 'administrador_nombre']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::route('administrador.ingresar')->with('alerta', [
            'tipo' => 'success',
            'mensaje' => 'Sesión cerrada correctamente.',
        ]);
    }

    public function listarUsuarios(): View
    {
        $usuariosActivos = Usuario::orderBy('created_at', 'desc')->get();
        $usuariosEliminados = Usuario::onlyTrashed()->orderBy('deleted_at', 'desc')->get();

        return view('administrador.usuarios.index', compact('usuariosActivos', 'usuariosEliminados'));
    }

    public function editar(Usuario $usuario): View
    {
        return view('administrador.usuarios.editar', compact('usuario'));
    }

    public function actualizar(Request $request, Usuario $usuario): RedirectResponse
    {
        $datos = $request->validate([
            'nombre_apellido' => ['required', 'string', 'max:255'],
            'cuil' => ['required', 'string', 'size:11', 'regex:/^\d{11}$/', 'unique:usuarios,cuil,' . $usuario->id],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'domicilio' => ['required', 'string', 'max:255'],
            'correo_electronico' => ['required', 'email', 'max:255', 'unique:usuarios,correo_electronico,' . $usuario->id],
            'contrasena' => ['nullable', 'string', 'min:4'],
        ], [
            'cuil.regex' => 'El CUIL debe contener exactamente 11 números sin guiones ni espacios.',
            'cuil.size' => 'El CUIL debe contener exactamente 11 números sin guiones ni espacios.',
            'cuil.unique' => 'El CUIL ingresado ya se encuentra registrado.',
            'correo_electronico.unique' => 'El correo electrónico ingresado ya se encuentra registrado.',
        ]);

        if (!empty($datos['contrasena'])) {
            $datos['contrasena'] = Hash::make($datos['contrasena']);
        } else {
            unset($datos['contrasena']);
        }

        $usuario->update($datos);

        return Redirect::route('administrador.usuarios.index')->with('alerta', [
            'tipo' => 'success',
            'mensaje' => 'Los datos del usuario se actualizaron correctamente.',
        ]);
    }

    public function eliminar(Usuario $usuario): RedirectResponse
    {
        $usuario->delete();

        return Redirect::route('administrador.usuarios.index')->with('alerta', [
            'tipo' => 'success',
            'mensaje' => 'El usuario fue eliminado correctamente.',
        ]);
    }

    public function restaurar(int $usuario): RedirectResponse
    {
        $registro = Usuario::withTrashed()->findOrFail($usuario);

        if ($registro->trashed()) {
            $registro->restore();

            return Redirect::route('administrador.usuarios.index')->with('alerta', [
                'tipo' => 'success',
                'mensaje' => 'El usuario fue restaurado correctamente.',
            ]);
        }

        return Redirect::route('administrador.usuarios.index')->with('alerta', [
            'tipo' => 'info',
            'mensaje' => 'El usuario seleccionado ya se encontraba activo.',
        ]);
    }

    public function borrar(int $usuario): RedirectResponse
    {
        $registro = Usuario::withTrashed()->findOrFail($usuario);

        if ($registro->trashed()) {
            $registro->forceDelete();

            return Redirect::route('administrador.usuarios.index')->with('alerta', [
                'tipo' => 'success',
                'mensaje' => 'El usuario se eliminó de forma definitiva.',
            ]);
        }

        return Redirect::route('administrador.usuarios.index')->with('alerta', [
            'tipo' => 'info',
            'mensaje' => 'El usuario seleccionado sigue activo. Primero debe eliminarlo.',
        ]);
    }

    public function exportarCsv(): StreamedResponse
    {
        $usuarios = Usuario::orderBy('nombre_apellido')->get();
        $cabeceras = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="usuarios_empadronados.csv"',
        ];

        $callback = function () use ($usuarios) {
            $salida = fopen('php://output', 'w');
            fputcsv($salida, ['Nombre y apellido', 'CUIL', 'Fecha de nacimiento', 'Domicilio', 'Correo electrónico']);

            foreach ($usuarios as $usuario) {
                fputcsv($salida, [
                    $usuario->nombre_apellido,
                    $usuario->cuil,
                    optional($usuario->fecha_nacimiento)->format('d/m/Y'),
                    $usuario->domicilio,
                    $usuario->correo_electronico,
                ]);
            }

            fclose($salida);
        };

        return Response::streamDownload($callback, 'usuarios_empadronados.csv', $cabeceras);
    }

    private function sincronizarAdministradorPorDefecto(): void
    {
        $credenciales = config('administrador');

        $contrasena = $credenciales['contrasena'];

        $administrador = Administrador::firstOrNew([
            'correo_electronico' => $credenciales['correo'],
        ]);

        $administrador->nombre = $credenciales['nombre'];

        if (!$administrador->exists || empty($administrador->contrasena) || Hash::needsRehash($administrador->contrasena)) {
            $administrador->contrasena = Hash::make($contrasena);
        }

        $administrador->save();
    }
}