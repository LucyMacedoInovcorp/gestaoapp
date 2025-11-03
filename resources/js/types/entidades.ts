// Enums para tipos de dados
export enum TipoEntidade {
  CLIENTE = 'cliente',
  FORNECEDOR = 'fornecedor'
}

export enum EstadoEntidade {
  ATIVO = 'ativo',
  INATIVO = 'inativo'
}

export enum ConsentimentoRGPD {
  SIM = 'sim',
  NAO = 'nao'
}

// Interface para País
export interface Pais {
  id: number
  codigo: string // ISO code (ex: PT, ES, FR)
  nome: string
  ativo: boolean
}

// Interface para Entidade (Cliente/Fornecedor)
export interface Entidade {
  id?: number
  numero: number
  tipo: TipoEntidade[]
  nif: string
  nome: string
  morada: string
  codigoPostal: string // Formato: XXXX-XXX
  localidade: string
  paisId: number
  pais?: Pais
  telefone?: string
  telemovel?: string
  website?: string
  email?: string
  consentimentoRGPD: ConsentimentoRGPD
  observacoes?: string
  estado: EstadoEntidade
  createdAt?: Date
  updatedAt?: Date
}

// Interface para resposta da API VIES
export interface VIESResponse {
  valid: boolean
  countryCode: string
  vatNumber: string
  requestDate: string
  name?: string
  address?: string
}

// Interface para formulário de Entidade
export interface EntidadeFormData {
  tipo: TipoEntidade[]
  nif: string
  nome: string
  morada: string
  codigoPostal: string
  localidade: string
  paisId: number
  telefone: string
  telemovel: string
  website: string
  email: string
  consentimentoRGPD: ConsentimentoRGPD
  observacoes: string
  estado: EstadoEntidade
}

// Interface para filtros da tabela
export interface EntidadeFilters {
  tipo?: TipoEntidade
  estado?: EstadoEntidade
  search?: string
}

// Interface para paginação
export interface PaginationData {
  page: number
  limit: number
  total: number
  totalPages: number
}