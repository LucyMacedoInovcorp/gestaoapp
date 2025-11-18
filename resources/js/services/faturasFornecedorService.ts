import api from './api';
import type { 
  FaturaFornecedor, 
  FaturaFornecedorForm, 
  FaturaFornecedorFiltros,
  FaturaFornecedorEstatisticas,
  FornecedorSelect,
  EncomendaFornecedorSelect
} from '@/types/faturaFornecedor';

interface PaginatedResponse<T> {
  data: T[];
  pagination: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}

export const faturasFornecedorService = {
  // Listar faturas com filtros e paginação
  async listar(filtros: FaturaFornecedorFiltros = {}, page = 1): Promise<PaginatedResponse<FaturaFornecedor>> {
    const params = new URLSearchParams();
    
    if (filtros.search) params.append('search', filtros.search);
    if (filtros.estado) params.append('estado', filtros.estado);
    if (filtros.fornecedor_id) params.append('fornecedor_id', filtros.fornecedor_id.toString());
    if (filtros.vencimento_inicio) params.append('vencimento_inicio', filtros.vencimento_inicio);
    if (filtros.vencimento_fim) params.append('vencimento_fim', filtros.vencimento_fim);
    params.append('page', page.toString());

    const response = await api.get(`/faturas-fornecedor?${params.toString()}`);
    return response.data;
  },

  // Obter estatísticas
  async obterEstatisticas(): Promise<FaturaFornecedorEstatisticas> {
    const response = await api.get('/faturas-fornecedor-estatisticas');
    return response.data;
  },

  // Obter uma fatura específica
  async obter(id: number): Promise<FaturaFornecedor> {
    const response = await api.get(`/faturas-fornecedor/${id}`);
    return response.data;
  },

  // Criar nova fatura
  async criar(dados: FaturaFornecedorForm): Promise<FaturaFornecedor> {
    const formData = new FormData();
    
    formData.append('data_fatura', dados.data_fatura);
    formData.append('data_vencimento', dados.data_vencimento);
    formData.append('fornecedor_id', dados.fornecedor_id.toString());
    formData.append('valor_total', dados.valor_total.toString());
    
    if (dados.encomenda_fornecedor_id) {
      formData.append('encomenda_fornecedor_id', dados.encomenda_fornecedor_id.toString());
    }
    if (dados.estado) {
      formData.append('estado', dados.estado);
    }
    if (dados.observacoes) {
      formData.append('observacoes', dados.observacoes);
    }
    if (dados.documento) {
      formData.append('documento', dados.documento);
    }

    const response = await api.post('/faturas-fornecedor', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  },

  // Atualizar fatura
  async atualizar(id: number, dados: Partial<FaturaFornecedorForm>): Promise<FaturaFornecedor> {
    const formData = new FormData();
    
    if (dados.data_fatura) formData.append('data_fatura', dados.data_fatura);
    if (dados.data_vencimento) formData.append('data_vencimento', dados.data_vencimento);
    if (dados.fornecedor_id) formData.append('fornecedor_id', dados.fornecedor_id.toString());
    if (dados.valor_total) formData.append('valor_total', dados.valor_total.toString());
    if (dados.encomenda_fornecedor_id) formData.append('encomenda_fornecedor_id', dados.encomenda_fornecedor_id.toString());
    if (dados.estado) formData.append('estado', dados.estado);
    if (dados.observacoes) formData.append('observacoes', dados.observacoes);
    if (dados.documento) formData.append('documento', dados.documento);
    if (dados.comprovativo) formData.append('comprovativo', dados.comprovativo);

    // Adicionar método PUT para Laravel
    formData.append('_method', 'PUT');

    const response = await api.post(`/faturas-fornecedor/${id}`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  },

  // Excluir fatura
  async excluir(id: number): Promise<void> {
    await api.delete(`/faturas-fornecedor/${id}`);
  },

  // Marcar como paga
  async marcarComoPaga(id: number, comprovativo?: File, enviarEmail = false): Promise<FaturaFornecedor> {
    const formData = new FormData();
    
    if (comprovativo) {
      formData.append('comprovativo', comprovativo);
    }
    formData.append('enviar_email', enviarEmail.toString());

    const response = await api.post(`/faturas-fornecedor/${id}/marcar-como-paga`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  },

  // Obter lista de fornecedores
  async obterFornecedores(): Promise<FornecedorSelect[]> {
    const response = await api.get('/faturas-fornecedor-fornecedores');
    return response.data;
  },

  // Obter lista de encomendas de fornecedor
  async obterEncomendasFornecedor(): Promise<EncomendaFornecedorSelect[]> {
    const response = await api.get('/faturas-fornecedor-encomendas');
    return response.data;
  },

  // Download do documento
  async downloadDocumento(id: number): Promise<void> {
    const response = await api.get(`/faturas-fornecedor/${id}/download-documento`, {
      responseType: 'blob',
    });
    
    // Criar URL do blob e fazer download
    const url = window.URL.createObjectURL(new Blob([response.data]));
    const link = document.createElement('a');
    link.href = url;
    
    // Tentar obter o nome do arquivo do header
    const contentDisposition = response.headers['content-disposition'];
    let filename = 'documento.pdf';
    if (contentDisposition) {
      const filenameMatch = contentDisposition.match(/filename="(.+)"/);
      if (filenameMatch) {
        filename = filenameMatch[1];
      }
    }
    
    link.setAttribute('download', filename);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.URL.revokeObjectURL(url);
  },

  // Download do comprovativo
  async downloadComprovativo(id: number): Promise<void> {
    const response = await api.get(`/faturas-fornecedor/${id}/download-comprovativo`, {
      responseType: 'blob',
    });
    
    // Criar URL do blob e fazer download
    const url = window.URL.createObjectURL(new Blob([response.data]));
    const link = document.createElement('a');
    link.href = url;
    
    // Tentar obter o nome do arquivo do header
    const contentDisposition = response.headers['content-disposition'];
    let filename = 'comprovativo.pdf';
    if (contentDisposition) {
      const filenameMatch = contentDisposition.match(/filename="(.+)"/);
      if (filenameMatch) {
        filename = filenameMatch[1];
      }
    }
    
    link.setAttribute('download', filename);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    window.URL.revokeObjectURL(url);
  },
};