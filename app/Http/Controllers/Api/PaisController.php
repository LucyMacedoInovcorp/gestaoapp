<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pais;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class PaisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Pais::query();
            
            // Filtro por ativo
            if ($request->has('ativo')) {
                $query->where('ativo', $request->boolean('ativo'));
            }
            
            // Filtro por continente
            if ($request->filled('continente')) {
                $query->where('continente', $request->continente);
            }
            
            // Busca por nome
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nome', 'like', "%{$search}%")
                      ->orWhere('codigo_iso2', 'like', "%{$search}%")
                      ->orWhere('codigo_iso3', 'like', "%{$search}%");
                });
            }
            
            // Ordenação
            $paises = $query->ordenado()->get();
            
            return response()->json($paises);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao carregar países',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:100',
                'codigo_iso2' => 'required|string|size:2|unique:paises,codigo_iso2',
                'codigo_iso3' => 'required|string|size:3|unique:paises,codigo_iso3',
                'codigo_numerico' => 'nullable|string|size:3',
                'continente' => 'nullable|string|max:50',
                'ativo' => 'boolean',
                'ordem' => 'integer|min:0'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Dados inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            $pais = Pais::create($request->all());
            
            return response()->json($pais, 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao criar país',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pais $pais): JsonResponse
    {
        return response()->json($pais);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pais $pais): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:100',
                'codigo_iso2' => 'required|string|size:2|unique:paises,codigo_iso2,' . $pais->id,
                'codigo_iso3' => 'required|string|size:3|unique:paises,codigo_iso3,' . $pais->id,
                'codigo_numerico' => 'nullable|string|size:3',
                'continente' => 'nullable|string|max:50',
                'ativo' => 'boolean',
                'ordem' => 'integer|min:0'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Dados inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            $pais->update($request->all());
            
            return response()->json($pais);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao atualizar país',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pais $pais): JsonResponse
    {
        try {
            $pais->delete();
            
            return response()->json([
                'message' => 'País eliminado com sucesso'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao eliminar país',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
