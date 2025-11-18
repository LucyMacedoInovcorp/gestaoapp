// services/artigoApiService.ts
import api from './api'
import type { Artigo, ArtigoFormData } from '../types/artigos'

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

export const artigoApiService = {
  // Listar todos os artigos (com paginação opcional)
  async listar(params?: { 
    page?: number; 
    per_page?: number; 
    search?: string;
    estado?: string;
    sort_by?: string;
    sort_order?: string;
  }): Promise<PaginatedResponse<Artigo>> {
    const response = await api.get('/artigos', { params })
    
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

  // Obter um artigo por ID
  async obter(id: string): Promise<Artigo> {
    const response = await api.get<ApiResponse<Artigo>>(`/artigos/${id}`)
    return response.data.data
  },

  // Criar novo artigo
  async criar(artigoData: ArtigoFormData): Promise<Artigo> {
    console.log('Criando artigo:', artigoData.referencia)
    
    const formData = new FormData()
    
    // Adicionar dados do artigo ao FormData
    formData.append('referencia', artigoData.referencia)
    formData.append('nome', artigoData.nome)
    if (artigoData.descricao) formData.append('descricao', artigoData.descricao)
    formData.append('preco', artigoData.preco.toString())
    formData.append('iva_percentagem', artigoData.ivaPercentagem.toString())
    if (artigoData.observacoes) formData.append('observacoes', artigoData.observacoes)
    formData.append('estado', artigoData.estado)
    
    // Adicionar foto se fornecida
    if (artigoData.foto) {
      formData.append('foto', artigoData.foto)
    }
    
    try {
      const response = await api.post<ApiResponse<Artigo>>('/artigos', formData, {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      })
      console.log('Artigo criado com sucesso!')
      return response.data.data
    } catch (error: any) {
      console.error('Erro ao criar artigo:', error.response?.data || error.message)
      throw error
    }
  },

  // Atualizar artigo
  async atualizar(id: string, artigoData: Partial<ArtigoFormData>): Promise<Artigo> {
    const formData = new FormData()
    
    // Método para simular PUT em multipart/form-data
    formData.append('_method', 'PUT')
    
    // Adicionar dados do artigo ao FormData
    if (artigoData.referencia) formData.append('referencia', artigoData.referencia)
    if (artigoData.nome) formData.append('nome', artigoData.nome)
    if (artigoData.descricao !== undefined) formData.append('descricao', artigoData.descricao)
    if (artigoData.preco !== undefined) formData.append('preco', artigoData.preco.toString())
    if (artigoData.ivaPercentagem !== undefined) formData.append('iva_percentagem', artigoData.ivaPercentagem.toString())
    if (artigoData.observacoes !== undefined) formData.append('observacoes', artigoData.observacoes)
    if (artigoData.estado) formData.append('estado', artigoData.estado)
    
    // Adicionar nova foto se fornecida
    if (artigoData.foto) {
      formData.append('foto', artigoData.foto)
    }
    
    const response = await api.post<ApiResponse<Artigo>>(`/artigos/${id}`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    })
    return response.data.data
  },

  // Eliminar artigo
  async eliminar(id: string): Promise<void> {
    await api.delete(`/artigos/${id}`)
  }
}

export default artigoApiService