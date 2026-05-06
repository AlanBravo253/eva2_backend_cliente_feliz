<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postulacion;
use App\Models\ComentarioEstado;

class PostulacionController extends Controller
{
    // Crear postulación
    public function store(Request $request)
    {
        $request->validate([
            'oferta_id' => 'required',
            'nombre_candidato' => 'required',
            'email' => 'required|email'
        ]);

        $postulacion = Postulacion::create([
            'oferta_id' => $request->oferta_id,
            'nombre_candidato' => $request->nombre_candidato,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'estado' => 'Postulando'
        ]);

        return response()->json([
            'message' => 'Postulación realizada correctamente',
            'data' => $postulacion
        ], 201);
    }

    // Ver postulantes por oferta
    public function postulantesPorOferta($id)
    {
        $postulantes = Postulacion::where('oferta_id', $id)->get();

        return response()->json($postulantes, 200);
    }

    // Ver estado postulación
    public function show($id)
    {
        $postulacion = Postulacion::with('comentarios')->find($id);

        if (!$postulacion) {
            return response()->json([
                'message' => 'Postulación no encontrada'
            ], 404);
        }

        return response()->json($postulacion, 200);
    }

    // Actualizar estado y comentario
    public function actualizarEstado(Request $request, $id)
    {
        $postulacion = Postulacion::find($id);

        if (!$postulacion) {
            return response()->json([
                'message' => 'Postulación no encontrada'
            ], 404);
        }

        $estadoAnterior = $postulacion->estado;

        $postulacion->estado = $request->estado;
        $postulacion->save();

        ComentarioEstado::create([
            'postulacion_id' => $postulacion->id,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $request->estado,
            'comentario' => $request->comentario
        ]);

        return response()->json([
            'message' => 'Estado actualizado correctamente',
            'data' => $postulacion
        ], 200);
    }
}
