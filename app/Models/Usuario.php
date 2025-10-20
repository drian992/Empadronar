<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Usuario extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre_apellido',
        'cuil',
        'fecha_nacimiento',
        'domicilio',
        'correo_electronico',
        'contrasena',
    ];

    protected $hidden = [
        'contrasena',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];
}