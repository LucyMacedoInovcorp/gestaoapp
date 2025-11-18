import encomendasApiService from '../services/encomendasApiService'
import type { 
  Encomenda, 
  EncomendaFormData,
  EncomendaPaginationData,
  EncomendaFilters,
  EncomendaFromPropostaData
} from '@/types/encomendas'
import { EstadoEncomenda, TipoEncomenda } from '@/types/encomendas'

/**
 * Service para encomendas usando API do Laravel
 */
export class EncomendasService {
  /**
   * Converte dados da API para formato do frontend
   */
  private static adaptApiToFrontend(apiData: any): Encomenda {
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
      proposta_id: apiData.proposta_id,
      proposta: apiData.proposta,
      tipo: apiData.tipo,
      fornecedor_id: apiData.fornecedor_id,
      fornecedor: apiData.fornecedor,
      linhas: apiData.linhas ? apiData.linhas.map((linha: any) => ({
        id: linha.id,
        encomenda_id: linha.encomenda_id,
        artigo_id: linha.artigo_id,
        artigo: linha.artigo,
        fornecedor_id: linha.fornecedor_id,
        fornecedor: linha.fornecedor,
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
  private static adaptApiListToFrontend(apiList: any[]): Encomenda[] {
    return apiList.map(item => this.adaptApiToFrontend(item))
  }

  /**
   * Converte dados paginados da API para formato do frontend
   */
  private static adaptApiPaginationToFrontend(apiResponse: any): EncomendaPaginationData {
    return {
      data: this.adaptApiListToFrontend(apiResponse.data),
      currentPage: apiResponse.current_page,
      lastPage: apiResponse.last_page,
      perPage: apiResponse.per_page,
      total: apiResponse.total
    }
  }

  /**
   * Obtém todas as encomendas
   */
  static async getAll(filters?: EncomendaFilters): Promise<EncomendaPaginationData> {
    try {
      const params: any = {
        per_page: 1000
      }

      if (filters?.search) params.search = filters.search
      if (filters?.estado && filters.estado !== 'todos') params.estado = filters.estado
      if (filters?.tipo && filters.tipo !== 'todos') params.tipo = filters.tipo
      if (filters?.cliente_id) params.cliente_id = filters.cliente_id
      if (filters?.fornecedor_id) params.fornecedor_id = filters.fornecedor_id
      if (filters?.data_inicio) params.data_inicio = filters.data_inicio
      if (filters?.data_fim) params.data_fim = filters.data_fim
      if (filters?.sortBy) params.sort_by = filters.sortBy
      if (filters?.sortOrder) params.sort_order = filters.sortOrder

      const response = await encomendasApiService.listar(params)
      return this.adaptApiPaginationToFrontend(response)
    } catch (error) {
      console.error('Erro em EncomendasService.getAll:', error)
      throw error
    }
  }

  /**
   * Obtém encomendas com paginação
   */
  static async getPaginated(
    page: number = 1, 
    perPage: number = 15, 
    filters?: EncomendaFilters
  ): Promise<EncomendaPaginationData> {
    try {
      const params: any = {
        page,
        per_page: perPage
      }

      if (filters?.search) params.search = filters.search
      if (filters?.estado && filters.estado !== 'todos') params.estado = filters.estado
      if (filters?.tipo && filters.tipo !== 'todos') params.tipo = filters.tipo
      if (filters?.cliente_id) params.cliente_id = filters.cliente_id
      if (filters?.fornecedor_id) params.fornecedor_id = filters.fornecedor_id
      if (filters?.data_inicio) params.data_inicio = filters.data_inicio
      if (filters?.data_fim) params.data_fim = filters.data_fim
      if (filters?.sortBy) params.sort_by = filters.sortBy
      if (filters?.sortOrder) params.sort_order = filters.sortOrder

      const response = await encomendasApiService.listar(params)
      return this.adaptApiPaginationToFrontend(response)
    } catch (error) {
      console.error('Erro em EncomendasService.getPaginated:', error)
      throw error
    }
  }

  /**
   * Obtém encomenda por ID
   */
  static async getById(id: number): Promise<Encomenda | undefined> {
    try {
      const apiData = await encomendasApiService.obter(id.toString())
      return this.adaptApiToFrontend(apiData)
    } catch (error) {
      console.error('Erro ao obter encomenda:', error)
      return undefined
    }
  }

  /**
   * Cria nova encomenda
   */
  static async create(data: EncomendaFormData): Promise<Encomenda> {
    const response = await encomendasApiService.criar(data)
    return this.adaptApiToFrontend(response)
  }

  /**
   * Atualiza encomenda existente
   */
  static async update(id: number, data: Partial<EncomendaFormData>): Promise<Encomenda> {
    const response = await encomendasApiService.atualizar(id.toString(), data)
    return this.adaptApiToFrontend(response)
  }

  /**
   * Elimina encomenda
   */
  static async delete(id: number): Promise<void> {
    await encomendasApiService.eliminar(id.toString())
  }

  /**
   * Cria encomenda a partir de proposta
   */
  static async criarDeProposta(data: EncomendaFromPropostaData): Promise<Encomenda> {
    const response = await encomendasApiService.criarDeProposta(data)
    return this.adaptApiToFrontend(response)
  }

  /**
   * Converte encomenda para encomendas de fornecedor
   */
  static async converterParaFornecedor(id: number): Promise<Encomenda[]> {
    const response = await encomendasApiService.converterParaFornecedor(id.toString())
    return this.adaptApiListToFrontend(response.data)
  }

  /**
   * Gera PDF da encomenda
   */
  static async gerarPdf(id: number): Promise<Blob> {
    return await encomendasApiService.gerarPdf(id.toString())
  }

  /**
   * Obtém encomendas ativas (não vencidas)
   */
  static async getAtivas(): Promise<Encomenda[]> {
    const response = await this.getAll({ estado: EstadoEncomenda.FECHADO })
    return response.data.filter(encomenda => !encomenda.vencida)
  }

  /**
   * Obtém encomendas por cliente
   */
  static async getByCliente(clienteId: number): Promise<Encomenda[]> {
    const response = await this.getAll({ cliente_id: clienteId })
    return response.data
  }

  /**
   * Obtém encomendas por fornecedor
   */
  static async getByFornecedor(fornecedorId: number): Promise<Encomenda[]> {
    const response = await this.getAll({ fornecedor_id: fornecedorId })
    return response.data
  }

  /**
   * Obtém encomendas normais
   */
  static async getNormais(): Promise<Encomenda[]> {
    const response = await this.getAll({ tipo: TipoEncomenda.NORMAL })
    return response.data
  }

  /**
   * Obtém encomendas de fornecedor
   */
  static async getDeFornecedor(): Promise<Encomenda[]> {
    const response = await this.getAll({ tipo: TipoEncomenda.FORNECEDOR })
    return response.data
  }
}