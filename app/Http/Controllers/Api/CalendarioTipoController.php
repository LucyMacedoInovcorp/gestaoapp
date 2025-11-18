<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CalendarioTipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CalendarioTipoController extends Controller
{
    /**
     * Listar tipos de calendário
     */
    public function index(Request $request)
    {
        $query = CalendarioTipo::query();

        // Filtro por nome
        if ($request->has('nome') && !empty($request->nome)) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        // Filtro por status ativo
        if ($request->has('ativo')) {
            $query->where('ativo', $request->ativo);
        }

        $tipos = $query->orderBy('nome')->paginate($request->get('per_page', 15));

        return response()->json($tipos);
    }

    /**
     * Criar novo tipo
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255|unique:calendario_tipos,nome',
            'cor' => 'required|string|regex:/^#[a-fA-F0-9]{6}$/',
            'descricao' => 'nullable|string|max:1000',
            'ativo' => 'boolean',
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'nome.unique' => 'Já existe um tipo com este nome.',
            'cor.required' => 'A cor é obrigatória.',
            'cor.regex' => 'A cor deve ser um código hexadecimal válido (ex: #FF0000).',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $tipo = CalendarioTipo::create($request->all());

        // Registar log
        activity('Configurações - Calendário - Tipos')
            ->causedBy(request()->user())
            ->performedOn($tipo)
            ->withProperties([
                'menu' => 'Configurações - Calendário - Tipos',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Criou tipo de calendário: ' . $tipo->nome);

        return response()->json($tipo, 201);
    }

    /**
     * Mostrar tipo específico
     */
    public function show($id)
    {
        $tipo = CalendarioTipo::findOrFail($id);
        return response()->json($tipo);
    }

    /**
     * Atualizar tipo
     */
    public function update(Request $request, $id)
    {
        $tipo = CalendarioTipo::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nome' => 'sometimes|required|string|max:255|unique:calendario_tipos,nome,' . $id,
            'cor' => 'sometimes|required|string|regex:/^#[a-fA-F0-9]{6}$/',
            'descricao' => 'nullable|string|max:1000',
            'ativo' => 'sometimes|boolean',
        ], [
            'nome.unique' => 'Já existe um tipo com este nome.',
            'cor.regex' => 'A cor deve ser um código hexadecimal válido (ex: #FF0000).',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $tipo->update($request->all());

        // Registar log
        activity('Configurações - Calendário - Tipos')
            ->causedBy(request()->user())
            ->performedOn($tipo)
            ->withProperties([
                'menu' => 'Configurações - Calendário - Tipos',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Atualizou tipo de calendário: ' . $tipo->nome);

        return response()->json($tipo);
    }

    /**
     * Remover tipo
     */
    public function destroy(Request $request, $id)
    {
        $tipo = CalendarioTipo::findOrFail($id);
        
        // Verificar se há atividades associadas
        if ($tipo->atividades()->count() > 0) {
            return response()->json([
                'message' => 'Não é possível remover este tipo pois tem atividades associadas.'
            ], 422);
        }

        $nome = $tipo->nome;

        // Registar log antes de eliminar
        activity('Configurações - Calendário - Tipos')
            ->causedBy(request()->user())
            ->performedOn($tipo)
            ->withProperties([
                'menu' => 'Configurações - Calendário - Tipos',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Eliminou tipo de calendário: ' . $nome);

        $tipo->delete();

        return response()->json(['message' => 'Tipo removido com sucesso']);
    }
}
