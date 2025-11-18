<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;

class LogsController extends Controller
{
    /**
     * Display a listing of activity logs with filters and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Activity::with(['causer', 'subject']);

        // Filtro por data
        if ($request->filled('data_inicio')) {
            $query->whereDate('created_at', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('created_at', '<=', $request->data_fim);
        }

        // Filtro por utilizador
        if ($request->filled('utilizador_id')) {
            $query->where('causer_id', $request->utilizador_id);
        }

        // Filtro por menu/modelo
        if ($request->filled('menu')) {
            $query->where('subject_type', 'like', '%' . $request->menu . '%');
        }

        // Filtro por ação
        if ($request->filled('acao')) {
            $query->where('event', $request->acao);
        }

        // Filtro por IP
        if ($request->filled('ip')) {
            $query->whereJsonContains('properties->ip', $request->ip);
        }

        // Ordenação por data (mais recente primeiro)
        $query->orderBy('created_at', 'desc');

        // Paginação
        $logs = $query->paginate(
            $request->get('per_page', 15),
            ['*'],
            'page',
            $request->get('page', 1)
        );

        // Transformar dados para o frontend
        $logs->getCollection()->transform(function ($activity) {
            return [
                'id' => $activity->id,
                'data' => Carbon::parse($activity->created_at)->format('Y-m-d'),
                'hora' => Carbon::parse($activity->created_at)->format('H:i:s'),
                'utilizador' => $activity->causer ? $activity->causer->name : 'Sistema',
                'utilizador_email' => $activity->causer ? $activity->causer->email : null,
                'menu' => $this->getMenuName($activity->subject_type),
                'acao' => $this->getActionName($activity->event),
                'acao_raw' => $activity->event,
                'dispositivo' => $activity->properties['user_agent'] ?? 'Desconhecido',
                'ip' => $activity->properties['ip'] ?? 'N/A',
                'detalhes' => $activity->description,
                'properties' => $activity->properties,
                'subject_type' => $activity->subject_type,
                'subject_id' => $activity->subject_id,
                'created_at' => $activity->created_at,
            ];
        });

        return response()->json($logs);
    }

    /**
     * Get activity log statistics.
     */
    public function stats(): JsonResponse
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        $stats = [
            'total' => Activity::count(),
            'hoje' => Activity::whereDate('created_at', $today)->count(),
            'esta_semana' => Activity::where('created_at', '>=', $thisWeek)->count(),
            'este_mes' => Activity::where('created_at', '>=', $thisMonth)->count(),
            'utilizadores_ativos' => Activity::distinct('causer_id')
                ->where('created_at', '>=', $today)
                ->count('causer_id'),
            'acoes_mais_comuns' => Activity::selectRaw('event, COUNT(*) as count')
                ->groupBy('event')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'acao' => $this->getActionName($item->event),
                        'count' => $item->count
                    ];
                }),
        ];

        return response()->json($stats);
    }

    /**
     * Get available filter options.
     */
    public function filters(): JsonResponse
    {
        // Utilizadores únicos que têm atividade
        $utilizadores = Activity::with('causer')
            ->whereNotNull('causer_id')
            ->get()
            ->pluck('causer')
            ->unique('id')
            ->values()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ];
            });

        // Menus únicos
        $menus = Activity::select('subject_type')
            ->distinct()
            ->whereNotNull('subject_type')
            ->get()
            ->map(function ($activity) {
                return [
                    'value' => class_basename($activity->subject_type),
                    'label' => $this->getMenuName($activity->subject_type),
                ];
            })
            ->unique('value')
            ->values();

        // Ações únicas
        $acoes = Activity::select('event')
            ->distinct()
            ->whereNotNull('event')
            ->get()
            ->map(function ($activity) {
                return [
                    'value' => $activity->event,
                    'label' => $this->getActionName($activity->event),
                ];
            })
            ->unique('value')
            ->values();

        return response()->json([
            'utilizadores' => $utilizadores,
            'menus' => $menus,
            'acoes' => $acoes,
        ]);
    }

    /**
     * Convert model class name to human readable menu name.
     */
    private function getMenuName(?string $subjectType): string
    {
        if (!$subjectType) {
            return 'Sistema';
        }

        $className = class_basename($subjectType);

        return match ($className) {
            'User' => 'Gestão de Utilizadores',
            'Role' => 'Gestão de Permissões',
            'Contacto' => 'Contactos',
            'Entidade' => 'Entidades',
            'Artigo' => 'Artigos',
            'Proposta' => 'Propostas',
            'Encomenda' => 'Encomendas',
            'FaturaFornecedor' => 'Faturas de Fornecedor',
            default => $className,
        };
    }

    /**
     * Convert event name to human readable action name.
     */
    private function getActionName(?string $event): string
    {
        if (!$event) {
            return 'Ação Desconhecida';
        }

        return match ($event) {
            'created' => 'Criado',
            'updated' => 'Atualizado',
            'deleted' => 'Eliminado',
            'retrieved' => 'Consultado',
            'login' => 'Login',
            'logout' => 'Logout',
            default => ucfirst($event),
        };
    }
}
