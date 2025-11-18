<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { type Artigo, type ArtigoFormData } from '@/types/artigos'
import { ArtigosService } from '@/data/artigos'
import ArtigosTable from '@/components/ArtigosTable.vue'
import ArtigoForm from '@/components/ArtigoForm.vue'
import Dialog from '@/components/ui/dialog/Dialog.vue'
import DialogContent from '@/components/ui/dialog/DialogContent.vue'
import DialogDescription from '@/components/ui/dialog/DialogDescription.vue'
import DialogHeader from '@/components/ui/dialog/DialogHeader.vue'
import DialogTitle from '@/components/ui/dialog/DialogTitle.vue'
import AlertDialog from '@/components/ui/alert-dialog/AlertDialog.vue'
import AlertDialogAction from '@/components/ui/alert-dialog/AlertDialogAction.vue'
import AlertDialogCancel from '@/components/ui/alert-dialog/AlertDialogCancel.vue'
import AlertDialogContent from '@/components/ui/alert-dialog/AlertDialogContent.vue'
import AlertDialogDescription from '@/components/ui/alert-dialog/AlertDialogDescription.vue'
import AlertDialogFooter from '@/components/ui/alert-dialog/AlertDialogFooter.vue'
import AlertDialogHeader from '@/components/ui/alert-dialog/AlertDialogHeader.vue'
import AlertDialogTitle from '@/components/ui/alert-dialog/AlertDialogTitle.vue'

// Estados
const artigos = ref<Artigo[]>([])
const loading = ref(true)
const showForm = ref(false)
const showDeleteConfirm = ref(false)
const currentArtigo = ref<Artigo | undefined>()
const formTitle = ref('')

// Carregar dados
onMounted(async () => {
  await loadArtigos()
})

const loadArtigos = async () => {
  try {
    loading.value = true
    console.log('Iniciando carregamento de artigos...')
    const response = await ArtigosService.getAll()
    console.log('Resposta do ArtigosService.getAll:', response)
    
    // ArtigosService.getAll retorna ArtigoPaginationData com propriedade data
    artigos.value = response.data
    console.log('Artigos carregados:', artigos.value.length)
  } catch (error: any) {
    console.error('Erro ao carregar artigos:', error)
    console.error('Detalhes do erro:', error.response?.data)
    console.error('Status do erro:', error.response?.status)
    artigos.value = []
  } finally {
    loading.value = false
  }
}

// Ações
const handleAdd = () => {
  currentArtigo.value = undefined
  formTitle.value = 'Criar Novo Artigo'
  showForm.value = true
}

const handleEdit = (artigo: Artigo) => {
  currentArtigo.value = artigo
  formTitle.value = 'Editar Artigo'
  showForm.value = true
}

const handleDelete = (artigo: Artigo) => {
  currentArtigo.value = artigo
  showDeleteConfirm.value = true
}

const confirmDelete = async () => {
  if (!currentArtigo.value) return
  
  try {
    await ArtigosService.delete(currentArtigo.value.id!)
    await loadArtigos()
    showDeleteConfirm.value = false
    currentArtigo.value = undefined
  } catch (error) {
    console.error('Erro ao excluir artigo:', error)
  }
}

const handleFormSubmit = async (data: ArtigoFormData) => {
  console.log('🔥 handleFormSubmit CHAMADO!')
  console.log('📋 Dados recebidos:', data)
  
  try {
    if (currentArtigo.value) {
      // Editar
      console.log('✏️ Editando artigo ID:', currentArtigo.value.id)
      await ArtigosService.update(currentArtigo.value.id!, data)
    } else {
      // Criar novo
      console.log('➕ Criando novo artigo...')
      const resultado = await ArtigosService.create(data)
      console.log('✅ Artigo criado:', resultado)
    }
    
    console.log('🔄 Recarregando lista de artigos...')
    await loadArtigos()
    showForm.value = false
    currentArtigo.value = undefined
  } catch (error: any) {
    console.error('❌ Erro ao salvar artigo:', error)
    console.error('📡 Resposta do servidor:', error.response?.data)
    console.error('📊 Status do erro:', error.response?.status)
    throw error
  }
}

const handleFormCancel = () => {
  showForm.value = false
  currentArtigo.value = undefined
}
</script>

<template>
  <div class="space-y-6">
    <!-- Tabela de artigos -->
    <ArtigosTable
      :artigos="artigos"
      :loading="loading"
      @add="handleAdd"
      @edit="handleEdit"
      @delete="handleDelete"
    />

    <!-- Modal do Formulário -->
    <Dialog :open="showForm" @update:open="showForm = $event">
      <DialogContent class="max-w-2xl">
        <DialogHeader>
          <DialogTitle>{{ formTitle }}</DialogTitle>
          <DialogDescription>
            {{ currentArtigo ? 'Edite as informações do artigo' : 'Preencha as informações do novo artigo' }}
          </DialogDescription>
        </DialogHeader>
        
        <ArtigoForm
          :artigo="currentArtigo"
          :on-submit="handleFormSubmit"
          :on-cancel="handleFormCancel"
        />
      </DialogContent>
    </Dialog>

    <!-- Modal de Confirmação de Exclusão -->
    <AlertDialog :open="showDeleteConfirm" @update:open="showDeleteConfirm = $event">
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle>Confirmar Exclusão</AlertDialogTitle>
          <AlertDialogDescription>
            Tem certeza de que deseja excluir o artigo "{{ currentArtigo?.nome }}"?
            <br><strong>Esta ação não pode ser desfeita.</strong>
          </AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel>Cancelar</AlertDialogCancel>
          <AlertDialogAction 
            @click="confirmDelete"
            class="bg-red-600 hover:bg-red-700"
          >
            Excluir
          </AlertDialogAction>
        </AlertDialogFooter>
      </AlertDialogContent>
    </AlertDialog>
  </div>
</template>