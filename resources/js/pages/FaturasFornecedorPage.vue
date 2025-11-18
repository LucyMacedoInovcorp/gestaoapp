<template>
  <div class="p-6 space-y-6">
    <!-- Cabeçalho -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Faturas de Fornecedor</h1>
        <p class="text-gray-600">Gerir faturas recebidas de fornecedores</p>
      </div>
      <Button @click="abrirModalCriar" class="flex items-center gap-2">
        <Plus class="w-4 h-4" />
        Nova Fatura
      </Button>
    </div>

    <!-- Estatísticas -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-blue-100 rounded-lg">
            <FileText class="w-5 h-5 text-blue-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Total</p>
            <p class="text-lg font-semibold">{{ estatisticas.total }}</p>
          </div>
        </div>
      </Card>

      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-yellow-100 rounded-lg">
            <Clock class="w-5 h-5 text-yellow-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Pendentes</p>
            <p class="text-lg font-semibold">{{ estatisticas.pendentes }}</p>
          </div>
        </div>
      </Card>

      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-green-100 rounded-lg">
            <CheckCircle class="w-5 h-5 text-green-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Pagas</p>
            <p class="text-lg font-semibold">{{ estatisticas.pagas }}</p>
          </div>
        </div>
      </Card>

      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-red-100 rounded-lg">
            <AlertTriangle class="w-5 h-5 text-red-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Em Atraso</p>
            <p class="text-lg font-semibold">{{ estatisticas.em_atraso }}</p>
          </div>
        </div>
      </Card>

      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-yellow-100 rounded-lg">
            <Euro class="w-5 h-5 text-yellow-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Valor Pendente</p>
            <p class="text-lg font-semibold">{{ formatarMoeda(estatisticas.valor_pendente) }}</p>
          </div>
        </div>
      </Card>

      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-green-100 rounded-lg">
            <Euro class="w-5 h-5 text-green-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Valor Pago</p>
            <p class="text-lg font-semibold">{{ formatarMoeda(estatisticas.valor_pago) }}</p>
          </div>
        </div>
      </Card>
    </div>

    <!-- Filtros -->
    <FaturasFornecedorFiltros 
      :filtros="filtros"
      :fornecedores="fornecedores"
      @aplicar-filtros="aplicarFiltros"
      @limpar-filtros="limparFiltros"
    />

    <!-- Tabela de Faturas -->
    <FaturasFornecedorTabela
      :faturas="faturas"
      :carregando="carregando"
      :paginacao="paginacao"
      @editar="abrirModalEditar"
      @ver-detalhes="verDetalhes"
      @marcar-como-paga="marcarComoPaga"
      @download-documento="downloadDocumento"
      @download-comprovativo="downloadComprovativo"
      @excluir="confirmarExclusao"
      @pagina-alterada="carregarFaturas"
    />

    <!-- Modal de Criação/Edição -->
    <Dialog :open="modalAberto" @update:open="fecharModal">
      <DialogContent class="max-w-4xl max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>
            {{ faturaEditando ? 'Editar Fatura' : 'Nova Fatura de Fornecedor' }}
          </DialogTitle>
        </DialogHeader>
        
        <FaturaFornecedorForm
          :fatura="faturaEditando"
          :fornecedores="fornecedores"
          :encomendas-fornecedor="encomendasFornecedor"
          @submit="salvarFatura"
          @cancel="fecharModal"
        />
      </DialogContent>
    </Dialog>

    <!-- Modal de Pagamento -->
    <Dialog :open="modalPagamentoAberto" @update:open="fecharModalPagamento">
      <DialogContent class="max-w-md">
        <DialogHeader>
          <DialogTitle>Marcar como Paga</DialogTitle>
          <DialogDescription>
            Marcar a fatura {{ faturaParaPagamento?.numero }} como paga
          </DialogDescription>
        </DialogHeader>
        
        <FaturaFornecedorPagamento
          :fatura="faturaParaPagamento"
          @submit="processarPagamento"
          @cancel="fecharModalPagamento"
        />
      </DialogContent>
    </Dialog>

    <!-- Modal de Detalhes -->
    <Dialog :open="modalDetalhesAberto" @update:open="fecharModalDetalhes">
      <DialogContent class="max-w-2xl">
        <DialogHeader>
          <DialogTitle>Detalhes da Fatura</DialogTitle>
        </DialogHeader>
        
        <FaturaFornecedorDetalhes
          v-if="faturaDetalhes"
          :fatura="faturaDetalhes"
          @editar="abrirModalEditar"
          @marcar-como-paga="marcarComoPaga"
          @download-documento="downloadDocumento"
          @download-comprovativo="downloadComprovativo"
        />
      </DialogContent>
    </Dialog>

    <!-- Modal de Confirmação de Exclusão -->
    <Dialog :open="modalExclusaoAberto" @update:open="fecharModalExclusao">
      <DialogContent class="max-w-md">
        <DialogHeader>
          <DialogTitle>Confirmar Exclusão</DialogTitle>
          <DialogDescription>
            Tem certeza que deseja excluir a fatura {{ faturaParaExcluir?.numero }}?
            Esta ação não pode ser desfeita.
          </DialogDescription>
        </DialogHeader>
        <div class="flex justify-end gap-3 pt-4">
          <button 
            @click="fecharModalExclusao"
            class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
          >
            Cancelar
          </button>
          <button 
            @click="excluirFatura"
            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
          >
            Excluir
          </button>
        </div>
      </DialogContent>
    </Dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, reactive } from 'vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription } from '@/components/ui/dialog';

import { Plus, FileText, Clock, CheckCircle, AlertTriangle, Euro } from 'lucide-vue-next';

import FaturasFornecedorFiltros from './components/FaturasFornecedorFiltros.vue';
import FaturasFornecedorTabela from './components/FaturasFornecedorTabela.vue';
import FaturaFornecedorForm from './components/FaturaFornecedorForm.vue';
import FaturaFornecedorPagamento from './components/FaturaFornecedorPagamento.vue';
import FaturaFornecedorDetalhes from './components/FaturaFornecedorDetalhes.vue';

import { faturasFornecedorService } from '@/services/faturasFornecedorService';
import type { 
  FaturaFornecedor, 
  FaturaFornecedorForm as FaturaForm, 
  FaturaFornecedorFiltros as Filtros,
  FaturaFornecedorEstatisticas,
  FornecedorSelect,
  EncomendaFornecedorSelect
} from '@/types/faturaFornecedor';

// Sistema de notificações simples
const showNotification = (title: string, description: string, variant: 'default' | 'destructive' = 'default') => {
  console.log(`[${variant.toUpperCase()}] ${title}: ${description}`);
  // Aqui pode implementar um sistema de notificações mais elaborado
};

// Estado da página
const carregando = ref(true);
const faturas = ref<FaturaFornecedor[]>([]);
const estatisticas = reactive<FaturaFornecedorEstatisticas>({
  total: 0,
  pendentes: 0,
  pagas: 0,
  em_atraso: 0,
  valor_pendente: 0,
  valor_pago: 0,
});

// Dados auxiliares
const fornecedores = ref<FornecedorSelect[]>([]);
const encomendasFornecedor = ref<EncomendaFornecedorSelect[]>([]);

// Paginação
const paginacao = reactive({
  currentPage: 1,
  lastPage: 1,
  perPage: 15,
  total: 0,
});

// Filtros
const filtros = reactive<Filtros>({
  search: '',
  estado: undefined,
  fornecedor_id: undefined,
  vencimento_inicio: '',
  vencimento_fim: '',
});

// Modais
const modalAberto = ref(false);
const modalPagamentoAberto = ref(false);
const modalDetalhesAberto = ref(false);
const modalExclusaoAberto = ref(false);

// Estados dos modais
const faturaEditando = ref<FaturaFornecedor | null>(null);
const faturaParaPagamento = ref<FaturaFornecedor | null>(null);
const faturaDetalhes = ref<FaturaFornecedor | null>(null);
const faturaParaExcluir = ref<FaturaFornecedor | null>(null);

// Funções principais
const carregarEstatisticas = async () => {
  try {
    const dados = await faturasFornecedorService.obterEstatisticas();
    Object.assign(estatisticas, dados);
  } catch (error) {
    console.error('Erro ao carregar estatísticas:', error);
  }
};

const carregarFaturas = async (pagina = 1) => {
  try {
    carregando.value = true;
    const response = await faturasFornecedorService.listar(filtros, pagina);
    
    faturas.value = response.data;
    Object.assign(paginacao, response.pagination);
  } catch (error) {
    console.error('Erro ao carregar faturas:', error);
    showNotification('Erro', 'Erro ao carregar faturas', 'destructive');
  } finally {
    carregando.value = false;
  }
};

const carregarDadosAuxiliares = async () => {
  try {
    const [fornecedoresData, encomendasData] = await Promise.all([
      faturasFornecedorService.obterFornecedores(),
      faturasFornecedorService.obterEncomendasFornecedor(),
    ]);
    
    fornecedores.value = fornecedoresData;
    encomendasFornecedor.value = encomendasData;
  } catch (error) {
    console.error('Erro ao carregar dados auxiliares:', error);
  }
};

// Funções do modal
const abrirModalCriar = () => {
  faturaEditando.value = null;
  modalAberto.value = true;
};

const abrirModalEditar = (fatura: FaturaFornecedor) => {
  console.log('=== ABRIR MODAL EDITAR ===');
  console.log('Fatura recebida para edição:', JSON.stringify(fatura, null, 2));
  faturaEditando.value = fatura;
  modalAberto.value = true;
  console.log('Modal aberto, faturaEditando.value:', faturaEditando.value);
};

const fecharModal = () => {
  modalAberto.value = false;
  faturaEditando.value = null;
};

// Funções de ações
const salvarFatura = async (dados: FaturaForm) => {
  try {
    if (faturaEditando.value) {
      await faturasFornecedorService.atualizar(faturaEditando.value.id, dados);
      showNotification('Sucesso', 'Fatura atualizada com sucesso');
    } else {
      await faturasFornecedorService.criar(dados);
      showNotification('Sucesso', 'Fatura criada com sucesso');
    }
    
    fecharModal();
    await Promise.all([carregarFaturas(), carregarEstatisticas()]);
  } catch (error) {
    console.error('Erro ao salvar fatura:', error);
    showNotification('Erro', 'Erro ao salvar fatura', 'destructive');
  }
};

const marcarComoPaga = (fatura: FaturaFornecedor) => {
  faturaParaPagamento.value = fatura;
  modalPagamentoAberto.value = true;
};

const fecharModalPagamento = () => {
  modalPagamentoAberto.value = false;
  faturaParaPagamento.value = null;
};

const processarPagamento = async (dados: { comprovativo?: File; enviarEmail: boolean }) => {
  if (!faturaParaPagamento.value) return;
  
  try {
    await faturasFornecedorService.marcarComoPaga(
      faturaParaPagamento.value.id,
      dados.comprovativo,
      dados.enviarEmail
    );
    
    showNotification('Sucesso', 'Fatura marcada como paga');
    
    fecharModalPagamento();
    await Promise.all([carregarFaturas(), carregarEstatisticas()]);
  } catch (error) {
    console.error('Erro ao marcar como paga:', error);
    showNotification('Erro', 'Erro ao marcar fatura como paga', 'destructive');
  }
};

const verDetalhes = async (fatura: FaturaFornecedor) => {
  try {
    faturaDetalhes.value = await faturasFornecedorService.obter(fatura.id);
    modalDetalhesAberto.value = true;
  } catch (error) {
    console.error('Erro ao carregar detalhes:', error);
    showNotification('Erro', 'Erro ao carregar detalhes da fatura', 'destructive');
  }
};

const fecharModalDetalhes = () => {
  modalDetalhesAberto.value = false;
  faturaDetalhes.value = null;
};

const confirmarExclusao = (fatura: FaturaFornecedor) => {
  console.log('Confirmar exclusão chamada para fatura:', fatura);
  faturaParaExcluir.value = fatura;
  modalExclusaoAberto.value = true;
  console.log('Modal de exclusão aberto:', modalExclusaoAberto.value);
};

const fecharModalExclusao = () => {
  modalExclusaoAberto.value = false;
  faturaParaExcluir.value = null;
};

const excluirFatura = async () => {
  console.log('Excluir fatura chamada. Fatura para excluir:', faturaParaExcluir.value);
  if (!faturaParaExcluir.value) {
    console.log('Nenhuma fatura para excluir');
    return;
  }
  
  try {
    console.log('Chamando serviço de exclusão para ID:', faturaParaExcluir.value.id);
    await faturasFornecedorService.excluir(faturaParaExcluir.value.id);
    
    console.log('Fatura excluída com sucesso');
    showNotification('Sucesso', 'Fatura excluída com sucesso');
    
    fecharModalExclusao();
    console.log('Recarregando faturas e estatísticas');
    await Promise.all([carregarFaturas(), carregarEstatisticas()]);
  } catch (error) {
    console.error('Erro ao excluir fatura:', error);
    showNotification('Erro', 'Erro ao excluir fatura', 'destructive');
  }
};

// Funções de download
const downloadDocumento = async (fatura: FaturaFornecedor) => {
  try {
    await faturasFornecedorService.downloadDocumento(fatura.id);
  } catch (error) {
    console.error('Erro ao fazer download:', error);
    showNotification('Erro', 'Erro ao fazer download do documento', 'destructive');
  }
};

const downloadComprovativo = async (fatura: FaturaFornecedor) => {
  try {
    await faturasFornecedorService.downloadComprovativo(fatura.id);
  } catch (error) {
    console.error('Erro ao fazer download:', error);
    showNotification('Erro', 'Erro ao fazer download do comprovativo', 'destructive');
  }
};

// Funções de filtros
const aplicarFiltros = (novosFiltros: Filtros) => {
  Object.assign(filtros, novosFiltros);
  paginacao.currentPage = 1;
  carregarFaturas();
};

const limparFiltros = () => {
  Object.assign(filtros, {
    search: '',
    estado: undefined,
    fornecedor_id: undefined,
    vencimento_inicio: '',
    vencimento_fim: '',
  });
  paginacao.currentPage = 1;
  carregarFaturas();
};

// Utilitários
const formatarMoeda = (valor: number): string => {
  return new Intl.NumberFormat('pt-PT', {
    style: 'currency',
    currency: 'EUR',
  }).format(valor);
};

// Inicialização
onMounted(async () => {
  await Promise.all([
    carregarEstatisticas(),
    carregarFaturas(),
    carregarDadosAuxiliares(),
  ]);
});
</script>