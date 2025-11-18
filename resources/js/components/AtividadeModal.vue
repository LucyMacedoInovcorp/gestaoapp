<template>
  <Dialog :open="open" @update:open="$emit('close')">
    <DialogContent class="sm:max-w-[700px] max-h-[90vh] overflow-y-auto">
      <DialogHeader>
        <DialogTitle>
          {{ atividade ? 'Editar Atividade' : 'Nova Atividade' }}
        </DialogTitle>
      </DialogHeader>

      <form @submit.prevent="salvar" class="space-y-6">
        <!-- Data e Hora -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <Label for="data" class="text-sm font-medium">Data *</Label>
            <Input
              id="data"
              type="date"
              v-model="form.data"
              required
              class="mt-1"
            />
            <span v-if="errors.data" class="text-sm text-red-600">{{ errors.data[0] }}</span>
          </div>

          <div>
            <Label for="hora" class="text-sm font-medium">Hora *</Label>
            <Input
              id="hora"
              type="time"
              v-model="form.hora"
              required
              class="mt-1"
            />
            <span v-if="errors.hora" class="text-sm text-red-600">{{ errors.hora[0] }}</span>
          </div>

          <div>
            <Label for="duracao" class="text-sm font-medium">Duração (minutos) *</Label>
            <Input
              id="duracao"
              type="number"
              min="15"
              step="15"
              v-model.number="form.duracao"
              required
              placeholder="60"
              class="mt-1"
            />
            <span v-if="errors.duracao" class="text-sm text-red-600">{{ errors.duracao[0] }}</span>
          </div>
        </div>

        <!-- Descrição -->
        <div>
          <Label for="descricao" class="text-sm font-medium">Descrição *</Label>
          <textarea
            id="descricao"
            v-model="form.descricao"
            required
            rows="3"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm placeholder-gray-400 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
            placeholder="Descreva a atividade..."
          ></textarea>
          <span v-if="errors.descricao" class="text-sm text-red-600">{{ errors.descricao[0] }}</span>
        </div>

        <!-- Seleções -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <Label for="tipo" class="text-sm font-medium">Tipo *</Label>
            <select 
              :value="form.calendario_tipo_id" 
              required
              class="mt-1 h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
              @change="(e) => { console.log('🎯 Tipo selecionado:', (e.target as HTMLSelectElement).value); form.calendario_tipo_id = Number((e.target as HTMLSelectElement).value); }"
            >
              <option value="0">Selecione um tipo</option>
              <option 
                v-for="tipo in opcoes.tipos" 
                :key="`tipo-${tipo.id}`"
                :value="tipo.id"
              >
                {{ tipo.nome }}
              </option>
            </select>
            <span v-if="errors.calendario_tipo_id" class="text-sm text-red-600">{{ errors.calendario_tipo_id[0] }}</span>
          </div>

          <div>
            <Label for="acao" class="text-sm font-medium">Ação *</Label>
            <select 
              :value="form.calendario_acao_id" 
              required
              class="mt-1 h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
              @change="(e) => { console.log('⚡ Ação selecionada:', (e.target as HTMLSelectElement).value); form.calendario_acao_id = Number((e.target as HTMLSelectElement).value); }"
            >
              <option value="0">Selecione uma ação</option>
              <option 
                v-for="acao in opcoes.acoes" 
                :key="`acao-${acao.id}`"
                :value="acao.id"
              >
                {{ acao.nome }}
              </option>
            </select>
            <span v-if="errors.calendario_acao_id" class="text-sm text-red-600">{{ errors.calendario_acao_id[0] }}</span>
          </div>
        </div>

        <!-- Entidade e Estado -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <Label for="entidade" class="text-sm font-medium">Entidade</Label>
            <select 
              :value="form.entidade_id || 'nenhuma'"
              class="mt-1 h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
              @change="(e) => { console.log('🏢 Entidade selecionada:', (e.target as HTMLSelectElement).value); form.entidade_id = (e.target as HTMLSelectElement).value === 'nenhuma' ? undefined : Number((e.target as HTMLSelectElement).value); }"
            >
              <option value="nenhuma">Nenhuma</option>
              <option 
                v-for="entidade in opcoes.entidades" 
                :key="`ent-${entidade.id}`"
                :value="entidade.id"
              >
                {{ entidade.nome }}
              </option>
            </select>
            <span v-if="errors.entidade_id" class="text-sm text-red-600">{{ errors.entidade_id[0] }}</span>
          </div>

          <div>
            <Label for="estado" class="text-sm font-medium">Estado *</Label>
            <select 
              :value="form.estado" 
              required
              class="mt-1 h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
              @change="(e) => { console.log('📊 Estado selecionado:', (e.target as HTMLSelectElement).value); form.estado = (e.target as HTMLSelectElement).value; }"
            >
              <option value="">Selecione o estado</option>
              <option 
                v-for="estado in opcoes.estados" 
                :key="`est-${estado.value}`"
                :value="estado.value"
              >
                {{ estado.label }}
              </option>
            </select>
            <span v-if="errors.estado" class="text-sm text-red-600">{{ errors.estado[0] }}</span>
          </div>
        </div>

        <!-- Utilizador (se admin) -->
        <div v-if="podeAlterarUtilizador">
          <Label for="utilizador" class="text-sm font-medium">Utilizador *</Label>
          <select 
            :value="form.utilizador_id" 
            required
            class="mt-1 h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
            @change="(e) => { console.log('👤 Utilizador selecionado:', (e.target as HTMLSelectElement).value); form.utilizador_id = Number((e.target as HTMLSelectElement).value); }"
          >
            <option value="0">Selecione o utilizador</option>
            <option 
              v-for="user in opcoes.utilizadores" 
              :key="`usr-${user.id}`"
              :value="user.id"
            >
              {{ user.name }}
            </option>
          </select>
          <span v-if="errors.utilizador_id" class="text-sm text-red-600">{{ errors.utilizador_id[0] }}</span>
        </div>

        <!-- Opções adicionais -->
        <div class="space-y-3">
          <div class="flex items-center space-x-2">
            <input
              id="partilha"
              type="checkbox"
              v-model="form.partilha"
              class="rounded border-gray-300"
            />
            <Label for="partilha" class="text-sm">Atividade partilhada</Label>
          </div>
        </div>

        <!-- Conhecimento -->
        <div>
          <Label for="conhecimento" class="text-sm font-medium">Conhecimento</Label>
          <textarea
            id="conhecimento"
            v-model="form.conhecimento"
            rows="3"
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-sm placeholder-gray-400 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
            placeholder="Conhecimento adquirido ou aplicado..."
          ></textarea>
          <span v-if="errors.conhecimento" class="text-sm text-red-600">{{ errors.conhecimento[0] }}</span>
        </div>

        <!-- Botões -->
        <div class="flex justify-end gap-3 pt-4 border-t">
          <Button type="button" variant="outline" @click="$emit('close')">
            Cancelar
          </Button>
          <Button type="submit" :disabled="salvando" class="flex items-center gap-2">
            <div v-if="salvando" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
            {{ atividade ? 'Atualizar' : 'Criar' }} Atividade
          </Button>
        </div>
      </form>
    </DialogContent>
  </Dialog>
</template>

<script setup lang="ts">
import { ref, reactive, watch, computed } from 'vue';
import type { 
  AtividadeCalendario, 
  CalendarioOpcoes, 
  AtividadeFormData 
} from '@/types/calendario';

// Componentes
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/components/ui/dialog';

interface Props {
  open: boolean;
  atividade: AtividadeCalendario | null;
  opcoes: CalendarioOpcoes;
}

interface Emits {
  (e: 'close'): void;
  (e: 'save', dados: AtividadeFormData): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

// Estado do formulário
const salvando = ref(false);
const errors = ref<Record<string, string[]>>({});

// Dados do formulário
const form = reactive({
  data: '',
  hora: '',
  duracao: 60,
  descricao: '',
  conhecimento: '',
  entidade_id: undefined as number | undefined | string,
  calendario_tipo_id: 0,
  calendario_acao_id: 0,
  estado: 'agendado',
  utilizador_id: 0,
  partilha: false,
});

// Computed
const podeAlterarUtilizador = computed(() => {
  // Implementar lógica de permissões - por agora permite sempre
  return true;
});

/**
 * Limpar formulário
 */
const limparFormulario = () => {
  form.data = '';
  form.hora = '';
  form.duracao = 60;
  form.descricao = '';
  form.conhecimento = '';
  form.entidade_id = undefined;
  form.calendario_tipo_id = 0;
  form.calendario_acao_id = 0;
  form.estado = 'agendado';
  form.utilizador_id = 0;
  form.partilha = false;
  errors.value = {};
};

/**
 * Preencher formulário com dados da atividade
 */
const preencherFormulario = (atividade: AtividadeCalendario) => {
  console.log('🔧 Preenchendo formulário com dados:', atividade);
  
  // Formatar data corretamente (remover parte da hora se existir)
  form.data = atividade.data.split('T')[0];
  // Formatar hora corretamente (apenas HH:mm)
  form.hora = atividade.hora.substring(0, 5);
  form.duracao = Number(atividade.duracao);
  form.descricao = atividade.descricao;
  form.conhecimento = atividade.conhecimento || '';
  form.entidade_id = atividade.entidade_id;
  form.calendario_tipo_id = Number(atividade.calendario_tipo_id);
  form.calendario_acao_id = Number(atividade.calendario_acao_id);
  form.estado = atividade.estado;
  form.utilizador_id = Number(atividade.utilizador_id);
  form.partilha = Boolean(atividade.partilha);
  
  console.log('✅ Formulário preenchido:', {
    calendario_tipo_id: form.calendario_tipo_id,
    calendario_acao_id: form.calendario_acao_id,
    utilizador_id: form.utilizador_id,
    entidade_id: form.entidade_id,
    estado: form.estado
  });
};

/**
 * Salvar atividade
 */
const salvar = async () => {
  try {
    salvando.value = true;
    errors.value = {};

    console.log('🔍 Dados do formulário antes da validação:', {
      data: form.data,
      hora: form.hora,
      descricao: form.descricao,
      tipo: form.calendario_tipo_id,
      acao: form.calendario_acao_id,
      utilizador: form.utilizador_id,
      estado: form.estado
    });

    // Validação básica
    if (!form.data || !form.hora || !form.descricao || form.calendario_tipo_id <= 0 || form.calendario_acao_id <= 0) {
      console.log('❌ Validação falhou:', { 
        data: form.data, 
        hora: form.hora, 
        descricao: form.descricao,
        tipo: form.calendario_tipo_id,
        acao: form.calendario_acao_id
      });
      errors.value.geral = ['Por favor, preencha todos os campos obrigatórios'];
      return;
    }

    console.log('✅ Validação passou, emitindo evento save...');

    // Preparar dados
    const dados: AtividadeFormData = {
      data: form.data,
      hora: form.hora,
      duracao: form.duracao,
      descricao: form.descricao,
      conhecimento: form.conhecimento,
      entidade_id: typeof form.entidade_id === 'string' ? 
        (form.entidade_id === '' || form.entidade_id === 'nenhuma' ? undefined : Number(form.entidade_id)) : 
        form.entidade_id,
      calendario_tipo_id: form.calendario_tipo_id,
      calendario_acao_id: form.calendario_acao_id,
      estado: form.estado,
      utilizador_id: form.utilizador_id,
      partilha: form.partilha,
    };

    console.log('📤 Dados preparados para envio:', dados);
    emit('save', dados);
  } catch (error: any) {
    console.error('❌ Erro no formulário:', error);
    
    if (error.response?.status === 422 && error.response?.data?.errors) {
      errors.value = error.response.data.errors;
    } else {
      errors.value.geral = ['Erro interno. Tente novamente.'];
    }
  } finally {
    salvando.value = false;
  }
};

/**
 * Definir data e hora padrão (agora + 1 hora)
 */
const definirDataHoraPadrao = () => {
  const agora = new Date();
  agora.setHours(agora.getHours() + 1);
  agora.setMinutes(0, 0, 0);
  
  form.data = agora.toISOString().split('T')[0];
  form.hora = agora.toTimeString().substring(0, 5);
};

// Watchers
watch(() => props.open, (open) => {
  if (open) {
    if (props.atividade) {
      preencherFormulario(props.atividade);
    } else {
      limparFormulario();
      definirDataHoraPadrao();
      
      // Se existe apenas um utilizador nas opções, selecionar automaticamente
      if (props.opcoes.utilizadores.length === 1) {
        form.utilizador_id = props.opcoes.utilizadores[0].id || 0;
      }
    }
  }
});

watch(() => props.atividade, (atividade) => {
  if (atividade && props.open) {
    preencherFormulario(atividade);
  }
});
</script>

<style scoped>
/* Estilos específicos do modal */
.dialog-content {
  max-height: 90vh;
  overflow-y: auto;
}

/* Melhorar aparência dos selects */
.select-item-with-color {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.color-indicator {
  width: 12px;
  height: 12px;
  border-radius: 50%;
}

/* Estilos para textareas */
textarea:focus {
  border-color: #1f2937;
  outline: none;
  box-shadow: 0 0 0 1px #1f2937;
}

/* Animação de loading */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}
</style>