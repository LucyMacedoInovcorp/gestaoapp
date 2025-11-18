<script setup lang="ts">
import { ref, watch } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'
import { Label } from '@/components/ui/label'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import {
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from '@/components/ui/form'

import { EstadoArtigo, type ArtigoFormData, type Artigo } from '@/types/artigos'
import { Upload, X, Image } from 'lucide-vue-next'
import { toTypedSchema } from '@vee-validate/zod'
import { useForm } from 'vee-validate'
import * as z from 'zod'

// Props
interface Props {
  artigo?: Artigo
  onSubmit: (data: ArtigoFormData) => Promise<void>
  onCancel: () => void
}

const props = withDefaults(defineProps<Props>(), {
  artigo: undefined
})

// Estados
const isSubmitting = ref(false)
const fotoPreview = ref<string | null>(null)
const fotoFile = ref<File | null>(null)
const fotoInput = ref<HTMLInputElement | null>(null)

// Schema de validação
const formSchema = toTypedSchema(z.object({
  referencia: z.string().min(1, 'Referência é obrigatória'),
  nome: z.string().min(1, 'Nome é obrigatório'),
  descricao: z.string().optional(),
  preco: z.union([z.number(), z.string()]).pipe(z.coerce.number().min(0, 'Preço deve ser maior ou igual a 0')),
  ivaPercentagem: z.union([z.number(), z.string()]).pipe(z.coerce.number().min(0, 'IVA deve ser maior ou igual a 0').max(100, 'IVA deve ser menor ou igual a 100')),
  observacoes: z.string().optional(),
  estado: z.nativeEnum(EstadoArtigo)
}))

// Formulário
const form = useForm({
  validationSchema: formSchema,
  initialValues: {
    referencia: props.artigo?.referencia || '',
    nome: props.artigo?.nome || '',
    descricao: props.artigo?.descricao || '',
    preco: props.artigo?.preco || 0,
    ivaPercentagem: props.artigo?.ivaPercentagem || 23,
    observacoes: props.artigo?.observacoes || '',
    estado: props.artigo?.estado || EstadoArtigo.ATIVO
  }
})

// Debug do estado do formulário
watch(() => form.errors.value, (errors) => {
  if (Object.keys(errors).length > 0) {
    console.log('🚨 Erros de validação:', errors)
  }
}, { deep: true })

// Watchers
watch(() => props.artigo, (newArtigo) => {
  if (newArtigo) {
    form.resetForm({
      values: {
        referencia: newArtigo.referencia,
        nome: newArtigo.nome,
        descricao: newArtigo.descricao || '',
        preco: newArtigo.preco,
        ivaPercentagem: newArtigo.ivaPercentagem,
        observacoes: newArtigo.observacoes || '',
        estado: newArtigo.estado
      }
    })
    if (newArtigo.fotoUrl) {
      fotoPreview.value = newArtigo.fotoUrl
    }
  } else {
    form.resetForm()
    fotoPreview.value = null
    fotoFile.value = null
  }
})

// Funções
const handleFotoUpload = (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  
  if (file) {
    fotoFile.value = file
    
    // Criar preview
    const reader = new FileReader()
    reader.onload = (e) => {
      fotoPreview.value = e.target?.result as string
    }
    reader.readAsDataURL(file)
  }
}

const removeFoto = () => {
  fotoFile.value = null
  fotoPreview.value = props.artigo?.fotoUrl || null
  
  // Reset input
  if (fotoInput.value) {
    fotoInput.value.value = ''
  }
}

const onSubmit = async (values: any) => {
  console.log('🚀 FORMULÁRIO SUBMETIDO!')
  console.log('📝 Valores brutos:', values)
  
  try {
    isSubmitting.value = true
    
    const formData: ArtigoFormData = {
      ...values,
      // Converter strings para numbers onde necessário
      preco: typeof values.preco === 'string' ? parseFloat(values.preco) : values.preco,
      ivaPercentagem: typeof values.ivaPercentagem === 'string' ? parseFloat(values.ivaPercentagem) : values.ivaPercentagem,
      foto: fotoFile.value || undefined
    }
    
    console.log('📦 FormData final:', formData)
    console.log('🖼️ Foto anexada:', fotoFile.value?.name || 'Nenhuma')
    
    console.log('📤 Chamando props.onSubmit...')
    await props.onSubmit(formData)
    
    console.log('✅ Formulário processado com sucesso!')
  } catch (error) {
    console.error('❌ Erro no onSubmit do formulário:', error)
  } finally {
    isSubmitting.value = false
  }
}

const handleCancel = () => {
  form.resetForm()
  fotoPreview.value = null
  fotoFile.value = null
  props.onCancel()
}

// IVA options comuns
const ivaOptions = [
  { value: 0, label: '0% - Isento' },
  { value: 6, label: '6% - Taxa reduzida' },
  { value: 13, label: '13% - Taxa intermédia' },
  { value: 23, label: '23% - Taxa normal' }
]
</script>

<template>
  <form @submit.prevent="console.log('📋 Form submit!'); form.handleSubmit(onSubmit)()" class="space-y-6">
    <!-- Referência e Nome -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <FormField v-slot="{ componentField }" name="referencia">
        <FormItem>
          <FormLabel>Referência *</FormLabel>
          <FormControl>
            <Input 
              type="text" 
              placeholder="Ex: ART001" 
              v-bind="componentField" 
            />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>

      <FormField v-slot="{ componentField }" name="nome">
        <FormItem>
          <FormLabel>Nome *</FormLabel>
          <FormControl>
            <Input 
              type="text" 
              placeholder="Nome do artigo" 
              v-bind="componentField" 
            />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>
    </div>

    <!-- Descrição -->
    <FormField v-slot="{ componentField }" name="descricao">
      <FormItem>
        <FormLabel>Descrição</FormLabel>
        <FormControl>
          <Textarea 
            placeholder="Descrição detalhada do artigo"
            class="min-h-[100px]"
            v-bind="componentField" 
          />
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>

    <!-- Preço e IVA -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <FormField v-slot="{ componentField }" name="preco">
        <FormItem>
          <FormLabel>Preço (€) *</FormLabel>
          <FormControl>
            <Input 
              type="number" 
              step="0.01"
              min="0"
              placeholder="0.00" 
              v-bind="componentField" 
            />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>

      <FormField v-slot="{ componentField }" name="ivaPercentagem">
        <FormItem>
          <FormLabel>IVA (%) *</FormLabel>
          <Select v-bind="componentField">
            <FormControl>
              <SelectTrigger>
                <SelectValue placeholder="Selecione a taxa de IVA" />
              </SelectTrigger>
            </FormControl>
            <SelectContent>
              <SelectItem 
                v-for="iva in ivaOptions" 
                :key="iva.value" 
                :value="iva.value.toString()"
              >
                {{ iva.label }}
              </SelectItem>
            </SelectContent>
          </Select>
          <FormMessage />
        </FormItem>
      </FormField>
    </div>

    <!-- Upload de Foto -->
    <div class="space-y-2">
      <Label>Foto</Label>
      <div class="flex items-start gap-4">
        <!-- Preview da foto -->
        <div class="w-24 h-24 border-2 border-dashed border-muted-foreground/25 rounded-lg flex items-center justify-center overflow-hidden bg-muted/50">
          <img 
            v-if="fotoPreview" 
            :src="fotoPreview" 
            alt="Preview"
            class="w-full h-full object-cover"
          />
          <Image v-else class="w-8 h-8 text-muted-foreground" />
        </div>
        
        <!-- Upload controls -->
        <div class="flex-1 space-y-2">
          <div class="flex gap-2">
            <Button
              type="button"
              variant="outline"
              size="sm"
              @click="fotoInput?.click()"
              class="flex items-center gap-2"
            >
              <Upload class="w-4 h-4" />
              {{ fotoPreview ? 'Alterar Foto' : 'Carregar Foto' }}
            </Button>
            
            <Button
              v-if="fotoPreview"
              type="button"
              variant="outline"
              size="sm"
              @click="removeFoto"
              class="flex items-center gap-2 text-red-600 hover:text-red-700"
            >
              <X class="w-4 h-4" />
              Remover
            </Button>
          </div>
          
          <input
            id="foto"
            ref="fotoInput"
            type="file"
            accept="image/*"
            class="hidden"
            @change="handleFotoUpload"
          />
          
          <p class="text-xs text-muted-foreground">
            Formatos suportados: JPEG, PNG, GIF. Tamanho máximo: 2MB
          </p>
        </div>
      </div>
    </div>

    <!-- Estado -->
    <FormField v-slot="{ componentField }" name="estado">
      <FormItem>
        <FormLabel>Estado *</FormLabel>
        <Select v-bind="componentField">
          <FormControl>
            <SelectTrigger>
              <SelectValue placeholder="Selecione o estado" />
            </SelectTrigger>
          </FormControl>
          <SelectContent>
            <SelectItem value="ativo">Ativo</SelectItem>
            <SelectItem value="inativo">Inativo</SelectItem>
          </SelectContent>
        </Select>
        <FormMessage />
      </FormItem>
    </FormField>

    <!-- Observações -->
    <FormField v-slot="{ componentField }" name="observacoes">
      <FormItem>
        <FormLabel>Observações</FormLabel>
        <FormControl>
          <Textarea 
            placeholder="Observações adicionais"
            class="min-h-[80px]"
            v-bind="componentField" 
          />
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>

    <!-- Botões -->
    <div class="flex justify-end gap-3 pt-4">
      <Button
        type="button"
        variant="outline"
        @click="handleCancel"
        :disabled="isSubmitting"
      >
        Cancelar
      </Button>
      <Button
        type="submit"
        :disabled="isSubmitting"
        class="min-w-[100px]"
        @click="console.log('🔘 Botão Salvar clicado!')"
      >
        <div v-if="isSubmitting" class="flex items-center gap-2">
          <div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
          Salvando...
        </div>
        <span v-else>
          {{ artigo ? 'Atualizar' : 'Criar' }}
        </span>
      </Button>
    </div>
  </form>
</template>