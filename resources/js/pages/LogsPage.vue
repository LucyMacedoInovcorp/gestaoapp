<template>
  <div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-3xl font-bold tracking-tight">Logs do Sistema</h1>
        <p class="text-gray-600">Visualize e monitore toda a atividade do sistema</p>
      </div>
      <div class="flex gap-2">
        <Button @click="exportarLogs" variant="outline" class="flex items-center gap-2">
          <Download class="h-4 w-4" />
          Exportar
        </Button>
        <Button @click="atualizarDados" :disabled="carregando" class="flex items-center gap-2">
          <RefreshCw :class="['h-4 w-4', carregando && 'animate-spin']" />
          Atualizar
        </Button>
      </div>
    </div>

    <!-- Estatísticas -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Total de Logs</CardTitle>
          <Activity class="h-4 w-4 text-blue-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold">{{ stats.total }}</div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Hoje</CardTitle>
          <Calendar class="h-4 w-4 text-green-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-green-600">{{ stats.hoje }}</div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Esta Semana</CardTitle>
          <Clock class="h-4 w-4 text-orange-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-orange-600">{{ stats.esta_semana }}</div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Este Mês</CardTitle>
          <BarChart3 class="h-4 w-4 text-purple-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-purple-600">{{ stats.este_mes }}</div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Utilizadores Ativos</CardTitle>
          <Users class="h-4 w-4 text-indigo-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-indigo-600">{{ stats.utilizadores_ativos }}</div>
        </CardContent>
      </Card>
    </div>

    <!-- Filtros -->
    <Card>
      <CardHeader>
        <CardTitle>Filtros</CardTitle>
      </CardHeader>
      <CardContent>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="space-y-2">
            <Label>Data Início</Label>
            <Input
              v-model="filtros.data_inicio"
              type="date"
              @change="aplicarFiltros"
            />
          </div>

          <div class="space-y-2">
            <Label>Data Fim</Label>
            <Input
              v-model="filtros.data_fim"
              type="date"
              @change="aplicarFiltros"
            />
          </div>

          <div class="space-y-2">
            <Label>Utilizador</Label>
            <Select v-model:value="filtros.utilizador_id" @update:value="aplicarFiltros">
              <SelectTrigger>
                <SelectValue placeholder="Todos os utilizadores" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="todos">Todos</SelectItem>
                <SelectItem 
                  v-for="user in filterOptions.utilizadores || []" 
                  :key="`user-${user.id}`"
                  :value="user.id?.toString() || 'user-unknown'"
                >
                  {{ user.name }} ({{ user.email }})
                </SelectItem>
              </SelectContent>
            </Select>
          </div>

          <div class="space-y-2">
            <Label>Menu</Label>
            <Select v-model:value="filtros.menu" @update:value="aplicarFiltros">
              <SelectTrigger>
                <SelectValue placeholder="Todos os menus" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="todos">Todos</SelectItem>
                <SelectItem 
                  v-for="menu in filterOptions.menus || []" 
                  :key="`menu-${menu.value}`"
                  :value="menu.value || 'menu-unknown'"
                >
                  {{ menu.label }}
                </SelectItem>
              </SelectContent>
            </Select>
          </div>

          <div class="space-y-2">
            <Label>Ação</Label>
            <Select v-model:value="filtros.acao" @update:value="aplicarFiltros">
              <SelectTrigger>
                <SelectValue placeholder="Todas as ações" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="todas">Todas</SelectItem>
                <SelectItem 
                  v-for="acao in filterOptions.acoes || []" 
                  :key="`acao-${acao.value}`"
                  :value="acao.value || 'acao-unknown'"
                >
                  {{ acao.label }}
                </SelectItem>
              </SelectContent>
            </Select>
          </div>

          <div class="space-y-2">
            <Label>IP</Label>
            <Input
              v-model="filtros.ip"
              placeholder="Filtrar por IP..."
              @input="pesquisarComDebounce"
            />
          </div>
        </div>
        
        <div class="flex gap-2 mt-4">
          <Button @click="limparFiltros" variant="outline">
            <RotateCcw class="h-4 w-4 mr-2" />
            Limpar Filtros
          </Button>
        </div>
      </CardContent>
    </Card>

    <!-- Tabela de Logs -->
    <Card>
      <CardHeader>
        <div class="flex justify-between items-center">
          <CardTitle>Logs de Atividade</CardTitle>
          <Badge variant="secondary">
            {{ paginacao.total }} registos
          </Badge>
        </div>
      </CardHeader>
      <CardContent>
        <div v-if="carregando" class="flex justify-center items-center py-8">
          <div class="flex items-center gap-2">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-gray-900"></div>
            <span>A carregar logs...</span>
          </div>
        </div>

        <div v-else>
          <Table>
            <TableHeader>
              <TableRow>
                <TableHead>Data</TableHead>
                <TableHead>Hora</TableHead>
                <TableHead>Utilizador</TableHead>
                <TableHead>Menu</TableHead>
                <TableHead>Ação</TableHead>
                <TableHead>Dispositivo</TableHead>
                <TableHead>IP</TableHead>
                <TableHead class="text-right">Ações</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow v-for="log in logs" :key="log.id">
                <!-- Data -->
                <TableCell class="font-medium">
                  {{ formatarData(log.data) }}
                </TableCell>

                <!-- Hora -->
                <TableCell>
                  {{ log.hora }}
                </TableCell>

                <!-- Utilizador -->
                <TableCell>
                  <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                      <User class="w-4 h-4 text-blue-600" />
                    </div>
                    <div>
                      <div class="font-medium">{{ log.utilizador }}</div>
                      <div v-if="log.utilizador_email" class="text-xs text-gray-500">
                        {{ log.utilizador_email }}
                      </div>
                    </div>
                  </div>
                </TableCell>

                <!-- Menu -->
                <TableCell>
                  <Badge variant="outline">
                    {{ log.menu }}
                  </Badge>
                </TableCell>

                <!-- Ação -->
                <TableCell>
                  <Badge :class="getAcaoBadgeClass(log.acao_raw)">
                    {{ log.acao }}
                  </Badge>
                </TableCell>

                <!-- Dispositivo -->
                <TableCell class="max-w-xs">
                  <div class="truncate" :title="log.dispositivo">
                    {{ getDispositivo(log.dispositivo) }}
                  </div>
                </TableCell>

                <!-- IP -->
                <TableCell>
                  <code class="bg-gray-100 px-2 py-1 rounded text-sm">
                    {{ log.ip }}
                  </code>
                </TableCell>

                <!-- Ações -->
                <TableCell class="text-right">
                  <Button
                    @click="verDetalhes(log)"
                    variant="ghost"
                    size="sm"
                    class="h-8 w-8 p-0"
                  >
                    <Eye class="h-4 w-4" />
                  </Button>
                </TableCell>
              </TableRow>

              <TableRow v-if="logs.length === 0">
                <TableCell colspan="8" class="text-center py-8 text-gray-500">
                  <div class="flex flex-col items-center gap-2">
                    <FileText class="w-8 h-8 text-gray-400" />
                    <p>Nenhum log encontrado com os filtros aplicados</p>
                  </div>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>

          <!-- Paginação -->
          <div v-if="paginacao.total > 0" class="flex justify-between items-center mt-4">
            <div class="text-sm text-gray-500">
              Mostrando {{ paginacao.from }} a {{ paginacao.to }} de {{ paginacao.total }} registos
            </div>
            <div class="flex gap-2">
              <Button
                @click="paginaAnterior"
                variant="outline"
                size="sm"
                :disabled="paginacao.current_page <= 1"
              >
                <ChevronLeft class="h-4 w-4" />
                Anterior
              </Button>
              <Button
                @click="proximaPagina"
                variant="outline"
                size="sm"
                :disabled="paginacao.current_page >= paginacao.last_page"
              >
                Próxima
                <ChevronRight class="h-4 w-4" />
              </Button>
            </div>
          </div>
        </div>
      </CardContent>
    </Card>

    <!-- Modal Detalhes -->
    <Dialog :open="modalDetalhesAberto" @update:open="fecharModalDetalhes">
      <DialogContent class="sm:max-w-[600px]">
        <DialogHeader>
          <DialogTitle>Detalhes do Log</DialogTitle>
        </DialogHeader>
        
        <div v-if="logSelecionado" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <Label class="text-sm font-medium">Data/Hora</Label>
              <p class="text-sm text-gray-600">{{ logSelecionado.data }} {{ logSelecionado.hora }}</p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Utilizador</Label>
              <p class="text-sm text-gray-600">{{ logSelecionado.utilizador }}</p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Menu</Label>
              <p class="text-sm text-gray-600">{{ logSelecionado.menu }}</p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Ação</Label>
              <p class="text-sm text-gray-600">{{ logSelecionado.acao }}</p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">IP</Label>
              <p class="text-sm text-gray-600">{{ logSelecionado.ip }}</p>
            </div>
            
            <div>
              <Label class="text-sm font-medium">Dispositivo</Label>
              <p class="text-sm text-gray-600" :title="logSelecionado.dispositivo">
                {{ getDispositivo(logSelecionado.dispositivo) }}
              </p>
            </div>
          </div>
          
          <div v-if="logSelecionado.properties && Object.keys(logSelecionado.properties).length > 0">
            <Label class="text-sm font-medium">Propriedades Adicionais</Label>
            <pre class="text-xs bg-gray-100 p-3 rounded mt-1 overflow-x-auto">{{ JSON.stringify(logSelecionado.properties, null, 2) }}</pre>
          </div>
        </div>
      </DialogContent>
    </Dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue';
import { logsService } from '@/services/logsService';
import type { ActivityLog, LogFilters, LogStats, LogFilterOptions } from '@/types/logs';

// Shadcn Components
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/components/ui/dialog';

// Ícones
import { 
  Activity, Calendar, Clock, BarChart3, Users, Download, RefreshCw, RotateCcw,
  Eye, User, FileText, ChevronLeft, ChevronRight
} from 'lucide-vue-next';

// Estado reativo
const carregando = ref(false);
const logs = ref<ActivityLog[]>([]);
const stats = ref<LogStats>({
  total: 0,
  hoje: 0,
  esta_semana: 0,
  este_mes: 0,
  utilizadores_ativos: 0,
  acoes_mais_comuns: [],
});

const filterOptions = ref<LogFilterOptions>({
  utilizadores: [],
  menus: [],
  acoes: [],
});

const paginacao = ref({
  current_page: 1,
  last_page: 1,
  per_page: 15,
  total: 0,
  from: 0,
  to: 0,
});

const filtros = reactive<LogFilters>({
  data_inicio: '',
  data_fim: '',
  utilizador_id: undefined,
  menu: '',
  acao: '',
  ip: '',
  page: 1,
  per_page: 15,
});

// Modals
const modalDetalhesAberto = ref(false);
const logSelecionado = ref<ActivityLog | null>(null);

// Debounce para pesquisa
let timeoutPesquisa: NodeJS.Timeout;

/**
 * Carregar dados da API
 */
const carregarDados = async () => {
  try {
    carregando.value = true;
    const [logsResponse, statsResponse] = await Promise.all([
      logsService.getLogs(filtros),
      logsService.getStats()
    ]);
    
    logs.value = logsResponse.data;
    stats.value = statsResponse;
    
    paginacao.value = {
      current_page: logsResponse.current_page,
      last_page: logsResponse.last_page,
      per_page: logsResponse.per_page,
      total: logsResponse.total,
      from: logsResponse.from,
      to: logsResponse.to,
    };
  } catch (error) {
    console.error('Erro ao carregar logs:', error);
  } finally {
    carregando.value = false;
  }
};

/**
 * Carregar opções de filtros
 */
const carregarFiltros = async () => {
  try {
    filterOptions.value = await logsService.getFilterOptions();
  } catch (error) {
    console.error('Erro ao carregar filtros:', error);
  }
};

/**
 * Pesquisar com debounce
 */
const pesquisarComDebounce = () => {
  clearTimeout(timeoutPesquisa);
  timeoutPesquisa = setTimeout(() => {
    filtros.page = 1;
    aplicarFiltros();
  }, 500);
};

/**
 * Aplicar filtros
 */
const aplicarFiltros = () => {
  carregarDados();
};

/**
 * Limpar filtros
 */
const limparFiltros = () => {
  filtros.data_inicio = '';
  filtros.data_fim = '';
  filtros.utilizador_id = undefined;
  filtros.menu = '';
  filtros.acao = '';
  filtros.ip = '';
  filtros.page = 1;
  aplicarFiltros();
};

/**
 * Atualizar dados
 */
const atualizarDados = () => {
  carregarDados();
  carregarFiltros();
};

/**
 * Navegação da paginação
 */
const paginaAnterior = () => {
  if (paginacao.value.current_page > 1) {
    filtros.page = paginacao.value.current_page - 1;
    aplicarFiltros();
  }
};

const proximaPagina = () => {
  if (paginacao.value.current_page < paginacao.value.last_page) {
    filtros.page = paginacao.value.current_page + 1;
    aplicarFiltros();
  }
};

/**
 * Ver detalhes do log
 */
const verDetalhes = (log: ActivityLog) => {
  logSelecionado.value = log;
  modalDetalhesAberto.value = true;
};

const fecharModalDetalhes = () => {
  modalDetalhesAberto.value = false;
  logSelecionado.value = null;
};

/**
 * Exportar logs
 */
const exportarLogs = async () => {
  try {
    const blob = await logsService.exportLogs({
      format: 'csv',
      filters: filtros
    });
    
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `logs_${new Date().toISOString().split('T')[0]}.csv`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
  } catch (error) {
    console.error('Erro ao exportar logs:', error);
  }
};

/**
 * Utilitários de formatação
 */
const formatarData = (data: string) => {
  return new Date(data).toLocaleDateString('pt-PT');
};

const getDispositivo = (userAgent: string) => {
  if (userAgent.includes('Chrome')) return 'Chrome';
  if (userAgent.includes('Firefox')) return 'Firefox';
  if (userAgent.includes('Safari')) return 'Safari';
  if (userAgent.includes('Edge')) return 'Edge';
  return 'Desconhecido';
};

const getAcaoBadgeClass = (acao: string) => {
  const classes = 'text-xs';
  switch (acao) {
    case 'created': return `${classes} bg-green-100 text-green-800 hover:bg-green-100`;
    case 'updated': return `${classes} bg-blue-100 text-blue-800 hover:bg-blue-100`;
    case 'deleted': return `${classes} bg-red-100 text-red-800 hover:bg-red-100`;
    case 'login': return `${classes} bg-purple-100 text-purple-800 hover:bg-purple-100`;
    case 'logout': return `${classes} bg-orange-100 text-orange-800 hover:bg-orange-100`;
    default: return `${classes} bg-gray-100 text-gray-800 hover:bg-gray-100`;
  }
};

// Inicializar
onMounted(() => {
  carregarDados();
  carregarFiltros();
});
</script>