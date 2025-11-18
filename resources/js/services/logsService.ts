import axios from 'axios';
import type { 
  ActivityLog,
  LogResponse,
  LogFilters,
  LogStats,
  LogFilterOptions,
  LogExportOptions
} from '@/types/logs';

const API_BASE = '/api';

export class LogsService {
  /**
   * Buscar lista de logs com filtros e paginação
   */
  static async getLogs(filters: LogFilters = {}): Promise<LogResponse> {
    const params = new URLSearchParams();
    
    if (filters.data_inicio) {
      params.append('data_inicio', filters.data_inicio);
    }
    
    if (filters.data_fim) {
      params.append('data_fim', filters.data_fim);
    }
    
    if (filters.utilizador_id) {
      params.append('utilizador_id', filters.utilizador_id.toString());
    }
    
    if (filters.menu) {
      params.append('menu', filters.menu);
    }
    
    if (filters.acao) {
      params.append('acao', filters.acao);
    }
    
    if (filters.ip) {
      params.append('ip', filters.ip);
    }
    
    if (filters.page) {
      params.append('page', filters.page.toString());
    }
    
    if (filters.per_page) {
      params.append('per_page', filters.per_page.toString());
    }

    const response = await axios.get(`${API_BASE}/logs?${params.toString()}`);
    return response.data;
  }

  /**
   * Buscar estatísticas dos logs
   */
  static async getStats(): Promise<LogStats> {
    const response = await axios.get(`${API_BASE}/logs-stats`);
    return response.data;
  }

  /**
   * Buscar opções de filtros disponíveis
   */
  static async getFilterOptions(): Promise<LogFilterOptions> {
    const response = await axios.get(`${API_BASE}/logs-filters`);
    return response.data;
  }

  /**
   * Exportar logs (simulado - implementar endpoint real se necessário)
   */
  static async exportLogs(options: LogExportOptions): Promise<Blob> {
    // Esta funcionalidade pode ser implementada no backend se necessária
    const logs = await this.getLogs({ ...options.filters, per_page: 1000 });
    
    let content = '';
    if (options.format === 'csv') {
      content = 'Data,Hora,Utilizador,Menu,Ação,Dispositivo,IP\n';
      logs.data.forEach(log => {
        content += `"${log.data}","${log.hora}","${log.utilizador}","${log.menu}","${log.acao}","${log.dispositivo}","${log.ip}"\n`;
      });
      return new Blob([content], { type: 'text/csv;charset=utf-8;' });
    }
    
    throw new Error('Formato de exportação não implementado');
  }

  /**
   * Buscar logs por utilizador específico
   */
  static async getLogsByUser(userId: number, limit = 10): Promise<ActivityLog[]> {
    const response = await this.getLogs({
      utilizador_id: userId,
      per_page: limit
    });
    
    return response.data;
  }

  /**
   * Buscar logs por ação específica
   */
  static async getLogsByAction(action: string, limit = 10): Promise<ActivityLog[]> {
    const response = await this.getLogs({
      acao: action,
      per_page: limit
    });
    
    return response.data;
  }

  /**
   * Buscar logs de hoje
   */
  static async getTodayLogs(): Promise<ActivityLog[]> {
    const today = new Date().toISOString().split('T')[0];
    const response = await this.getLogs({
      data_inicio: today,
      data_fim: today,
      per_page: 50
    });
    
    return response.data;
  }

  /**
   * Buscar logs da última semana
   */
  static async getWeekLogs(): Promise<ActivityLog[]> {
    const now = new Date();
    const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
    
    const response = await this.getLogs({
      data_inicio: weekAgo.toISOString().split('T')[0],
      data_fim: now.toISOString().split('T')[0],
      per_page: 100
    });
    
    return response.data;
  }

  /**
   * Contar logs por utilizador
   */
  static async getLogCountByUser(): Promise<Record<string, number>> {
    const logs = await this.getLogs({ per_page: 1000 });
    const counts: Record<string, number> = {};
    
    logs.data.forEach(log => {
      const user = log.utilizador;
      counts[user] = (counts[user] || 0) + 1;
    });
    
    return counts;
  }

  /**
   * Buscar logs com pesquisa de texto livre
   */
  static async searchLogs(searchTerm: string): Promise<ActivityLog[]> {
    // Esta funcionalidade requereria implementação no backend
    // Por agora, filtramos no frontend (limitado)
    const allLogs = await this.getLogs({ per_page: 500 });
    
    return allLogs.data.filter(log => 
      log.utilizador.toLowerCase().includes(searchTerm.toLowerCase()) ||
      log.menu.toLowerCase().includes(searchTerm.toLowerCase()) ||
      log.acao.toLowerCase().includes(searchTerm.toLowerCase()) ||
      log.ip.includes(searchTerm) ||
      (log.detalhes && log.detalhes.toLowerCase().includes(searchTerm.toLowerCase()))
    );
  }
}

// Instância default para uso direto
export const logsService = LogsService;