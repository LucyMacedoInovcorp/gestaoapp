import axios from 'axios';
import type {
  AtividadeCalendario,
  AtividadeFormData,
  CalendarioEvento,
  CalendarioFiltros,
  CalendarioOpcoes,
  MoverAtividadeRequest,
  CalendarioTipo,
  CalendarioAcao,
  CalendarioTipoFormData,
  CalendarioAcaoFormData,
  PaginationResponse,
} from '@/types/calendario';

const API_BASE = '/api';

/**
 * Serviço para gestão do calendário e atividades
 */
export const calendarioService = {
  /**
   * Buscar atividades do calendário
   */
  async getAtividades(filtros?: CalendarioFiltros): Promise<CalendarioEvento[]> {
    const params = new URLSearchParams();
    
    if (filtros?.utilizador_id) {
      params.append('utilizador_id', filtros.utilizador_id.toString());
    }
    
    if (filtros?.entidade_id) {
      params.append('entidade_id', filtros.entidade_id.toString());
    }
    
    if (filtros?.estado) {
      params.append('estado', filtros.estado);
    }
    
    if (filtros?.start) {
      params.append('start', filtros.start);
    }
    
    if (filtros?.end) {
      params.append('end', filtros.end);
    }
    
    if (filtros?.partilhadas) {
      params.append('partilhadas', 'true');
    }

    console.log('🌐 Chamando API getAtividades com URL:', `${API_BASE}/calendario?${params.toString()}`);
    const response = await axios.get<CalendarioEvento[]>(
      `${API_BASE}/calendario?${params.toString()}`
    );
    console.log('📥 Resposta da API getAtividades:', response.data);
    return response.data;
  },

  /**
   * Criar nova atividade
   */
  async criarAtividade(dados: AtividadeFormData): Promise<AtividadeCalendario> {
    console.log('📤 Enviando dados para API:', dados);
    console.log('🌐 URL:', `${API_BASE}/calendario`);
    const response = await axios.post<AtividadeCalendario>(`${API_BASE}/calendario`, dados);
    console.log('✅ Resposta da API:', response.data);
    return response.data;
  },

  /**
   * Obter atividade específica
   */
  async getAtividade(id: number): Promise<AtividadeCalendario> {
    const response = await axios.get<AtividadeCalendario>(`${API_BASE}/calendario/${id}`);
    return response.data;
  },

  /**
   * Atualizar atividade
   */
  async atualizarAtividade(id: number, dados: Partial<AtividadeFormData>): Promise<AtividadeCalendario> {
    const response = await axios.put<AtividadeCalendario>(`${API_BASE}/calendario/${id}`, dados);
    return response.data;
  },

  /**
   * Eliminar atividade
   */
  async eliminarAtividade(id: number): Promise<{ message: string }> {
    const response = await axios.delete<{ message: string }>(`${API_BASE}/calendario/${id}`);
    return response.data;
  },

  /**
   * Mover atividade (drag & drop)
   */
  async moverAtividade(id: number, dados: MoverAtividadeRequest): Promise<{ message: string }> {
    const response = await axios.patch<{ message: string }>(`${API_BASE}/calendario/${id}/mover`, dados);
    return response.data;
  },

  /**
   * Obter opções auxiliares do calendário
   */
  async getOpcoes(): Promise<CalendarioOpcoes> {
    const response = await axios.get<CalendarioOpcoes>(`${API_BASE}/calendario-opcoes`);
    return response.data;
  },
};

/**
 * Serviço para gestão de tipos de calendário
 */
export const calendarioTipoService = {
  /**
   * Listar tipos de calendário
   */
  async getTipos(filtros?: { nome?: string; ativo?: boolean; page?: number; per_page?: number }): Promise<PaginationResponse<CalendarioTipo>> {
    const params = new URLSearchParams();
    
    if (filtros?.nome) {
      params.append('nome', filtros.nome);
    }
    
    if (filtros?.ativo !== undefined) {
      params.append('ativo', filtros.ativo.toString());
    }
    
    if (filtros?.page) {
      params.append('page', filtros.page.toString());
    }
    
    if (filtros?.per_page) {
      params.append('per_page', filtros.per_page.toString());
    }

    const response = await axios.get<PaginationResponse<CalendarioTipo>>(
      `${API_BASE}/calendario-tipos?${params.toString()}`
    );
    return response.data;
  },

  /**
   * Criar novo tipo
   */
  async criarTipo(dados: CalendarioTipoFormData): Promise<CalendarioTipo> {
    const response = await axios.post<CalendarioTipo>(`${API_BASE}/calendario-tipos`, dados);
    return response.data;
  },

  /**
   * Obter tipo específico
   */
  async getTipo(id: number): Promise<CalendarioTipo> {
    const response = await axios.get<CalendarioTipo>(`${API_BASE}/calendario-tipos/${id}`);
    return response.data;
  },

  /**
   * Atualizar tipo
   */
  async atualizarTipo(id: number, dados: Partial<CalendarioTipoFormData>): Promise<CalendarioTipo> {
    const response = await axios.put<CalendarioTipo>(`${API_BASE}/calendario-tipos/${id}`, dados);
    return response.data;
  },

  /**
   * Eliminar tipo
   */
  async eliminarTipo(id: number): Promise<{ message: string }> {
    const response = await axios.delete<{ message: string }>(`${API_BASE}/calendario-tipos/${id}`);
    return response.data;
  },
};

/**
 * Serviço para gestão de ações de calendário
 */
export const calendarioAcaoService = {
  /**
   * Listar ações de calendário
   */
  async getAcoes(filtros?: { nome?: string; ativo?: boolean; page?: number; per_page?: number }): Promise<PaginationResponse<CalendarioAcao>> {
    const params = new URLSearchParams();
    
    if (filtros?.nome) {
      params.append('nome', filtros.nome);
    }
    
    if (filtros?.ativo !== undefined) {
      params.append('ativo', filtros.ativo.toString());
    }
    
    if (filtros?.page) {
      params.append('page', filtros.page.toString());
    }
    
    if (filtros?.per_page) {
      params.append('per_page', filtros.per_page.toString());
    }

    const response = await axios.get<PaginationResponse<CalendarioAcao>>(
      `${API_BASE}/calendario-acoes?${params.toString()}`
    );
    return response.data;
  },

  /**
   * Criar nova ação
   */
  async criarAcao(dados: CalendarioAcaoFormData): Promise<CalendarioAcao> {
    const response = await axios.post<CalendarioAcao>(`${API_BASE}/calendario-acoes`, dados);
    return response.data;
  },

  /**
   * Obter ação específica
   */
  async getAcao(id: number): Promise<CalendarioAcao> {
    const response = await axios.get<CalendarioAcao>(`${API_BASE}/calendario-acoes/${id}`);
    return response.data;
  },

  /**
   * Atualizar ação
   */
  async atualizarAcao(id: number, dados: Partial<CalendarioAcaoFormData>): Promise<CalendarioAcao> {
    const response = await axios.put<CalendarioAcao>(`${API_BASE}/calendario-acoes/${id}`, dados);
    return response.data;
  },

  /**
   * Eliminar ação
   */
  async eliminarAcao(id: number): Promise<{ message: string }> {
    const response = await axios.delete<{ message: string }>(`${API_BASE}/calendario-acoes/${id}`);
    return response.data;
  },
};

/**
 * Utilitários para o calendário
 */
export const calendarioUtils = {
  /**
   * Formatar duração em minutos para formato legível
   */
  formatarDuracao(minutos: number): string {
    const horas = Math.floor(minutos / 60);
    const mins = minutos % 60;
    
    if (horas > 0 && mins > 0) {
      return `${horas}h ${mins}min`;
    } else if (horas > 0) {
      return `${horas}h`;
    } else {
      return `${mins}min`;
    }
  },

  /**
   * Converter duração de formato legível para minutos
   */
  duracaoParaMinutos(horas: number, minutos: number): number {
    return (horas * 60) + minutos;
  },

  /**
   * Obter label do estado
   */
  getLabelEstado(estado: string): string {
    const estados: Record<string, string> = {
      'agendado': 'Agendado',
      'em_progresso': 'Em Progresso',
      'concluido': 'Concluído',
      'cancelado': 'Cancelado',
    };
    return estados[estado] || estado;
  },

  /**
   * Obter cor do estado
   */
  getCorEstado(estado: string): string {
    const cores: Record<string, string> = {
      'agendado': '#3b82f6',
      'em_progresso': '#f59e0b',
      'concluido': '#10b981',
      'cancelado': '#ef4444',
    };
    return cores[estado] || '#6b7280';
  },
};