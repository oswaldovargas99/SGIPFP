<?php

namespace App\Models\Administrador\Catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modalidad extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla.
     */
    protected $table = 'pfp_modalidades';

    /**
     * Clave primaria.
     */
    protected $primaryKey = 'id';

    /**
     * Campos asignables.
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'vigente',
    ];

    /**
     * Conversión de tipos.
     */
    protected $casts = [
        'vigente' => 'boolean',
    ];

    /**
     * Timestamps habilitados.
     */
    public $timestamps = true;
}