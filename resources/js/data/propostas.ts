import propostasApiService from '../services/propostasApiService'
import type { 
  Proposta, 
  PropostaFormData,
  PropostaPaginationData,
  PropostaFilters
} from '@/types/propostas'
import { EstadoProposta } from '@/types/propostas'

/**
 * Service para propostas usando API do Laravel
 */
export class PropostasService {
  /**
   * Converte dados da API para formato do frontend
   */
  private static adaptApiToFrontend(apiData: any): Proposta {
    return {
      id: apiData.id,
      numero: apiData.numero,
      data_proposta: apiData.data_proposta,
      cliente_id: apiData.cliente_id,
      cliente: apiData.cliente,
      validade: apiData.validade,
      valor_total: parseFloat(apiData.valor_total),
      estado: apiData.estado,
      observacoes: apiData.observacoes,
      linhas: apiData.linhas ? apiData.linhas.map((linha: any) => ({
        id: linha.id,
        proposta_id: linha.proposta_id,
        artigo_id: linha.artigo_id,
        artigo: linha.artigo,
        quantidade: parseFloat(linha.quantidade),
        preco_unitario: parseFloat(linha.preco_unitario),
        desconto_percentagem: parseFloat(linha.desconto_percentagem),
        desconto_valor: parseFloat(linha.desconto_valor),
        subtotal: parseFloat(linha.subtotal),
        iva_percentagem: parseFloat(linha.iva_percentagem),
        iva_valor: parseFloat(linha.iva_valor),
        total: parseFloat(linha.total),
        observacoes: linha.observacoes,
        created_at: new Date(linha.created_at),
        updated_at: new Date(linha.updated_at),
        preco_unitario_formatado: linha.preco_unitario_formatado,
        total_formatado: linha.total_formatado
      })) : [],
      encomenda: apiData.encomenda ? {
        id: apiData.encomenda.id,
        numero: apiData.encomenda.numero,
        estado: apiData.encomenda.estado
      } : undefined,
      created_at: new Date(apiData.created_at),
      updated_at: new Date(apiData.updated_at),
      valor_total_formatado: apiData.valor_total_formatado,
      dias_para_vencimento: apiData.dias_para_vencimento,
      vencida: apiData.vencida
    }
  }

  /**
   * Converte lista de dados da API para formato do frontend
   */
  private static adaptApiListToFrontend(apiList: any[]): Proposta[] {
    return apiList.map(item => this.adaptApiToFrontend(item))
  }

  /**
   * Converte dados paginados da API para formato do frontend
   */
  private static adaptApiPaginationToFrontend(apiResponse: any): PropostaPaginationData {
    return {
      data: this.adaptApiListToFrontend(apiResponse.data),
      currentPage: apiResponse.current_page,
      lastPage: apiResponse.last_page,
      perPage: apiResponse.per_page,
      total: apiResponse.total
    }
  }

  /**
   * Obtém todas as propostas
   */
  static async getAll(filters?: PropostaFilters): Promise<PropostaPaginationData> {
    try {
      const params: any = {
        per_page: 1000
      }

      if (filters?.search) params.search = filters.search
      if (filters?.estado && filters.estado !== 'todos') params.estado = filters.estado
      if (filters?.cliente_id) params.cliente_id = filters.cliente_id
      if (filters?.data_inicio) params.data_inicio = filters.data_inicio
      if (filters?.data_fim) params.data_fim = filters.data_fim
      if (filters?.sortBy) params.sort_by = filters.sortBy
      if (filters?.sortOrder) params.sort_order = filters.sortOrder

      const response = await propostasApiService.listar(params)
      return this.adaptApiPaginationToFrontend(response)
    } catch (error) {
      console.error('Erro em PropostasService.getAll:', error)
      throw error
    }
  }

  /**
   * Obtém propostas com paginação
   */
  static async getPaginated(
    page: number = 1, 
    perPage: number = 15, 
    filters?: PropostaFilters
  ): Promise<PropostaPaginationData> {
    try {
      const params: any = {
        page,
        per_page: perPage
      }

      if (filters?.search) params.search = filters.search
      if (filters?.estado && filters.estado !== 'todos') params.estado = filters.estado
      if (filters?.cliente_id) params.cliente_id = filters.cliente_id
      if (filters?.data_inicio) params.data_inicio = filters.data_inicio
      if (filters?.data_fim) params.data_fim = filters.data_fim
      if (filters?.sortBy) params.sort_by = filters.sortBy
      if (filters?.sortOrder) params.sort_order = filters.sortOrder

      const response = await propostasApiService.listar(params)
      return this.adaptApiPaginationToFrontend(response)
    } catch (error) {
      console.error('Erro em PropostasService.getPaginated:', error)
      throw error
    }
  }

  /**
   * Obtém proposta por ID
   */
  static async getById(id: number): Promise<Proposta | undefined> {
    try {
      const apiData = await propostasApiService.obter(id.toString())
      return this.adaptApiToFrontend(apiData)
    } catch (error) {
      console.error('Erro ao obter proposta:', error)
      return undefined
    }
  }

  /**
   * Cria nova proposta
   */
  static async create(data: PropostaFormData): Promise<Proposta> {
    const response = await propostasApiService.criar(data)
    return this.adaptApiToFrontend(response)
  }

  /**
   * Atualiza proposta existente
   */
  static async update(id: number, data: Partial<PropostaFormData>): Promise<Proposta> {
    const response = await propostasApiService.atualizar(id.toString(), data)
    return this.adaptApiToFrontend(response)
  }

  /**
   * Elimina proposta
   */
  static async delete(id: number): Promise<void> {
    await propostasApiService.eliminar(id.toString())
  }

  /**
   * Fecha uma proposta (altera estado para fechado)
   */
  static async fecharProposta(id: number): Promise<Proposta> {
    const response = await propostasApiService.fecharProposta(id.toString())
    return this.adaptApiToFrontend(response.data)
  }

  /**
   * Converte proposta em encomenda
   */
  static async converterParaEncomenda(id: number): Promise<any> {
    return await propostasApiService.converterParaEncomenda(id.toString())
  }

  /**
   * Gera PDF da proposta
   */
  static async gerarPdf(id: number): Promise<Blob> {
    return await propostasApiService.gerarPdf(id.toString())
  }

  /**
   * Obtém propostas ativas (não vencidas)
   */
  static async getAtivas(): Promise<Proposta[]> {
    const response = await this.getAll({ estado: EstadoProposta.FECHADO })
    return response.data.filter(proposta => !proposta.vencida)
  }

  /**
   * Obtém propostas por cliente
   */
  static async getByCliente(clienteId: number): Promise<Proposta[]> {
    const response = await this.getAll({ cliente_id: clienteId })
    return response.data
  }
}