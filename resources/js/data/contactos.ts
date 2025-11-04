import contactoApiService from '../services/contactoApiService'
import type { 
  Contacto, 
  ContactoFormData, 
  ContactoPaginationData
} from '../types/contactos'
import { ConsentimentoRGPDContacto } from '../types/contactos'

/**
 * Service para contactos usando API do Laravel
 */
export class ContactosService {
  /**
   * Converte dados da API para formato do frontend
   */
  private static adaptApiToFrontend(apiData: any): Contacto {
    return {
      id: apiData.id,
      numero: apiData.numero,
      entidadeId: apiData.entidade_id,
      entidadeNome: apiData.entidade?.nome || '',
      nome: apiData.nome,
      apelido: apiData.apelido,
      funcaoId: apiData.funcao_contacto_id,
      funcaoNome: apiData.funcao_contacto?.nome || '',
      telefone: apiData.telefone || '',
      telemovel: apiData.telemovel || '',
      email: apiData.email || '',
      consentimentoRGPD: apiData.consentimento_rgpd === 'sim' ? ConsentimentoRGPDContacto.SIM : ConsentimentoRGPDContacto.NAO,
      observacoes: apiData.observacoes || '',
      estado: apiData.estado,
      criadoEm: new Date(apiData.created_at).toISOString().split('T')[0],
      atualizadoEm: new Date(apiData.updated_at).toISOString().split('T')[0]
    }
  }

  /**
   * Converte lista de dados da API para formato do frontend
   */
  private static adaptApiListToFrontend(apiList: any[]): Contacto[] {
    return apiList.map(item => this.adaptApiToFrontend(item))
  }

  /**
   * Obtém todos os contactos
   */
  static async getAll(): Promise<Contacto[]> {
    try {
      console.log('Carregando contactos da API...')
      const response = await contactoApiService.listar({ per_page: 1000 })
      
      // Se a resposta é um array simples, adaptar
      if (Array.isArray(response)) {
        return this.adaptApiListToFrontend(response)
      }
      
      return this.adaptApiListToFrontend(response.data || [])
    } catch (error) {
      console.error('Erro ao carregar contactos:', error)
      throw error
    }
  }

  /**
   * Obtém contactos paginados
   */
  static async getPaginated(page: number = 1, perPage: number = 10, search?: string): Promise<ContactoPaginationData> {
    try {
      const response = await contactoApiService.listar({ 
        page, 
        per_page: perPage, 
        search 
      })
      
      return {
        items: this.adaptApiListToFrontend(response.data || []),
        total: response.total || 0,
        page: response.current_page || 1,
        perPage: response.per_page || perPage,
        totalPages: response.last_page || 1
      }
    } catch (error) {
      console.error('Erro ao carregar contactos paginados:', error)
      return {
        items: [],
        total: 0,
        page: 1,
        perPage: perPage,
        totalPages: 1
      }
    }
  }

  /**
   * Obtém contacto por ID
   */
  static async getById(id: number): Promise<Contacto | undefined> {
    try {
      const apiData = await contactoApiService.obter(id.toString())
      return this.adaptApiToFrontend(apiData)
    } catch (error) {
      console.error('Erro ao obter contacto:', error)
      return undefined
    }
  }

  /**
   * Cria novo contacto
   */
  static async create(data: ContactoFormData): Promise<Contacto> {
    try {
      console.log('Criando contacto:', data)
      
      // Adaptar dados para o formato da API Laravel
      const apiData = {
        entidade_id: data.entidadeId,
        nome: data.nome,
        apelido: data.apelido,
        funcao_contacto_id: data.funcaoId,
        telefone: data.telefone || '',
        telemovel: data.telemovel || '',
        email: data.email || '',
        consentimento_rgpd: data.consentimentoRGPD === 'sim' ? 'sim' : 'nao',
        observacoes: data.observacoes || '',
        estado: data.estado || 'ativo'
      }

      console.log('Dados para API:', apiData)
      const response = await contactoApiService.criar(apiData as any)
      
      return this.adaptApiToFrontend(response)
    } catch (error) {
      console.error('Erro ao criar contacto:', error)
      throw error
    }
  }

  /**
   * Atualiza contacto existente
   */
  static async update(id: number, data: Partial<ContactoFormData>): Promise<Contacto> {
    try {
      // Adaptar dados para o formato da API
      const apiData: any = {}
      
      if (data.entidadeId !== undefined) apiData.entidade_id = data.entidadeId
      if (data.nome !== undefined) apiData.nome = data.nome
      if (data.apelido !== undefined) apiData.apelido = data.apelido
      if (data.funcaoId !== undefined) apiData.funcao_contacto_id = data.funcaoId
      if (data.telefone !== undefined) apiData.telefone = data.telefone
      if (data.telemovel !== undefined) apiData.telemovel = data.telemovel
      if (data.email !== undefined) apiData.email = data.email
      if (data.consentimentoRGPD !== undefined) {
        apiData.consentimento_rgpd = data.consentimentoRGPD === 'sim' ? 'sim' : 'nao'
      }
      if (data.observacoes !== undefined) apiData.observacoes = data.observacoes
      if (data.estado !== undefined) apiData.estado = data.estado

      const response = await contactoApiService.atualizar(id.toString(), apiData)
      return this.adaptApiToFrontend(response)
    } catch (error) {
      console.error('Erro ao atualizar contacto:', error)
      throw error
    }
  }

  /**
   * Elimina contacto
   */
  static async delete(id: number): Promise<void> {
    try {
      await contactoApiService.eliminar(id.toString())
    } catch (error) {
      console.error('Erro ao eliminar contacto:', error)
      throw error
    }
  }

  /**
   * Obtém contactos por entidade
   */
  static async getByEntidade(entidadeId: number): Promise<Contacto[]> {
    try {
      const contactos = await contactoApiService.listarPorEntidade(entidadeId)
      return this.adaptApiListToFrontend(contactos)
    } catch (error) {
      console.error('Erro ao obter contactos por entidade:', error)
      return []
    }
  }

  /**
   * Pesquisa contactos
   */
  static async search(query: string): Promise<Contacto[]> {
    try {
      const response = await contactoApiService.listar({ 
        search: query, 
        per_page: 100 
      })
      
      if (Array.isArray(response)) {
        return this.adaptApiListToFrontend(response)
      }
      
      return this.adaptApiListToFrontend(response.data || [])
    } catch (error) {
      console.error('Erro ao pesquisar contactos:', error)
      return []
    }
  }
}

export default ContactosService