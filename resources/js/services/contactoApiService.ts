// services/contactoApiService.ts
import api from './api'
import type { Contacto } from '../types/contactos'

// Tipo para novo contacto
type NovoContacto = Omit<Contacto, 'id' | 'created_at' | 'updated_at'>

interface PaginatedResponse<T> {
  data: T[]
  current_page: number
  last_page: number
  per_page: number
  total: number
}

export const contactoApiService = {
  // Listar todos os contactos (com paginação opcional)
  async listar(params?: { page?: number; per_page?: number; search?: string; entidade_id?: number }): Promise<PaginatedResponse<Contacto>> {
    const response = await api.get('/contactos', { params })
    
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

  // Obter um contacto por ID
  async obter(id: string): Promise<Contacto> {
    const response = await api.get(`/contactos/${id}`)
    return response.data.data || response.data
  },

  // Criar novo contacto
  async criar(contacto: NovoContacto): Promise<Contacto> {
    const response = await api.post('/contactos', contacto)
    
    // Se a resposta tem um campo data, usar ele, senão usar a resposta direta
    return response.data.data || response.data
  },

  // Atualizar contacto
  async atualizar(id: string, contacto: Partial<Contacto>): Promise<Contacto> {
    const response = await api.put(`/contactos/${id}`, contacto)
    return response.data.data || response.data
  },

  // Eliminar contacto
  async eliminar(id: string): Promise<void> {
    await api.delete(`/contactos/${id}`)
  },

  // Listar contactos por entidade
  async listarPorEntidade(entidadeId: number): Promise<Contacto[]> {
    const response = await api.get<PaginatedResponse<Contacto>>(`/contactos`, {
      params: { entidade_id: entidadeId, per_page: 100 }
    })
    return response.data.data
  }
}

export default contactoApiService