<?php

namespace App\Models\Administrador\Catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NivelAcademico extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla
     */
    protected $table = 'pfp_niveles_academicos';

    /**
     * Campos asignables
     */
    protected $fillable = [

        'nombre',
        'descripcion',
        'vigente',

    ];

    /**
     * Casts
     */
    protected $casts = [

        'vigente' => 'boolean',

    ];
}