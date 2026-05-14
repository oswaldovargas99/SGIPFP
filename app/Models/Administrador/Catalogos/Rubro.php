<?php

namespace App\Models\Administrador\Catalogos;

use Illuminate\Database\Eloquent\Model;

class Rubro extends Model
{
    protected $table = 'pfp_rubros';

    protected $fillable = [
        'rubro',
        'concepto',
        'categoria_id',
        'id_status',
    ];

    protected $casts = [
        'id_status' => 'boolean',
    ];

    public function categoria()
    {
        return $this->belongsTo(
            CategoriaRubro::class,
            'categoria_id',
            'id'
        );
    }

    public function scopeActivos($query)
    {
        return $query->where('id_status', 1);
    }
}