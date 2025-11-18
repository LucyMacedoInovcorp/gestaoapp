<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class RolesController extends Controller
{
    /**
     * Display a listing of the roles with statistics.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Role::withCount('users');

        // Filtro por nome
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filtro por estado (ativo/inativo)
        if ($request->filled('estado')) {
            if ($request->estado === 'ativo') {
                // Assuming we add an 'ativo' column or use a different logic
                // For now, we'll consider all roles as active
            }
        }

        $roles = $query->paginate(
            $request->get('per_page', 15),
            ['*'],
            'page',
            $request->get('page', 1)
        );

        // Estatísticas
        $stats = [
            'total' => Role::count(),
            'ativos' => Role::count(), // Todos ativos por enquanto
            'inativos' => 0,
            'com_utilizadores' => Role::has('users')->count(),
        ];

        return response()->json([
            'roles' => $roles,
            'stats' => $stats,
        ]);
    }

    /**
     * Store a newly created role.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'string|exists:permissions,name',
            'estado' => 'in:ativo,inativo',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        // Atribuir permissões se fornecidas
        if ($request->has('permissions') && is_array($request->permissions)) {
            $role->givePermissionTo($request->permissions);
        }

        $role->load('permissions');
        $role->loadCount('users');

        return response()->json([
            'message' => 'Grupo de permissões criado com sucesso',
            'role' => $role
        ], 201);
    }

    /**
     * Display the specified role.
     */
    public function show(Role $role): JsonResponse
    {
        $role->load(['permissions', 'users']);
        $role->loadCount('users');

        return response()->json([
            'role' => $role
        ]);
    }

    /**
     * Update the specified role.
     */
    public function update(Request $request, Role $role): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'array',
            'permissions.*' => 'string|exists:permissions,name',
            'estado' => 'in:ativo,inativo',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $role->update([
            'name' => $request->name,
        ]);

        // Sincronizar permissões
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions ?? []);
        }

        $role->load('permissions');
        $role->loadCount('users');

        return response()->json([
            'message' => 'Grupo de permissões atualizado com sucesso',
            'role' => $role
        ]);
    }

    /**
     * Remove the specified role.
     */
    public function destroy(Role $role): JsonResponse
    {
        // Verificar se o role tem utilizadores associados
        if ($role->users()->exists()) {
            return response()->json([
                'message' => 'Não é possível eliminar um grupo que tem utilizadores associados'
            ], 400);
        }

        $role->delete();

        return response()->json([
            'message' => 'Grupo de permissões eliminado com sucesso'
        ]);
    }

    /**
     * Get all available permissions.
     */
    public function permissions(): JsonResponse
    {
        $permissions = Permission::all()->groupBy(function ($permission) {
            // Extrair o grupo baseado no padrão do nome
            $name = $permission->name;
            
            // Remover a ação final (create, read, update, delete)
            $parts = explode('-', $name);
            $action = end($parts);
            
            if (in_array($action, ['create', 'read', 'update', 'delete'])) {
                array_pop($parts);
                return implode('-', $parts);
            }
            
            return 'other';
        });

        // Organizar as permissões por grupos
        $organized = [];
        foreach ($permissions as $group => $perms) {
            $groupName = match($group) {
                'clientes' => 'Clientes',
                'fornecedores' => 'Fornecedores',
                'contactos' => 'Contactos',
                'propostas' => 'Propostas',
                'calendario' => 'Calendário',
                'encomendas-clientes' => 'Encomendas - Clientes',
                'encomendas-fornecedores' => 'Encomendas - Fornecedores',
                'ordens-trabalho' => 'Ordens de Trabalho',
                'financeiro' => 'Financeiro',
                'financeiro-contas-bancarias' => 'Financeiro - Contas Bancárias',
                'financeiro-conta-corrente-clientes' => 'Financeiro - Conta Corrente Clientes',
                'financeiro-faturas-fornecedores' => 'Financeiro - Faturas Fornecedores',
                'arquivo-digital' => 'Arquivo Digital',
                'gestao-acessos' => 'Gestão de Acessos',
                'gestao-acessos-utilizadores' => 'Gestão de Acessos - Utilizadores',
                'gestao-acessos-permissoes' => 'Gestão de Acessos - Permissões',
                'configuracoes' => 'Configurações',
                'configuracoes-entidades-paises' => 'Configurações - Entidades - Países',
                'configuracoes-contactos-funcoes' => 'Configurações - Contactos - Funções',
                'configuracoes-calendario-tipos' => 'Configurações - Calendário - Tipos',
                'configuracoes-calendario-acoes' => 'Configurações - Calendário - Acções',
                'configuracoes-artigos' => 'Configurações - Artigos',
                'configuracoes-financeiro-iva' => 'Configurações - Financeiro - IVA',
                'configuracoes-logs' => 'Configurações - Logs',
                'empresa' => 'Empresa',
                default => 'Outras'
            };

            // Pular grupos sem nome definido
            if ($groupName === 'Outras' && $group === 'other') {
                continue;
            }

            $organized[] = [
                'group' => $groupName,
                'key' => $group,
                'permissions' => $perms->map(function ($permission) {
                    $parts = explode('-', $permission->name);
                    $action = end($parts);
                    
                    $actionName = match($action) {
                        'create' => 'Criar',
                        'read' => 'Ler',
                        'update' => 'Atualizar',
                        'delete' => 'Eliminar',
                        default => ucfirst($action)
                    };

                    return [
                        'id' => $permission->id,
                        'name' => $permission->name,
                        'display_name' => $actionName,
                    ];
                })
            ];
        }

        return response()->json([
            'permissions' => $organized
        ]);
    }

    /**
     * Get role statistics.
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total_roles' => Role::count(),
            'roles_with_users' => Role::has('users')->count(),
            'total_permissions' => Permission::count(),
            'most_used_role' => Role::withCount('users')
                ->orderBy('users_count', 'desc')
                ->first()?->name ?? 'Nenhum',
        ];

        return response()->json($stats);
    }
}
