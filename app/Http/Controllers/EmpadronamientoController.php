<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class EmpadronamientoController extends Controller
{
    public function crear()
    {
        return view('empadronamiento.crear');
    }

    public function guardar(Request $request): RedirectResponse
    {
        $datosValidados = $request->validate([
            'nombre_apellido' => ['required', 'string', 'max:255'],
            'cuil' => ['required', 'string', 'size:11', 'regex:/^\d{11}$/', 'unique:usuarios,cuil'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'domicilio' => ['required', 'string', 'max:255'],
            'correo_electronico' => ['required', 'string', 'email', 'max:255', 'unique:usuarios,correo_electronico'],
            'contrasena' => ['required', 'string', 'min:4'],
        ], [
            'cuil.regex' => 'El CUIL debe contener exactamente 11 números sin guiones ni espacios.',
            'cuil.size' => 'El CUIL debe contener exactamente 11 números sin guiones ni espacios.',
            'cuil.unique' => 'El CUIL ingresado ya se encuentra registrado.',
            'correo_electronico.unique' => 'El correo electrónico ingresado ya se encuentra registrado.',
        ]);

        $datosValidados['contrasena'] = Hash::make($datosValidados['contrasena']);

        Usuario::create($datosValidados);

        return Redirect::route('empadronamiento.crear')->with('alerta', [
            'tipo' => 'success',
            'mensaje' => 'Su empadronamiento se realizó exitosamente.',
        ]);
    }
}