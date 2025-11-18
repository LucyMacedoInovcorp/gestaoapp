<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\GrupoPermissoes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Activitylog\Facades\CauserAwareActivity;

class UserController extends Controller
{
    /**
     * Listar utilizadores com paginação e filtros
     */
    public function index(Request $request)
    {
        $query = User::with('roles');

        // Filtro por nome
        if ($request->has('nome') && !empty($request->nome)) {
            $query->where('name', 'like', '%' . $request->nome . '%');
        }

        // Filtro por email
        if ($request->has('email') && !empty($request->email)) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        // Filtro por grupo de permissões (roles)
        if ($request->has('grupo_permissoes_id') && !empty($request->grupo_permissoes_id)) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('id', $request->grupo_permissoes_id);
            });
        }

        // Filtro por estado
        if ($request->has('estado') && !empty($request->estado)) {
            $query->where('estado', $request->estado);
        }

        // Ordenação
        $query->orderBy('name', 'asc');

        // Paginação
        $utilizadores = $query->paginate($request->get('per_page', 15));

        return response()->json($utilizadores);
    }

    /**
     * Criar novo utilizador
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'telemovel' => 'nullable|string|max:20',
            'grupo_permissoes_id' => 'nullable|exists:roles,id',
            'estado' => 'required|in:ativo,inativo',
        ]);

        $utilizador = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telemovel' => $request->telemovel,
            'estado' => $request->estado,
        ]);

        // Atribuir role se fornecido
        if ($request->grupo_permissoes_id) {
            $role = \Spatie\Permission\Models\Role::findOrFail($request->grupo_permissoes_id);
            $utilizador->assignRole($role);
        }

        // Registar log de criação
        activity('Gestão de Acessos - Utilizadores')
            ->causedBy(request()->user())
            ->performedOn($utilizador)
            ->withProperties([
                'menu' => 'Gestão de Acessos - Utilizadores',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Criou utilizador: ' . $utilizador->name);

        $utilizador->load('roles');

        return response()->json($utilizador, 201);
    }

    /**
     * Mostrar utilizador específico
     */
    public function show($id)
    {
        $utilizador = User::with('roles')->findOrFail($id);
        return response()->json($utilizador);
    }

    /**
     * Atualizar utilizador
     */
    public function update(Request $request, $id)
    {
        $utilizador = User::findOrFail($id);

        $rules = [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'telemovel' => 'nullable|string|max:20',
            'grupo_permissoes_id' => 'nullable|exists:roles,id',
            'estado' => 'sometimes|required|in:ativo,inativo',
        ];

        // Só validar password se foi fornecida
        if ($request->has('password') && !empty($request->password)) {
            $rules['password'] = ['confirmed', Password::defaults()];
        }

        $request->validate($rules);

        $dados = $request->only(['name', 'email', 'telemovel', 'estado']);

        // Só atualizar password se foi fornecida
        if ($request->has('password') && !empty($request->password)) {
            $dados['password'] = Hash::make($request->password);
        }

        $utilizador->update($dados);

        // Atualizar role se fornecido
        if ($request->has('grupo_permissoes_id')) {
            if ($request->grupo_permissoes_id) {
                $role = \Spatie\Permission\Models\Role::findOrFail($request->grupo_permissoes_id);
                $utilizador->syncRoles([$role]);
            } else {
                // Remover todos os roles se grupo_permissoes_id for null
                $utilizador->syncRoles([]);
            }
        }

        // Registar log de atualização
        activity('Gestão de Acessos - Utilizadores')
            ->causedBy(request()->user())
            ->performedOn($utilizador)
            ->withProperties([
                'menu' => 'Gestão de Acessos - Utilizadores',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Atualizou utilizador: ' . $utilizador->name);

        $utilizador->load('roles');

        return response()->json($utilizador);
    }

    /**
     * Remover utilizador
     */
    public function destroy(Request $request, $id)
    {
        $utilizador = User::findOrFail($id);
        $nomeUtilizador = $utilizador->name;

        // Registar log antes de eliminar
        activity('Gestão de Acessos - Utilizadores')
            ->causedBy(request()->user())
            ->performedOn($utilizador)
            ->withProperties([
                'menu' => 'Gestão de Acessos - Utilizadores',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Eliminou utilizador: ' . $nomeUtilizador);

        $utilizador->delete();

        return response()->json(['message' => 'Utilizador removido com sucesso']);
    }

    /**
     * Listar grupos de permissões ativos (Roles do Spatie)
     */
    public function gruposPermissoes()
    {
        $roles = \Spatie\Permission\Models\Role::orderBy('name')
            ->get(['id', 'name as nome']);

        return response()->json($roles);
    }

    /**
     * Estatísticas de utilizadores
     */
    public function estatisticas()
    {
        $stats = [
            'total' => User::count(),
            'ativos' => User::where('estado', 'ativo')->count(),
            'inativos' => User::where('estado', 'inativo')->count(),
            'com_grupo' => User::whereNotNull('grupo_permissoes_id')->count(),
            'sem_grupo' => User::whereNull('grupo_permissoes_id')->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Alterar estado do utilizador (ativar/desativar)
     */
    public function alterarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:ativo,inativo',
        ]);

        $utilizador = User::findOrFail($id);
        $utilizador->update(['estado' => $request->estado]);
        $utilizador->load('grupoPermissoes');

        return response()->json($utilizador);
    }
}