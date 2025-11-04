<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FuncaoContacto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class FuncaoContactoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $funcoes = FuncaoContacto::ativas()->orderBy('nome')->get();
            return response()->json($funcoes);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar funções'], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|max:255|unique:funcoes_contacto,nome',
                'descricao' => 'nullable|string|max:500',
                'ativo' => 'boolean'
            ]);

            $funcao = FuncaoContacto::create($validated);

            return response()->json($funcao, 201);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao criar função'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(FuncaoContacto $funcaoContacto): JsonResponse
    {
        try {
            return response()->json($funcaoContacto);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Função não encontrada'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FuncaoContacto $funcaoContacto): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|max:255|unique:funcoes_contacto,nome,' . $funcaoContacto->id,
                'descricao' => 'nullable|string|max:500',
                'ativo' => 'boolean'
            ]);

            $funcaoContacto->update($validated);

            return response()->json($funcaoContacto);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao atualizar função'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FuncaoContacto $funcaoContacto): JsonResponse
    {
        try {
            $funcaoContacto->delete();
            return response()->json(['message' => 'Função eliminada com sucesso']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao eliminar função'], 500);
        }
    }
}
