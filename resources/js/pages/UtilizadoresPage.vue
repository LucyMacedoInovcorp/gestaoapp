<template>
  <div class="p-6 space-y-6">
    <!-- Cabeçalho -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Utilizadores TechHardware Pro</h1>
        <p class="text-gray-600">Gerir utilizadores e permissões do sistema</p>
      </div>
      <Button @click="abrirModalCriar" class="flex items-center gap-2">
        <Plus class="w-4 h-4" />
        Novo Utilizador
      </Button>
    </div>

    <!-- Estatísticas -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-blue-100 rounded-lg">
            <Users class="w-5 h-5 text-blue-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Total</p>
            <p class="text-lg font-semibold">{{ estatisticas.total }}</p>
          </div>
        </div>
      </Card>

      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-green-100 rounded-lg">
            <UserCheck class="w-5 h-5 text-green-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Ativos</p>
            <p class="text-lg font-semibold">{{ estatisticas.ativos }}</p>
          </div>
        </div>
      </Card>

      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-red-100 rounded-lg">
            <UserX class="w-5 h-5 text-red-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Inativos</p>
            <p class="text-lg font-semibold">{{ estatisticas.inativos }}</p>
          </div>
        </div>
      </Card>

      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-purple-100 rounded-lg">
            <Shield class="w-5 h-5 text-purple-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Com Grupo</p>
            <p class="text-lg font-semibold">{{ estatisticas.com_grupo }}</p>
          </div>
        </div>
      </Card>

      <Card class="p-4">
        <div class="flex items-center gap-3">
          <div class="p-2 bg-yellow-100 rounded-lg">
            <AlertTriangle class="w-5 h-5 text-yellow-600" />
          </div>
          <div>
            <p class="text-sm text-gray-600">Sem Grupo</p>
            <p class="text-lg font-semibold">{{ estatisticas.sem_grupo }}</p>
          </div>
        </div>
      </Card>
    </div>

    <!-- Filtros -->
    <Card class="p-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <Label for="nome">Nome</Label>
          <Input
            id="nome"
            v-model="filtros.nome"
            placeholder="Filtrar por nome..."
          />
        </div>
        
        <div>
          <Label for="email">Email</Label>
          <Input
            id="email"
            v-model="filtros.email"
            placeholder="Filtrar por email..."
          />
        </div>
        
        <div>
          <Label for="grupo">Grupo de Permissões</Label>
          <Select v-model="filtros.grupo_permissoes_id">
            <SelectTrigger>
              <SelectValue placeholder="Todos os grupos" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="todos">Todos os grupos</SelectItem>
              <SelectItem 
                v-for="grupo in (gruposPermissoes || [])" 
                :key="`grupo-${grupo.id}`"
                :value="grupo.id?.toString() || ''"
              >
                {{ grupo.nome || 'Sem nome' }}
              </SelectItem>
            </SelectContent>
          </Select>
        </div>
        
        <div>
          <Label for="estado">Estado</Label>
          <Select v-model="filtros.estado">
            <SelectTrigger>
              <SelectValue placeholder="Todos os estados" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="todos">Todos os estados</SelectItem>
              <SelectItem value="ativo">Ativo</SelectItem>
              <SelectItem value="inativo">Inativo</SelectItem>
            </SelectContent>
          </Select>
        </div>
      </div>
      
      <div class="flex gap-2 mt-4">
        <Button @click="aplicarFiltros" variant="default">
          <Search class="w-4 h-4 mr-2" />
          Pesquisar
        </Button>
        <Button @click="limparFiltros" variant="outline">
          <X class="w-4 h-4 mr-2" />
          Limpar
        </Button>
      </div>
    </Card>

    <!-- Data Table -->
    <Card>
      <div class="p-4 border-b">
        <h3 class="text-lg font-medium">Utilizadores</h3>
      </div>
      
      <div class="overflow-x-auto">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Nome</TableHead>
              <TableHead>Email</TableHead>
              <TableHead>Telemóvel</TableHead>
              <TableHead>Grupo de Permissões</TableHead>
              <TableHead>Estado</TableHead>
              <TableHead class="text-right">Ações</TableHead>
            </TableRow>
          </TableHeader>
          
          <TableBody>
            <!-- Loading State -->
            <TableRow v-if="carregando">
              <TableCell colspan="6" class="text-center py-8">
                <div class="flex items-center justify-center gap-2">
                  <Loader2 class="w-4 h-4 animate-spin" />
                  Carregando utilizadores...
                </div>
              </TableCell>
            </TableRow>

            <!-- Empty State -->
            <TableRow v-else-if="utilizadores.length === 0">
              <TableCell colspan="6" class="text-center py-8">
                <div class="flex flex-col items-center gap-2">
                  <Users class="w-8 h-8 text-gray-400" />
                  <p class="text-gray-600">Nenhum utilizador encontrado</p>
                </div>
              </TableCell>
            </TableRow>

            <!-- Data Rows -->
            <TableRow 
              v-else
              v-for="utilizador in utilizadores" 
              :key="utilizador.id"
              class="hover:bg-gray-50"
            >
              <!-- Nome -->
              <TableCell class="font-medium">
                {{ utilizador.name }}
              </TableCell>

              <!-- Email -->
              <TableCell>
                {{ utilizador.email }}
              </TableCell>

              <!-- Telemóvel -->
              <TableCell>
                {{ utilizador.telemovel || '-' }}
              </TableCell>

              <!-- Grupo de Permissões -->
              <TableCell>
                <Badge v-if="utilizador.roles && utilizador.roles.length > 0" variant="secondary">
                  {{ utilizador.roles[0].name }}
                </Badge>
                <span v-else class="text-gray-500">Sem grupo</span>
              </TableCell>

              <!-- Estado -->
              <TableCell>
                <Badge 
                  :variant="utilizador.estado === 'ativo' ? 'default' : 'secondary'"
                  :class="{
                    'bg-green-100 text-green-800': utilizador.estado === 'ativo',
                    'bg-red-100 text-red-800': utilizador.estado === 'inativo'
                  }"
                >
                  {{ utilizador.estado === 'ativo' ? 'Ativo' : 'Inativo' }}
                </Badge>
              </TableCell>

              <!-- Ações -->
              <TableCell class="text-right">
                <div class="flex gap-1 justify-end">
                  <Button
                    variant="ghost"
                    size="sm"
                    @click="verDetalhes(utilizador)"
                    class="h-8 w-8 p-0"
                    title="Ver Detalhes"
                  >
                    <Eye class="w-4 h-4" />
                  </Button>
                  
                  <Button
                    variant="ghost"
                    size="sm"
                    @click="editarUtilizador(utilizador)"
                    class="h-8 w-8 p-0"
                    title="Editar"
                  >
                    <Edit class="w-4 h-4" />
                  </Button>
                  
                  <Button
                    v-if="utilizador.estado === 'ativo'"
                    variant="ghost"
                    size="sm"
                    @click="alterarEstado(utilizador, 'inativo')"
                    class="h-8 w-8 p-0 text-orange-600 hover:text-orange-700"
                    title="Desativar"
                  >
                    <UserX class="w-4 h-4" />
                  </Button>
                  
                  <Button
                    v-else
                    variant="ghost"
                    size="sm"
                    @click="alterarEstado(utilizador, 'ativo')"
                    class="h-8 w-8 p-0 text-green-600 hover:text-green-700"
                    title="Ativar"
                  >
                    <UserCheck class="w-4 h-4" />
                  </Button>
                  
                  <Button
                    variant="ghost"
                    size="sm"
                    @click="confirmarExclusao(utilizador)"
                    class="h-8 w-8 p-0 text-red-600 hover:text-red-700"
                    title="Excluir"
                  >
                    <Trash2 class="w-4 h-4" />
                  </Button>
                </div>
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </div>

      <!-- Paginação -->
      <div v-if="paginacao.total > 0" class="flex items-center justify-between p-4 border-t">
        <div class="text-sm text-gray-700">
          Mostrando {{ (paginacao.current_page - 1) * paginacao.per_page + 1 }} a 
          {{ Math.min(paginacao.current_page * paginacao.per_page, paginacao.total) }} de 
          {{ paginacao.total }} resultados
        </div>
        
        <div class="flex items-center gap-2">
          <Button
            variant="outline"
            size="sm"
            :disabled="paginacao.current_page <= 1"
            @click="irParaPagina(paginacao.current_page - 1)"
          >
            <ChevronLeft class="w-4 h-4" />
            Anterior
          </Button>
          
          <div class="flex items-center gap-1">
            <Button
              v-for="pagina in paginasVisiveis"
              :key="pagina"
              :variant="pagina === paginacao.current_page ? 'default' : 'outline'"
              size="sm"
              class="w-8 h-8 p-0"
              @click="irParaPagina(pagina)"
            >
              {{ pagina }}
            </Button>
          </div>
          
          <Button
            variant="outline"
            size="sm"
            :disabled="paginacao.current_page >= paginacao.last_page"
            @click="irParaPagina(paginacao.current_page + 1)"
          >
            Próximo
            <ChevronRight class="w-4 h-4" />
          </Button>
        </div>
      </div>
    </Card>

    <!-- Modal de Criação/Edição -->
    <Dialog :open="modalAberto" @update:open="fecharModal">
      <DialogContent class="max-w-2xl">
        <DialogHeader>
          <DialogTitle>
            {{ utilizadorEditando ? 'Editar Utilizador' : 'Novo Utilizador' }}
          </DialogTitle>
          <DialogDescription>
            {{ utilizadorEditando ? 'Atualize as informações do utilizador' : 'Preencha os dados do novo utilizador' }}
          </DialogDescription>
        </DialogHeader>
        
        <UtilizadorForm
          :utilizador="utilizadorEditando"
          :grupos-permissoes="gruposPermissoes"
          @submit="salvarUtilizador"
          @cancel="fecharModal"
        />
      </DialogContent>
    </Dialog>

    <!-- Modal de Confirmação de Exclusão -->
    <AlertDialog :open="modalExclusaoAberto">
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle>Confirmar Exclusão</AlertDialogTitle>
          <AlertDialogDescription>
            Tem certeza que deseja excluir o utilizador {{ utilizadorParaExcluir?.name }}?
            Esta ação não pode ser desfeita.
          </AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel @click="fecharModalExclusao">Cancelar</AlertDialogCancel>
          <AlertDialogAction 
            @click="excluirUtilizador" 
            class="bg-red-600 hover:bg-red-700"
          >
            Excluir
          </AlertDialogAction>
        </AlertDialogFooter>
      </AlertDialogContent>
    </AlertDialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, computed, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription } from '@/components/ui/dialog';
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog';
import { 
  Plus, Users, UserCheck, UserX, Shield, AlertTriangle, 
  Search, X, Eye, Edit, Trash2, Loader2,
  ChevronLeft, ChevronRight
} from 'lucide-vue-next';

import UtilizadorForm from './components/UtilizadorForm.vue';
import { utilizadoresService } from '@/services/utilizadoresService';
import type { 
  User, 
  UserEstatisticas, 
  UserPaginacao
} from '@/types/utilizadores';

// Estados reativo
const utilizadores = ref<User[]>([]);
const paginacao = ref<UserPaginacao['data'] extends User[] ? Omit<UserPaginacao, 'data'> : never>({
  current_page: 1,
  last_page: 1,
  per_page: 15,
  total: 0,
  from: 0,
  to: 0,
  first_page_url: '',
  last_page_url: '',
  next_page_url: null,
  prev_page_url: null,
  path: '',
  links: []
});

const estatisticas = ref<UserEstatisticas>({
  total: 0,
  ativos: 0,
  inativos: 0,
  com_grupo: 0,
  sem_grupo: 0
});

const gruposPermissoes = ref<Array<{ id: number; nome: string }>>([]);
const carregando = ref(false);

// Filtros
const filtros = reactive({
  nome: '',
  email: '',
  grupo_permissoes_id: undefined as number | undefined,
  estado: undefined as 'ativo' | 'inativo' | undefined,
});

// Modais
const modalAberto = ref(false);
const modalExclusaoAberto = ref(false);
const utilizadorEditando = ref<User | null>(null);
const utilizadorParaExcluir = ref<User | null>(null);

// Computed
const paginasVisiveis = computed(() => {
  const paginas: number[] = [];
  const paginaAtual = paginacao.value.current_page;
  const totalPaginas = paginacao.value.last_page;
  
  let inicio = Math.max(1, paginaAtual - 2);
  let fim = Math.min(totalPaginas, inicio + 4);
  
  if (fim - inicio < 4) {
    inicio = Math.max(1, fim - 4);
  }
  
  for (let i = inicio; i <= fim; i++) {
    paginas.push(i);
  }
  
  return paginas;
});

// Watchers para filtros com debounce
let timeoutId: NodeJS.Timeout;
watch(
  () => [filtros.nome, filtros.email],
  () => {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(() => {
      aplicarFiltros();
    }, 500);
  },
  { deep: true }
);

// Funções
const carregarUtilizadores = async (pagina = 1) => {
  try {
    carregando.value = true;
    
    // Converter filtros para o formato correto
    const filtrosConvertidos = {
      nome: filtros.nome,
      email: filtros.email,
      grupo_permissoes_id: filtros.grupo_permissoes_id,
      estado: filtros.estado,
    };
    
    const response = await utilizadoresService.listar(filtrosConvertidos, pagina);
    utilizadores.value = response.data;
    
    // Atualizar paginação
    const { data, ...paginacaoData } = response;
    paginacao.value = paginacaoData;
  } catch (error) {
    console.error('Erro ao carregar utilizadores:', error);
  } finally {
    carregando.value = false;
  }
};

const carregarEstatisticas = async () => {
  try {
    estatisticas.value = await utilizadoresService.obterEstatisticas();
  } catch (error) {
    console.error('Erro ao carregar estatísticas:', error);
  }
};

const carregarGruposPermissoes = async () => {
  try {
    console.log('Carregando grupos de permissões...');
    const grupos = await utilizadoresService.obterGruposPermissoes();
    console.log('Grupos carregados:', grupos);
    gruposPermissoes.value = grupos || [];
  } catch (error) {
    console.error('Erro ao carregar grupos:', error);
    gruposPermissoes.value = [];
  }
};

const aplicarFiltros = () => {
  carregarUtilizadores(1);
};

const limparFiltros = () => {
  filtros.nome = '';
  filtros.email = '';
  filtros.grupo_permissoes_id = undefined;
  filtros.estado = undefined;
  carregarUtilizadores(1);
};

const irParaPagina = (pagina: number) => {
  if (pagina >= 1 && pagina <= paginacao.value.last_page) {
    carregarUtilizadores(pagina);
  }
};

// Modais
const abrirModalCriar = () => {
  utilizadorEditando.value = null;
  modalAberto.value = true;
};

const editarUtilizador = (utilizador: User) => {
  utilizadorEditando.value = utilizador;
  modalAberto.value = true;
};

const fecharModal = (novoEstado?: boolean) => {
  // Se novoEstado for false (vem do @update:open), fecha o modal
  if (novoEstado === false || novoEstado === undefined) {
    modalAberto.value = false;
    utilizadorEditando.value = null;
  }
};

const verDetalhes = (utilizador: User) => {
  // Implementar modal de detalhes se necessário
  console.log('Ver detalhes:', utilizador);
};

// CRUD
const salvarUtilizador = async (dados: any) => {
  try {
    if (utilizadorEditando.value) {
      await utilizadoresService.atualizar(utilizadorEditando.value.id, dados);
    } else {
      await utilizadoresService.criar(dados);
    }
    
    // Fecha o modal antes de recarregar
    fecharModal();
    
    // Recarrega os dados
    await Promise.all([carregarUtilizadores(), carregarEstatisticas()]);
  } catch (error: any) {
    console.error('Erro ao salvar utilizador:', error);
    
    // Exibe mensagem de erro se disponível
    if (error.response?.data?.errors) {
      const erros = error.response.data.errors;
      const mensagem = Object.values(erros).flat().join(', ');
      alert('Erro: ' + mensagem);
    } else if (error.response?.data?.message) {
      alert('Erro: ' + error.response.data.message);
    } else {
      alert('Erro ao salvar utilizador. Verifique os dados e tente novamente.');
    }
    
    // Não fecha o modal se houver erro para que o usuário possa corrigir
  }
};

const alterarEstado = async (utilizador: User, novoEstado: 'ativo' | 'inativo') => {
  try {
    await utilizadoresService.alterarEstado(utilizador.id, novoEstado);
    await Promise.all([carregarUtilizadores(), carregarEstatisticas()]);
  } catch (error) {
    console.error('Erro ao alterar estado:', error);
  }
};

const confirmarExclusao = (utilizador: User) => {
  console.log('Abrindo modal de exclusão para:', utilizador);
  utilizadorParaExcluir.value = utilizador;
  modalExclusaoAberto.value = true;
};

const fecharModalExclusao = () => {
  console.log('Fechando modal de exclusão');
  modalExclusaoAberto.value = false;
  utilizadorParaExcluir.value = null;
};

const excluirUtilizador = async () => {
  console.log('Excluir utilizador chamado:', utilizadorParaExcluir.value);
  if (!utilizadorParaExcluir.value) return;
  
  const utilizadorId = utilizadorParaExcluir.value.id;
  
  // Fecha o modal imediatamente
  fecharModalExclusao();
  
  try {
    console.log('Enviando requisição DELETE para:', utilizadorId);
    await utilizadoresService.remover(utilizadorId);
    
    console.log('Utilizador removido com sucesso');
    
    // Recarrega os dados
    await Promise.all([carregarUtilizadores(), carregarEstatisticas()]);
  } catch (error: any) {
    console.error('Erro ao excluir utilizador:', error);
    
    // Exibe mensagem de erro se disponível
    if (error.response?.data?.message) {
      alert('Erro: ' + error.response.data.message);
    } else {
      alert('Erro ao excluir utilizador. Tente novamente.');
    }
    
    // Recarrega os dados mesmo com erro para atualizar o estado
    await Promise.all([carregarUtilizadores(), carregarEstatisticas()]);
  }
};

// Lifecycle
onMounted(async () => {
  await Promise.all([
    carregarUtilizadores(),
    carregarEstatisticas(),
    carregarGruposPermissoes()
  ]);
});
</script>