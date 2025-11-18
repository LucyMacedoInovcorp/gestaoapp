// Tipos para o sistema de Roles e Permissões

export interface Permission {
  id: number;
  name: string;
  display_name: string;
  guard_name: string;
  created_at: string;
  updated_at: string;
}

export interface PermissionGroup {
  group: string;
  key: string;
  permissions: Permission[];
}

export interface Role {
  id: number;
  name: string;
  guard_name: string;
  created_at: string;
  updated_at: string;
  users_count?: number;
  permissions?: Permission[];
  users?: Array<{
    id: number;
    name: string;
    email: string;
  }>;
}

export interface RoleForm {
  name: string;
  permissions: string[];
  estado: 'ativo' | 'inativo';
}

export interface RoleStats {
  total: number;
  ativos: number;
  inativos: number;
  com_utilizadores: number;
}

export interface RoleResponse {
  roles: {
    data: Role[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
  };
  stats: RoleStats;
}

export interface RoleFilters {
  search?: string;
  estado?: 'ativo' | 'inativo' | '';
  page?: number;
  per_page?: number;
}

export interface PermissionResponse {
  permissions: PermissionGroup[];
}

// Estatísticas detalhadas
export interface DetailedRoleStats {
  total_roles: number;
  roles_with_users: number;
  total_permissions: number;
  most_used_role: string;
}

// Tipos para formulários
export interface CreateRoleRequest {
  name: string;
  permissions?: string[];
  estado?: 'ativo' | 'inativo';
}

export interface UpdateRoleRequest extends CreateRoleRequest {
  id: number;
}

// Tipos para respostas da API
export interface ApiResponse<T> {
  message?: string;
  data?: T;
  errors?: Record<string, string[]>;
}

export interface SingleRoleResponse {
  role: Role;
}