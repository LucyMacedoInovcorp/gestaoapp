// services/entidadeApiService.ts
import api from './api'
import type { Entidade } from '../types/entidades'

// Tipo para nova entidade (similar ao EntidadeFormData)
type NovaEntidade = Omit<Entidade, 'id' | 'created_at' | 'updated_at'>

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

export const entidadeApiService = {
  // Listar todas as entidades (com paginação opcional)
  async listar(params?: { page?: number; per_page?: number; search?: string }): Promise<PaginatedResponse<Entidade>> {
    const response = await api.get('/entidades', { params })
    
    // Se a resposta é um array simples (não paginado), adaptar para formato paginado
    if (Array.isArray(response.data)) {
      return {
        data: response.data,
        current_page: 1,
        last_page: 1,
        per_page: response.data.length,
        total: response.data.length
      }
    }
    
    return response.data
  },

  // Obter uma entidade por ID
  async obter(id: string): Promise<Entidade> {
    const response = await api.get<ApiResponse<Entidade>>(`/entidades/${id}`)
    return response.data.data
  },

  // Criar nova entidade
  async criar(entidade: NovaEntidade): Promise<Entidade> {
    const response = await api.post<ApiResponse<Entidade>>('/entidades', entidade)
    return response.data.data
  },

  // Atualizar entidade
  async atualizar(id: string, entidade: Partial<Entidade>): Promise<Entidade> {
    console.log('🌐 entidadeApiService.atualizar chamado')
    console.log('🆔 ID:', id)
    console.log('📊 Entidade:', entidade)
    
    try {
      const response = await api.put<ApiResponse<Entidade>>(`/entidades/${id}`, entidade)
      console.log('✅ Resposta completa da API:', response)
      console.log('📋 Response.data:', response.data)
      
      // Tenta primeiro o formato padrão { data: ... }
      if (response.data && response.data.data) {
        console.log('✅ Usando response.data.data:', response.data.data)
        return response.data.data
      }
      
      // Fallback: se a resposta é diretamente a entidade
      if (response.data && (response.data as any).id) {
        console.log('✅ Usando response.data diretamente:', response.data)
        return response.data as any
      }
      
      console.error('❌ Estrutura de resposta inesperada:', response.data)
      throw new Error('Resposta da API não contém os dados esperados')
    } catch (error) {
      console.error('❌ Erro no entidadeApiService.atualizar:', error)
      throw error
    }
  },

  // Eliminar entidade
  async eliminar(id: string): Promise<void> {
    await api.delete(`/entidades/${id}`)
  },

  // Validar NIF usando VIES (através da API Laravel)
  async validarNIF(nif: string, paisId?: number): Promise<{ valido: boolean; dados?: any }> {
    try {
      const response = await api.post<ApiResponse<{ valido: boolean; dados?: any }>>('/entidades/validar-nif', {
        nif,
        pais_id: paisId || 1
      })
      return response.data.data
    } catch (error) {
      console.error('Erro na validação NIF:', error)
      return { valido: false }
    }
  }
}

export default entidadeApiService