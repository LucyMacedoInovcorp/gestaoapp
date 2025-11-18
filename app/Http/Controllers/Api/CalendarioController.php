<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AtividadeCalendario;
use App\Models\CalendarioTipo;
use App\Models\CalendarioAcao;
use App\Models\Entidade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CalendarioController extends Controller
{
    /**
     * Listar atividades do calendário
     */
    public function index(Request $request)
    {
        $query = AtividadeCalendario::with(['utilizador', 'entidade', 'tipo', 'acao']);

        // Filtro por utilizador
        if ($request->has('utilizador_id') && !empty($request->utilizador_id)) {
            $query->porUtilizador($request->utilizador_id);
        }

        // Filtro por entidade
        if ($request->has('entidade_id') && !empty($request->entidade_id)) {
            $query->porEntidade($request->entidade_id);
        }

        // Filtro por período (para o calendário)
        if ($request->has('start') && $request->has('end')) {
            $query->noPeriodo($request->start, $request->end);
        }

        // Filtro por estado
        if ($request->has('estado') && !empty($request->estado)) {
            $query->where('estado', $request->estado);
        }

        // Incluir atividades partilhadas se não for filtro específico de utilizador
        if (!$request->has('utilizador_id') || $request->partilhadas === 'true') {
            $query->orWhere('partilha', true);
        }

        $atividades = $query->orderBy('data', 'asc')
                           ->orderBy('hora', 'asc')
                           ->get();

        // Formatar para FullCalendar
        $eventos = $atividades->map(function ($atividade) {
            return [
                'id' => $atividade->id,
                'title' => $atividade->descricao,
                'start' => $atividade->data_hora,
                'end' => $atividade->data_hora_fim ? $atividade->data_hora_fim->format('Y-m-d H:i:s') : null,
                'backgroundColor' => $atividade->tipo->cor ?? '#3b82f6',
                'borderColor' => $atividade->tipo->cor ?? '#3b82f6',
                'extendedProps' => [
                    'utilizador' => $atividade->utilizador ? $atividade->utilizador->name : 'N/A',
                    'entidade' => $atividade->entidade ? $atividade->entidade->nome : null,
                    'tipo' => $atividade->tipo ? $atividade->tipo->nome : 'N/A',
                    'acao' => $atividade->acao ? $atividade->acao->nome : 'N/A',
                    'estado' => $atividade->estado,
                    'partilha' => $atividade->partilha,
                    'conhecimento' => $atividade->conhecimento,
                    'duracao' => $atividade->duracao,
                ]
            ];
        });

        return response()->json($eventos);
    }

    /**
     * Criar nova atividade
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|date',
            'hora' => 'required|date_format:H:i',
            'duracao' => 'required|integer|min:1|max:1440', // máximo 24 horas
            'partilha' => 'boolean',
            'conhecimento' => 'nullable|string',
            'entidade_id' => 'nullable|exists:entidades,id',
            'calendario_tipo_id' => 'required|exists:calendario_tipos,id',
            'calendario_acao_id' => 'required|exists:calendario_acoes,id',
            'descricao' => 'required|string|max:1000',
            'estado' => 'in:agendado,em_progresso,concluido,cancelado',
            'utilizador_id' => 'required|exists:users,id',
        ], [
            'data.required' => 'A data é obrigatória.',
            'hora.required' => 'A hora é obrigatória.',
            'duracao.required' => 'A duração é obrigatória.',
            'duracao.min' => 'A duração deve ser pelo menos 1 minuto.',
            'duracao.max' => 'A duração não pode exceder 24 horas.',
            'calendario_tipo_id.required' => 'O tipo é obrigatório.',
            'calendario_acao_id.required' => 'A ação é obrigatória.',
            'descricao.required' => 'A descrição é obrigatória.',
            'utilizador_id.required' => 'O utilizador é obrigatório.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $atividade = AtividadeCalendario::create($request->all());
        $atividade->load(['utilizador', 'entidade', 'tipo', 'acao']);

        // Registar log
        activity('Calendário')
            ->causedBy(request()->user())
            ->performedOn($atividade)
            ->withProperties([
                'menu' => 'Calendário',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Criou atividade: ' . $atividade->descricao);

        return response()->json($atividade, 201);
    }

    /**
     * Mostrar atividade específica
     */
    public function show($id)
    {
        $atividade = AtividadeCalendario::with(['utilizador', 'entidade', 'tipo', 'acao'])
                                      ->findOrFail($id);
        return response()->json($atividade);
    }

    /**
     * Atualizar atividade
     */
    public function update(Request $request, $id)
    {
        Log::info('🔧 UPDATE - Dados recebidos:', $request->all());
        
        $atividade = AtividadeCalendario::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'data' => 'sometimes|required|date',
            'hora' => 'sometimes|required|date_format:H:i',
            'duracao' => 'sometimes|required|integer|min:1|max:1440',
            'partilha' => 'sometimes|boolean',
            'conhecimento' => 'nullable|string',
            'entidade_id' => 'nullable|exists:entidades,id',
            'calendario_tipo_id' => 'sometimes|required|exists:calendario_tipos,id',
            'calendario_acao_id' => 'sometimes|required|exists:calendario_acoes,id',
            'descricao' => 'sometimes|required|string|max:1000',
            'estado' => 'sometimes|in:agendado,em_progresso,concluido,cancelado',
        ]);

        if ($validator->fails()) {
            Log::error('❌ UPDATE - Validação falhou:', $validator->errors()->toArray());
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $atividade->update($request->all());
        $atividade->load(['utilizador', 'entidade', 'tipo', 'acao']);

        // Registar log
        activity('Calendário')
            ->causedBy(request()->user())
            ->performedOn($atividade)
            ->withProperties([
                'menu' => 'Calendário',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Atualizou atividade: ' . $atividade->descricao);

        return response()->json($atividade);
    }

    /**
     * Remover atividade
     */
    public function destroy(Request $request, $id)
    {
        $atividade = AtividadeCalendario::findOrFail($id);
        $descricao = $atividade->descricao;

        // Registar log antes de eliminar
        activity('Calendário')
            ->causedBy(request()->user())
            ->performedOn($atividade)
            ->withProperties([
                'menu' => 'Calendário',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Eliminou atividade: ' . $descricao);

        $atividade->delete();

        return response()->json(['message' => 'Atividade removida com sucesso']);
    }

    /**
     * Obter dados auxiliares para o calendário
     */
    public function opcoes()
    {
        return response()->json([
            'tipos' => CalendarioTipo::ativos()->orderBy('nome')->get(),
            'acoes' => CalendarioAcao::ativos()->orderBy('nome')->get(),
            'entidades' => Entidade::orderBy('nome')->get(['id', 'nome']),
            'utilizadores' => User::orderBy('name')->get(['id', 'name']),
            'estados' => [
                ['value' => 'agendado', 'label' => 'Agendado'],
                ['value' => 'em_progresso', 'label' => 'Em Progresso'],
                ['value' => 'concluido', 'label' => 'Concluído'],
                ['value' => 'cancelado', 'label' => 'Cancelado'],
            ]
        ]);
    }

    /**
     * Mover atividade (drag & drop no calendário)
     */
    public function mover(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|date',
            'hora' => 'required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $atividade = AtividadeCalendario::findOrFail($id);
        $atividade->update([
            'data' => $request->data,
            'hora' => $request->hora,
        ]);

        // Registar log
        activity('Calendário')
            ->causedBy(request()->user())
            ->performedOn($atividade)
            ->withProperties([
                'menu' => 'Calendário',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Moveu atividade: ' . $atividade->descricao);

        return response()->json(['message' => 'Atividade movida com sucesso']);
    }
}
