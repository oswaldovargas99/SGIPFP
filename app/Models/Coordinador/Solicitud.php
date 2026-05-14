<?php

namespace App\Models\Coordinador;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table = 'pfp_solicitudes';

    protected $fillable = [
        'status',
    ];
}