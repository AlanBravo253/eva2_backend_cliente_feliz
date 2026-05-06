<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OfertaController;
use App\Http\Controllers\PostulacionController;

// Lista todas las ofertas activas
Route::get('/ofertas', [OfertaController::class, 'index']);

// Crea una nueva oferta laboral
Route::post('/ofertas', [OfertaController::class, 'store']);

// Edita una oferta laboral existente
Route::put('/ofertas/{id}', [OfertaController::class, 'update']);

// Desactiva una oferta laboral sin eliminarla físicamente
Route::patch('/ofertas/{id}/desactivar', [OfertaController::class, 'desactivar']);

// Permite a un candidato postular a una oferta
Route::post('/postulaciones', [PostulacionController::class, 'store']);

// Lista los postulantes asociados a una oferta laboral
Route::get('/ofertas/{id}/postulantes', [PostulacionController::class, 'postulantesPorOferta']);

// Muestra el estado actual de una postulación y sus comentarios
Route::get('/postulaciones/{id}', [PostulacionController::class, 'show']);

// Actualiza el estado de una postulación y registra comentario
Route::patch('/postulaciones/{id}/estado', [PostulacionController::class, 'actualizarEstado']);