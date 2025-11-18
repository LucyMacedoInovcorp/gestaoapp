<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Dados Básicos -->
      <div class="space-y-4">
        <h4 class="font-medium text-gray-900">Dados da Fatura</h4>
        
        <!-- Fornecedor -->
        <div class="space-y-2">
          <Label for="fornecedor_id">Fornecedor *</Label>
          <select 
            v-model="form.fornecedor_id" 
            class="w-full p-2 border rounded-md"
            required
          >
            <option value="0" disabled>Selecione o fornecedor</option>
            <option 
              v-for="fornecedor in fornecedores" 
              :key="fornecedor.id"
              :value="fornecedor.id"
            >
              {{ fornecedor.nome }}
            </option>
          </select>
          <p v-if="errors.fornecedor_id" class="text-sm text-red-600">{{ errors.fornecedor_id[0] }}</p>
        </div>

        <!-- Data da Fatura -->
        <div class="space-y-2">
          <Label for="data_fatura">Data da Fatura *</Label>
          <Input
            id="data_fatura"
            v-model="form.data_fatura"
            type="date"
            required
            class="w-full"
          />
          <p v-if="errors.data_fatura" class="text-sm text-red-600">{{ errors.data_fatura[0] }}</p>
        </div>

        <!-- Data de Vencimento -->
        <div class="space-y-2">
          <Label for="data_vencimento">Data de Vencimento *</Label>
          <Input
            id="data_vencimento"
            v-model="form.data_vencimento"
            type="date"
            required
            class="w-full"
          />
          <p v-if="errors.data_vencimento" class="text-sm text-red-600">{{ errors.data_vencimento[0] }}</p>
        </div>

        <!-- Valor Total -->
        <div class="space-y-2">
          <Label for="valor_total">Valor Total (€) *</Label>
          <Input
            id="valor_total"
            v-model="form.valor_total"
            type="number"
            step="0.01"
            min="0.01"
            required
            class="w-full"
            placeholder="0,00"
          />
          <p v-if="errors.valor_total" class="text-sm text-red-600">{{ errors.valor_total[0] }}</p>
        </div>

        <!-- Estado -->
        <div class="space-y-2">
          <Label for="estado">Estado</Label>
          <select 
            v-model="form.estado" 
            class="w-full p-2 border rounded-md"
          >
            <option value="">Selecione o estado</option>
            <option value="pendente_pagamento">Pendente Pagamento</option>
            <option value="paga">Paga</option>
          </select>
          <p v-if="errors.estado" class="text-sm text-red-600">{{ errors.estado[0] }}</p>
        </div>
      </div>

      <!-- Informações Adicionais -->
      <div class="space-y-4">
        <h4 class="font-medium text-gray-900">Informações Adicionais</h4>
        
        <!-- Encomenda Relacionada -->
        <div class="space-y-2">
          <Label for="encomenda_fornecedor_id">Encomenda Relacionada</Label>
          <select 
            v-model="form.encomenda_fornecedor_id" 
            class="w-full p-2 border rounded-md"
          >
            <option value="">Selecione uma encomenda (opcional)</option>
            <option 
              v-for="encomenda in encomendasFornecedor" 
              :key="encomenda.id"
              :value="encomenda.id"
            >
              {{ encomenda.numero }} - {{ encomenda.fornecedor.nome }} ({{ formatarMoeda(encomenda.valor_total) }})
            </option>
          </select>
          <p v-if="errors.encomenda_fornecedor_id" class="text-sm text-red-600">{{ errors.encomenda_fornecedor_id[0] }}</p>
        </div>

        <!-- Upload de Documento -->
        <div class="space-y-2">
          <Label for="documento">Documento da Fatura</Label>
          <div class="flex items-center gap-2">
            <input
              id="documento"
              ref="documentoInput"
              type="file"
              accept=".pdf,.jpg,.jpeg,.png"
              @change="handleDocumentoChange"
              class="hidden"
            />
            <button
              type="button"
              @click="documentoInput?.click()"
              class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
            >
              <Upload class="w-4 h-4" />
              {{ form.documento ? 'Alterar Documento' : 'Selecionar Documento' }}
            </button>
            <span v-if="form.documento" class="text-sm text-gray-600">
              {{ form.documento.name }}
            </span>
            <span v-else-if="fatura?.documento_nome" class="text-sm text-gray-600">
              {{ fatura.documento_nome }}
            </span>
          </div>
          <p class="text-xs text-gray-500">Formatos aceites: PDF, JPG, PNG (máx. 10MB)</p>
          <p v-if="errors.documento" class="text-sm text-red-600">{{ errors.documento[0] }}</p>
        </div>

        <!-- Upload de Comprovativo (apenas para edição) -->
        <div v-if="fatura" class="space-y-2">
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
            <button
              type="button"
              @click="comprovantivoInput?.click()"
              class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
            >
              <Receipt class="w-4 h-4" />
              {{ form.comprovativo ? 'Alterar Comprovativo' : 'Selecionar Comprovativo' }}
            </button>
            <span v-if="form.comprovativo" class="text-sm text-gray-600">
              {{ form.comprovativo.name }}
            </span>
            <span v-else-if="fatura?.comprovativo_nome" class="text-sm text-gray-600">
              {{ fatura.comprovativo_nome }}
            </span>
          </div>
          <p class="text-xs text-gray-500">Formatos aceites: PDF, JPG, PNG (máx. 10MB)</p>
          <p v-if="errors.comprovativo" class="text-sm text-red-600">{{ errors.comprovativo[0] }}</p>
        </div>

        <!-- Observações -->
        <div class="space-y-2">
          <Label for="observacoes">Observações</Label>
          <Textarea
            id="observacoes"
            v-model="form.observacoes"
            placeholder="Observações sobre a fatura..."
            rows="4"
            class="resize-none"
          />
          <p v-if="errors.observacoes" class="text-sm text-red-600">{{ errors.observacoes[0] }}</p>
        </div>
      </div>
    </div>

    <!-- Preview do Valor -->
    <div v-if="form.valor_total" class="bg-gray-50 p-4 rounded-lg">
      <div class="flex justify-between items-center">
        <span class="font-medium">Valor Total:</span>
        <span class="text-lg font-bold text-green-600">
          {{ formatarMoeda(typeof form.valor_total === 'string' ? parseFloat(form.valor_total) || 0 : form.valor_total) }}
        </span>
      </div>
    </div>

    <!-- Botões de Ação -->
    <div class="flex justify-end gap-3 pt-6 border-t">
      <button 
        type="button" 
        @click="$emit('cancel')"
        class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50"
      >
        Cancelar
      </button>
      <button 
        type="submit" 
        :disabled="enviando"
        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
      >
        <Loader2 v-if="enviando" class="w-4 h-4 mr-2 animate-spin" />
        {{ fatura ? 'Atualizar Fatura' : 'Criar Fatura' }}
      </button>
    </div>
  </form>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, watch } from 'vue';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
// import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Upload, Receipt, Loader2 } from 'lucide-vue-next';
import type { 
  FaturaFornecedor, 
  FaturaFornecedorForm, 
  FornecedorSelect,
  EncomendaFornecedorSelect
} from '@/types/faturaFornecedor';

interface Props {
  fatura?: FaturaFornecedor | null;
  fornecedores: FornecedorSelect[];
  encomendasFornecedor: EncomendaFornecedorSelect[];
}

interface Emits {
  (e: 'submit', dados: FaturaFornecedorForm): void;
  (e: 'cancel'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

console.log('=== FaturaFornecedorForm Setup ===');
console.log('Props recebidas:', props);
console.log('Fatura:', props.fatura);
console.log('Fornecedores:', props.fornecedores);
console.log('Encomendas:', props.encomendasFornecedor);

// Debug adicional para a fatura
if (props.fatura) {
  console.log('=== FATURA DETALHES ===');
  console.log('ID:', props.fatura.id);
  console.log('Data fatura:', props.fatura.data_fatura);
  console.log('Data vencimento:', props.fatura.data_vencimento);
  console.log('Fornecedor ID:', props.fatura.fornecedor_id);
  console.log('Valor total:', props.fatura.valor_total);
}

// Estado do formulário
const enviando = ref(false);
const preenchendoFormulario = ref(false);
const errors = reactive<Record<string, string[]>>({});

const form = reactive<FaturaFornecedorForm>({
  data_fatura: '',
  data_vencimento: '',
  fornecedor_id: 0,
  encomenda_fornecedor_id: undefined,
  valor_total: 0,
  estado: 'pendente_pagamento',
  observacoes: '',
  documento: undefined,
  comprovativo: undefined,
});

// Refs para os inputs de arquivo
const documentoInput = ref<HTMLInputElement>();
const comprovantivoInput = ref<HTMLInputElement>();

// Log quando os selects mudarem
watch(() => form.fornecedor_id, (newValue) => {
  console.log('Fornecedor mudou para:', newValue);
});

watch(() => form.encomenda_fornecedor_id, (newValue) => {
  console.log('Encomenda mudou para:', newValue);
});

// Funções de upload
const handleDocumentoChange = (event: Event) => {
  const input = event.target as HTMLInputElement;
  const file = input.files?.[0];
  if (file) {
    form.documento = file;
  }
};

const handleComprovantivoChange = (event: Event) => {
  const input = event.target as HTMLInputElement;
  const file = input.files?.[0];
  if (file) {
    form.comprovativo = file;
  }
};

const handleSubmit = async () => {
  try {
    enviando.value = true;
    Object.keys(errors).forEach(key => delete errors[key]);
    
    emit('submit', { ...form });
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

const preencherFormulario = () => {
  console.log('*** PREENCHER FORMULARIO CHAMADA ***');
  console.log('Props fatura existe?', !!props.fatura);
  
  preenchendoFormulario.value = true;
  
  if (props.fatura) {
    console.log('=== EDITANDO FATURA ===');
    console.log('Dados da fatura:', JSON.stringify(props.fatura, null, 2));
    
    // Preencher com os dados da fatura - converter datas para formato correto
    const dataFaturaFormatada = props.fatura.data_fatura ? props.fatura.data_fatura.split('T')[0] : '';
    const dataVencimentoFormatada = props.fatura.data_vencimento ? props.fatura.data_vencimento.split('T')[0] : '';
    
    console.log('Convertendo datas:');
    console.log('Original data_fatura:', props.fatura.data_fatura);
    console.log('Formatada data_fatura:', dataFaturaFormatada);
    console.log('Original data_vencimento:', props.fatura.data_vencimento);
    console.log('Formatada data_vencimento:', dataVencimentoFormatada);
    
    form.data_fatura = dataFaturaFormatada;
    form.data_vencimento = dataVencimentoFormatada;
    form.fornecedor_id = props.fatura.fornecedor_id;
    form.encomenda_fornecedor_id = props.fatura.encomenda_fornecedor_id || undefined;
    form.valor_total = props.fatura.valor_total;
    form.estado = props.fatura.estado;
    form.observacoes = props.fatura.observacoes || '';
    form.documento = undefined;
    form.comprovativo = undefined;
    
    console.log('=== FORM PREENCHIDO ===');
    console.log('form.fornecedor_id:', form.fornecedor_id);
    console.log('form.encomenda_fornecedor_id:', form.encomenda_fornecedor_id);
    console.log('Form completo:', JSON.stringify(form, null, 2));
  } else {
    console.log('=== NOVA FATURA ===');
    // Limpar formulário para nova fatura
    Object.assign(form, {
      data_fatura: new Date().toISOString().split('T')[0],
      data_vencimento: '',
      fornecedor_id: 0,
      encomenda_fornecedor_id: undefined,
      valor_total: 0,
      estado: 'pendente_pagamento',
      observacoes: '',
      documento: undefined,
      comprovativo: undefined,
    });
  }
  
  // Aguardar um tick para terminar o preenchimento
  setTimeout(() => {
    preenchendoFormulario.value = false;
  }, 0);
};

// Calcular data de vencimento automaticamente (30 dias após a data da fatura)
watch(() => form.data_fatura, (novaData) => {
  // Só calcular automaticamente para novas faturas, se não estamos preenchendo o form e o campo estava vazio
  if (novaData && !props.fatura && !preenchendoFormulario.value && (!form.data_vencimento || form.data_vencimento === '')) {
    console.log('Auto-calculando data de vencimento para nova fatura');
    const dataFatura = new Date(novaData);
    const dataVencimento = new Date(dataFatura);
    dataVencimento.setDate(dataVencimento.getDate() + 30);
    form.data_vencimento = dataVencimento.toISOString().split('T')[0];
  }
});

onMounted(() => {
  preencherFormulario();
});

// Watch para mudanças na prop fatura
watch(() => props.fatura, (novaFatura, faturaAnterior) => {
  console.log('=== WATCH PROP FATURA ===');
  console.log('Fatura anterior:', faturaAnterior);
  console.log('Nova fatura:', novaFatura);
  console.log('Props completas:', props);
  preencherFormulario();
}, { deep: true, immediate: true });
</script>