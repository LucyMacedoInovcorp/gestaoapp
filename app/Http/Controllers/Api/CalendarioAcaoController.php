<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CalendarioAcao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CalendarioAcaoController extends Controller
{
    /**
     * Listar ações de calendário
     */
    public function index(Request $request)
    {
        $query = CalendarioAcao::query();

        // Filtro por nome
        if ($request->has('nome') && !empty($request->nome)) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        // Filtro por status ativo
        if ($request->has('ativo')) {
            $query->where('ativo', $request->ativo);
        }

        $acoes = $query->orderBy('nome')->paginate($request->get('per_page', 15));

        return response()->json($acoes);
    }

    /**
     * Criar nova ação
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255|unique:calendario_acoes,nome',
            'icone' => 'nullable|string|max:100',
            'descricao' => 'nullable|string|max:1000',
            'ativo' => 'boolean',
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'nome.unique' => 'Já existe uma ação com este nome.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $acao = CalendarioAcao::create($request->all());

        // Registar log
        activity('Configurações - Calendário - Ações')
            ->causedBy(request()->user())
            ->performedOn($acao)
            ->withProperties([
                'menu' => 'Configurações - Calendário - Ações',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Criou ação de calendário: ' . $acao->nome);

        return response()->json($acao, 201);
    }

    /**
     * Mostrar ação específica
     */
    public function show($id)
    {
        $acao = CalendarioAcao::findOrFail($id);
        return response()->json($acao);
    }

    /**
     * Atualizar ação
     */
    public function update(Request $request, $id)
    {
        $acao = CalendarioAcao::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nome' => 'sometimes|required|string|max:255|unique:calendario_acoes,nome,' . $id,
            'icone' => 'nullable|string|max:100',
            'descricao' => 'nullable|string|max:1000',
            'ativo' => 'sometimes|boolean',
        ], [
            'nome.unique' => 'Já existe uma ação com este nome.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $acao->update($request->all());

        // Registar log
        activity('Configurações - Calendário - Ações')
            ->causedBy(request()->user())
            ->performedOn($acao)
            ->withProperties([
                'menu' => 'Configurações - Calendário - Ações',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Atualizou ação de calendário: ' . $acao->nome);

        return response()->json($acao);
    }

    /**
     * Remover ação
     */
    public function destroy(Request $request, $id)
    {
        $acao = CalendarioAcao::findOrFail($id);
        
        // Verificar se há atividades associadas
        if ($acao->atividades()->count() > 0) {
            return response()->json([
                'message' => 'Não é possível remover esta ação pois tem atividades associadas.'
            ], 422);
        }

        $nome = $acao->nome;

        // Registar log antes de eliminar
        activity('Configurações - Calendário - Ações')
            ->causedBy(request()->user())
            ->performedOn($acao)
            ->withProperties([
                'menu' => 'Configurações - Calendário - Ações',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Eliminou ação de calendário: ' . $nome);

        $acao->delete();

        return response()->json(['message' => 'Ação removida com sucesso']);
    }
}
