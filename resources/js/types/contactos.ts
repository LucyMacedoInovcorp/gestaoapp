// Enums
export enum EstadoContacto {
  ATIVO = 'ativo',
  INATIVO = 'inativo'
}

export enum ConsentimentoRGPDContacto {
  SIM = 'sim',
  NAO = 'nao'
}

// Interface para Função de Contacto
export interface FuncaoContacto {
  id: number
  nome: string
  descricao?: string
  ativo: boolean
}

// Interface para Contacto
export interface Contacto {
  id?: number
  numero?: string
  entidadeId: number
  entidadeNome?: string // Para exibição na tabela
  nome: string
  apelido: string
  funcaoId: number
  funcaoNome?: string // Para exibição na tabela
  telefone?: string
  telemovel?: string
  email?: string
  consentimentoRGPD: ConsentimentoRGPDContacto
  observacoes?: string
  estado: EstadoContacto
  criadoEm?: string
  atualizadoEm?: string
}

// Interface para dados do formulário
export interface ContactoFormData {
  entidadeId: number
  nome: string
  apelido: string
  funcaoId: number
  telefone?: string
  telemovel?: string
  email?: string
  consentimentoRGPD: ConsentimentoRGPDContacto
  observacoes?: string
  estado: EstadoContacto
}

// Interface para paginação de contactos
export interface ContactoPaginationData {
  items: Contacto[]
  total: number
  page: number
  perPage: number
  totalPages: number
}