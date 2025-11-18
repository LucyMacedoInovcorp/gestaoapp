<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GrupoPermissoes;
use Illuminate\Http\Request;

class GrupoPermissoesController extends Controller
{
    /**
     * Listar grupos de permissões
     */
    public function index()
    {
        $grupos = GrupoPermissoes::orderBy('nome')->get();
        return response()->json($grupos);
    }

    /**
     * Criar novo grupo de permissões
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:grupos_permissoes',
            'descricao' => 'nullable|string',
            'permissoes' => 'nullable|array',
            'ativo' => 'boolean',
        ]);

        $grupo = GrupoPermissoes::create($request->all());

        return response()->json($grupo, 201);
    }

    /**
     * Mostrar grupo específico
     */
    public function show($id)
    {
        $grupo = GrupoPermissoes::with('users')->findOrFail($id);
        return response()->json($grupo);
    }

    /**
     * Atualizar grupo
     */
    public function update(Request $request, $id)
    {
        $grupo = GrupoPermissoes::findOrFail($id);

        $request->validate([
            'nome' => 'required|string|max:255|unique:grupos_permissoes,nome,' . $id,
            'descricao' => 'nullable|string',
            'permissoes' => 'nullable|array',
            'ativo' => 'boolean',
        ]);

        $grupo->update($request->all());

        return response()->json($grupo);
    }

    /**
     * Remover grupo
     */
    public function destroy($id)
    {
        $grupo = GrupoPermissoes::findOrFail($id);
        
        // Verificar se há utilizadores associados
        if ($grupo->users()->count() > 0) {
            return response()->json([
                'message' => 'Não é possível remover o grupo. Existem utilizadores associados.'
            ], 422);
        }

        $grupo->delete();

        return response()->json(['message' => 'Grupo removido com sucesso']);
    }
}