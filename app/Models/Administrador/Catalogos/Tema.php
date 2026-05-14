<?php

namespace App\Models\Administrador\Catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tema extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla
     */
    protected $table = 'pfp_temas';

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