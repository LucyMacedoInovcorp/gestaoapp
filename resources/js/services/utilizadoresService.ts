import api from './api';
import type { 
  User, 
  UserForm, 
  UserFiltros, 
  UserEstatisticas, 
  UserPaginacao
} from '@/types/utilizadores';

export const utilizadoresService = {
  // Listar utilizadores com filtros e paginação
  async listar(filtros: UserFiltros = {}, page = 1, perPage = 15): Promise<UserPaginacao> {
    const params = new URLSearchParams({
      page: page.toString(),
      per_page: perPage.toString(),
      ...Object.fromEntries(
        Object.entries(filtros).filter(([_, value]) => value !== undefined && value !== '')
      ),
    });

    const response = await api.get(`/utilizadores?${params}`);
    return response.data;
  },

  // Obter utilizador específico
  async obter(id: number): Promise<User> {
    const response = await api.get(`/utilizadores/${id}`);
    return response.data;
  },

  // Criar novo utilizador
  async criar(dados: UserForm): Promise<User> {
    const response = await api.post('/utilizadores', dados);
    return response.data;
  },

  // Atualizar utilizador
  async atualizar(id: number, dados: Partial<UserForm>): Promise<User> {
    const response = await api.put(`/utilizadores/${id}`, dados);
    return response.data;
  },

  // Remover utilizador
  async remover(id: number): Promise<void> {
    await api.delete(`/utilizadores/${id}`);
  },

  // Alterar estado do utilizador
  async alterarEstado(id: number, estado: 'ativo' | 'inativo'): Promise<User> {
    const response = await api.patch(`/utilizadores/${id}/estado`, { estado });
    return response.data;
  },

  // Obter estatísticas
  async obterEstatisticas(): Promise<UserEstatisticas> {
    const response = await api.get('/utilizadores-estatisticas');
    return response.data;
  },

  // Listar grupos de permissões (roles) para selects
  async obterGruposPermissoes(): Promise<Array<{ id: number; nome: string }>> {
    const response = await api.get('/utilizadores-grupos-permissoes');
    return response.data;
  },
};