<template>
  <div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-3xl font-bold tracking-tight">Calendário</h1>
        <p class="text-gray-600">Gerencie suas atividades e compromissos</p>
      </div>
      <div class="flex gap-2">
        <Button @click="abrirModalNovaAtividade" class="flex items-center gap-2">
          <Plus class="h-4 w-4" />
          Nova Atividade
        </Button>
        <Button @click="atualizarCalendario" variant="outline" :disabled="carregando" class="flex items-center gap-2">
          <RefreshCw :class="['h-4 w-4', carregando && 'animate-spin']" />
          Atualizar
        </Button>
      </div>
    </div>

    <!-- Filtros -->
    <Card>
      <CardHeader>
        <CardTitle class="flex items-center gap-2">
          <Filter class="h-5 w-5" />
          Filtros
        </CardTitle>
      </CardHeader>
      <CardContent>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <!-- Filtro por Utilizador -->
          <div>
            <Label for="filtro-utilizador">Utilizador</Label>
            <select 
              id="filtro-utilizador"
              :value="filtros.utilizador_id"
              @change="(e) => { console.log('🔍 Filtro utilizador:', (e.target as HTMLSelectElement).value); filtros.utilizador_id = (e.target as HTMLSelectElement).value; aplicarFiltros(); }"
              class="mt-1 h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
            >
              <option value="todos">Todos os utilizadores</option>
              <option 
                v-for="user in opcoes.utilizadores" 
                :key="`user-${user.id}`"
                :value="user.id?.toString() || ''"
              >
                {{ user.name }}
              </option>
            </select>
          </div>

          <!-- Filtro por Entidade -->
          <div>
            <Label for="filtro-entidade">Entidade</Label>
            <select 
              id="filtro-entidade"
              :value="filtros.entidade_id"
              @change="(e) => { console.log('🏢 Filtro entidade:', (e.target as HTMLSelectElement).value); filtros.entidade_id = (e.target as HTMLSelectElement).value; aplicarFiltros(); }"
              class="mt-1 h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
            >
              <option value="todas">Todas as entidades</option>
              <option 
                v-for="entidade in opcoes.entidades" 
                :key="`entidade-${entidade.id}`"
                :value="entidade.id?.toString() || ''"
              >
                {{ entidade.nome }}
              </option>
            </select>
          </div>

          <!-- Filtro por Estado -->
          <div>
            <Label for="filtro-estado">Estado</Label>
            <select 
              id="filtro-estado"
              :value="filtros.estado"
              @change="(e) => { console.log('📊 Filtro estado:', (e.target as HTMLSelectElement).value); filtros.estado = (e.target as HTMLSelectElement).value; aplicarFiltros(); }"
              class="mt-1 h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
            >
              <option value="todos-estados">Todos os estados</option>
              <option 
                v-for="estado in opcoes.estados" 
                :key="`estado-${estado.value}`"
                :value="estado.value"
              >
                {{ estado.label }}
              </option>
            </select>
          </div>

          <!-- Atividades Partilhadas -->
          <div class="flex items-center space-x-2 mt-6">
            <input
              id="partilhadas"
              type="checkbox"
              v-model="filtros.partilhadas"
              @change="aplicarFiltros"
              class="rounded border-gray-300"
            />
            <Label for="partilhadas" class="text-sm">Incluir atividades partilhadas</Label>
          </div>
        </div>

        <div class="flex gap-2 mt-4">
          <Button @click="limparFiltros" variant="outline" size="sm">
            <RotateCcw class="h-4 w-4 mr-2" />
            Limpar Filtros
          </Button>
        </div>
      </CardContent>
    </Card>

    <!-- Calendário -->
    <Card>
      <CardContent class="p-0">
        <div v-if="carregando && eventos.length === 0" class="flex justify-center items-center py-12">
          <div class="flex items-center gap-2">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900"></div>
            <span class="text-lg">A carregar calendário...</span>
          </div>
        </div>

        <div v-else class="p-4">
          <FullCalendar
            ref="calendar"
            :options="calendarOptions"
          />
        </div>
      </CardContent>
    </Card>

    <!-- Modal Nova/Editar Atividade -->
    <AtividadeModal
      :open="modalAtividadeAberto"
      :atividade="atividadeSelecionada"
      :opcoes="opcoes"
      @close="fecharModalAtividade"
      @save="salvarAtividade"
    />

    <!-- Modal Detalhes da Atividade -->
    <Dialog :open="modalDetalhesAberto" @update:open="fecharModalDetalhes">
      <DialogContent class="sm:max-w-[500px]">
        <DialogHeader>
          <DialogTitle>Detalhes da Atividade</DialogTitle>
        </DialogHeader>
        
        <div v-if="atividadeDetalhes" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <Label class="text-sm font-medium">Data/Hora</Label>
              <p class="text-sm text-gray-600">
                {{ formatarDataHora(atividadeDetalhes.start) }}
              </p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Duração</Label>
              <p class="text-sm text-gray-600">
                {{ calendarioUtils.formatarDuracao(atividadeDetalhes.extendedProps?.duracao || 0) }}
              </p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Utilizador</Label>
              <p class="text-sm text-gray-600">{{ atividadeDetalhes.extendedProps?.utilizador }}</p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Estado</Label>
              <Badge :style="{ backgroundColor: calendarioUtils.getCorEstado(atividadeDetalhes.extendedProps?.estado || '') }">
                {{ calendarioUtils.getLabelEstado(atividadeDetalhes.extendedProps?.estado || '') }}
              </Badge>
            </div>
            
            <div v-if="atividadeDetalhes.extendedProps?.entidade">
              <Label class="text-sm font-medium">Entidade</Label>
              <p class="text-sm text-gray-600">{{ atividadeDetalhes.extendedProps.entidade }}</p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Tipo</Label>
              <p class="text-sm text-gray-600">{{ atividadeDetalhes.extendedProps?.tipo }}</p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Ação</Label>
              <p class="text-sm text-gray-600">{{ atividadeDetalhes.extendedProps?.acao }}</p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Partilhada</Label>
              <Badge variant="outline">
                {{ atividadeDetalhes.extendedProps?.partilha ? 'Sim' : 'Não' }}
              </Badge>
            </div>
          </div>
          
          <div>
            <Label class="text-sm font-medium">Descrição</Label>
            <p class="text-sm text-gray-600 mt-1">{{ atividadeDetalhes.title }}</p>
          </div>
          
          <div v-if="atividadeDetalhes.extendedProps?.conhecimento">
            <Label class="text-sm font-medium">Conhecimento</Label>
            <p class="text-sm text-gray-600 mt-1">{{ atividadeDetalhes.extendedProps.conhecimento }}</p>
          </div>
        </div>

        <div class="flex justify-end gap-2 mt-6">
          <Button @click="editarAtividade" variant="outline">
            <Edit class="h-4 w-4 mr-2" />
            Editar
          </Button>
          <Button @click="eliminarAtividade" variant="destructive">
            <Trash2 class="h-4 w-4 mr-2" />
            Eliminar
          </Button>
        </div>
      </DialogContent>
    </Dialog>

    <!-- Notificações -->
    <div v-if="mensagem" class="fixed bottom-4 right-4 z-50">
      <div :class="[
        'p-4 rounded-lg shadow-lg max-w-md',
        mensagem.tipo === 'sucesso' ? 'bg-green-50 border border-green-200 text-green-800' :
        mensagem.tipo === 'erro' ? 'bg-red-50 border border-red-200 text-red-800' :
        'bg-blue-50 border border-blue-200 text-blue-800'
      ]">
        <div class="flex items-center gap-2">
          <CheckCircle v-if="mensagem.tipo === 'sucesso'" class="h-5 w-5" />
          <XCircle v-else-if="mensagem.tipo === 'erro'" class="h-5 w-5" />
          <Info v-else class="h-5 w-5" />
          <span>{{ mensagem.texto }}</span>
          <Button @click="mensagem = null" variant="ghost" size="sm" class="ml-auto">
            <X class="h-4 w-4" />
          </Button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, computed } from 'vue';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import listPlugin from '@fullcalendar/list';
import ptLocale from '@fullcalendar/core/locales/pt';

import { calendarioService, calendarioUtils } from '@/services/calendarioService';
import type { 
  CalendarioEvento, 
  CalendarioFiltros, 
  CalendarioOpcoes,
  AtividadeCalendario,
  AtividadeFormData
} from '@/types/calendario';

// Componentes
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/components/ui/dialog';

// Ícones
import { 
  Plus, RefreshCw, Filter, RotateCcw, CheckCircle, XCircle, 
  Info, X, Edit, Trash2
} from 'lucide-vue-next';

import AtividadeModal from '@/components/AtividadeModal.vue';

// Estado reativo
const carregando = ref(false);
const modalAtividadeAberto = ref(false);
const modalDetalhesAberto = ref(false);
const atividadeSelecionada = ref<AtividadeCalendario | null>(null);
const atividadeDetalhes = ref<CalendarioEvento | null>(null);

const calendar = ref();
const eventos = ref<CalendarioEvento[]>([]);

const opcoes = ref<CalendarioOpcoes>({
  tipos: [],
  acoes: [],
  entidades: [],
  utilizadores: [],
  estados: []
});

const filtros = reactive<CalendarioFiltros>({
  utilizador_id: 'todos',
  entidade_id: 'todas',
  estado: 'todos-estados',
  partilhadas: false,
});

const mensagem = ref<{
  tipo: 'sucesso' | 'erro' | 'info';
  texto: string;
} | null>(null);

/**
 * Configurações do FullCalendar
 */
const calendarOptions = computed(() => ({
  plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin, listPlugin],
  headerToolbar: {
    left: 'prev,next today',
    center: 'title',
    right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
  },
  locale: ptLocale,
  initialView: 'dayGridMonth',
  navLinks: true,
  selectable: true,
  selectMirror: true,
  editable: true,
  dayMaxEvents: true,
  weekends: true,
  height: 'auto',
  eventDisplay: 'block',
  displayEventTime: true,
  allDaySlot: false,
  slotMinTime: '07:00:00',
  slotMaxTime: '22:00:00',
  slotDuration: '00:30:00',
  
  // Eventos
  events: eventos.value.map(evento => ({
    ...evento,
    id: evento.id.toString()
  })),
  
  // Callbacks
  select: handleDateSelect,
  eventClick: handleEventClick,
  eventDrop: handleEventDrop,
  eventResize: handleEventResize,
  datesSet: handleDatesSet,
}));

/**
 * Carregar opções auxiliares
 */
const carregarOpcoes = async () => {
  try {
    opcoes.value = await calendarioService.getOpcoes();
  } catch (error) {
    console.error('Erro ao carregar opções:', error);
    mostrarMensagem('erro', 'Erro ao carregar opções do calendário');
  }
};

/**
 * Carregar eventos do calendário
 */
const carregarEventos = async () => {
  try {
    console.log('🔄 Carregando eventos do calendário...');
    carregando.value = true;
    
    // Obter período visível do calendário
    const calendarApi = calendar.value?.getApi();
    if (calendarApi) {
      const view = calendarApi.view;
      filtros.start = view.activeStart.toISOString().split('T')[0];
      filtros.end = view.activeEnd.toISOString().split('T')[0];
      console.log('📅 Período do calendário:', { start: filtros.start, end: filtros.end });
    }
    
    // Preparar filtros para API (converter valores especiais para undefined)
    console.log('🔧 Filtros originais:', filtros);
    
    const filtrosAPI = {
      ...filtros,
      utilizador_id: typeof filtros.utilizador_id === 'string' && 
                    ['todos', 'undefined'].includes(filtros.utilizador_id) ? 
                    undefined : filtros.utilizador_id,
      entidade_id: typeof filtros.entidade_id === 'string' && 
                   ['todas', 'undefined'].includes(filtros.entidade_id) ? 
                   undefined : filtros.entidade_id,
      estado: filtros.estado === 'todos-estados' ? '' : filtros.estado,
    };
    
    console.log('📡 Filtros enviados para API:', filtrosAPI);
    
    eventos.value = await calendarioService.getAtividades(filtrosAPI);
    console.log('📊 Eventos carregados:', eventos.value?.length || 0);
    
    // Atualizar eventos no calendário
    if (calendarApi) {
      calendarApi.removeAllEvents();
      calendarApi.addEventSource(eventos.value);
    }
    
  } catch (error) {
    console.error('Erro ao carregar eventos:', error);
    mostrarMensagem('erro', 'Erro ao carregar atividades');
  } finally {
    carregando.value = false;
  }
};

/**
 * Aplicar filtros
 */
const aplicarFiltros = () => {
  carregarEventos();
};

/**
 * Limpar filtros
 */
const limparFiltros = () => {
  filtros.utilizador_id = 'todos';
  filtros.entidade_id = 'todas';
  filtros.estado = 'todos-estados';
  filtros.partilhadas = false;
  aplicarFiltros();
};

/**
 * Atualizar calendário
 */
const atualizarCalendario = () => {
  carregarEventos();
};

/**
 * Callbacks do FullCalendar
 */
function handleDateSelect(selectInfo: any) {
  const data = selectInfo.startStr.split('T')[0];
  
  abrirModalNovaAtividade(data);
}

function handleEventClick(clickInfo: any) {
  atividadeDetalhes.value = clickInfo.event;
  modalDetalhesAberto.value = true;
}

async function handleEventDrop(dropInfo: any) {
  const evento = dropInfo.event;
  const novaData = evento.startStr.split('T')[0];
  const novaHora = evento.startStr.includes('T') 
    ? evento.startStr.split('T')[1].substring(0, 5)
    : '09:00';
  
  try {
    await calendarioService.moverAtividade(evento.id, {
      data: novaData,
      hora: novaHora
    });
    mostrarMensagem('sucesso', 'Atividade movida com sucesso');
  } catch (error) {
    console.error('Erro ao mover atividade:', error);
    mostrarMensagem('erro', 'Erro ao mover atividade');
    dropInfo.revert();
  }
}

async function handleEventResize(resizeInfo: any) {
  // Implementar redimensionamento se necessário
  console.log('Event resized:', resizeInfo);
}

function handleDatesSet(dateInfo: any) {
  // Atualizar período quando a visualização do calendário mudar
  const start = dateInfo.startStr.split('T')[0];
  const end = dateInfo.endStr.split('T')[0];
  
  if (filtros.start !== start || filtros.end !== end) {
    filtros.start = start;
    filtros.end = end;
    carregarEventos();
  }
}

/**
 * Modals
 */
const abrirModalNovaAtividade = (data?: string) => {
  atividadeSelecionada.value = null;
  modalAtividadeAberto.value = true;
  
  // Se data fornecida, pré-preencher
  if (data) {
    // Implementar pré-preenchimento no modal
  }
};

const fecharModalAtividade = () => {
  modalAtividadeAberto.value = false;
  atividadeSelecionada.value = null;
};

const fecharModalDetalhes = () => {
  modalDetalhesAberto.value = false;
  atividadeDetalhes.value = null;
};

const editarAtividade = async () => {
  if (!atividadeDetalhes.value) return;
  
  try {
    const atividade = await calendarioService.getAtividade(Number(atividadeDetalhes.value.id));
    atividadeSelecionada.value = atividade;
    fecharModalDetalhes();
    modalAtividadeAberto.value = true;
  } catch (error) {
    console.error('Erro ao carregar atividade:', error);
    mostrarMensagem('erro', 'Erro ao carregar atividade');
  }
};

const eliminarAtividade = async () => {
  if (!atividadeDetalhes.value) return;
  
  if (!confirm('Tem certeza que deseja eliminar esta atividade?')) return;
  
  try {
    await calendarioService.eliminarAtividade(Number(atividadeDetalhes.value.id));
    mostrarMensagem('sucesso', 'Atividade eliminada com sucesso');
    fecharModalDetalhes();
    carregarEventos();
  } catch (error) {
    console.error('Erro ao eliminar atividade:', error);
    mostrarMensagem('erro', 'Erro ao eliminar atividade');
  }
};

const salvarAtividade = async (dados: AtividadeFormData) => {
  try {
    if (atividadeSelecionada.value) {
      // Atualizar
      await calendarioService.atualizarAtividade(atividadeSelecionada.value.id, dados);
      mostrarMensagem('sucesso', 'Atividade atualizada com sucesso');
    } else {
      // Criar
      await calendarioService.criarAtividade(dados);
      mostrarMensagem('sucesso', 'Atividade criada com sucesso');
    }
    
    fecharModalAtividade();
    carregarEventos();
  } catch (error: any) {
    console.error('❌ Erro ao salvar atividade:', error);
    
    if (error.response?.status === 422) {
      mostrarMensagem('erro', 'Verifique os dados introduzidos');
    } else {
      mostrarMensagem('erro', 'Erro ao salvar atividade');
    }
  }
};

/**
 * Utilitários
 */
const formatarDataHora = (dateStr: string): string => {
  const date = new Date(dateStr);
  return date.toLocaleString('pt-PT');
};

const mostrarMensagem = (tipo: 'sucesso' | 'erro' | 'info', texto: string) => {
  mensagem.value = { tipo, texto };
  setTimeout(() => {
    mensagem.value = null;
  }, 5000);
};

// Inicializar
onMounted(() => {
  carregarOpcoes();
  carregarEventos();
});
</script>

<style>
/* Estilos personalizados do FullCalendar */
.fc {
  font-family: inherit;
}

.fc-event {
  border-radius: 4px;
  border: none !important;
  cursor: pointer;
}

.fc-event:hover {
  opacity: 0.8;
}

.fc-toolbar-title {
  font-size: 1.5rem !important;
  font-weight: 600 !important;
}

.fc-button {
  background-color: #374151 !important;
  border-color: #374151 !important;
  color: white !important;
  border-radius: 6px !important;
  padding: 0.375rem 0.75rem !important;
  font-size: 0.875rem !important;
}

.fc-button:hover {
  background-color: #4b5563 !important;
  border-color: #4b5563 !important;
}

.fc-button-active {
  background-color: #1f2937 !important;
  border-color: #1f2937 !important;
}

.fc-daygrid-event {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.fc-timegrid-event {
  border-radius: 4px;
}
</style>