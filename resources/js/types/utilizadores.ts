// Tipos para Grupos de Permissões
export interface GrupoPermissoes {
  id: number;
  nome: string;
  descricao?: string;
  permissoes?: string[];
  ativo: boolean;
  created_at: string;
  updated_at: string;
  users_count?: number;
}

export interface GrupoPermissoesForm {
  nome: string;
  descricao?: string;
  permissoes?: string[];
  ativo: boolean;
}

export interface GrupoPermissoesSelect {
  id: number;
  nome: string;
  descricao?: string;
}

// Tipos para Utilizadores
export interface User {
  id: number;
  name: string;
  email: string;
  telemovel?: string;
  grupo_permissoes_id?: number;
  estado: 'ativo' | 'inativo';
  email_verified_at?: string;
  created_at: string;
  updated_at: string;
  roles?: Array<{
    id: number;
    name: string;
    guard_name: string;
  }>;
}

export interface UserForm {
  name: string;
  email: string;
  password?: string;
  password_confirmation?: string;
  telemovel?: string;
  grupo_permissoes_id?: number;
  estado: 'ativo' | 'inativo';
}

export interface UserFiltros {
  nome?: string;
  email?: string;
  grupo_permissoes_id?: number;
  estado?: 'ativo' | 'inativo';
}

// Tipos para estatísticas
export interface UserEstatisticas {
  total: number;
  ativos: number;
  inativos: number;
  com_grupo: number;
  sem_grupo: number;
}

// Tipos para paginação (reutilizável)
export interface Paginacao {
  current_page: number;
  data: any[];
  first_page_url: string;
  from: number;
  last_page: number;
  last_page_url: string;
  links: Array<{
    url: string | null;
    label: string;
    active: boolean;
  }>;
  next_page_url: string | null;
  path: string;
  per_page: number;
  prev_page_url: string | null;
  to: number;
  total: number;
}

export interface UserPaginacao extends Paginacao {
  data: User[];
}

// Estados dos utilizadores
export const ESTADOS_UTILIZADOR = {
  ativo: 'Ativo',
  inativo: 'Inativo'
} as const;

export type EstadoUtilizador = keyof typeof ESTADOS_UTILIZADOR;