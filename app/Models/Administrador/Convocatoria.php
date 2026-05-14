<?php

namespace App\Models\Administrador;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario\Usuario;

class Convocatoria extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TABLA
    |--------------------------------------------------------------------------
    */

    protected $table = 'pfp_convocatorias';

    /*
    |--------------------------------------------------------------------------
    | PRIMARY KEY
    |--------------------------------------------------------------------------
    */

    protected $primaryKey = 'id';

    /*
    |--------------------------------------------------------------------------
    | CAMPOS ASIGNABLES
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'creado_por',
        'nombre_convocatoria',
        'lema',
        'responsable',
        'cargo',
        'coordinador_posgrado',
        'fecha_inicio',
        'fecha_fin',
        'anio',
        'monto_asignado',
        'id_status',

    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'fecha_inicio'   => 'date',
        'fecha_fin'      => 'date',
        'monto_asignado' => 'decimal:2',
        'id_status'      => 'boolean',

    ];

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getStatusTextoAttribute(): string
    {
        return $this->id_status
            ? 'Activa'
            : 'Inactiva';
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function creador()
    {
        return $this->belongsTo(
            Usuario::class,
            'creado_por'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActivas($query)
    {
        return $query->where('id_status', 1);
    }

    public function scopeInactivas($query)
    {
        return $query->where('id_status', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function estaActiva(): bool
    {
        return $this->id_status === true;
    }
}