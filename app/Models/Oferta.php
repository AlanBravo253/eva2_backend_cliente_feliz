<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oferta extends Model
{
    protected $table = 'ofertas';

    protected $fillable = [
        'titulo',
        'descripcion',
        'area',
        'ubicacion',
        'salario',
        'activa'
    ];

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}
