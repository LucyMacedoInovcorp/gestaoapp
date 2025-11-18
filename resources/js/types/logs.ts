// Tipos para o sistema de Logs de Atividade

export interface ActivityLog {
  id: number;
  data: string; // Data formatada (Y-m-d)
  hora: string; // Hora formatada (H:i:s)
  utilizador: string; // Nome do utilizador
  utilizador_email?: string; // Email do utilizador
  menu: string; // Nome do menu/módulo
  acao: string; // Nome da ação formatada
  acao_raw: string; // Ação original do sistema
  dispositivo: string; // User agent
  ip: string; // Endereço IP
  detalhes?: string; // Descrição da atividade
  properties?: Record<string, any>; // Propriedades adicionais
  subject_type?: string; // Tipo do modelo
  subject_id?: number; // ID do modelo
  created_at: string; // Data/hora original
}

export interface LogFilters {
  data_inicio?: string;
  data_fim?: string;
  utilizador_id?: number;
  menu?: string;
  acao?: string;
  ip?: string;
  page?: number;
  per_page?: number;
}

export interface LogResponse {
  data: ActivityLog[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number;
  to: number;
  first_page_url: string;
  last_page_url: string;
  next_page_url?: string;
  prev_page_url?: string;
  path: string;
  links: Array<{
    url?: string;
    label: string;
    active: boolean;
  }>;
}

export interface LogStats {
  total: number;
  hoje: number;
  esta_semana: number;
  este_mes: number;
  utilizadores_ativos: number;
  acoes_mais_comuns: Array<{
    acao: string;
    count: number;
  }>;
}

export interface LogFilterOptions {
  utilizadores: Array<{
    id: number;
    name: string;
    email: string;
  }>;
  menus: Array<{
    value: string;
    label: string;
  }>;
  acoes: Array<{
    value: string;
    label: string;
  }>;
}

// Tipos para respostas da API
export interface ApiResponse<T> {
  message?: string;
  data?: T;
  errors?: Record<string, string[]>;
}

// Enum para ações mais comuns
export enum LogAction {
  CREATED = 'created',
  UPDATED = 'updated',
  DELETED = 'deleted',
  RETRIEVED = 'retrieved',
  LOGIN = 'login',
  LOGOUT = 'logout',
}

// Enum para menus/módulos
export enum LogModule {
  USER = 'User',
  ROLE = 'Role',
  CONTACTO = 'Contacto',
  ENTIDADE = 'Entidade',
  ARTIGO = 'Artigo',
  PROPOSTA = 'Proposta',
  ENCOMENDA = 'Encomenda',
  FATURA_FORNECEDOR = 'FaturaFornecedor',
}

// Tipo para exportação de logs
export interface LogExportOptions {
  format: 'csv' | 'excel' | 'pdf';
  filters?: LogFilters;
  includeProperties?: boolean;
}

// Tipo para detalhes expandidos do log
export interface LogDetails {
  id: number;
  utilizador: {
    id?: number;
    name: string;
    email?: string;
  };
  acao: {
    type: string;
    name: string;
    description?: string;
  };
  subject: {
    type?: string;
    id?: number;
    name?: string;
  };
  changes?: {
    old?: Record<string, any>;
    attributes?: Record<string, any>;
  };
  metadata: {
    ip: string;
    user_agent: string;
    created_at: string;
    properties?: Record<string, any>;
  };
}