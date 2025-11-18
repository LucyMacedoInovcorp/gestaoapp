import axios from 'axios';
import type { EmpresaUpdateRequest, EmpresaResponse, LogotipoUploadResponse } from '@/types/empresa';

const API_BASE = '/api';

/**
 * Serviço para gestão de configurações da empresa
 */
export const empresaService = {
  /**
   * Buscar configurações da empresa
   */
  async getEmpresa(): Promise<EmpresaResponse> {
    const response = await axios.get<EmpresaResponse>(`${API_BASE}/empresa`);
    return response.data;
  },

  /**
   * Atualizar configurações da empresa
   */
  async updateEmpresa(dados: EmpresaUpdateRequest): Promise<EmpresaResponse> {
    const response = await axios.put<EmpresaResponse>(`${API_BASE}/empresa`, dados);
    return response.data;
  },

  /**
   * Upload do logotipo da empresa
   */
  async uploadLogotipo(file: File): Promise<LogotipoUploadResponse> {
    const formData = new FormData();
    formData.append('logotipo', file);

    const response = await axios.post<LogotipoUploadResponse>(
      `${API_BASE}/empresa/logotipo`,
      formData,
      {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      }
    );
    return response.data;
  },

  /**
   * Remover logotipo da empresa
   */
  async removerLogotipo(): Promise<{ message: string }> {
    const response = await axios.delete<{ message: string }>(`${API_BASE}/empresa/logotipo`);
    return response.data;
  },

  /**
   * Validar ficheiro de imagem antes do upload
   */
  validarImagem(file: File): { valido: boolean; erro?: string } {
    // Verificar tipo de ficheiro
    const tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml'];
    if (!tiposPermitidos.includes(file.type)) {
      return {
        valido: false,
        erro: 'Tipo de ficheiro não permitido. Use: JPEG, JPG, PNG, GIF ou SVG.',
      };
    }

    // Verificar tamanho (máximo 2MB)
    const tamanhoMaximo = 2 * 1024 * 1024; // 2MB em bytes
    if (file.size > tamanhoMaximo) {
      return {
        valido: false,
        erro: 'Ficheiro muito grande. O tamanho máximo é 2MB.',
      };
    }

    return { valido: true };
  },

  /**
   * Obter URL completa do logotipo
   */
  getLogotipoUrl(logotipo: string | null): string | null {
    if (!logotipo) return null;
    
    // Se já for uma URL completa, retornar como está
    if (logotipo.startsWith('http')) {
      return logotipo;
    }
    
    // Construir URL para storage público do Laravel
    return `${window.location.origin}/storage/${logotipo}`;
  },
};