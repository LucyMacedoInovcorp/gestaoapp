// types/propostas.ts
import { Entidade } from './entidades'
import { Artigo } from './artigos'

export enum EstadoProposta {
  RASCUNHO = 'rascunho',
  FECHADO = 'fechado'
}

export interface PropostaLinha {
  id?: number
  proposta_id?: number
  artigo_id: number
  artigo?: Artigo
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

export interface Proposta {
  id?: number
  numero: string
  data_proposta: string | Date
  cliente_id: number
  cliente?: Entidade
  validade: string | Date
  valor_total: number
  estado: EstadoProposta
  observacoes?: string
  linhas: PropostaLinha[]
  encomenda?: {
    id: number
    numero: string
    estado: string
  }
  created_at?: Date
  updated_at?: Date
  // Computed
  valor_total_formatado?: string
  dias_para_vencimento?: number
  vencida?: boolean
}

export interface PropostaFormData {
  cliente_id: number
  data_proposta: string
  validade?: string
  observacoes?: string
  estado?: EstadoProposta
  linhas: PropostaLinhaFormData[]
}

export interface PropostaLinhaFormData {
  artigo_id: number
  quantidade: number
  preco_unitario: number
  desconto_percentagem?: number
  observacoes?: string
}

export interface PropostaPaginationData {
  data: Proposta[]
  currentPage: number
  lastPage: number
  perPage: number
  total: number
}

export interface PropostaFilters {
  search?: string
  estado?: EstadoProposta | 'todos'
  cliente_id?: number
  data_inicio?: string
  data_fim?: string
  sortBy?: string
  sortOrder?: 'asc' | 'desc'
}

export interface PropostaStats {
  totalPropostas: number
  propostasRascunho: number
  propostasFechadas: number
  propostasVencidas: number
  valorTotalPropostas: number
  valorMedioPropostas: number
}

// Opções para select de estado
export const estadoPropostaOptions = [
  { value: EstadoProposta.RASCUNHO, label: 'Rascunho' },
  { value: EstadoProposta.FECHADO, label: 'Fechado' }
]

// Cores para badges de estado
export const estadoPropostaColors = {
  [EstadoProposta.RASCUNHO]: 'bg-yellow-100 text-yellow-800 border-yellow-200',
  [EstadoProposta.FECHADO]: 'bg-green-100 text-green-800 border-green-200'
}

// Labels para estado
export const estadoPropostaLabels = {
  [EstadoProposta.RASCUNHO]: 'Rascunho',
  [EstadoProposta.FECHADO]: 'Fechado'
}