// services/encomendasApiService.ts
import api from './api'
import type { 
  Encomenda, 
  EncomendaFormData,
  EncomendaFromPropostaData 
} from '../types/encomendas'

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

export const encomendasApiService = {
  // Listar todas as encomendas (com paginação opcional)
  async listar(params?: { 
    page?: number; 
    per_page?: number; 
    search?: string;
    estado?: string;
    tipo?: string;
    cliente_id?: number;
    fornecedor_id?: number;
    data_inicio?: string;
    data_fim?: string;
    sort_by?: string;
    sort_order?: string;
  }): Promise<PaginatedResponse<Encomenda>> {
    const response = await api.get('/encomendas', { params })
    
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

  // Obter uma encomenda por ID
  async obter(id: string): Promise<Encomenda> {
    const response = await api.get<ApiResponse<Encomenda>>(`/encomendas/${id}`)
    return response.data.data
  },

  // Criar nova encomenda
  async criar(encomendaData: EncomendaFormData): Promise<Encomenda> {
    console.log('Criando encomenda:', encomendaData)
    
    try {
      const response = await api.post<ApiResponse<Encomenda>>('/encomendas', encomendaData)
      console.log('Encomenda criada com sucesso!')
      return response.data.data
    } catch (error: any) {
      console.error('Erro ao criar encomenda:', error.response?.data || error.message)
      throw error
    }
  },

  // Atualizar encomenda
  async atualizar(id: string, encomendaData: Partial<EncomendaFormData>): Promise<Encomenda> {
    console.log('🌐 API SERVICE - atualizar encomenda chamado')
    console.log('🆔 ID:', id)
    console.log('📊 Dados:', encomendaData)
    
    try {
      console.log('🚀 Fazendo PUT request para:', `/encomendas/${id}`)
      const response = await api.put<ApiResponse<Encomenda>>(`/encomendas/${id}`, encomendaData)
      console.log('✅ Resposta recebida:', response.data)
      return response.data.data
    } catch (error: any) {
      console.error('❌ Erro ao atualizar encomenda:', error.response?.data || error.message)
      throw error
    }
  },

  // Eliminar encomenda
  async eliminar(id: string): Promise<void> {
    await api.delete(`/encomendas/${id}`)
  },

  // Criar encomenda a partir de proposta
  async criarDeProposta(data: EncomendaFromPropostaData): Promise<Encomenda> {
    try {
      const response = await api.post<ApiResponse<Encomenda>>('/encomendas/criar-de-proposta', data)
      console.log('Encomenda criada a partir de proposta com sucesso!')
      return response.data.data
    } catch (error: any) {
      console.error('Erro ao criar encomenda a partir de proposta:', error.response?.data || error.message)
      throw error
    }
  },

  // Converter encomenda para encomendas de fornecedor
  async converterParaFornecedor(id: string): Promise<any> {
    try {
      const response = await api.post(`/encomendas/${id}/converter-fornecedor`)
      return response.data
    } catch (error: any) {
      console.error('Erro ao converter para encomendas de fornecedor:', error.response?.data || error.message)
      throw error
    }
  },

  // Gerar PDF da encomenda
  async gerarPdf(id: string): Promise<Blob> {
    try {
      const response = await api.get(`/encomendas/${id}/pdf`, {
        responseType: 'blob'
      })
      return response.data
    } catch (error: any) {
      console.error('Erro ao gerar PDF:', error.response?.data || error.message)
      throw error
    }
  }
}

export default encomendasApiService