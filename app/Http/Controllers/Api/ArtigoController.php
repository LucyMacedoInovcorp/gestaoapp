<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artigo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ArtigoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Artigo::query();

            // Filtros
            if ($request->has('estado')) {
                $query->where('estado', $request->estado);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('referencia', 'like', "%{$search}%")
                      ->orWhere('nome', 'like', "%{$search}%")
                      ->orWhere('descricao', 'like', "%{$search}%");
                });
            }

            // Ordenação
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Paginação
            $perPage = $request->get('per_page', 15);
            $artigos = $query->paginate($perPage);

            return response()->json($artigos);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar artigos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        Log::info('ArtigoController.store chamado', [
            'request_data' => $request->all(),
            'files' => $request->allFiles(),
            'content_type' => $request->header('Content-Type')
        ]);

        try {
            $validatedData = $request->validate([
                'referencia' => 'required|string|max:255|unique:artigos',
                'nome' => 'required|string|max:255',
                'descricao' => 'nullable|string',
                'preco' => 'required|numeric|min:0',
                'iva_percentagem' => 'required|numeric|min:0|max:100',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'observacoes' => 'nullable|string',
                'estado' => 'required|in:ativo,inativo'
            ]);

            Log::info('Dados validados com sucesso', ['validated' => $validatedData]);

            // Upload da foto se fornecida
            if ($request->hasFile('foto')) {
                Log::info('Arquivo de foto recebido', [
                    'original_name' => $request->file('foto')->getClientOriginalName(),
                    'size' => $request->file('foto')->getSize()
                ]);

                $fotoPath = $request->file('foto')->store('artigos', 'public');
                $validatedData['foto_path'] = $fotoPath;

                Log::info('Foto salva com sucesso', ['path' => $fotoPath]);
            }

            $artigo = Artigo::create($validatedData);
            Log::info('Artigo criado com sucesso', ['artigo_id' => $artigo->id]);

            return response()->json([
                'message' => 'Artigo criado com sucesso',
                'data' => $artigo
            ], 201);
        } catch (ValidationException $e) {
            Log::warning('Erro de validação ao criar artigo', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erro ao criar artigo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Erro ao criar artigo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $artigo = Artigo::findOrFail($id);
            return response()->json([
                'data' => $artigo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Artigo não encontrado'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $artigo = Artigo::findOrFail($id);

            $validatedData = $request->validate([
                'referencia' => 'required|string|max:255|unique:artigos,referencia,' . $id,
                'nome' => 'required|string|max:255',
                'descricao' => 'nullable|string',
                'preco' => 'required|numeric|min:0',
                'iva_percentagem' => 'required|numeric|min:0|max:100',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'observacoes' => 'nullable|string',
                'estado' => 'required|in:ativo,inativo'
            ]);

            // Upload da nova foto se fornecida
            if ($request->hasFile('foto')) {
                // Remover foto antiga se existir
                if ($artigo->foto_path) {
                    Storage::disk('public')->delete($artigo->foto_path);
                }
                $fotoPath = $request->file('foto')->store('artigos', 'public');
                $validatedData['foto_path'] = $fotoPath;
            }

            $artigo->update($validatedData);

            return response()->json([
                'message' => 'Artigo atualizado com sucesso',
                'data' => $artigo
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao atualizar artigo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $artigo = Artigo::findOrFail($id);

            // Remover foto se existir
            if ($artigo->foto_path) {
                Storage::disk('public')->delete($artigo->foto_path);
            }

            $artigo->delete();

            return response()->json([
                'message' => 'Artigo removido com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao remover artigo',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
