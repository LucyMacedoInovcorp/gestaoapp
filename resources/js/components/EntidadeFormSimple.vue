<script setup lang="ts">
import { ref, computed, watch } from 'vue'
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

import { TipoEntidade, EstadoEntidade, ConsentimentoRGPD, type EntidadeFormData, type Entidade } from '@/types/entidades'
import { VIESService } from '@/services/vies'
import { PaisesService } from '@/data/paises'
import { LoaderCircle, CheckCircle, XCircle } from 'lucide-vue-next'

// Props
interface Props {
  entidade?: Entidade
  tipoInicial?: TipoEntidade
  onSubmit: (data: EntidadeFormData) => Promise<void>
  onCancel: () => void
}

const props = withDefaults(defineProps<Props>(), {
  entidade: undefined,
  tipoInicial: undefined
})

// Estados
const isSubmitting = ref(false)
const isValidatingNIF = ref(false)
const nifValidation = ref<{ valid: boolean; message: string; data?: any } | null>(null)

// Dados do formulário
const formData = ref<EntidadeFormData>({
  tipo: [],
  nif: '',
  nome: '',
  morada: '',
  codigoPostal: '',
  localidade: '',
  paisId: 1,
  telefone: '',
  telemovel: '',
  website: '',
  email: '',
  consentimentoRGPD: ConsentimentoRGPD.NAO,
  observacoes: '',
  estado: EstadoEntidade.ATIVO
})

// Dados
const paises = computed(() => PaisesService.getPaisesAtivos())

// Validação
const errors = ref<Record<string, string>>({})

// Funções de validação
const validateForm = (): boolean => {
  errors.value = {}
  
  if (!formData.value.tipo.length) {
    errors.value.tipo = 'Deve selecionar pelo menos um tipo'
  }
  
  if (!formData.value.nif) {
    errors.value.nif = 'NIF é obrigatório'
  } else {
    const cleanNIF = formData.value.nif.replace(/\s/g, '')
    // Aceita NIFs portugueses com 9 dígitos ou formato europeu
    const isPortugueseFormat = /^\d{9}$/.test(cleanNIF)
    const isEuropeanFormat = /^[A-Za-z]{2}\d+$/.test(cleanNIF)
    
    if (!isPortugueseFormat && !isEuropeanFormat) {
      errors.value.nif = 'Formato de NIF inválido. Use 9 dígitos ou formato europeu (ex: PT123456789)'
    }
  }
  
  if (!formData.value.nome) {
    errors.value.nome = 'Nome é obrigatório'
  } else if (formData.value.nome.length < 2) {
    errors.value.nome = 'Nome deve ter pelo menos 2 caracteres'
  }
  
  if (!formData.value.morada) {
    errors.value.morada = 'Morada é obrigatória'
  }
  
  if (!formData.value.codigoPostal) {
    errors.value.codigoPostal = 'Código postal é obrigatório'
  } else if (!/^\d{4}-\d{3}$/.test(formData.value.codigoPostal)) {
    errors.value.codigoPostal = 'Formato deve ser XXXX-XXX'
  }
  
  if (!formData.value.localidade) {
    errors.value.localidade = 'Localidade é obrigatória'
  }
  
  if (!formData.value.paisId) {
    errors.value.paisId = 'País é obrigatório'
  }
  
  if (formData.value.website && !/^https?:\/\//.test(formData.value.website)) {
    errors.value.website = 'Website deve ser uma URL válida'
  }
  
  if (formData.value.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.value.email)) {
    errors.value.email = 'Email deve ser válido'
  }
  
  return Object.keys(errors.value).length === 0
}

const validateNIFViaVIES = async (nif: string) => {
  if (!nif || !VIESService.validateNIFFormat(nif)) {
    nifValidation.value = null
    return
  }

  isValidatingNIF.value = true
  nifValidation.value = null

  try {
    const { countryCode, vatNumber } = VIESService.parseNIF(nif)
    const response = await VIESService.validateVAT(countryCode, vatNumber)

    if (response.valid) {
      nifValidation.value = {
        valid: true,
        message: 'NIF válido via VIES',
        data: response
      }
      
      // Auto-preencher campos se disponível
      if (response.name && !formData.value.nome) {
        formData.value.nome = response.name
      }
      
      if (response.address && !formData.value.morada) {
        formData.value.morada = response.address
      }
      
      // Definir país baseado no código
      const pais = PaisesService.getPaisByCodigo(countryCode)
      if (pais) {
        formData.value.paisId = pais.id
      }
    } else {
      nifValidation.value = {
        valid: false,
        message: 'NIF não encontrado na base VIES (pode ser válido mas não estar registado)'
      }
    }
  } catch (error) {
    nifValidation.value = {
      valid: false,
      message: 'Erro ao validar via VIES. Verifique a conexão com a internet.'
    }
  } finally {
    isValidatingNIF.value = false
  }
}

// Watchers
watch(() => props.entidade, (newEntidade) => {
  // Atualizar formData quando a entidade prop mudar
  if (newEntidade) {
    formData.value = {
      tipo: newEntidade.tipo || [],
      nif: newEntidade.nif || '',
      nome: newEntidade.nome || '',
      morada: newEntidade.morada || '',
      codigoPostal: newEntidade.codigoPostal || '',
      localidade: newEntidade.localidade || '',
      paisId: newEntidade.paisId || 1,
      telefone: newEntidade.telefone || '',
      telemovel: newEntidade.telemovel || '',
      website: newEntidade.website || '',
      email: newEntidade.email || '',
      consentimentoRGPD: newEntidade.consentimentoRGPD || ConsentimentoRGPD.NAO,
      observacoes: newEntidade.observacoes || '',
      estado: newEntidade.estado || EstadoEntidade.ATIVO
    }
  } else {
    // Limpar formulário para nova entidade
    formData.value = {
      tipo: props.tipoInicial ? [props.tipoInicial] : [],
      nif: '',
      nome: '',
      morada: '',
      codigoPostal: '',
      localidade: '',
      paisId: 1,
      telefone: '',
      telemovel: '',
      website: '',
      email: '',
      consentimentoRGPD: ConsentimentoRGPD.NAO,
      observacoes: '',
      estado: EstadoEntidade.ATIVO
    }
  }
  // Limpar erros e validação
  errors.value = {}
  nifValidation.value = null
}, { immediate: true })

watch(() => formData.value.nif, (newNIF) => {
  if (newNIF && VIESService.validateNIFFormat(newNIF)) {
    setTimeout(() => {
      if (formData.value.nif === newNIF) {
        validateNIFViaVIES(newNIF)
      }
    }, 1000)
  }
})

watch(() => formData.value.codigoPostal, (newValue) => {
  if (newValue && !newValue.includes('-') && newValue.length >= 4) {
    const formatted = newValue.replace(/(\d{4})(\d{3})/, '$1-$2')
    if (formatted !== newValue) {
      formData.value.codigoPostal = formatted
    }
  }
})

// Funções de ação
const toggleTipo = (tipo: TipoEntidade, checked: boolean) => {
  if (checked) {
    if (!formData.value.tipo.includes(tipo)) {
      formData.value.tipo.push(tipo)
    }
  } else {
    // Impedir desmarcar se for o último tipo selecionado
    if (formData.value.tipo.length <= 1) {
      alert('Deve selecionar pelo menos um tipo (Cliente ou Fornecedor)')
      return
    }
    
    const index = formData.value.tipo.indexOf(tipo)
    if (index > -1) {
      formData.value.tipo.splice(index, 1)
    }
  }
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
      <!-- Tipo -->
      <div>
        <Label class="text-sm font-medium">Tipo *</Label>
        <div class="flex gap-4 mt-2">
          <div class="flex items-center space-x-2">
            <input 
              type="checkbox" 
              id="tipo-cliente"
              :checked="formData.tipo.includes(TipoEntidade.CLIENTE)"
              @change="(e) => toggleTipo(TipoEntidade.CLIENTE, (e.target as HTMLInputElement).checked)"
              class="h-4 w-4 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2"
            />
            <label 
              for="tipo-cliente"
              class="cursor-pointer text-sm font-medium text-gray-700"
            >
              Cliente
            </label>
          </div>
          <div class="flex items-center space-x-2">
            <input 
              type="checkbox" 
              id="tipo-fornecedor"
              :checked="formData.tipo.includes(TipoEntidade.FORNECEDOR)"
              @change="(e) => toggleTipo(TipoEntidade.FORNECEDOR, (e.target as HTMLInputElement).checked)"
              class="h-4 w-4 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2"
            />
            <label 
              for="tipo-fornecedor"
              class="cursor-pointer text-sm font-medium text-gray-700"
            >
              Fornecedor
            </label>
          </div>
        </div>
        <p v-if="errors.tipo" class="text-sm text-red-500 mt-1">{{ errors.tipo }}</p>
      </div>

      <!-- NIF -->
      <div>
        <Label for="nif" class="text-sm font-medium">NIF *</Label>
        <div class="relative mt-2">
          <Input 
            id="nif"
            v-model="formData.nif"
            placeholder="PT123456789"
            class="pr-10"
          />
          <div class="absolute inset-y-0 right-0 flex items-center pr-3">
            <LoaderCircle v-if="isValidatingNIF" class="h-4 w-4 animate-spin text-gray-400" />
            <CheckCircle v-else-if="nifValidation?.valid" class="h-4 w-4 text-green-500" />
            <XCircle v-else-if="nifValidation && !nifValidation.valid" class="h-4 w-4 text-red-500" />
          </div>
        </div>
        <p v-if="nifValidation" 
           :class="nifValidation.valid ? 'text-green-600' : 'text-red-600'"
           class="text-sm mt-1"
        >
          {{ nifValidation.message }}
        </p>
        <p v-if="errors.nif" class="text-sm text-red-500 mt-1">{{ errors.nif }}</p>
      </div>
    </div>

    <!-- Nome -->
    <div>
      <Label for="nome" class="text-sm font-medium">Nome *</Label>
      <Input 
        id="nome"
        v-model="formData.nome"
        placeholder="Nome da entidade"
        class="mt-2"
      />
      <p v-if="errors.nome" class="text-sm text-red-500 mt-1">{{ errors.nome }}</p>
    </div>

    <!-- Morada -->
    <div>
      <Label for="morada" class="text-sm font-medium">Morada *</Label>
      <Textarea 
        id="morada"
        v-model="formData.morada"
        placeholder="Morada completa"
        class="mt-2"
      />
      <p v-if="errors.morada" class="text-sm text-red-500 mt-1">{{ errors.morada }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Código Postal -->
      <div>
        <Label for="codigoPostal" class="text-sm font-medium">Código Postal *</Label>
        <Input 
          id="codigoPostal"
          v-model="formData.codigoPostal"
          placeholder="0000-000"
          maxlength="8"
          class="mt-2"
        />
        <p v-if="errors.codigoPostal" class="text-sm text-red-500 mt-1">{{ errors.codigoPostal }}</p>
      </div>

      <!-- Localidade -->
      <div>
        <Label for="localidade" class="text-sm font-medium">Localidade *</Label>
        <Input 
          id="localidade"
          v-model="formData.localidade"
          placeholder="Localidade"
          class="mt-2"
        />
        <p v-if="errors.localidade" class="text-sm text-red-500 mt-1">{{ errors.localidade }}</p>
      </div>

      <!-- País -->
      <div>
        <Label class="text-sm font-medium">País *</Label>
        <Select 
          :model-value="formData.paisId.toString()"
          @update:model-value="(value) => formData.paisId = parseInt(value as string)"
        >
          <SelectTrigger class="mt-2">
            <SelectValue placeholder="Selecione o país" />
          </SelectTrigger>
          <SelectContent>
            <SelectGroup>
              <SelectLabel>Países</SelectLabel>
              <SelectItem 
                v-for="pais in paises" 
                :key="pais.id" 
                :value="pais.id.toString()"
              >
                {{ pais.nome }}
              </SelectItem>
            </SelectGroup>
          </SelectContent>
        </Select>
        <p v-if="errors.paisId" class="text-sm text-red-500 mt-1">{{ errors.paisId }}</p>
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

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Website -->
      <div>
        <Label for="website" class="text-sm font-medium">Website</Label>
        <Input 
          id="website"
          v-model="formData.website"
          placeholder="https://www.exemplo.com"
          class="mt-2"
        />
        <p v-if="errors.website" class="text-sm text-red-500 mt-1">{{ errors.website }}</p>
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
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Consentimento RGPD -->
      <div>
        <Label class="text-sm font-medium">Consentimento RGPD *</Label>
        <Select 
          :model-value="formData.consentimentoRGPD"
          @update:model-value="(value) => formData.consentimentoRGPD = value as ConsentimentoRGPD"
        >
          <SelectTrigger class="mt-2">
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem :value="ConsentimentoRGPD.SIM">Sim</SelectItem>
            <SelectItem :value="ConsentimentoRGPD.NAO">Não</SelectItem>
          </SelectContent>
        </Select>
      </div>

      <!-- Estado -->
      <div>
        <Label class="text-sm font-medium">Estado *</Label>
        <Select 
          :model-value="formData.estado"
          @update:model-value="(value) => formData.estado = value as EstadoEntidade"
        >
          <SelectTrigger class="mt-2">
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem :value="EstadoEntidade.ATIVO">Ativo</SelectItem>
            <SelectItem :value="EstadoEntidade.INATIVO">Inativo</SelectItem>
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
        placeholder="Observações adicionais..."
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
        {{ props.entidade ? 'Atualizar' : 'Criar' }} Entidade
      </Button>
    </div>
  </form>
</template>