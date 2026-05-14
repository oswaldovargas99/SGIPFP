<?php

namespace App\Models\Administrador;

use Illuminate\Database\Eloquent\Model;

class CentroUniversitario extends Model
{
    protected $table = 'pfp_centros_universitarios';

    protected $fillable = [
        'nombre_rector',
        'tipo_centro_universitario',
        'centro_universitario',
        'siglas',
        'direccion',
        'telefonos',
        'sitio_web',
        'colonia',
        'codigo_postal',
        'municipio',
        'estado',
        'pais',
        'vigente',
    ];
}



