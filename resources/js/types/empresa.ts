/**
 * Tipos para configurações de empresa
 */

export interface Empresa {
  id: number;
  nome: string;
  morada: string | null;
  codigo_postal: string | null;
  localidade: string | null;
  numero_contribuinte: string | null;
  logotipo: string | null;
  logotipo_url: string | null;
  created_at: string;
  updated_at: string;
}

export interface EmpresaFormData {
  nome: string;
  morada: string;
  codigo_postal: string;
  localidade: string;
  numero_contribuinte: string;
}

export interface EmpresaUpdateRequest {
  nome: string;
  morada?: string;
  codigo_postal?: string;
  localidade?: string;
  numero_contribuinte?: string;
}

export interface LogotipoUploadResponse {
  logotipo: string;
  logotipo_url: string;
  message: string;
}

export interface EmpresaResponse {
  id: number;
  nome: string;
  morada: string | null;
  codigo_postal: string | null;
  localidade: string | null;
  numero_contribuinte: string | null;
  logotipo: string | null;
  logotipo_url: string | null;
  message?: string;
}