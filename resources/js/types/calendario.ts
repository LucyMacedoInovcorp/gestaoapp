/**
 * Tipos para sistema de calendário
 */

// Tipo de calendário
export interface CalendarioTipo {
  id: number;
  nome: string;
  cor: string;
  descricao?: string;
  ativo: boolean;
  created_at: string;
  updated_at: string;
}

// Ação de calendário
export interface CalendarioAcao {
  id: number;
  nome: string;
  icone?: string;
  descricao?: string;
  ativo: boolean;
  created_at: string;
  updated_at: string;
}

// Atividade do calendário
export interface AtividadeCalendario {
  id: number;
  data: string;
  hora: string;
  duracao: number; // em minutos
  partilha: boolean;
  conhecimento?: string;
  entidade_id?: number;
  calendario_tipo_id: number;
  calendario_acao_id: number;
  descricao: string;
  estado: 'agendado' | 'em_progresso' | 'concluido' | 'cancelado';
  utilizador_id: number;
  created_at: string;
  updated_at: string;
  
  // Relacionamentos
  utilizador?: {
    id: number;
    name: string;
    email: string;
  };
  entidade?: {
    id: number;
    nome: string;
  };
  tipo?: CalendarioTipo;
  acao?: CalendarioAcao;
  
  // Computed properties
  data_hora?: string;
  data_hora_fim?: string;
}

// Formulário de atividade
export interface AtividadeFormData {
  data: string;
  hora: string;
  duracao: number;
  partilha: boolean;
  conhecimento: string;
  entidade_id?: number;
  calendario_tipo_id: number;
  calendario_acao_id: number;
  descricao: string;
  estado: string;
  utilizador_id: number;
}

// Evento do FullCalendar
export interface CalendarioEvento {
  id: string | number;
  title: string;
  start: string;
  end: string;
  backgroundColor?: string;
  borderColor?: string;
  extendedProps?: {
    utilizador?: string;
    entidade?: string;
    tipo?: string;
    acao?: string;
    estado?: string;
    partilha?: boolean;
    conhecimento?: string;
    duracao?: number;
  };
}

// Filtros do calendário
export interface CalendarioFiltros {
  utilizador_id?: number | string;
  entidade_id?: number | string;
  estado?: string;
  start?: string;
  end?: string;
  partilhadas?: boolean;
}

// Opções auxiliares do calendário
export interface CalendarioOpcoes {
  tipos: CalendarioTipo[];
  acoes: CalendarioAcao[];
  entidades: Array<{ id: number; nome: string }>;
  utilizadores: Array<{ id: number; name: string }>;
  estados: Array<{ value: string; label: string }>;
}

// Request para mover atividade
export interface MoverAtividadeRequest {
  data: string;
  hora: string;
}

// Resposta de paginação genérica
export interface PaginationResponse<T> {
  current_page: number;
  data: T[];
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

// Formulários de configuração
export interface CalendarioTipoFormData {
  nome: string;
  cor: string;
  descricao: string;
  ativo: boolean;
}

export interface CalendarioAcaoFormData {
  nome: string;
  icone: string;
  descricao: string;
  ativo: boolean;
}