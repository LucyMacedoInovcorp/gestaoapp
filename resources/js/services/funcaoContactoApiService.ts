// services/funcaoContactoApiService.ts
import api from './api'
import type { FuncaoContacto } from '../types/contactos'

// Tipo para nova função de contacto
type NovaFuncaoContacto = Omit<FuncaoContacto, 'id' | 'created_at' | 'updated_at'>

interface ApiResponse<T> {
  data: T
  message?: string
}

interface PaginatedResponse<T> {
  data: T[]
  current_page: number
  last_page: number
  per_page: number
  total: number
}

export const funcaoContactoApiService = {
  // Listar todas as funções (com paginação opcional)
  async listar(params?: { page?: number; per_page?: number; search?: string; ativo?: boolean }): Promise<PaginatedResponse<FuncaoContacto>> {
    const response = await api.get<PaginatedResponse<FuncaoContacto>>('/funcoes-contacto', { params })
    return response.data
  },

  // Obter uma função por ID
  async obter(id: string): Promise<FuncaoContacto> {
    const response = await api.get<ApiResponse<FuncaoContacto>>(`/funcoes-contacto/${id}`)
    return response.data.data
  },

  // Criar nova função
  async criar(funcao: NovaFuncaoContacto): Promise<FuncaoContacto> {
    const response = await api.post<ApiResponse<FuncaoContacto>>('/funcoes-contacto', funcao)
    return response.data.data
  },

  // Atualizar função
  async atualizar(id: string, funcao: Partial<FuncaoContacto>): Promise<FuncaoContacto> {
    const response = await api.put<ApiResponse<FuncaoContacto>>(`/funcoes-contacto/${id}`, funcao)
    return response.data.data
  },

  // Eliminar função
  async eliminar(id: string): Promise<void> {
    await api.delete(`/funcoes-contacto/${id}`)
  },

  // Listar apenas funções ativas (para dropdowns)
  async listarAtivas(): Promise<FuncaoContacto[]> {
    const response = await api.get<PaginatedResponse<FuncaoContacto>>('/funcoes-contacto', {
      params: { ativo: true, per_page: 100 }
    })
    return response.data.data
  }
}

export default funcaoContactoApiService