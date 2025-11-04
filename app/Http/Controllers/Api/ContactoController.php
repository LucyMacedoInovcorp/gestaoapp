<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contacto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ContactoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Contacto::with(['entidade', 'funcaoContacto']);

            // Filtros
            if ($request->has('entidade_id')) {
                $query->where('entidade_id', $request->entidade_id);
            }

            if ($request->has('estado')) {
                $query->where('estado', $request->estado);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nome', 'like', "%{$search}%")
                      ->orWhere('apelido', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('telefone', 'like', "%{$search}%")
                      ->orWhere('telemovel', 'like', "%{$search}%");
                });
            }

            $contactos = $query->orderBy('nome')->orderBy('apelido')->get();

            return response()->json($contactos);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar contactos'], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'entidade_id' => 'required|exists:entidades,id',
                'nome' => 'required|string|min:2|max:255',
                'apelido' => 'required|string|min:2|max:255',
                'funcao_contacto_id' => 'required|exists:funcoes_contacto,id',
                'telefone' => 'nullable|string|max:20',
                'telemovel' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'consentimento_rgpd' => 'required|in:sim,nao',
                'observacoes' => 'nullable|string|max:1000',
                'estado' => 'required|in:ativo,inativo'
            ]);

            // Gerar número sequencial
            $ultimoNumero = Contacto::max('numero');
            $proximoNumero = $ultimoNumero ? intval(substr($ultimoNumero, 2)) + 1 : 1;
            $validated['numero'] = 'CT' . str_pad($proximoNumero, 3, '0', STR_PAD_LEFT);

            $contacto = Contacto::create($validated);
            $contacto->load(['entidade', 'funcaoContacto']);

            return response()->json($contacto, 201);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao criar contacto'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Contacto $contacto): JsonResponse
    {
        try {
            return response()->json($contacto->load(['entidade', 'funcaoContacto']));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Contacto não encontrado'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contacto $contacto): JsonResponse
    {
        try {
            $validated = $request->validate([
                'entidade_id' => 'required|exists:entidades,id',
                'nome' => 'required|string|min:2|max:255',
                'apelido' => 'required|string|min:2|max:255',
                'funcao_contacto_id' => 'required|exists:funcoes_contacto,id',
                'telefone' => 'nullable|string|max:20',
                'telemovel' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'consentimento_rgpd' => 'required|in:sim,nao',
                'observacoes' => 'nullable|string|max:1000',
                'estado' => 'required|in:ativo,inativo'
            ]);

            $contacto->update($validated);
            $contacto->load(['entidade', 'funcaoContacto']);

            return response()->json($contacto);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao atualizar contacto'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contacto $contacto): JsonResponse
    {
        try {
            $contacto->delete();
            return response()->json(['message' => 'Contacto eliminado com sucesso']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao eliminar contacto'], 500);
        }
    }

    /**
     * Get statistics for dashboard
     */
    public function statistics(): JsonResponse
    {
        try {
            $total = Contacto::count();
            $ativos = Contacto::where('estado', 'ativo')->count();
            $inativos = Contacto::where('estado', 'inativo')->count();
            $comRGPD = Contacto::where('consentimento_rgpd', 'sim')->count();

            return response()->json([
                'total' => $total,
                'ativos' => $ativos,
                'inativos' => $inativos,
                'comRGPD' => $comRGPD,
                'semRGPD' => $total - $comRGPD
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao buscar estatísticas'], 500);
        }
    }
}
