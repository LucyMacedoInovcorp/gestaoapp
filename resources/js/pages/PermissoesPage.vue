<template>
  <div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-3xl font-bold tracking-tight">Permissões TechHardware Pro</h1>
        <p class="text-gray-600">Gerencie grupos de permissões e acessos do sistema</p>
      </div>
      <Button @click="abrirModalCriar" class="flex items-center gap-2">
        <Plus class="h-4 w-4" />
        Novo Grupo
      </Button>
    </div>

    <!-- Estatísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Total de Grupos</CardTitle>
          <Users class="h-4 w-4 text-gray-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold">{{ stats.total }}</div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Grupos Ativos</CardTitle>
          <CheckCircle class="h-4 w-4 text-green-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-green-600">{{ stats.ativos }}</div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Com Utilizadores</CardTitle>
          <UserCheck class="h-4 w-4 text-blue-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-blue-600">{{ stats.com_utilizadores }}</div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Grupos Inativos</CardTitle>
          <XCircle class="h-4 w-4 text-red-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-red-600">{{ stats.inativos }}</div>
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
            <Label>Pesquisar</Label>
            <Input
              v-model="filtros.search"
              placeholder="Nome do grupo..."
              @input="pesquisarComDebounce"
            />
          </div>

          <div class="space-y-2">
            <Label>Estado</Label>
            <Select v-model:value="filtros.estado" @update:value="aplicarFiltros">
              <SelectTrigger>
                <SelectValue placeholder="Todos os estados" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="todos">Todos</SelectItem>
                <SelectItem value="ativo">Ativo</SelectItem>
                <SelectItem value="inativo">Inativo</SelectItem>
              </SelectContent>
            </Select>
          </div>

          <div class="flex items-end">
            <Button @click="limparFiltros" variant="outline" class="w-full">
              <RotateCcw class="h-4 w-4 mr-2" />
              Limpar Filtros
            </Button>
          </div>
        </div>
      </CardContent>
    </Card>

    <!-- Tabela -->
    <Card>
      <CardHeader>
        <div class="flex justify-between items-center">
          <CardTitle>Grupos de Permissões</CardTitle>
          <div class="flex gap-2">
            <Button @click="carregarDados" variant="outline" size="sm" :disabled="carregando">
              <RefreshCw :class="['h-4 w-4', carregando && 'animate-spin']" />
            </Button>
          </div>
        </div>
      </CardHeader>
      <CardContent>
        <div v-if="carregando" class="flex justify-center items-center py-8">
          <div class="flex items-center gap-2">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-gray-900"></div>
            <span>A carregar...</span>
          </div>
        </div>

        <div v-else>
          <Table>
            <TableHeader>
              <TableRow>
                <TableHead>Nome do Grupo</TableHead>
                <TableHead>Utilizadores Relacionados</TableHead>
                <TableHead>Estado</TableHead>
                <TableHead class="text-right">Ações</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow v-for="role in roles" :key="role.id">
                <TableCell class="font-medium">
                  {{ role.name }}
                </TableCell>
                <TableCell>
                  <div class="flex items-center gap-1">
                    <Users class="h-4 w-4 text-gray-500" />
                    {{ role.users_count || 0 }}
                  </div>
                </TableCell>
                <TableCell>
                  <Badge class="bg-green-100 text-green-800 hover:bg-green-100">
                    Ativo
                  </Badge>
                </TableCell>
                <TableCell class="text-right">
                  <div class="flex justify-end gap-1">
                    <Button
                      @click="visualizarRole(role)"
                      variant="ghost"
                      size="sm"
                      class="h-8 w-8 p-0"
                    >
                      <Eye class="h-4 w-4" />
                    </Button>
                    <Button
                      @click="editarRole(role)"
                      variant="ghost"
                      size="sm"
                      class="h-8 w-8 p-0"
                    >
                      <Pencil class="h-4 w-4" />
                    </Button>
                    <Button
                      @click="confirmarEliminar(role)"
                      variant="ghost"
                      size="sm"
                      class="h-8 w-8 p-0 text-red-600 hover:text-red-700"
                      :disabled="(role.users_count || 0) > 0"
                    >
                      <Trash2 class="h-4 w-4" />
                    </Button>
                  </div>
                </TableCell>
              </TableRow>

              <TableRow v-if="roles.length === 0">
                <TableCell colspan="4" class="text-center py-8 text-gray-500">
                  Nenhum grupo de permissões encontrado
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

    <!-- Modal Criar/Editar -->
    <Dialog :open="modalAberto" @update:open="fecharModal">
      <DialogContent class="sm:max-w-[800px] max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>
            {{ roleEditando ? 'Editar Grupo de Permissões' : 'Novo Grupo de Permissões' }}
          </DialogTitle>
        </DialogHeader>
        
        <RoleForm
          :role="roleEditando"
          @submit="salvarRole"
          @cancel="fecharModal"
        />
      </DialogContent>
    </Dialog>

    <!-- Modal Visualizar -->
    <Dialog :open="modalVisualizarAberto" @update:open="fecharModalVisualizar">
      <DialogContent class="sm:max-w-[500px]">
        <DialogHeader>
          <DialogTitle>Detalhes do Grupo</DialogTitle>
        </DialogHeader>
        
        <div v-if="roleVisualizando" class="space-y-4">
          <div>
            <Label class="text-sm font-medium">Nome do Grupo</Label>
            <p class="text-sm text-gray-600">{{ roleVisualizando.name }}</p>
          </div>
          
          <div>
            <Label class="text-sm font-medium">Utilizadores</Label>
            <p class="text-sm text-gray-600">{{ roleVisualizando.users_count || 0 }} utilizadores</p>
          </div>
          
          <div v-if="roleVisualizando.permissions && roleVisualizando.permissions.length > 0">
            <Label class="text-sm font-medium">Permissões</Label>
            <div class="grid grid-cols-2 gap-2 mt-2">
              <Badge 
                v-for="permission in roleVisualizando.permissions" 
                :key="permission.id"
                variant="outline"
                class="text-xs"
              >
                {{ permission.display_name || permission.name }}
              </Badge>
            </div>
          </div>
        </div>
      </DialogContent>
    </Dialog>

    <!-- Dialog Confirmar Eliminar -->
    <AlertDialog :open="dialogEliminarAberto" @update:open="fecharDialogEliminar">
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle>Confirmar Eliminação</AlertDialogTitle>
          <AlertDialogDescription>
            Tem a certeza que deseja eliminar o grupo "{{ roleParaEliminar?.name }}"?
            Esta ação não pode ser revertida.
          </AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel>Cancelar</AlertDialogCancel>
          <AlertDialogAction @click="eliminarRole" class="bg-red-600 hover:bg-red-700">
            Eliminar
          </AlertDialogAction>
        </AlertDialogFooter>
      </AlertDialogContent>
    </AlertDialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue';
import { rolesService } from '@/services/rolesService';
import type { Role, RoleFilters, RoleStats, CreateRoleRequest, UpdateRoleRequest } from '@/types/roles';

// Shadcn Components
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { AlertDialog, AlertDialogAction, AlertDialogCancel, AlertDialogContent, AlertDialogDescription, AlertDialogFooter, AlertDialogHeader, AlertDialogTitle } from '@/components/ui/alert-dialog';

// Ícones
import { Plus, Users, CheckCircle, XCircle, UserCheck, Eye, Pencil, Trash2, RefreshCw, RotateCcw, ChevronLeft, ChevronRight } from 'lucide-vue-next';

// Componente do formulário
import RoleForm from './components/RoleForm.vue';

// Estado reativo
const carregando = ref(false);
const roles = ref<Role[]>([]);
const stats = ref<RoleStats>({
  total: 0,
  ativos: 0,
  inativos: 0,
  com_utilizadores: 0,
});

const paginacao = ref({
  current_page: 1,
  last_page: 1,
  per_page: 15,
  total: 0,
  from: 0,
  to: 0,
});

const filtros = reactive<RoleFilters>({
  search: '',
  estado: '',
  page: 1,
  per_page: 15,
});

// Modals
const modalAberto = ref(false);
const roleEditando = ref<Role | null>(null);
const modalVisualizarAberto = ref(false);
const roleVisualizando = ref<Role | null>(null);
const dialogEliminarAberto = ref(false);
const roleParaEliminar = ref<Role | null>(null);

// Debounce para pesquisa
let timeoutPesquisa: NodeJS.Timeout;

/**
 * Carregar dados da API
 */
const carregarDados = async () => {
  try {
    carregando.value = true;
    const response = await rolesService.getRoles(filtros);
    
    roles.value = response.roles.data;
    stats.value = response.stats;
    
    paginacao.value = {
      current_page: response.roles.current_page,
      last_page: response.roles.last_page,
      per_page: response.roles.per_page,
      total: response.roles.total,
      from: response.roles.from,
      to: response.roles.to,
    };
  } catch (error) {
    console.error('Erro ao carregar roles:', error);
  } finally {
    carregando.value = false;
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
  filtros.search = '';
  filtros.estado = '';
  filtros.page = 1;
  aplicarFiltros();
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
 * Modal handlers
 */
const abrirModalCriar = () => {
  roleEditando.value = null;
  modalAberto.value = true;
};

const editarRole = (role: Role) => {
  roleEditando.value = role;
  modalAberto.value = true;
};

const fecharModal = () => {
  modalAberto.value = false;
  roleEditando.value = null;
};

const visualizarRole = async (role: Role) => {
  try {
    const response = await rolesService.getRole(role.id);
    roleVisualizando.value = response.role;
    modalVisualizarAberto.value = true;
  } catch (error) {
    console.error('Erro ao carregar detalhes do role:', error);
  }
};

const fecharModalVisualizar = () => {
  modalVisualizarAberto.value = false;
  roleVisualizando.value = null;
};

/**
 * CRUD Operations
 */
const salvarRole = async (dados: CreateRoleRequest | UpdateRoleRequest) => {
  try {
    if (roleEditando.value) {
      await rolesService.updateRole(roleEditando.value.id, dados as UpdateRoleRequest);
    } else {
      await rolesService.createRole(dados as CreateRoleRequest);
    }
    
    fecharModal();
    carregarDados();
  } catch (error) {
    console.error('Erro ao salvar role:', error);
  }
};

const confirmarEliminar = (role: Role) => {
  roleParaEliminar.value = role;
  dialogEliminarAberto.value = true;
};

const eliminarRole = async () => {
  if (!roleParaEliminar.value) return;
  
  try {
    await rolesService.deleteRole(roleParaEliminar.value.id);
    fecharDialogEliminar();
    carregarDados();
  } catch (error) {
    console.error('Erro ao eliminar role:', error);
  }
};

const fecharDialogEliminar = () => {
  dialogEliminarAberto.value = false;
  roleParaEliminar.value = null;
};

// Inicializar
onMounted(() => {
  carregarDados();
});
</script>