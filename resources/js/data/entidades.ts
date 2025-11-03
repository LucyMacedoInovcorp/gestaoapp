import type { Entidade } from '@/types/entidades'
import { TipoEntidade, EstadoEntidade, ConsentimentoRGPD } from '@/types/entidades'

/**
 * Dados mock para desenvolvimento e testes
 * Em produção, estes dados virão da API/base de dados
 */
export const entidadesMock: Entidade[] = [
  {
    id: 1,
    numero: 1001,
    tipo: [TipoEntidade.CLIENTE],
    nif: 'PT123456789',
    nome: 'Empresa ABC, Lda.',
    morada: 'Rua das Flores, 123, 1º Andar',
    codigoPostal: '1000-100',
    localidade: 'Lisboa',
    paisId: 1,
    telefone: '+351 21 123 4567',
    telemovel: '+351 96 123 4567',
    website: 'https://www.empresaabc.pt',
    email: 'geral@empresaabc.pt',
    consentimentoRGPD: ConsentimentoRGPD.SIM,
    observacoes: 'Cliente VIP - desconto especial',
    estado: EstadoEntidade.ATIVO,
    createdAt: new Date('2023-01-15'),
    updatedAt: new Date('2024-03-10')
  },
  {
    id: 2,
    numero: 1002,
    tipo: [TipoEntidade.FORNECEDOR],
    nif: 'PT987654321',
    nome: 'Fornecimentos XYZ, SA',
    morada: 'Avenida da República, 456',
    codigoPostal: '4000-200',
    localidade: 'Porto',
    paisId: 1,
    telefone: '+351 22 987 6543',
    telemovel: '+351 93 987 6543',
    website: 'https://www.xyz.pt',
    email: 'comercial@xyz.pt',
    consentimentoRGPD: ConsentimentoRGPD.SIM,
    observacoes: 'Fornecedor de materiais de escritório',
    estado: EstadoEntidade.ATIVO,
    createdAt: new Date('2023-02-20'),
    updatedAt: new Date('2024-02-28')
  },
  {
    id: 3,
    numero: 1003,
    tipo: [TipoEntidade.CLIENTE, TipoEntidade.FORNECEDOR],
    nif: 'ES12345678A',
    nome: 'Tecnología Avanzada SL',
    morada: 'Calle Mayor, 789',
    codigoPostal: '28001',
    localidade: 'Madrid',
    paisId: 2,
    telefone: '+34 91 123 4567',
    telemovel: '+34 66 123 4567',
    website: 'https://www.tecavanzada.es',
    email: 'info@tecavanzada.es',
    consentimentoRGPD: ConsentimentoRGPD.SIM,
    observacoes: 'Cliente e fornecedor de soluções tecnológicas',
    estado: EstadoEntidade.ATIVO,
    createdAt: new Date('2023-03-10'),
    updatedAt: new Date('2024-01-15')
  },
  {
    id: 4,
    numero: 1004,
    tipo: [TipoEntidade.CLIENTE],
    nif: 'PT555666777',
    nome: 'Restaurante Bom Sabor',
    morada: 'Praça do Comércio, 12',
    codigoPostal: '8000-300',
    localidade: 'Faro',
    paisId: 1,
    telefone: '+351 28 555 6677',
    email: 'reservas@bomsabor.pt',
    consentimentoRGPD: ConsentimentoRGPD.NAO,
    observacoes: 'Cliente sazonal - mais ativo no verão',
    estado: EstadoEntidade.ATIVO,
    createdAt: new Date('2023-04-05'),
    updatedAt: new Date('2023-12-20')
  },
  {
    id: 5,
    numero: 1005,
    tipo: [TipoEntidade.FORNECEDOR],
    nif: 'PT888999000',
    nome: 'Transportes Rápidos, Lda.',
    morada: 'Zona Industrial, Lote 45',
    codigoPostal: '2700-400',
    localidade: 'Amadora',
    paisId: 1,
    telefone: '+351 21 888 9900',
    telemovel: '+351 91 888 9900',
    website: 'https://www.rapidostransportes.pt',
    email: 'logistica@rapidostransportes.pt',
    consentimentoRGPD: ConsentimentoRGPD.SIM,
    observacoes: 'Fornecedor de serviços de transporte',
    estado: EstadoEntidade.INATIVO,
    createdAt: new Date('2023-05-12'),
    updatedAt: new Date('2023-11-30')
  },
  {
    id: 6,
    numero: 1006,
    tipo: [TipoEntidade.CLIENTE],
    nif: 'FR12345678901',
    nome: 'Boutique Parisienne SARL',
    morada: 'Avenue des Champs-Élysées, 100',
    codigoPostal: '75008',
    localidade: 'Paris',
    paisId: 3,
    telefone: '+33 1 42 12 34 56',
    website: 'https://www.boutique-parisienne.fr',
    email: 'contact@boutique-parisienne.fr',
    consentimentoRGPD: ConsentimentoRGPD.SIM,
    observacoes: 'Cliente internacional - faturação em EUR',
    estado: EstadoEntidade.ATIVO,
    createdAt: new Date('2023-06-18'),
    updatedAt: new Date('2024-02-14')
  },
  {
    id: 7,
    numero: 1007,
    tipo: [TipoEntidade.FORNECEDOR],
    nif: 'DE123456789',
    nome: 'Maschinenbau GmbH',
    morada: 'Industriestraße 50',
    codigoPostal: '10115',
    localidade: 'Berlin',
    paisId: 4,
    telefone: '+49 30 123 456 78',
    telemovel: '+49 170 123 456 7',
    website: 'https://www.maschinenbau.de',
    email: 'verkauf@maschinenbau.de',
    consentimentoRGPD: ConsentimentoRGPD.SIM,
    observacoes: 'Fornecedor de equipamento industrial',
    estado: EstadoEntidade.ATIVO,
    createdAt: new Date('2023-07-22'),
    updatedAt: new Date('2024-01-08')
  },
  {
    id: 8,
    numero: 1008,
    tipo: [TipoEntidade.CLIENTE],
    nif: 'PT111222333',
    nome: 'Clínica Saúde Total',
    morada: 'Rua da Saúde, 25',
    codigoPostal: '3000-500',
    localidade: 'Coimbra',
    paisId: 1,
    telefone: '+351 23 111 2233',
    telemovel: '+351 96 111 2233',
    email: 'administracao@saudetotal.pt',
    consentimentoRGPD: ConsentimentoRGPD.SIM,
    observacoes: 'Cliente do setor da saúde - faturação especial',
    estado: EstadoEntidade.ATIVO,
    createdAt: new Date('2023-08-30'),
    updatedAt: new Date('2024-03-05')
  }
]

/**
 * Serviço mock para gestão de entidades
 * Simula operações CRUD que seriam feitas numa API real
 */
export class EntidadesService {
  private static entidades: Entidade[] = [...entidadesMock]
  private static nextNumero = 1009

  /**
   * Obtém todas as entidades
   */
  static async getAll(): Promise<Entidade[]> {
    // Simular delay de rede
    await new Promise(resolve => setTimeout(resolve, 500))
    return [...this.entidades]
  }

  /**
   * Obtém entidades filtradas por tipo
   */
  static async getByTipo(tipo: TipoEntidade): Promise<Entidade[]> {
    await new Promise(resolve => setTimeout(resolve, 300))
    return this.entidades.filter(entidade => entidade.tipo.includes(tipo))
  }

  /**
   * Obtém entidade por ID
   */
  static async getById(id: number): Promise<Entidade | undefined> {
    await new Promise(resolve => setTimeout(resolve, 200))
    return this.entidades.find(entidade => entidade.id === id)
  }

  /**
   * Cria nova entidade
   */
  static async create(data: Omit<Entidade, 'id' | 'numero' | 'createdAt' | 'updatedAt'>): Promise<Entidade> {
    await new Promise(resolve => setTimeout(resolve, 800))
    
    // Verificar se NIF já existe
    const existingNIF = this.entidades.find(entidade => entidade.nif === data.nif)
    if (existingNIF) {
      throw new Error('NIF já existe na base de dados')
    }
    
    const newEntidade: Entidade = {
      ...data,
      id: Math.max(...this.entidades.map(e => e.id || 0)) + 1,
      numero: this.nextNumero++,
      createdAt: new Date(),
      updatedAt: new Date()
    }
    
    this.entidades.push(newEntidade)
    return newEntidade
  }

  /**
   * Atualiza entidade existente
   */
  static async update(id: number, data: Partial<Entidade>): Promise<Entidade> {
    await new Promise(resolve => setTimeout(resolve, 600))
    
    const index = this.entidades.findIndex(entidade => entidade.id === id)
    if (index === -1) {
      throw new Error('Entidade não encontrada')
    }
    
    // Verificar se NIF já existe (excluindo a própria entidade)
    if (data.nif) {
      const existingNIF = this.entidades.find(entidade => entidade.nif === data.nif && entidade.id !== id)
      if (existingNIF) {
        throw new Error('NIF já existe na base de dados')
      }
    }
    
    this.entidades[index] = {
      ...this.entidades[index],
      ...data,
      updatedAt: new Date()
    }
    
    return this.entidades[index]
  }

  /**
   * Remove entidade
   */
  static async delete(id: number): Promise<void> {
    await new Promise(resolve => setTimeout(resolve, 400))
    
    const index = this.entidades.findIndex(entidade => entidade.id === id)
    if (index === -1) {
      throw new Error('Entidade não encontrada')
    }
    
    this.entidades.splice(index, 1)
  }

  /**
   * Verifica se NIF existe
   */
  static async checkNIFExists(nif: string, excludeId?: number): Promise<boolean> {
    await new Promise(resolve => setTimeout(resolve, 200))
    return this.entidades.some(entidade => 
      entidade.nif === nif && (!excludeId || entidade.id !== excludeId)
    )
  }
}