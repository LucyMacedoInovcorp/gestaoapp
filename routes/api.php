<?php

use App\Http\Controllers\Api\ContactoController;
use App\Http\Controllers\Api\EntidadeController;
use App\Http\Controllers\Api\FuncaoContactoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rotas de Entidades
Route::apiResource('entidades', EntidadeController::class);

// Rotas de Funções de Contacto
Route::apiResource('funcoes-contacto', FuncaoContactoController::class);

// Rotas de Contactos
Route::apiResource('contactos', ContactoController::class);
Route::get('contactos-statistics', [ContactoController::class, 'statistics']);

// Rotas auxiliares
Route::get('entidades/{entidade}/contactos', function ($entidadeId) {
    return response()->json(
        \App\Models\Contacto::with(['entidade', 'funcaoContacto'])
            ->where('entidade_id', $entidadeId)
            ->get()
    );
});