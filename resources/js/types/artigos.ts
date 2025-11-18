// types/artigos.ts
export interface Artigo {
  id: number
  referencia: string
  nome: string
  descricao?: string
  preco: number
  ivaPercentagem: number
  fotoPath?: string
  fotoUrl?: string
  observacoes?: string
  estado: EstadoArtigo
  createdAt: Date
  updatedAt: Date
  // Computed properties
  precoComIva?: number
}

export interface ArtigoFormData {
  referencia: string
  nome: string
  descricao?: string
  preco: number
  ivaPercentagem: number
  foto?: File
  observacoes?: string
  estado: EstadoArtigo
}

export enum EstadoArtigo {
  ATIVO = 'ativo',
  INATIVO = 'inativo'
}

export interface ArtigoPaginationData {
  data: Artigo[]
  currentPage: number
  lastPage: number
  perPage: number
  total: number
}

export interface ArtigoFilters {
  search?: string
  estado?: EstadoArtigo | 'todos'
  sortBy?: string
  sortOrder?: 'asc' | 'desc'
}