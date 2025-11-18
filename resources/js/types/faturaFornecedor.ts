export interface FaturaFornecedor {
  id: number;
  numero: string;
  data_fatura: string;
  data_vencimento: string;
  fornecedor_id: number;
  encomenda_fornecedor_id?: number;
  valor_total: number;
  documento_path?: string;
  documento_nome?: string;
  comprovativo_path?: string;
  comprovativo_nome?: string;
  estado: 'pendente_pagamento' | 'paga';
  data_pagamento?: string;
  observacoes?: string;
  created_at: string;
  updated_at: string;
  
  // Relacionamentos
  fornecedor?: {
    id: number;
    nome: string;
    email?: string;
  };
  
  encomenda_fornecedor?: {
    id: number;
    numero: string;
    valor_total: number;
  };
  
  // Atributos calculados
  em_atraso?: boolean;
  dias_atraso?: number;
  documento_url?: string;
  comprovativo_url?: string;
}

export interface FaturaFornecedorForm {
  data_fatura: string;
  data_vencimento: string;
  fornecedor_id: number;
  encomenda_fornecedor_id?: number;
  valor_total: number;
  estado?: 'pendente_pagamento' | 'paga';
  observacoes?: string;
  documento?: File;
  comprovativo?: File;
}

export interface FaturaFornecedorFiltros {
  search?: string;
  estado?: 'pendente_pagamento' | 'paga';
  fornecedor_id?: number;
  vencimento_inicio?: string;
  vencimento_fim?: string;
}

export interface FaturaFornecedorEstatisticas {
  total: number;
  pendentes: number;
  pagas: number;
  em_atraso: number;
  valor_pendente: number;
  valor_pago: number;
}

export interface FornecedorSelect {
  id: number;
  nome: string;
  email?: string;
}

export interface EncomendaFornecedorSelect {
  id: number;
  numero: string;
  valor_total: number;
  fornecedor: {
    id: number;
    nome: string;
  };
}