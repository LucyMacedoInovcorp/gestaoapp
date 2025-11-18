// types/encomendas.ts
import { Entidade } from './entidades'
import { Artigo } from './artigos'
import { Proposta } from './propostas'

export enum EstadoEncomenda {
  RASCUNHO = 'rascunho',
  FECHADO = 'fechado'
}

export enum TipoEncomenda {
  NORMAL = 'normal',
  FORNECEDOR = 'fornecedor'
}

export interface EncomendaLinha {
  id?: number
  encomenda_id?: number
  artigo_id: number
  artigo?: Artigo
  fornecedor_id?: number
  fornecedor?: Entidade
  quantidade: number
  preco_unitario: number
  desconto_percentagem: number
  desconto_valor: number
  subtotal: number
  iva_percentagem: number
  iva_valor: number
  total: number
  observacoes?: string
  created_at?: Date
  updated_at?: Date
  // Computed
  preco_unitario_formatado?: string
  total_formatado?: string
}

export interface Encomenda {
  id?: number
  numero: string
  data_proposta: string | Date
  cliente_id: number
  cliente?: Entidade
  validade?: string | Date | null
  valor_total: number
  estado: EstadoEncomenda
  observacoes?: string
  proposta_id?: number
  proposta?: Proposta
  tipo: TipoEncomenda
  fornecedor_id?: number
  fornecedor?: Entidade
  linhas: EncomendaLinha[]
  created_at?: Date
  updated_at?: Date
  // Computed
  valor_total_formatado?: string
  dias_para_vencimento?: number | null
  vencida?: boolean
}

export interface EncomendaFormData {
  cliente_id: number
  data_proposta: string
  validade?: string
  observacoes?: string
  proposta_id?: number
  tipo?: TipoEncomenda
  fornecedor_id?: number
  estado?: EstadoEncomenda
  linhas: EncomendaLinhaFormData[]
}

export interface EncomendaLinhaFormData {
  artigo_id: number
  fornecedor_id?: number
  quantidade: number
  preco_unitario: number
  desconto_percentagem?: number
  observacoes?: string
}

export interface EncomendaPaginationData {
  data: Encomenda[]
  currentPage: number
  lastPage: number
  perPage: number
  total: number
}

export interface EncomendaFilters {
  search?: string
  estado?: EstadoEncomenda | 'todos'
  tipo?: TipoEncomenda | 'todos'
  cliente_id?: number
  fornecedor_id?: number
  data_inicio?: string
  data_fim?: string
  sortBy?: string
  sortOrder?: 'asc' | 'desc'
}

export interface EncomendaStats {
  totalEncomendas: number
  encomendasRascunho: number
  encomendasFechadas: number
  encomendasVencidas: number
  valorTotalEncomendas: number
  valorMedioEncomendas: number
}

export interface EncomendaFromPropostaData {
  proposta_id: number
  data_proposta?: string
  validade?: string
}

// Opções para select de estado
export const estadoEncomendaOptions = [
  { value: EstadoEncomenda.RASCUNHO, label: 'Rascunho' },
  { value: EstadoEncomenda.FECHADO, label: 'Fechado' }
]

// Opções para select de tipo
export const tipoEncomendaOptions = [
  { value: TipoEncomenda.NORMAL, label: 'Normal' },
  { value: TipoEncomenda.FORNECEDOR, label: 'Fornecedor' }
]

// Cores para badges de estado
export const estadoEncomendaColors = {
  [EstadoEncomenda.RASCUNHO]: 'yellow',
  [EstadoEncomenda.FECHADO]: 'green',
} as const

// Cores para badges de tipo
export const tipoEncomendaColors = {
  [TipoEncomenda.NORMAL]: 'blue',
  [TipoEncomenda.FORNECEDOR]: 'purple',
} as const

// Labels legíveis para estados
export const estadoEncomendaLabels = {
  [EstadoEncomenda.RASCUNHO]: 'Rascunho',
  [EstadoEncomenda.FECHADO]: 'Fechado',
}

// Labels legíveis para tipos
export const tipoEncomendaLabels = {
  [TipoEncomenda.NORMAL]: 'Normal',
  [TipoEncomenda.FORNECEDOR]: 'Fornecedor',
}