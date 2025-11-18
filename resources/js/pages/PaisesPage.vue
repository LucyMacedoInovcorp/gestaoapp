<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { type Pais, type PaisFormData, CONTINENTES } from '@/types/paises'
import paisesApiService from '@/services/paisesApiService'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog'
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
} from '@/components/ui/alert-dialog'
import Badge from '@/components/ui/badge/Badge.vue'
import { Label } from '@/components/ui/label'
import { Checkbox } from '@/components/ui/checkbox'
import { 
  Plus, 
  Search, 
  Edit, 
  Trash2,
  Globe,
  Filter
} from 'lucide-vue-next'

// Estados
const paises = ref<Pais[]>([])
const loading = ref(true)
const showForm = ref(false)
const showDeleteConfirm = ref(false)
const currentPais = ref<Pais | undefined>()
const formTitle = ref('')

// Filtros
const searchTerm = ref('')
const selectedContinente = ref<string>('todos')
const showOnlyAtivos = ref(true)

// Formulário
const formData = ref<PaisFormData>({
  nome: '',
  codigo_iso2: '',
  codigo_iso3: '',
  codigo_numerico: '',
  continente: '',
  ativo: true,
  ordem: 0
})

// Carregar dados
onMounted(async () => {
  await loadPaises()
})

const loadPaises = async () => {
  try {
    loading.value = true
    const filters = {
      search: searchTerm.value || undefined,
      continente: selectedContinente.value !== 'todos' ? selectedContinente.value : undefined,
      ativo: showOnlyAtivos.value ? true : undefined
    }
    
    paises.value = await paisesApiService.getAll(filters)
  } catch (error: any) {
    console.error('Erro ao carregar países:', error)
    paises.value = []
  } finally {
    loading.value = false
  }
}

const openAddForm = () => {
  currentPais.value = undefined
  formTitle.value = 'Adicionar Novo País'
  resetForm()
  showForm.value = true
}

const openEditForm = (pais: Pais) => {
  currentPais.value = pais
  formTitle.value = 'Editar País'
  formData.value = {
    nome: pais.nome,
    codigo_iso2: pais.codigo_iso2,
    codigo_iso3: pais.codigo_iso3,
    codigo_numerico: pais.codigo_numerico || '',
    continente: pais.continente || '',
    ativo: pais.ativo,
    ordem: pais.ordem
  }
  showForm.value = true
}

const resetForm = () => {
  formData.value = {
    nome: '',
    codigo_iso2: '',
    codigo_iso3: '',
    codigo_numerico: '',
    continente: '',
    ativo: true,
    ordem: 0
  }
}

const saveForm = async () => {
  try {
    if (currentPais.value) {
      await paisesApiService.update(currentPais.value.id, formData.value)
    } else {
      await paisesApiService.create(formData.value)
    }
    
    showForm.value = false
    await loadPaises()
  } catch (error: any) {
    console.error('Erro ao salvar país:', error)
  }
}

const confirmDelete = (pais: Pais) => {
  currentPais.value = pais
  showDeleteConfirm.value = true
}

const deletePais = async () => {
  if (!currentPais.value) return
  
  try {
    await paisesApiService.delete(currentPais.value.id)
    showDeleteConfirm.value = false
    await loadPaises()
  } catch (error: any) {
    console.error('Erro ao eliminar país:', error)
  }
}

const applyFilters = () => {
  loadPaises()
}

const clearFilters = () => {
  searchTerm.value = ''
  selectedContinente.value = 'todos'
  showOnlyAtivos.value = true
  loadPaises()
}
</script>

<template>
  <div class="space-y-6">
    <!-- Cabeçalho -->
    <div>
      <h1 class="text-3xl font-bold tracking-tight flex items-center gap-2">
        <Globe class="h-8 w-8" />
        Países TechHardware Pro
      </h1>
      <p class="text-muted-foreground">
        Gestão da lista de países para utilização em formulários e relatórios.
      </p>
    </div>

    <!-- Filtros e Ações -->
    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
      <div class="flex flex-col sm:flex-row gap-4 flex-1">
        <!-- Busca -->
        <div class="relative">
          <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
          <Input
            v-model="searchTerm"
            placeholder="Buscar países..."
            class="pl-8 w-72"
            @keyup.enter="applyFilters"
          />
        </div>
        
        <!-- Filtro por Continente -->
        <Select v-model="selectedContinente">
          <SelectTrigger class="w-48">
            <SelectValue placeholder="Continente" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="todos">Todos os continentes</SelectItem>
            <SelectItem v-for="continente in CONTINENTES" :key="continente" :value="continente">
              {{ continente }}
            </SelectItem>
          </SelectContent>
        </Select>

        <!-- Filtro Ativos -->
        <div class="flex items-center space-x-2">
          <Checkbox id="ativos" v-model:checked="showOnlyAtivos" />
          <Label for="ativos">Apenas ativos</Label>
        </div>

        <Button @click="applyFilters" variant="outline" size="sm">
          <Filter class="h-4 w-4 mr-2" />
          Filtrar
        </Button>
        
        <Button @click="clearFilters" variant="ghost" size="sm">
          Limpar
        </Button>
      </div>
      
      <Button @click="openAddForm">
        <Plus class="h-4 w-4 mr-2" />
        Adicionar País
      </Button>
    </div>

    <!-- Tabela -->
    <div class="rounded-md border">
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Nome</TableHead>
            <TableHead>ISO2</TableHead>
            <TableHead>ISO3</TableHead>
            <TableHead>Continente</TableHead>
            <TableHead>Estado</TableHead>
            <TableHead>Ordem</TableHead>
            <TableHead class="text-right">Ações</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-if="loading">
            <TableCell colspan="7" class="text-center py-6">
              Carregando países...
            </TableCell>
          </TableRow>
          
          <TableRow v-else-if="paises.length === 0">
            <TableCell colspan="7" class="text-center py-6 text-muted-foreground">
              Nenhum país encontrado
            </TableCell>
          </TableRow>

          <TableRow v-else v-for="pais in paises" :key="pais.id">
            <TableCell class="font-medium">{{ pais.nome }}</TableCell>
            <TableCell>
              <Badge variant="outline">{{ pais.codigo_iso2 }}</Badge>
            </TableCell>
            <TableCell>
              <Badge variant="outline">{{ pais.codigo_iso3 }}</Badge>
            </TableCell>
            <TableCell>{{ pais.continente || '-' }}</TableCell>
            <TableCell>
              <Badge :variant="pais.ativo ? 'default' : 'secondary'">
                {{ pais.ativo ? 'Ativo' : 'Inativo' }}
              </Badge>
            </TableCell>
            <TableCell>{{ pais.ordem }}</TableCell>
            <TableCell class="text-right space-x-2">
              <Button
                @click="openEditForm(pais)"
                variant="outline"
                size="sm"
              >
                <Edit class="h-4 w-4" />
              </Button>
              <Button
                @click="confirmDelete(pais)"
                variant="outline"
                size="sm"
              >
                <Trash2 class="h-4 w-4" />
              </Button>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>

    <!-- Dialog Formulário -->
    <Dialog v-model:open="showForm">
      <DialogContent class="sm:max-w-md">
        <DialogHeader>
          <DialogTitle>{{ formTitle }}</DialogTitle>
          <DialogDescription>
            Preencha os dados do país. Os campos ISO são obrigatórios.
          </DialogDescription>
        </DialogHeader>
        
        <div class="grid gap-4 py-4">
          <div class="grid grid-cols-4 items-center gap-4">
            <Label for="nome" class="text-right">Nome</Label>
            <Input
              id="nome"
              v-model="formData.nome"
              placeholder="Portugal"
              class="col-span-3"
            />
          </div>
          
          <div class="grid grid-cols-4 items-center gap-4">
            <Label for="codigo_iso2" class="text-right">ISO2</Label>
            <Input
              id="codigo_iso2"
              v-model="formData.codigo_iso2"
              placeholder="PT"
              maxlength="2"
              class="col-span-3"
            />
          </div>
          
          <div class="grid grid-cols-4 items-center gap-4">
            <Label for="codigo_iso3" class="text-right">ISO3</Label>
            <Input
              id="codigo_iso3"
              v-model="formData.codigo_iso3"
              placeholder="PRT"
              maxlength="3"
              class="col-span-3"
            />
          </div>
          
          <div class="grid grid-cols-4 items-center gap-4">
            <Label for="codigo_numerico" class="text-right">Cód. Num.</Label>
            <Input
              id="codigo_numerico"
              v-model="formData.codigo_numerico"
              placeholder="620"
              maxlength="3"
              class="col-span-3"
            />
          </div>
          
          <div class="grid grid-cols-4 items-center gap-4">
            <Label for="continente" class="text-right">Continente</Label>
            <Select v-model="formData.continente">
              <SelectTrigger class="col-span-3">
                <SelectValue placeholder="Selecionar continente" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem v-for="continente in CONTINENTES" :key="continente" :value="continente">
                  {{ continente }}
                </SelectItem>
              </SelectContent>
            </Select>
          </div>
          
          <div class="grid grid-cols-4 items-center gap-4">
            <Label for="ordem" class="text-right">Ordem</Label>
            <Input
              id="ordem"
              v-model.number="formData.ordem"
              type="number"
              min="0"
              class="col-span-3"
            />
          </div>
          
          <div class="grid grid-cols-4 items-center gap-4">
            <Label for="ativo" class="text-right">Ativo</Label>
            <div class="col-span-3">
              <Checkbox id="ativo" v-model:checked="formData.ativo" />
            </div>
          </div>
        </div>
        
        <div class="flex justify-end gap-2">
          <Button @click="showForm = false" variant="outline">
            Cancelar
          </Button>
          <Button @click="saveForm">
            Salvar
          </Button>
        </div>
      </DialogContent>
    </Dialog>

    <!-- Dialog Confirmação de Eliminação -->
    <AlertDialog v-model:open="showDeleteConfirm">
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle>Confirmar Eliminação</AlertDialogTitle>
          <AlertDialogDescription>
            Tem certeza de que deseja eliminar o país "{{ currentPais?.nome }}"?
            Esta ação não pode ser desfeita.
          </AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel>Cancelar</AlertDialogCancel>
          <AlertDialogAction @click="deletePais">Eliminar</AlertDialogAction>
        </AlertDialogFooter>
      </AlertDialogContent>
    </AlertDialog>
  </div>
</template>