<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    protected $table = 'postulaciones';

    protected $fillable = [
        'oferta_id',
        'nombre_candidato',
        'email',
        'telefono',
        'estado'
    ];

    public function oferta()
    {
        return $this->belongsTo(Oferta::class);
    }

    public function comentarios()
    {
        return $this->hasMany(ComentarioEstado::class);
    }
}