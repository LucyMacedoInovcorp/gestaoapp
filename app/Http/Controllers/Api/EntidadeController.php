<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Entidade;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class EntidadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Entidade::query();

            // Filtros
            if ($request->has('tipo')) {
                $query->whereJsonContains('tipo', $request->tipo);
            }

            if ($request->has('estado')) {
                $query->where('estado', $request->estado);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nome', 'like', "%{$search}%")
                      ->orWhere('nif', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            $entidades = $query->orderBy('nome')->get();

            return response()->json($entidades);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar entidades'], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'tipo' => 'required|array|min:1',
                'tipo.*' => 'in:cliente,fornecedor',
                'nif' => 'required|string|unique:entidades,nif',
                'nome' => 'required|string|min:2|max:255',
                'morada' => 'required|string|max:500',
                'codigo_postal' => 'required|string|regex:/^\d{4}-\d{3}$/',
                'localidade' => 'required|string|max:255',
                'pais_id' => 'required|integer|min:1',
                'telefone' => 'nullable|string|max:20',
                'telemovel' => 'nullable|string|max:20',
                'website' => 'nullable|url|max:255',
                'email' => 'nullable|email|max:255',
                'consentimento_rgpd' => 'required|in:sim,nao',
                'observacoes' => 'nullable|string|max:1000',
                'estado' => 'required|in:ativo,inativo,suspenso'
            ]);

            // Gerar número sequencial
            $ultimoNumero = Entidade::max('numero');
            $proximoNumero = $ultimoNumero ? intval(substr($ultimoNumero, 2)) + 1 : 1;
            $validated['numero'] = 'EN' . str_pad($proximoNumero, 3, '0', STR_PAD_LEFT);

            $entidade = Entidade::create($validated);

            return response()->json([
                'data' => $entidade,
                'message' => 'Entidade criada com sucesso'
            ], 201);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao criar entidade'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Entidade $entidade): JsonResponse
    {
        try {
            return response()->json($entidade->load('contactos'));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Entidade não encontrada'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Entidade $entidade): JsonResponse
    {
        try {
            $validated = $request->validate([
                'tipo' => 'required|array|min:1',
                'tipo.*' => 'in:cliente,fornecedor',
                'nif' => 'required|string|unique:entidades,nif,' . $entidade->id,
                'nome' => 'required|string|min:2|max:255',
                'morada' => 'required|string|max:500',
                'codigo_postal' => 'required|string|regex:/^\d{4}-\d{3}$/',
                'localidade' => 'required|string|max:255',
                'pais_id' => 'required|integer|min:1',
                'telefone' => 'nullable|string|max:20',
                'telemovel' => 'nullable|string|max:20',
                'website' => 'nullable|url|max:255',
                'email' => 'nullable|email|max:255',
                'consentimento_rgpd' => 'required|in:sim,nao',
                'observacoes' => 'nullable|string|max:1000',
                'estado' => 'required|in:ativo,inativo,suspenso'
            ]);

            $entidade->update($validated);

            return response()->json([
                'data' => $entidade,
                'message' => 'Entidade atualizada com sucesso'
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao atualizar entidade'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Entidade $entidade): JsonResponse
    {
        try {
            $entidade->delete();
            return response()->json(['message' => 'Entidade eliminada com sucesso']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao eliminar entidade'], 500);
        }
    }
}
