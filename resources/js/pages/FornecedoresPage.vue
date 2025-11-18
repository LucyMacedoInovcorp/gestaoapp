<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { TipoEntidade, type Entidade, type EntidadeFormData } from '@/types/entidades'
import { EntidadesService } from '@/data/entidades'
import EntidadesTable from '@/components/EntidadesTable.vue'
import EntidadeFormSimple from '@/components/EntidadeFormSimple.vue'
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
const entidades = ref<Entidade[]>([])
const loading = ref(true)
const showForm = ref(false)
const showDeleteConfirm = ref(false)
const currentEntidade = ref<Entidade | undefined>()
const formTitle = ref('')

// Carregar dados
onMounted(async () => {
  await loadEntidades()
})

const loadEntidades = async () => {
  try {
    loading.value = true
    entidades.value = await EntidadesService.getAll()
  } catch (error) {
    console.error('Erro ao carregar entidades:', error)
  } finally {
    loading.value = false
  }
}

// Ações
const handleAdd = () => {
  currentEntidade.value = undefined
  formTitle.value = 'Criar Novo Fornecedor'
  showForm.value = true
}

const handleEdit = (entidade: Entidade) => {
  console.log('✏️ handleEdit chamado com entidade:', entidade)
  console.log('🆔 entidade.id:', entidade.id)
  console.log('📊 Tipo da entidade.id:', typeof entidade.id)
  
  currentEntidade.value = entidade
  formTitle.value = 'Editar Fornecedor'
  showForm.value = true
  
  console.log('✅ currentEntidade.value definido como:', currentEntidade.value)
  console.log('🆔 currentEntidade.value.id:', currentEntidade.value.id)
}

const handleDelete = (entidade: Entidade) => {
  currentEntidade.value = entidade
  showDeleteConfirm.value = true
}

const confirmDelete = async () => {
  if (!currentEntidade.value) return
  
  try {
    await EntidadesService.delete(currentEntidade.value.id!)
    await loadEntidades()
    showDeleteConfirm.value = false
    currentEntidade.value = undefined
    alert('✅ Fornecedor eliminado com sucesso!')
  } catch (error) {
    console.error('Erro ao eliminar entidade:', error)
    alert('Erro ao eliminar entidade. Tente novamente.')
  }
}

const handleFormSubmit = async (data: EntidadeFormData) => {
  console.log('🔥 FornecedoresPage.handleFormSubmit chamado')
  console.log('📋 Data recebida:', data)
  console.log('🏢 currentEntidade.value:', currentEntidade.value)
  console.log('🆔 currentEntidade.value?.id:', currentEntidade.value?.id)
  
  try {
    if (currentEntidade.value) {
      // Editar
      console.log('✏️ Modo edição - ID:', currentEntidade.value.id)
      if (!currentEntidade.value.id) {
        throw new Error('ID da entidade não encontrado')
      }
      await EntidadesService.update(currentEntidade.value.id, data)
      alert('✅ Fornecedor atualizado com sucesso!')
    } else {
      // Criar novo
      console.log('➕ Modo criação')
      await EntidadesService.create(data)
      alert('✅ Fornecedor criado com sucesso!')
    }
    
    await loadEntidades()
    showForm.value = false
    currentEntidade.value = undefined
  } catch (error) {
    console.error('❌ Erro ao salvar entidade:', error)
    console.error('📊 Tipo do erro:', typeof error)
    console.error('📋 Error stack:', (error as Error)?.stack)
    alert('Erro ao salvar entidade: ' + (error as Error).message)
  }
}

const handleFormCancel = () => {
  showForm.value = false
  currentEntidade.value = undefined
}
</script>

<template>
  <div class="space-y-6">
    <!-- Tabela de entidades -->
    <EntidadesTable
      :entidades="entidades"
      :loading="loading"
      :tipo-filtro="TipoEntidade.FORNECEDOR"
      @add="handleAdd"
      @edit="handleEdit"
      @delete="handleDelete"
    />

    <!-- Modal do Formulário -->
    <Dialog :open="showForm" @update:open="showForm = $event">
      <DialogContent class="sm:max-w-4xl max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>{{ formTitle }}</DialogTitle>
          <DialogDescription>
            {{ currentEntidade ? 'Edite os dados do fornecedor abaixo.' : 'Preencha os dados para criar um novo fornecedor.' }}
          </DialogDescription>
        </DialogHeader>
        
        <EntidadeFormSimple
          :entidade="currentEntidade"
          :tipo-inicial="TipoEntidade.FORNECEDOR"
          :on-submit="handleFormSubmit"
          :on-cancel="handleFormCancel"
        />
      </DialogContent>
    </Dialog>

    <!-- Modal de Confirmação de Eliminação -->
    <AlertDialog :open="showDeleteConfirm" @update:open="showDeleteConfirm = $event">
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle>Tem certeza?</AlertDialogTitle>
          <AlertDialogDescription>
            Esta ação não pode ser desfeita. O fornecedor "{{ currentEntidade?.nome }}" 
            será permanentemente eliminado do sistema.
          </AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel @click="showDeleteConfirm = false">
            Cancelar
          </AlertDialogCancel>
          <AlertDialogAction @click="confirmDelete" class="bg-red-600 hover:bg-red-700">
            Eliminar
          </AlertDialogAction>
        </AlertDialogFooter>
      </AlertDialogContent>
    </AlertDialog>
  </div>
</template>