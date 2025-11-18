<template>
  <Card>
    <div class="p-4 border-b">
      <h3 class="text-lg font-medium">Faturas de Fornecedor</h3>
    </div>

    <div class="overflow-x-auto">
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Número</TableHead>
            <TableHead>Fornecedor</TableHead>
            <TableHead>Data Fatura</TableHead>
            <TableHead>Vencimento</TableHead>
            <TableHead>Valor</TableHead>
            <TableHead>Estado</TableHead>
            <TableHead>Documentos</TableHead>
            <TableHead class="text-right">Ações</TableHead>
          </TableRow>
        </TableHeader>
        
        <TableBody>
          <!-- Loading State -->
          <TableRow v-if="carregando">
            <TableCell colspan="8" class="text-center py-8">
              <div class="flex items-center justify-center gap-2">
                <Loader2 class="w-4 h-4 animate-spin" />
                Carregando faturas...
              </div>
            </TableCell>
          </TableRow>

          <!-- Empty State -->
          <TableRow v-else-if="faturas.length === 0">
            <TableCell colspan="8" class="text-center py-8">
              <div class="flex flex-col items-center gap-2">
                <FileText class="w-8 h-8 text-gray-400" />
                <p class="text-gray-600">Nenhuma fatura encontrada</p>
              </div>
            </TableCell>
          </TableRow>

          <!-- Data Rows -->
          <TableRow 
            v-else
            v-for="fatura in faturas" 
            :key="fatura.id"
            class="hover:bg-gray-50"
          >
            <!-- Número -->
            <TableCell class="font-medium">
              <div class="flex flex-col">
                <span>{{ fatura.numero }}</span>
                <Badge 
                  v-if="fatura.em_atraso" 
                  variant="destructive" 
                  class="text-xs w-fit mt-1"
                >
                  {{ fatura.dias_atraso }} dias de atraso
                </Badge>
              </div>
            </TableCell>

            <!-- Fornecedor -->
            <TableCell>
              <div class="flex flex-col">
                <span class="font-medium">{{ fatura.fornecedor?.nome }}</span>
                <span v-if="fatura.fornecedor?.email" class="text-sm text-gray-600">
                  {{ fatura.fornecedor.email }}
                </span>
              </div>
            </TableCell>

            <!-- Data Fatura -->
            <TableCell>
              {{ formatarData(fatura.data_fatura) }}
            </TableCell>

            <!-- Vencimento -->
            <TableCell>
              <span :class="{ 'text-red-600 font-medium': fatura.em_atraso }">
                {{ formatarData(fatura.data_vencimento) }}
              </span>
            </TableCell>

            <!-- Valor -->
            <TableCell class="font-medium">
              {{ formatarMoeda(fatura.valor_total) }}
            </TableCell>

            <!-- Estado -->
            <TableCell>
              <Badge :variant="getEstadoVariant(fatura.estado)">
                {{ getEstadoLabel(fatura.estado) }}
              </Badge>
            </TableCell>

            <!-- Documentos -->
            <TableCell>
              <div class="flex gap-1">
                <button
                  v-if="fatura.documento_path"
                  @click="$emit('download-documento', fatura)"
                  class="h-8 w-8 p-0 hover:bg-gray-100 rounded"
                  title="Download Documento"
                >
                  <FileText class="w-4 h-4" />
                </button>
                <button
                  v-if="fatura.comprovativo_path"
                  @click="$emit('download-comprovativo', fatura)"
                  class="h-8 w-8 p-0 hover:bg-gray-100 rounded"
                  title="Download Comprovativo"
                >
                  <Receipt class="w-4 h-4" />
                </button>
              </div>
            </TableCell>

            <!-- Ações -->
            <TableCell class="text-right">
              <div class="flex gap-1 justify-end">
                <button
                  @click="$emit('ver-detalhes', fatura)"
                  class="h-8 w-8 p-0 hover:bg-gray-100 rounded"
                  title="Ver Detalhes"
                >
                  <Eye class="w-4 h-4" />
                </button>
                
                <button
                  @click="$emit('editar', fatura)"
                  class="h-8 w-8 p-0 hover:bg-gray-100 rounded"
                  title="Editar"
                >
                  <Edit class="w-4 h-4" />
                </button>
                
                <!-- Botão de Pagamento - sempre visível mas com estados diferentes -->
                <button
                  v-if="fatura.estado === 'pendente_pagamento'"
                  @click="$emit('marcar-como-paga', fatura)"
                  class="h-8 w-8 p-0 text-green-600 hover:text-green-700 hover:bg-green-50 rounded"
                  title="Marcar como Paga"
                >
                  <CreditCard class="w-4 h-4" />
                </button>
                
                <button
                  v-else
                  disabled
                  class="h-8 w-8 p-0 text-green-500 cursor-not-allowed opacity-60 rounded"
                  title="Já Paga"
                >
                  <CheckCircle class="w-4 h-4" />
                </button>
                
                <button
                  @click="$emit('excluir', fatura)"
                  class="h-8 w-8 p-0 text-red-600 hover:text-red-700 hover:bg-red-50 rounded"
                  title="Excluir"
                >
                  <Trash2 class="w-4 h-4" />
                </button>
              </div>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>

    <!-- Paginação -->
    <div v-if="paginacao.total > 0" class="flex items-center justify-between p-4 border-t">
      <div class="text-sm text-gray-600">
        Mostrando {{ (paginacao.current_page - 1) * paginacao.per_page + 1 }} a 
        {{ Math.min(paginacao.current_page * paginacao.per_page, paginacao.total) }} de 
        {{ paginacao.total }} resultados
      </div>
      
      <div class="flex items-center gap-2">
        <button
          :disabled="paginacao.current_page <= 1"
          @click="$emit('pagina-alterada', paginacao.current_page - 1)"
          class="flex items-center gap-2 px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <ChevronLeft class="w-4 h-4" />
          Anterior
        </button>
        
        <div class="flex items-center gap-1">
          <button
            v-for="pagina in paginasVisiveis"
            :key="pagina"
            :class="[
              'w-8 h-8 p-0 border rounded-md',
              pagina === paginacao.current_page 
                ? 'bg-blue-600 text-white border-blue-600' 
                : 'border-gray-300 hover:bg-gray-50'
            ]"
            @click="$emit('pagina-alterada', pagina)"
          >
            {{ pagina }}
          </button>
        </div>
        
        <button
          :disabled="paginacao.current_page >= paginacao.last_page"
          @click="$emit('pagina-alterada', paginacao.current_page + 1)"
          class="flex items-center gap-2 px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Próximo
          <ChevronRight class="w-4 h-4" />
        </button>
      </div>
    </div>
  </Card>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { Card } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
// import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuSeparator, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { 
  FileText, 
  Receipt, 
  Eye, 
  Edit, 
  CreditCard, 
  CheckCircle,
  Trash2, 
  ChevronLeft, 
  ChevronRight,
  Loader2
} from 'lucide-vue-next';
import type { FaturaFornecedor } from '@/types/faturaFornecedor';

interface Props {
  faturas: FaturaFornecedor[];
  carregando: boolean;
  paginacao: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}

interface Emits {
  (e: 'editar', fatura: FaturaFornecedor): void;
  (e: 'ver-detalhes', fatura: FaturaFornecedor): void;
  (e: 'marcar-como-paga', fatura: FaturaFornecedor): void;
  (e: 'download-documento', fatura: FaturaFornecedor): void;
  (e: 'download-comprovativo', fatura: FaturaFornecedor): void;
  (e: 'excluir', fatura: FaturaFornecedor): void;
  (e: 'pagina-alterada', pagina: number): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

// Computed
const paginasVisiveis = computed(() => {
  const total = props.paginacao.last_page;
  const atual = props.paginacao.current_page;
  const paginas: number[] = [];

  if (total <= 7) {
    // Se temos 7 ou menos páginas, mostrar todas
    for (let i = 1; i <= total; i++) {
      paginas.push(i);
    }
  } else {
    // Mostrar páginas com lógica de janela
    if (atual <= 4) {
      // Início
      for (let i = 1; i <= 5; i++) {
        paginas.push(i);
      }
      paginas.push(total);
    } else if (atual >= total - 3) {
      // Fim
      paginas.push(1);
      for (let i = total - 4; i <= total; i++) {
        paginas.push(i);
      }
    } else {
      // Meio
      paginas.push(1);
      for (let i = atual - 1; i <= atual + 1; i++) {
        paginas.push(i);
      }
      paginas.push(total);
    }
  }

  return paginas;
});

// Funções de formatação
const formatarData = (data: string): string => {
  return new Date(data).toLocaleDateString('pt-PT');
};

const formatarDataHora = (data: string): string => {
  return new Date(data).toLocaleDateString('pt-PT', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  });
};

const formatarMoeda = (valor: number): string => {
  return new Intl.NumberFormat('pt-PT', {
    style: 'currency',
    currency: 'EUR',
  }).format(valor);
};

const getEstadoVariant = (estado: string) => {
  const variants = {
    'pendente_pagamento': 'secondary' as const,
    'paga': 'default' as const,
  };
  return variants[estado as keyof typeof variants] || 'secondary';
};

const getEstadoLabel = (estado: string): string => {
  const labels = {
    'pendente_pagamento': 'Pendente',
    'paga': 'Paga'
  };
  return labels[estado as keyof typeof labels] || estado;
};
</script>