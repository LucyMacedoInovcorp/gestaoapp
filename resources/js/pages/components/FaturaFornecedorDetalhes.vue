<template>
  <div class="space-y-6">
    <!-- Cabeçalho -->
    <div class="flex justify-between items-start">
      <div>
        <h3 class="text-lg font-semibold">{{ fatura.numero }}</h3>
        <Badge :variant="getEstadoVariant(fatura.estado)" class="mt-1">
          {{ getEstadoLabel(fatura.estado) }}
        </Badge>
      </div>
      
      <div class="flex gap-2">
        <Button variant="outline" size="sm" @click="$emit('editar', fatura)">
          <Edit class="w-4 h-4 mr-2" />
          Editar
        </Button>
        <Button
          v-if="fatura.estado === 'pendente_pagamento'"
          variant="default"
          size="sm"
          @click="$emit('marcar-como-paga', fatura)"
          class="bg-green-600 hover:bg-green-700"
        >
          <CreditCard class="w-4 h-4 mr-2" />
          Marcar como Paga
        </Button>
      </div>
    </div>

    <!-- Alerta de Atraso -->
    <div v-if="fatura.em_atraso" class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-center gap-2">
      <AlertTriangle class="h-4 w-4 text-red-600" />
      <div>
        <h4 class="font-medium text-red-800">Fatura em Atraso!</h4>
        <p class="text-sm text-red-700">Esta fatura está em atraso há {{ fatura.dias_atraso }} dias.</p>
      </div>
    </div>

    <!-- Informações Principais -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Dados da Fatura -->
      <Card class="p-4">
        <h4 class="font-medium mb-3">Dados da Fatura</h4>
        <div class="space-y-2 text-sm">
          <div class="flex justify-between">
            <span class="text-gray-600">Número:</span>
            <span class="font-medium">{{ fatura.numero }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Data da Fatura:</span>
            <span>{{ formatarData(fatura.data_fatura) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Data de Vencimento:</span>
            <span :class="{ 'text-red-600 font-medium': fatura.em_atraso }">
              {{ formatarData(fatura.data_vencimento) }}
            </span>
          </div>
          <div class="flex justify-between">
            <span class="text-gray-600">Valor Total:</span>
            <span class="font-bold text-lg text-green-600">
              {{ formatarMoeda(fatura.valor_total) }}
            </span>
          </div>
          <div v-if="fatura.data_pagamento" class="flex justify-between">
            <span class="text-gray-600">Data do Pagamento:</span>
            <span class="text-green-600 font-medium">
              {{ formatarDataHora(fatura.data_pagamento) }}
            </span>
          </div>
        </div>
      </Card>

      <!-- Dados do Fornecedor -->
      <Card class="p-4">
        <h4 class="font-medium mb-3">Fornecedor</h4>
        <div class="space-y-2 text-sm">
          <div class="flex justify-between">
            <span class="text-gray-600">Nome:</span>
            <span class="font-medium">{{ fatura.fornecedor?.nome }}</span>
          </div>
          <div v-if="fatura.fornecedor?.email" class="flex justify-between">
            <span class="text-gray-600">Email:</span>
            <span>{{ fatura.fornecedor.email }}</span>
          </div>
        </div>
      </Card>
    </div>

    <!-- Encomenda Relacionada -->
    <Card v-if="fatura.encomenda_fornecedor" class="p-4">
      <h4 class="font-medium mb-3">Encomenda Relacionada</h4>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <div class="flex justify-between md:flex-col md:justify-start">
          <span class="text-gray-600">Número:</span>
          <span class="font-medium">{{ fatura.encomenda_fornecedor.numero }}</span>
        </div>
        <div class="flex justify-between md:flex-col md:justify-start">
          <span class="text-gray-600">Valor da Encomenda:</span>
          <span class="font-medium">
            {{ formatarMoeda(fatura.encomenda_fornecedor.valor_total) }}
          </span>
        </div>
      </div>
    </Card>

    <!-- Observações -->
    <Card v-if="fatura.observacoes" class="p-4">
      <h4 class="font-medium mb-3">Observações</h4>
      <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ fatura.observacoes }}</p>
    </Card>

    <!-- Documentos -->
    <Card class="p-4">
      <h4 class="font-medium mb-3">Documentos</h4>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Documento da Fatura -->
        <div class="space-y-2">
          <Label>Documento da Fatura</Label>
          <div v-if="fatura.documento_path" class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
            <FileText class="w-5 h-5 text-gray-600" />
            <div class="flex-1">
              <p class="text-sm font-medium">{{ fatura.documento_nome }}</p>
              <p class="text-xs text-gray-500">Documento original da fatura</p>
            </div>
            <Button
              variant="ghost"
              size="sm"
              @click="$emit('download-documento', fatura)"
              class="flex items-center gap-1"
            >
              <Download class="w-4 h-4" />
              Download
            </Button>
          </div>
          <div v-else class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg text-gray-500">
            <FileX class="w-5 h-5" />
            <span class="text-sm">Nenhum documento enviado</span>
          </div>
        </div>

        <!-- Comprovativo de Pagamento -->
        <div class="space-y-2">
          <Label>Comprovativo de Pagamento</Label>
          <div v-if="fatura.comprovativo_path" class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
            <Receipt class="w-5 h-5 text-gray-600" />
            <div class="flex-1">
              <p class="text-sm font-medium">{{ fatura.comprovativo_nome }}</p>
              <p class="text-xs text-gray-500">Comprovativo do pagamento</p>
            </div>
            <Button
              variant="ghost"
              size="sm"
              @click="$emit('download-comprovativo', fatura)"
              class="flex items-center gap-1"
            >
              <Download class="w-4 h-4" />
              Download
            </Button>
          </div>
          <div v-else class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg text-gray-500">
            <FileX class="w-5 h-5" />
            <span class="text-sm">Nenhum comprovativo enviado</span>
          </div>
        </div>
      </div>
    </Card>

    <!-- Histórico -->
    <Card class="p-4">
      <h4 class="font-medium mb-3">Histórico</h4>
      <div class="space-y-2 text-sm">
        <div class="flex justify-between">
          <span class="text-gray-600">Criado em:</span>
          <span>{{ formatarDataHora(fatura.created_at) }}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-600">Última atualização:</span>
          <span>{{ formatarDataHora(fatura.updated_at) }}</span>
        </div>
      </div>
    </Card>
  </div>
</template>

<script setup lang="ts">
// import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { 
  Edit, 
  CreditCard, 
  AlertTriangle, 
  FileText, 
  Receipt, 
  Download, 
  FileX 
} from 'lucide-vue-next';
import type { FaturaFornecedor } from '@/types/faturaFornecedor';

interface Props {
  fatura: FaturaFornecedor;
}

interface Emits {
  (e: 'editar', fatura: FaturaFornecedor): void;
  (e: 'marcar-como-paga', fatura: FaturaFornecedor): void;
  (e: 'download-documento', fatura: FaturaFornecedor): void;
  (e: 'download-comprovativo', fatura: FaturaFornecedor): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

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
    'pendente_pagamento': 'Pendente Pagamento',
    'paga': 'Paga'
  };
  return labels[estado as keyof typeof labels] || estado;
};
</script>