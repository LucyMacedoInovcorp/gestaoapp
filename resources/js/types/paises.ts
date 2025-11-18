// types/paises.ts
export interface Pais {
  id: number
  nome: string
  codigo_iso2: string
  codigo_iso3: string
  codigo_numerico?: string
  continente?: string
  ativo: boolean
  ordem: number
  created_at: Date
  updated_at: Date
}

export interface PaisFormData {
  nome: string
  codigo_iso2: string
  codigo_iso3: string
  codigo_numerico?: string
  continente?: string
  ativo: boolean
  ordem: number
}

export interface PaisFilters {
  search?: string
  ativo?: boolean
  continente?: string
}

export const CONTINENTES = [
  'Europa',
  'América do Norte',
  'América do Sul',
  'Ásia',
  'África',
  'Oceania'
] as const

export type Continente = typeof CONTINENTES[number]