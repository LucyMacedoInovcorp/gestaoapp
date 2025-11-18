// services/propostasApiService.ts
import api from './api'
import type { 
  Proposta, 
  PropostaFormData,
  PropostaFilters 
} from '../types/propostas'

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

export const propostasApiService = {
  // Listar todas as propostas (com paginação opcional)
  async listar(params?: { 
    page?: number; 
    per_page?: number; 
    search?: string;
    estado?: string;
    cliente_id?: number;
    data_inicio?: string;
    data_fim?: string;
    sort_by?: string;
    sort_order?: string;
  }): Promise<PaginatedResponse<Proposta>> {
    const response = await api.get('/propostas', { params })
    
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

  // Obter uma proposta por ID
  async obter(id: string): Promise<Proposta> {
    const response = await api.get<ApiResponse<Proposta>>(`/propostas/${id}`)
    return response.data.data
  },

  // Criar nova proposta
  async criar(propostaData: PropostaFormData): Promise<Proposta> {
    console.log('Criando proposta:', propostaData)
    
    try {
      const response = await api.post<ApiResponse<Proposta>>('/propostas', propostaData)
      console.log('Proposta criada com sucesso!')
      return response.data.data
    } catch (error: any) {
      console.error('Erro ao criar proposta:', error.response?.data || error.message)
      throw error
    }
  },

  // Atualizar proposta
  async atualizar(id: string, propostaData: Partial<PropostaFormData>): Promise<Proposta> {
    console.log('🌐 API SERVICE - atualizar chamado')
    console.log('🆔 ID:', id)
    console.log('📊 Dados:', propostaData)
    
    try {
      console.log('🚀 Fazendo PUT request para:', `/propostas/${id}`)
      const response = await api.put<ApiResponse<Proposta>>(`/propostas/${id}`, propostaData)
      console.log('✅ Resposta recebida:', response.data)
      return response.data.data
    } catch (error: any) {
      console.error('❌ Erro ao atualizar proposta:', error.response?.data || error.message)
      throw error
    }
  },

  // Eliminar proposta
  async eliminar(id: string): Promise<void> {
    await api.delete(`/propostas/${id}`)
  },

  // Fechar proposta
  async fecharProposta(id: string): Promise<ApiResponse<Proposta>> {
    try {
      console.log('📡 API: Fechando proposta ID:', id)
      const response = await api.put(`/propostas/${id}`, {
        estado: 'fechado'
      })
      console.log('✅ API: Proposta fechada com sucesso:', response.data)
      return response.data
    } catch (error: any) {
      console.error('❌ API: Erro ao fechar proposta:', error.response?.data || error.message)
      throw error
    }
  },

  // Converter proposta em encomenda
  async converterParaEncomenda(id: string): Promise<any> {
    try {
      const response = await api.post(`/propostas/${id}/converter-encomenda`)
      return response.data
    } catch (error: any) {
      console.error('Erro ao converter proposta:', error.response?.data || error.message)
      throw error
    }
  },

  // Gerar PDF da proposta
  async gerarPdf(id: string): Promise<Blob> {
    try {
      const response = await api.get(`/propostas/${id}/pdf`, {
        responseType: 'blob'
      })
      return response.data
    } catch (error: any) {
      console.error('Erro ao gerar PDF:', error.response?.data || error.message)
      throw error
    }
  }
}

export default propostasApiService