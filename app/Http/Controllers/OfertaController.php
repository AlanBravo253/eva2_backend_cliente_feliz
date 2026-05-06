<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Oferta;

class OfertaController extends Controller
{
    // Lista ofertas activas
    public function index()
    {
        $ofertas = Oferta::where('activa', true)->get();

        return response()->json($ofertas, 200);
    }

    // Crear oferta laboral
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'descripcion' => 'required',
            'area' => 'required',
            'ubicacion' => 'required'
        ]);

        $oferta = Oferta::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'area' => $request->area,
            'ubicacion' => $request->ubicacion,
            'salario' => $request->salario,
            'activa' => true
        ]);

        return response()->json([
            'message' => 'Oferta creada correctamente',
            'data' => $oferta
        ], 201);
    }

    // Editar oferta
    public function update(Request $request, $id)
    {
        $oferta = Oferta::find($id);

        if (!$oferta) {
            return response()->json([
                'message' => 'Oferta no encontrada'
            ], 404);
        }

        $oferta->update($request->all());

        return response()->json([
            'message' => 'Oferta actualizada',
            'data' => $oferta
        ], 200);
    }

    // Desactivar oferta
    public function desactivar($id)
    {
        $oferta = Oferta::find($id);

        if (!$oferta) {
            return response()->json([
                'message' => 'Oferta no encontrada'
            ], 404);
        }

        $oferta->activa = false;
        $oferta->save();

        return response()->json([
            'message' => 'Oferta desactivada'
        ], 200);
    }
}