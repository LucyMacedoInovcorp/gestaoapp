import entidadeApiService from '../services/entidadeApiService'
import type { Entidade } from '@/types/entidades'
import { TipoEntidade, ConsentimentoRGPD } from '@/types/entidades'

/**
 * Service para entidades usando API do Laravel
 */
export class EntidadesService {
  /**
   * Converte dados da API para formato do frontend
   */
  private static adaptApiToFrontend(apiData: any): Entidade {
    return {
      id: apiData.id,
      numero: parseInt(apiData.numero?.replace('EN', '') || '0'),
      tipo: apiData.tipo,
      nif: apiData.nif,
      nome: apiData.nome,
      morada: apiData.morada,
      codigoPostal: apiData.codigo_postal,
      localidade: apiData.localidade,
      paisId: apiData.pais_id,
      telefone: apiData.telefone,
      telemovel: apiData.telemovel,
      website: apiData.website,
      email: apiData.email,
      consentimentoRGPD: apiData.consentimento_rgpd === 'sim' ? ConsentimentoRGPD.SIM : ConsentimentoRGPD.NAO,
      observacoes: apiData.observacoes,
      estado: apiData.estado,
      createdAt: new Date(apiData.created_at),
      updatedAt: new Date(apiData.updated_at)
    }
  }

  /**
   * Converte lista de dados da API para formato do frontend
   */
  private static adaptApiListToFrontend(apiList: any[]): Entidade[] {
    return apiList.map(item => this.adaptApiToFrontend(item))
  }
  /**
   * Obtém todas as entidades
   */
  static async getAll(): Promise<Entidade[]> {
    try {
      console.log('Chamando entidadeApiService.listar...')
      const response = await entidadeApiService.listar({ per_page: 1000 })
      console.log('Resposta da API:', response)
      
      if (!response.data) {
        console.error('Resposta da API não contém dados:', response)
        return []
      }
      
      const adaptedData = this.adaptApiListToFrontend(response.data)
      console.log('Dados adaptados:', adaptedData)
      return adaptedData
    } catch (error) {
      console.error('Erro em EntidadesService.getAll:', error)
      throw error
    }
  }

  /**
   * Obtém entidades filtradas por tipo
   */
  static async getByTipo(tipo: TipoEntidade): Promise<Entidade[]> {
    const response = await entidadeApiService.listar({ per_page: 1000 })
    const entidades = this.adaptApiListToFrontend(response.data)
    return entidades.filter(entidade => entidade.tipo.includes(tipo))
  }

  /**
   * Obtém entidade por ID
   */
  static async getById(id: number): Promise<Entidade | undefined> {
    try {
      const apiData = await entidadeApiService.obter(id.toString())
      return this.adaptApiToFrontend(apiData)
    } catch (error) {
      console.error('Erro ao obter entidade:', error)
      return undefined
    }
  }

  /**
   * Cria nova entidade
   */
  static async create(data: Omit<Entidade, 'id' | 'numero' | 'createdAt' | 'updatedAt'>): Promise<Entidade> {
    // Adaptar dados para o formato da API Laravel
    const apiData = {
      tipo: data.tipo,
      nif: data.nif,
      nome: data.nome,
      morada: data.morada,
      codigo_postal: data.codigoPostal,
      localidade: data.localidade,
      pais_id: data.paisId || 1,
      telefone: data.telefone || '',
      telemovel: data.telemovel || '',
      website: data.website || '',
      email: data.email || '',
      consentimento_rgpd: data.consentimentoRGPD === 'sim' ? 'sim' : 'nao',
      observacoes: data.observacoes || '',
      estado: data.estado || 'ativo'
    }

    const response = await entidadeApiService.criar(apiData as any)
    
    // Converter resposta da API para o formato frontend
    return this.adaptApiToFrontend(response)
  }

  /**
   * Atualiza entidade existente
   */
  static async update(id: number, data: Partial<Entidade>): Promise<Entidade> {
    // Adaptar dados para o formato da API
    const apiData: any = {}
    
    if (data.tipo !== undefined) apiData.tipo = data.tipo
    if (data.nif !== undefined) apiData.nif = data.nif
    if (data.nome !== undefined) apiData.nome = data.nome
    if (data.morada !== undefined) apiData.morada = data.morada
    if (data.codigoPostal !== undefined) apiData.codigo_postal = data.codigoPostal
    if (data.localidade !== undefined) apiData.localidade = data.localidade
    if (data.paisId !== undefined) apiData.pais_id = data.paisId
    if (data.telefone !== undefined) apiData.telefone = data.telefone
    if (data.telemovel !== undefined) apiData.telemovel = data.telemovel
    if (data.website !== undefined) apiData.website = data.website
    if (data.email !== undefined) apiData.email = data.email
    if (data.consentimentoRGPD !== undefined) {
      apiData.consentimento_rgpd = data.consentimentoRGPD === ConsentimentoRGPD.SIM ? 'sim' : 'nao'
    }
    if (data.observacoes !== undefined) apiData.observacoes = data.observacoes
    if (data.estado !== undefined) apiData.estado = data.estado

    const response = await entidadeApiService.atualizar(id.toString(), apiData)
    return this.adaptApiToFrontend(response)
  }

  /**
   * Elimina entidade
   */
  static async delete(id: number): Promise<void> {
    await entidadeApiService.eliminar(id.toString())
  }

  /**
   * Valida NIF
   */
  static async validarNIF(nif: string, paisId?: number): Promise<{ valido: boolean; dados?: any }> {
    return await entidadeApiService.validarNIF(nif, paisId)
  }

  /**
   * Pesquisa entidades
   */
  static async search(query: string, tipo?: TipoEntidade): Promise<Entidade[]> {
    const response = await entidadeApiService.listar({ 
      search: query, 
      per_page: 100 
    })
    
    let results = this.adaptApiListToFrontend(response.data)
    
    if (tipo) {
      results = results.filter(entidade => entidade.tipo.includes(tipo))
    }
    
    return results
  }
}

export default EntidadesService