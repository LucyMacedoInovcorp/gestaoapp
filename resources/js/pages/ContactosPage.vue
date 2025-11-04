<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { type Contacto, type ContactoFormData } from '@/types/contactos'
import { ContactosService } from '@/data/contactos'
import ContactosTable from '@/components/ContactosTable.vue'
import ContactoForm from '@/components/ContactoForm.vue'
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
const contactos = ref<Contacto[]>([])
const loading = ref(true)
const showForm = ref(false)
const showDeleteConfirm = ref(false)
const currentContacto = ref<Contacto | undefined>()
const formTitle = ref('')

// Carregar dados
onMounted(async () => {
  await loadContactos()
})

const loadContactos = async () => {
  try {
    loading.value = true
    contactos.value = await ContactosService.getAll()
  } catch (error) {
    console.error('Erro ao carregar contactos:', error)
  } finally {
    loading.value = false
  }
}

// Ações
const handleAdd = () => {
  currentContacto.value = undefined
  formTitle.value = 'Criar Novo Contacto'
  showForm.value = true
}

const handleEdit = (contacto: Contacto) => {
  currentContacto.value = contacto
  formTitle.value = 'Editar Contacto'
  showForm.value = true
}

const handleDelete = (contacto: Contacto) => {
  currentContacto.value = contacto
  showDeleteConfirm.value = true
}

const confirmDelete = async () => {
  if (!currentContacto.value) return
  
  try {
    await ContactosService.delete(currentContacto.value.id!)
    await loadContactos()
    showDeleteConfirm.value = false
    currentContacto.value = undefined
  } catch (error) {
    console.error('Erro ao eliminar contacto:', error)
    alert('Erro ao eliminar contacto. Tente novamente.')
  }
}

const handleFormSubmit = async (data: ContactoFormData) => {
  try {
    if (currentContacto.value) {
      // Editar
      await ContactosService.update(currentContacto.value.id!, data)
    } else {
      // Criar novo
      await ContactosService.create(data)
    }
    
    await loadContactos()
    showForm.value = false
    currentContacto.value = undefined
  } catch (error) {
    console.error('Erro ao salvar contacto:', error)
    alert('Erro ao salvar contacto: ' + (error as Error).message)
  }
}

const handleFormCancel = () => {
  showForm.value = false
  currentContacto.value = undefined
}
</script>

<template>
  <div class="space-y-6">
    <!-- Tabela de contactos -->
    <ContactosTable
      :contactos="contactos"
      :loading="loading"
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
            {{ currentContacto ? 'Edite os dados do contacto abaixo.' : 'Preencha os dados para criar um novo contacto.' }}
          </DialogDescription>
        </DialogHeader>
        
        <ContactoForm
          :contacto="currentContacto"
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
            Esta ação não pode ser desfeita. O contacto "{{ currentContacto?.nome }} {{ currentContacto?.apelido }}" 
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