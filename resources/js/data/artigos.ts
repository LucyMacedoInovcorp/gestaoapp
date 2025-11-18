import artigoApiService from '../services/artigoApiService'
import type { 
  Artigo, 
  ArtigoFormData,
  ArtigoPaginationData,
  ArtigoFilters
} from '@/types/artigos'
import { EstadoArtigo } from '@/types/artigos'

/**
 * Service para artigos usando API do Laravel
 */
export class ArtigosService {
  /**
   * Converte dados da API para formato do frontend
   */
  private static adaptApiToFrontend(apiData: any): Artigo {
    return {
      id: apiData.id,
      referencia: apiData.referencia,
      nome: apiData.nome,
      descricao: apiData.descricao,
      preco: parseFloat(apiData.preco),
      ivaPercentagem: parseFloat(apiData.iva_percentagem),
      fotoPath: apiData.foto_path,
      fotoUrl: apiData.foto_url,
      observacoes: apiData.observacoes,
      estado: apiData.estado,
      createdAt: new Date(apiData.created_at),
      updatedAt: new Date(apiData.updated_at),
      precoComIva: apiData.preco_com_iva ? parseFloat(apiData.preco_com_iva) : undefined
    }
  }

  /**
   * Converte lista de dados da API para formato do frontend
   */
  private static adaptApiListToFrontend(apiList: any[]): Artigo[] {
    return apiList.map(item => this.adaptApiToFrontend(item))
  }

  /**
   * Converte dados paginados da API para formato do frontend
   */
  private static adaptApiPaginationToFrontend(apiResponse: any): ArtigoPaginationData {
    return {
      data: this.adaptApiListToFrontend(apiResponse.data),
      currentPage: apiResponse.current_page,
      lastPage: apiResponse.last_page,
      perPage: apiResponse.per_page,
      total: apiResponse.total
    }
  }

  /**
   * Obtém todos os artigos
   */
  static async getAll(filters?: ArtigoFilters): Promise<ArtigoPaginationData> {
    try {
      const params: any = {
        per_page: 1000
      }

      if (filters?.search) params.search = filters.search
      if (filters?.estado && filters.estado !== 'todos') params.estado = filters.estado
      if (filters?.sortBy) params.sort_by = filters.sortBy
      if (filters?.sortOrder) params.sort_order = filters.sortOrder

      const response = await artigoApiService.listar(params)
      return this.adaptApiPaginationToFrontend(response)
    } catch (error) {
      console.error('Erro em ArtigosService.getAll:', error)
      throw error
    }
  }

  /**
   * Obtém artigos com paginação
   */
  static async getPaginated(
    page: number = 1, 
    perPage: number = 15, 
    filters?: ArtigoFilters
  ): Promise<ArtigoPaginationData> {
    try {
      const params: any = {
        page,
        per_page: perPage
      }

      if (filters?.search) params.search = filters.search
      if (filters?.estado && filters.estado !== 'todos') params.estado = filters.estado
      if (filters?.sortBy) params.sort_by = filters.sortBy
      if (filters?.sortOrder) params.sort_order = filters.sortOrder

      const response = await artigoApiService.listar(params)
      return this.adaptApiPaginationToFrontend(response)
    } catch (error) {
      console.error('Erro em ArtigosService.getPaginated:', error)
      throw error
    }
  }

  /**
   * Obtém artigo por ID
   */
  static async getById(id: number): Promise<Artigo | undefined> {
    try {
      const apiData = await artigoApiService.obter(id.toString())
      return this.adaptApiToFrontend(apiData)
    } catch (error) {
      console.error('Erro ao obter artigo:', error)
      return undefined
    }
  }

  /**
   * Cria novo artigo
   */
  static async create(data: ArtigoFormData): Promise<Artigo> {
    const response = await artigoApiService.criar(data)
    return this.adaptApiToFrontend(response)
  }

  /**
   * Atualiza artigo existente
   */
  static async update(id: number, data: Partial<ArtigoFormData>): Promise<Artigo> {
    const response = await artigoApiService.atualizar(id.toString(), data)
    return this.adaptApiToFrontend(response)
  }

  /**
   * Elimina artigo
   */
  static async delete(id: number): Promise<void> {
    await artigoApiService.eliminar(id.toString())
  }

  /**
   * Obtém artigos ativos
   */
  static async getAtivos(): Promise<Artigo[]> {
    const response = await this.getAll({ estado: EstadoArtigo.ATIVO })
    return response.data
  }
}