import axios from 'axios';
import type { 
  Role, 
  RoleResponse, 
  RoleFilters, 
  CreateRoleRequest, 
  UpdateRoleRequest, 
  SingleRoleResponse,
  PermissionResponse,
  DetailedRoleStats,
  ApiResponse
} from '@/types/roles';

const API_BASE = '/api';

export class RolesService {
  /**
   * Buscar lista de roles com filtros e paginação
   */
  static async getRoles(filters: RoleFilters = {}): Promise<RoleResponse> {
    const params = new URLSearchParams();
    
    if (filters.search) {
      params.append('search', filters.search);
    }
    
    if (filters.estado) {
      params.append('estado', filters.estado);
    }
    
    if (filters.page) {
      params.append('page', filters.page.toString());
    }
    
    if (filters.per_page) {
      params.append('per_page', filters.per_page.toString());
    }

    const response = await axios.get(`${API_BASE}/roles?${params.toString()}`);
    return response.data;
  }

  /**
   * Buscar um role específico
   */
  static async getRole(id: number): Promise<SingleRoleResponse> {
    const response = await axios.get(`${API_BASE}/roles/${id}`);
    return response.data;
  }

  /**
   * Criar um novo role
   */
  static async createRole(data: CreateRoleRequest): Promise<ApiResponse<Role>> {
    const response = await axios.post(`${API_BASE}/roles`, data);
    return response.data;
  }

  /**
   * Atualizar um role existente
   */
  static async updateRole(id: number, data: UpdateRoleRequest): Promise<ApiResponse<Role>> {
    const response = await axios.put(`${API_BASE}/roles/${id}`, data);
    return response.data;
  }

  /**
   * Eliminar um role
   */
  static async deleteRole(id: number): Promise<ApiResponse<void>> {
    const response = await axios.delete(`${API_BASE}/roles/${id}`);
    return response.data;
  }

  /**
   * Buscar todas as permissões disponíveis organizadas por grupos
   */
  static async getPermissions(): Promise<PermissionResponse> {
    const response = await axios.get(`${API_BASE}/permissions`);
    return response.data;
  }

  /**
   * Buscar estatísticas dos roles
   */
  static async getRoleStats(): Promise<DetailedRoleStats> {
    const response = await axios.get(`${API_BASE}/roles-stats`);
    return response.data;
  }

  /**
   * Exportar roles (simulado - pode implementar funcionalidade real)
   */
  static async exportRoles(format: 'csv' | 'excel' = 'csv'): Promise<Blob> {
    // Implementação simulada - na realidade seria um endpoint no backend
    const roles = await this.getRoles({ per_page: 1000 });
    
    let content = '';
    if (format === 'csv') {
      content = 'Nome do Grupo,Utilizadores Relacionados,Estado\n';
      roles.roles.data.forEach(role => {
        content += `"${role.name}","${role.users_count || 0}","Ativo"\n`;
      });
      return new Blob([content], { type: 'text/csv;charset=utf-8;' });
    }
    
    // Para Excel, seria necessário uma biblioteca específica
    throw new Error('Formato de exportação não implementado');
  }

  /**
   * Buscar roles para uso em selects/dropdowns
   */
  static async getRolesForSelect(): Promise<Array<{ value: string; label: string }>> {
    const response = await this.getRoles({ per_page: 100 });
    
    return response.roles.data.map(role => ({
      value: role.id.toString(),
      label: role.name
    }));
  }
}

// Instância default para uso direto
export const rolesService = RolesService;