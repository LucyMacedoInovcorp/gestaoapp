<script setup lang="ts">
import { ref, computed } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import Badge from '@/components/ui/badge/Badge.vue'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'

import { 
  type Contacto, 
  EstadoContacto,
  ConsentimentoRGPDContacto
} from '@/types/contactos'
import { 
  Plus, 
  Search, 
  Edit, 
  Trash2, 
  Phone, 
  Mail, 
  Smartphone,
  ChevronLeft,
  ChevronRight
} from 'lucide-vue-next'

// Props
interface Props {
  contactos: Contacto[]
  loading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  loading: false
})

// Emits
const emit = defineEmits<{
  add: []
  edit: [contacto: Contacto]
  delete: [contacto: Contacto]
}>()

// Estados
const searchTerm = ref('')
const selectedEstado = ref<EstadoContacto | 'todos'>('todos')
const currentPage = ref(1)
const itemsPerPage = ref(10)

// Computed
const filteredContactos = computed(() => {
  let filtered = [...props.contactos]

  // Filtro de pesquisa
  if (searchTerm.value) {
    const search = searchTerm.value.toLowerCase()
    filtered = filtered.filter(contacto =>
      contacto.nome.toLowerCase().includes(search) ||
      contacto.apelido.toLowerCase().includes(search) ||
      contacto.email?.toLowerCase().includes(search) ||
      contacto.telefone?.includes(search) ||
      contacto.telemovel?.includes(search) ||
      contacto.entidadeNome?.toLowerCase().includes(search) ||
      contacto.funcaoNome?.toLowerCase().includes(search)
    )
  }

  // Filtro por estado
  if (selectedEstado.value !== 'todos') {
    filtered = filtered.filter(contacto => contacto.estado === selectedEstado.value)
  }

  return filtered
})

const paginatedContactos = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return filteredContactos.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredContactos.value.length / itemsPerPage.value)
})

const startItem = computed(() => {
  return (currentPage.value - 1) * itemsPerPage.value + 1
})

const endItem = computed(() => {
  return Math.min(currentPage.value * itemsPerPage.value, filteredContactos.value.length)
})

// Funções
const resetFilters = () => {
  searchTerm.value = ''
  selectedEstado.value = 'todos'
  currentPage.value = 1
}

const goToPage = (page: number) => {
  currentPage.value = page
}

const changeItemsPerPage = (perPage: string) => {
  itemsPerPage.value = parseInt(perPage)
  currentPage.value = 1
}

// Formatação
const formatEstado = (estado: EstadoContacto) => {
  const config = {
    [EstadoContacto.ATIVO]: { label: 'Ativo', class: 'bg-green-100 text-green-800 border-green-200' },
    [EstadoContacto.INATIVO]: { label: 'Inativo', class: 'bg-red-100 text-red-800 border-red-200' }
  }
  return config[estado] || { label: estado, class: 'bg-gray-100 text-gray-800 border-gray-200' }
}

const formatRGPD = (consentimento: ConsentimentoRGPDContacto) => {
  return consentimento === ConsentimentoRGPDContacto.SIM ? '✓' : '✗'
}
</script>

<template>
  <div class="space-y-4">
    <!-- Cabeçalho e Filtros -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="text-2xl font-bold tracking-tight">Contactos</h2>
        <p class="text-muted-foreground">
          Gerir contactos das entidades
        </p>
      </div>
      <Button @click="emit('add')" class="flex items-center gap-2">
        <Plus class="h-4 w-4" />
        Novo Contacto
      </Button>
    </div>

    <!-- Filtros -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
      <!-- Pesquisa -->
      <div class="flex-1">
        <div class="relative">
          <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
          <Input
            v-model="searchTerm"
            placeholder="Pesquisar contactos..."
            class="pl-8"
          />
        </div>
      </div>

      <!-- Filtro por Estado -->
      <div class="w-full sm:w-32">
        <Select 
          :model-value="selectedEstado"
          @update:model-value="(value) => selectedEstado = value as EstadoContacto | 'todos'"
        >
          <SelectTrigger>
            <SelectValue placeholder="Filtrar por estado" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="todos">Todos</SelectItem>
            <SelectItem :value="EstadoContacto.ATIVO">Ativo</SelectItem>
            <SelectItem :value="EstadoContacto.INATIVO">Inativo</SelectItem>
          </SelectContent>
        </Select>
      </div>

      <Button variant="outline" @click="resetFilters">
        Limpar Filtros
      </Button>
    </div>

    <!-- Tabela -->
    <div class="rounded-md border">
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Nome</TableHead>
            <TableHead>Apelido</TableHead>
            <TableHead>Função</TableHead>
            <TableHead>Entidade</TableHead>
            <TableHead>Telefone</TableHead>
            <TableHead>Telemóvel</TableHead>
            <TableHead>Email</TableHead>
            <TableHead>Estado</TableHead>
            <TableHead>RGPD</TableHead>
            <TableHead class="text-right">Ações</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-if="props.loading">
            <TableCell colspan="10" class="text-center py-8">
              <div class="flex items-center justify-center">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-primary"></div>
                <span class="ml-2">A carregar contactos...</span>
              </div>
            </TableCell>
          </TableRow>
          
          <TableRow v-else-if="paginatedContactos.length === 0">
            <TableCell colspan="10" class="text-center py-8 text-muted-foreground">
              {{ searchTerm || selectedEstado !== 'todos' 
                 ? 'Nenhum contacto encontrado com os filtros aplicados.' 
                 : 'Nenhum contacto registado.' }}
            </TableCell>
          </TableRow>

          <TableRow v-else v-for="contacto in paginatedContactos" :key="contacto.id">
            <TableCell class="font-medium">{{ contacto.nome }}</TableCell>
            <TableCell>{{ contacto.apelido }}</TableCell>
            <TableCell>
              <span class="text-sm">{{ contacto.funcaoNome }}</span>
            </TableCell>
            <TableCell>
              <span class="text-sm text-muted-foreground">{{ contacto.entidadeNome }}</span>
            </TableCell>
            <TableCell>
              <div v-if="contacto.telefone" class="flex items-center gap-1 text-sm">
                <Phone class="h-3 w-3" />
                {{ contacto.telefone }}
              </div>
              <span v-else class="text-muted-foreground text-sm">—</span>
            </TableCell>
            <TableCell>
              <div v-if="contacto.telemovel" class="flex items-center gap-1 text-sm">
                <Smartphone class="h-3 w-3" />
                {{ contacto.telemovel }}
              </div>
              <span v-else class="text-muted-foreground text-sm">—</span>
            </TableCell>
            <TableCell>
              <div v-if="contacto.email" class="flex items-center gap-1 text-sm">
                <Mail class="h-3 w-3" />
                {{ contacto.email }}
              </div>
              <span v-else class="text-muted-foreground text-sm">—</span>
            </TableCell>
            <TableCell>
              <Badge 
                :class="formatEstado(contacto.estado).class"
                variant="outline"
              >
                {{ formatEstado(contacto.estado).label }}
              </Badge>
            </TableCell>
            <TableCell class="text-center">
              <span :class="contacto.consentimentoRGPD === ConsentimentoRGPDContacto.SIM ? 'text-green-600' : 'text-red-600'">
                {{ formatRGPD(contacto.consentimentoRGPD) }}
              </span>
            </TableCell>
            <TableCell class="text-right">
              <div class="flex justify-end gap-2">
                <Button
                  variant="ghost"
                  size="sm"
                  @click="emit('edit', contacto)"
                  class="h-8 w-8 p-0"
                >
                  <Edit class="h-4 w-4" />
                </Button>
                <Button
                  variant="ghost"
                  size="sm"
                  @click="emit('delete', contacto)"
                  class="h-8 w-8 p-0 text-red-600 hover:text-red-700 hover:bg-red-50"
                >
                  <Trash2 class="h-4 w-4" />
                </Button>
              </div>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>

    <!-- Paginação -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex items-center gap-2">
        <span class="text-sm text-muted-foreground">Mostrar</span>
        <Select 
          :model-value="itemsPerPage.toString()"
          @update:model-value="(value) => changeItemsPerPage(value as string)"
        >
          <SelectTrigger class="w-20">
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="5">5</SelectItem>
            <SelectItem value="10">10</SelectItem>
            <SelectItem value="20">20</SelectItem>
            <SelectItem value="50">50</SelectItem>
          </SelectContent>
        </Select>
        <span class="text-sm text-muted-foreground">de {{ filteredContactos.length }} contactos</span>
      </div>

      <div class="flex items-center gap-2">
        <span class="text-sm text-muted-foreground">
          {{ startItem }} - {{ endItem }} de {{ filteredContactos.length }}
        </span>
        
        <div class="flex items-center gap-1">
          <Button
            variant="outline"
            size="sm"
            :disabled="currentPage === 1"
            @click="goToPage(currentPage - 1)"
            class="h-8 w-8 p-0"
          >
            <ChevronLeft class="h-4 w-4" />
          </Button>

          <Button
            v-for="page in Math.min(totalPages, 5)"
            :key="page"
            :variant="page === currentPage ? 'default' : 'outline'"
            size="sm"
            @click="goToPage(page)"
            class="h-8 w-8 p-0"
          >
            {{ page }}
          </Button>

          <Button
            variant="outline"
            size="sm"
            :disabled="currentPage === totalPages"
            @click="goToPage(currentPage + 1)"
            class="h-8 w-8 p-0"
          >
            <ChevronRight class="h-4 w-4" />
          </Button>
        </div>
      </div>
    </div>
  </div>
</template>