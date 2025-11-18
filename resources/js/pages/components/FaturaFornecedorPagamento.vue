<template>
  <form @submit.prevent="handleSubmit" class="space-y-4">
    <!-- Informações da Fatura -->
    <div class="bg-gray-50 p-4 rounded-lg space-y-2">
      <div class="flex justify-between">
        <span class="font-medium">Número:</span>
        <span>{{ fatura?.numero }}</span>
      </div>
      <div class="flex justify-between">
        <span class="font-medium">Fornecedor:</span>
        <span>{{ fatura?.fornecedor?.nome }}</span>
      </div>
      <div class="flex justify-between">
        <span class="font-medium">Valor:</span>
        <span class="text-lg font-bold text-green-600">
          {{ formatarMoeda(fatura?.valor_total || 0) }}
        </span>
      </div>
      <div class="flex justify-between">
        <span class="font-medium">Vencimento:</span>
        <span :class="{ 'text-red-600 font-medium': fatura?.em_atraso }">
          {{ formatarData(fatura?.data_vencimento || '') }}
        </span>
      </div>
      <div v-if="fatura?.em_atraso" class="text-red-600 text-sm font-medium">
        ⚠️ Fatura em atraso há {{ fatura.dias_atraso }} dias
      </div>
    </div>

    <!-- Upload do Comprovativo -->
    <div class="space-y-2">
      <Label for="comprovativo">Comprovativo de Pagamento</Label>
      <div class="flex items-center gap-2">
        <input
          id="comprovativo"
          ref="comprovantivoInput"
          type="file"
          accept=".pdf,.jpg,.jpeg,.png"
          @change="handleComprovantivoChange"
          class="hidden"
        />
        <Button
          type="button"
          variant="outline"
          @click="selecionarComprovativo"
          class="flex items-center gap-2"
        >
          <Receipt class="w-4 h-4" />
          {{ comprovativo ? 'Alterar Comprovativo' : 'Selecionar Comprovativo' }}
        </Button>
        <span v-if="comprovativo" class="text-sm text-gray-600">
          {{ comprovativo.name }}
        </span>
      </div>
      <p class="text-xs text-gray-500">
        Formatos aceites: PDF, JPG, PNG (máx. 10MB) - Opcional
      </p>
      <p v-if="errors.comprovativo" class="text-sm text-red-600">{{ errors.comprovativo[0] }}</p>
    </div>

    <!-- Opção de Enviar Email -->
    <div class="flex items-center space-x-2">
      <input
        id="enviar_email"
        v-model="enviarEmail"
        type="checkbox"
        class="rounded border-gray-300 text-primary focus:ring-primary"
      />
      <Label for="enviar_email" class="text-sm font-medium leading-none">
        Enviar confirmação por email ao fornecedor
      </Label>
    </div>
    <p v-if="fatura?.fornecedor?.email" class="text-xs text-gray-500">
      Email será enviado para: {{ fatura.fornecedor.email }}
    </p>
    <p v-else class="text-xs text-yellow-600">
      ⚠️ Fornecedor não tem email cadastrado
    </p>

    <!-- Data do Pagamento -->
    <div class="bg-blue-50 p-3 rounded-lg text-sm text-blue-800">
      <strong>Data do Pagamento:</strong> {{ formatarDataHora(new Date().toISOString()) }}
    </div>

    <!-- Resumo da Ação -->
    <div class="bg-green-50 border border-green-200 p-4 rounded-lg">
      <h4 class="font-medium text-green-800 mb-2">Confirmação de Pagamento</h4>
      <p class="text-sm text-green-700">
        Esta ação irá marcar a fatura como <strong>PAGA</strong> e registrar a data atual como data de pagamento.
        {{ enviarEmail && fatura?.fornecedor?.email ? 
           ' Um email de confirmação será enviado ao fornecedor.' : 
           '' }}
      </p>
      <p v-if="!enviarEmail && fatura?.fornecedor?.email" class="text-xs text-gray-600 mt-1">
        Pode optar por enviar um email de confirmação marcando a opção acima.
      </p>
    </div>

    <!-- Botões de Ação -->
    <div class="flex justify-end gap-3 pt-4 border-t">
      <Button type="button" variant="outline" @click="$emit('cancel')">
        Cancelar
      </Button>
      <Button type="submit" :disabled="enviando" class="bg-green-600 hover:bg-green-700">
        <Loader2 v-if="enviando" class="w-4 h-4 mr-2 animate-spin" />
        <CreditCard class="w-4 h-4 mr-2" />
        Confirmar Pagamento
      </Button>
    </div>
  </form>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Receipt, CreditCard, Loader2 } from 'lucide-vue-next';
import type { FaturaFornecedor } from '@/types/faturaFornecedor';

interface Props {
  fatura?: FaturaFornecedor | null;
}

interface Emits {
  (e: 'submit', dados: { comprovativo?: File; enviarEmail: boolean }): void;
  (e: 'cancel'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

// Estado do componente
const enviando = ref(false);
const comprovativo = ref<File | undefined>();
const enviarEmail = ref(true); // Por padrão, enviar email
const errors = reactive<Record<string, string[]>>({});

// Refs
const comprovantivoInput = ref<HTMLInputElement>();

// Funções
const selecionarComprovativo = () => {
  comprovantivoInput.value?.click();
};

const handleComprovantivoChange = (event: Event) => {
  const input = event.target as HTMLInputElement;
  const file = input.files?.[0];
  if (file) {
    comprovativo.value = file;
  }
};

const handleSubmit = async () => {
  try {
    enviando.value = true;
    Object.keys(errors).forEach(key => delete errors[key]);
    
    emit('submit', {
      comprovativo: comprovativo.value,
      enviarEmail: enviarEmail.value && !!props.fatura?.fornecedor?.email
    });
  } catch (error: any) {
    if (error.response?.data?.errors) {
      Object.assign(errors, error.response.data.errors);
    }
  } finally {
    enviando.value = false;
  }
};

const formatarMoeda = (valor: number): string => {
  return new Intl.NumberFormat('pt-PT', {
    style: 'currency',
    currency: 'EUR',
  }).format(valor);
};

const formatarData = (data: string): string => {
  if (!data) return '';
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

// Configurar se deve enviar email por padrão
if (props.fatura && !props.fatura.fornecedor?.email) {
  enviarEmail.value = false;
}
</script>