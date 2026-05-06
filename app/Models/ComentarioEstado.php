<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComentarioEstado extends Model
{
    protected $table = 'comentario_estados';

    protected $fillable = [
        'postulacion_id',
        'estado_anterior',
        'estado_nuevo',
        'comentario'
    ];

    public function postulacion()
    {
        return $this->belongsTo(Postulacion::class);
    }
}