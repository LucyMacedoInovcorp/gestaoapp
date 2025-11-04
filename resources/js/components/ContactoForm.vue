<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'
import { Label } from '@/components/ui/label'
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectLabel,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'

import { 
  type Contacto, 
  type ContactoFormData, 
  EstadoContacto,
  ConsentimentoRGPDContacto
} from '@/types/contactos'
// import { EntidadesService } from '@/data/entidades' // Temporariamente desabilitado
import { FuncoesContactoService } from '@/data/funcoes-contacto'
import { LoaderCircle } from 'lucide-vue-next'

// Props
interface Props {
  contacto?: Contacto
  entidadeIdInicial?: number
  onSubmit: (data: ContactoFormData) => Promise<void>
  onCancel: () => void
}

const props = withDefaults(defineProps<Props>(), {
  contacto: undefined,
  entidadeIdInicial: undefined
})

// Estados
const isSubmitting = ref(false)
const isLoadingEntidades = ref(true)
const entidades = ref<any[]>([])
const funcoes = ref(FuncoesContactoService.getFuncoesAtivas())

// Dados do formulário
const formData = ref<ContactoFormData>({
  entidadeId: props.entidadeIdInicial || props.contacto?.entidadeId || 0,
  nome: props.contacto?.nome || '',
  apelido: props.contacto?.apelido || '',
  funcaoId: props.contacto?.funcaoId || 0,
  telefone: props.contacto?.telefone || '',
  telemovel: props.contacto?.telemovel || '',
  email: props.contacto?.email || '',
  consentimentoRGPD: props.contacto?.consentimentoRGPD || ConsentimentoRGPDContacto.NAO,
  observacoes: props.contacto?.observacoes || '',
  estado: props.contacto?.estado || EstadoContacto.ATIVO
})

// Validação
const errors = ref<Record<string, string>>({})

// Carregar dados
onMounted(async () => {
  // Por enquanto, usar dados hardcoded para teste
  entidades.value = [
    { id: 1, nome: 'TechSolutions Lda', nif: '123456789' },
    { id: 2, nome: 'Materiais & Equipamentos SA', nif: '987654321' },
    { id: 3, nome: 'Inovação Digital Lda', nif: '456789123' },
    { id: 4, nome: 'StartUp Ventures SA', nif: '321654987' },
    { id: 5, nome: 'Serviços Globais Lda', nif: '789123456' }
  ]
  
  isLoadingEntidades.value = false
  
  /* 
  // TODO: Reativar quando a API estiver mais estável
  try {
    const entidadesData = await EntidadesService.getAll()
    console.log('Entidades carregadas com sucesso:', entidadesData)
    entidades.value = entidadesData
  } catch (error) {
    console.error('Erro ao carregar entidades:', error)
  }
  */
})

// Funções de validação
const validateForm = (): boolean => {
  errors.value = {}
  
  if (!formData.value.entidadeId) {
    errors.value.entidadeId = 'Entidade é obrigatória'
  }
  
  if (!formData.value.nome.trim()) {
    errors.value.nome = 'Nome é obrigatório'
  } else if (formData.value.nome.length < 2) {
    errors.value.nome = 'Nome deve ter pelo menos 2 caracteres'
  }
  
  if (!formData.value.apelido.trim()) {
    errors.value.apelido = 'Apelido é obrigatório'
  } else if (formData.value.apelido.length < 2) {
    errors.value.apelido = 'Apelido deve ter pelo menos 2 caracteres'
  }
  
  if (!formData.value.funcaoId) {
    errors.value.funcaoId = 'Função é obrigatória'
  }
  
  if (formData.value.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.value.email)) {
    errors.value.email = 'Email deve ser válido'
  }
  
  return Object.keys(errors.value).length === 0
}

const onSubmit = async () => {
  if (!validateForm()) {
    return
  }
  
  isSubmitting.value = true
  try {
    await props.onSubmit(formData.value)
  } finally {
    isSubmitting.value = false
  }
}

</script>

<template>
  <form @submit.prevent="onSubmit" class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Entidade -->
      <div>
        <Label class="text-sm font-medium">Entidade *</Label>
        <Select 
          :model-value="formData.entidadeId > 0 ? String(formData.entidadeId) : undefined"
          @update:model-value="(value) => formData.entidadeId = value ? parseInt(String(value)) : 0"
          :disabled="isLoadingEntidades"
        >
          <SelectTrigger class="mt-2">
            <SelectValue 
              placeholder="Selecione a entidade"
              :class="formData.entidadeId > 0 ? '' : 'text-muted-foreground'"
            />
          </SelectTrigger>
          <SelectContent>
            <SelectGroup>
              <SelectLabel>
                <div class="flex items-center gap-2">
                  <span>Entidades</span>
                  <LoaderCircle v-if="isLoadingEntidades" class="h-4 w-4 animate-spin" />
                </div>
              </SelectLabel>
              <SelectItem 
                v-for="entidade in entidades" 
                :key="entidade.id" 
                :value="entidade.id.toString()"
              >
                {{ entidade.nome }} ({{ entidade.nif }})
              </SelectItem>
              <div v-if="isLoadingEntidades" class="p-2 text-sm text-muted-foreground">
                Carregando entidades...
              </div>
              <div v-else-if="entidades.length === 0" class="p-2 text-sm text-muted-foreground">
                Nenhuma entidade encontrada
              </div>
            </SelectGroup>
          </SelectContent>
        </Select>
        <p v-if="errors.entidadeId" class="text-sm text-red-500 mt-1">{{ errors.entidadeId }}</p>
      </div>

      <!-- Função -->
      <div>
        <Label class="text-sm font-medium">Função *</Label>
        <Select 
          :model-value="formData.funcaoId > 0 ? String(formData.funcaoId) : undefined"
          @update:model-value="(value) => formData.funcaoId = value ? parseInt(String(value)) : 0"
        >
          <SelectTrigger class="mt-2">
            <SelectValue 
              placeholder="Selecione a função"
              :class="formData.funcaoId > 0 ? '' : 'text-muted-foreground'"
            />
          </SelectTrigger>
          <SelectContent>
            <SelectGroup>
              <SelectLabel>Funções</SelectLabel>
              <SelectItem 
                v-for="funcao in funcoes" 
                :key="funcao.id" 
                :value="funcao.id.toString()"
              >
                {{ funcao.nome }}
              </SelectItem>
            </SelectGroup>
          </SelectContent>
        </Select>
        <p v-if="errors.funcaoId" class="text-sm text-red-500 mt-1">{{ errors.funcaoId }}</p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Nome -->
      <div>
        <Label for="nome" class="text-sm font-medium">Nome *</Label>
        <Input 
          id="nome"
          v-model="formData.nome"
          placeholder="Nome do contacto"
          class="mt-2"
        />
        <p v-if="errors.nome" class="text-sm text-red-500 mt-1">{{ errors.nome }}</p>
      </div>

      <!-- Apelido -->
      <div>
        <Label for="apelido" class="text-sm font-medium">Apelido *</Label>
        <Input 
          id="apelido"
          v-model="formData.apelido"
          placeholder="Apelido do contacto"
          class="mt-2"
        />
        <p v-if="errors.apelido" class="text-sm text-red-500 mt-1">{{ errors.apelido }}</p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Telefone -->
      <div>
        <Label for="telefone" class="text-sm font-medium">Telefone</Label>
        <Input 
          id="telefone"
          v-model="formData.telefone"
          placeholder="+351 21 000 0000"
          class="mt-2"
        />
      </div>

      <!-- Telemóvel -->
      <div>
        <Label for="telemovel" class="text-sm font-medium">Telemóvel</Label>
        <Input 
          id="telemovel"
          v-model="formData.telemovel"
          placeholder="+351 96 000 0000"
          class="mt-2"
        />
      </div>
    </div>

    <!-- Email -->
    <div>
      <Label for="email" class="text-sm font-medium">Email</Label>
      <Input 
        id="email"
        v-model="formData.email"
        type="email"
        placeholder="exemplo@email.com"
        class="mt-2"
      />
      <p v-if="errors.email" class="text-sm text-red-500 mt-1">{{ errors.email }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Consentimento RGPD -->
      <div>
        <Label class="text-sm font-medium">Consentimento RGPD *</Label>
        <Select 
          :model-value="formData.consentimentoRGPD"
          @update:model-value="(value) => formData.consentimentoRGPD = value as ConsentimentoRGPDContacto"
        >
          <SelectTrigger class="mt-2">
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem :value="ConsentimentoRGPDContacto.SIM">Sim</SelectItem>
            <SelectItem :value="ConsentimentoRGPDContacto.NAO">Não</SelectItem>
          </SelectContent>
        </Select>
      </div>

      <!-- Estado -->
      <div>
        <Label class="text-sm font-medium">Estado *</Label>
        <Select 
          :model-value="formData.estado"
          @update:model-value="(value) => formData.estado = value as EstadoContacto"
        >
          <SelectTrigger class="mt-2">
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem :value="EstadoContacto.ATIVO">Ativo</SelectItem>
            <SelectItem :value="EstadoContacto.INATIVO">Inativo</SelectItem>
          </SelectContent>
        </Select>
      </div>
    </div>

    <!-- Observações -->
    <div>
      <Label for="observacoes" class="text-sm font-medium">Observações</Label>
      <Textarea 
        id="observacoes"
        v-model="formData.observacoes"
        placeholder="Observações adicionais sobre o contacto..."
        class="mt-2"
      />
    </div>

    <!-- Botões -->
    <div class="flex justify-end space-x-4">
      <Button type="button" variant="outline" @click="props.onCancel">
        Cancelar
      </Button>
      <Button type="submit" :disabled="isSubmitting">
        <LoaderCircle v-if="isSubmitting" class="mr-2 h-4 w-4 animate-spin" />
        {{ props.contacto ? 'Atualizar' : 'Criar' }} Contacto
      </Button>
    </div>
  </form>
</template>