import entidadeApiService from '../services/entidadeApiService'
import type { Entidade, EntidadeFormData } from '@/types/entidades'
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
  static async update(id: number, data: Partial<Entidade> | EntidadeFormData): Promise<Entidade> {
    console.log('🔄 EntidadesService.update chamado')
    console.log('📊 ID:', id)
    console.log('📋 Data:', data)
    
    // Adaptar dados para o formato da API
    const apiData: any = {}
    
    // Verificar se é EntidadeFormData (tem propriedades específicas do formulário)
    const isFormData = 'codigoPostal' in data && 'paisId' in data && 'consentimentoRGPD' in data
    
    if (isFormData) {
      // Dados do formulário - adaptação direta
      const formData = data as EntidadeFormData
      
      apiData.tipo = formData.tipo
      apiData.nif = formData.nif
      apiData.nome = formData.nome
      apiData.morada = formData.morada
      apiData.codigo_postal = formData.codigoPostal
      apiData.localidade = formData.localidade
      apiData.pais_id = formData.paisId
      apiData.telefone = formData.telefone || ''
      apiData.telemovel = formData.telemovel || ''
      apiData.website = formData.website || ''
      apiData.email = formData.email || ''
      apiData.consentimento_rgpd = formData.consentimentoRGPD === ConsentimentoRGPD.SIM ? 'sim' : 'nao'
      apiData.observacoes = formData.observacoes || ''
      apiData.estado = formData.estado
    } else {
      // Dados de entidade parcial - manter lógica anterior
      const entidadeData = data as Partial<Entidade>
      
      if (entidadeData.tipo !== undefined) apiData.tipo = entidadeData.tipo
      if (entidadeData.nif !== undefined) apiData.nif = entidadeData.nif
      if (entidadeData.nome !== undefined) apiData.nome = entidadeData.nome
      if (entidadeData.morada !== undefined) apiData.morada = entidadeData.morada
      if (entidadeData.codigoPostal !== undefined) apiData.codigo_postal = entidadeData.codigoPostal
      if (entidadeData.localidade !== undefined) apiData.localidade = entidadeData.localidade
      if (entidadeData.paisId !== undefined) apiData.pais_id = entidadeData.paisId
      if (entidadeData.telefone !== undefined) apiData.telefone = entidadeData.telefone
      if (entidadeData.telemovel !== undefined) apiData.telemovel = entidadeData.telemovel
      if (entidadeData.website !== undefined) apiData.website = entidadeData.website
      if (entidadeData.email !== undefined) apiData.email = entidadeData.email
      if (entidadeData.consentimentoRGPD !== undefined) {
        apiData.consentimento_rgpd = entidadeData.consentimentoRGPD === ConsentimentoRGPD.SIM ? 'sim' : 'nao'
      }
      if (entidadeData.observacoes !== undefined) apiData.observacoes = entidadeData.observacoes
      if (entidadeData.estado !== undefined) apiData.estado = entidadeData.estado
    }

    console.log('🌐 Dados para API:', apiData)
    
    try {
      const response = await entidadeApiService.atualizar(id.toString(), apiData)
      console.log('✅ Resposta da API:', response)
      return this.adaptApiToFrontend(response)
    } catch (error) {
      console.error('❌ Erro no EntidadesService.update:', error)
      throw error
    }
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