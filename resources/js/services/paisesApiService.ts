// services/paisesApiService.ts
import axios from 'axios'
import type { Pais, PaisFormData, PaisFilters } from '@/types/paises'

const API_BASE = '/api/paises'

class PaisesApiService {
  /**
   * Obter todos os países
   */
  async getAll(filters?: PaisFilters): Promise<Pais[]> {
    const params = new URLSearchParams()
    
    if (filters?.search) {
      params.append('search', filters.search)
    }
    
    if (filters?.ativo !== undefined) {
      params.append('ativo', filters.ativo.toString())
    }
    
    if (filters?.continente) {
      params.append('continente', filters.continente)
    }
    
    const url = params.toString() ? `${API_BASE}?${params}` : API_BASE
    const response = await axios.get<Pais[]>(url)
    
    return response.data.map(pais => ({
      ...pais,
      created_at: new Date(pais.created_at),
      updated_at: new Date(pais.updated_at)
    }))
  }

  /**
   * Obter países ativos ordenados
   */
  async getAtivos(): Promise<Pais[]> {
    return this.getAll({ ativo: true })
  }

  /**
   * Obter um país específico
   */
  async getById(id: number): Promise<Pais> {
    const response = await axios.get<Pais>(`${API_BASE}/${id}`)
    
    return {
      ...response.data,
      created_at: new Date(response.data.created_at),
      updated_at: new Date(response.data.updated_at)
    }
  }

  /**
   * Criar novo país
   */
  async create(data: PaisFormData): Promise<Pais> {
    const response = await axios.post<Pais>(API_BASE, data)
    
    return {
      ...response.data,
      created_at: new Date(response.data.created_at),
      updated_at: new Date(response.data.updated_at)
    }
  }

  /**
   * Atualizar país
   */
  async update(id: number, data: PaisFormData): Promise<Pais> {
    const response = await axios.put<Pais>(`${API_BASE}/${id}`, data)
    
    return {
      ...response.data,
      created_at: new Date(response.data.created_at),
      updated_at: new Date(response.data.updated_at)
    }
  }

  /**
   * Eliminar país
   */
  async delete(id: number): Promise<void> {
    await axios.delete(`${API_BASE}/${id}`)
  }
}

export default new PaisesApiService()