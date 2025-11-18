<template>
  <form @submit="onSubmit" class="space-y-6">
    <!-- Nome do Grupo -->
    <FormField v-slot="{ componentField }" name="name">
      <FormItem>
        <FormLabel>Nome do Grupo *</FormLabel>
        <Select v-bind="componentField">
          <FormControl>
            <SelectTrigger>
              <SelectValue placeholder="Selecionar grupo de permissões" />
            </SelectTrigger>
          </FormControl>
          <SelectContent>
            <SelectItem value="Administrador">Administrador</SelectItem>
            <SelectItem value="Gestor">Gestor</SelectItem>
            <SelectItem value="Utilizador">Utilizador</SelectItem>
          </SelectContent>
        </Select>
        <FormMessage />
      </FormItem>
    </FormField>

    <!-- Estado -->
    <FormField v-slot="{ componentField }" name="estado">
      <FormItem>
        <FormLabel>Estado</FormLabel>
        <Select v-bind="componentField">
          <FormControl>
            <SelectTrigger>
              <SelectValue placeholder="Selecionar estado" />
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

    <!-- Permissões -->
    <div class="space-y-4">
      <Label class="text-base font-medium">Permissões</Label>
      <div v-if="carregandoPermissoes" class="flex justify-center py-4">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-gray-900"></div>
      </div>
      
      <div v-else-if="gruposPermissoesFiltrados.length > 0" class="max-h-[500px] overflow-y-auto pr-2 space-y-6">
        <div 
          v-for="grupo in gruposPermissoesFiltrados" 
          :key="grupo.key"
          class="border rounded-lg p-4 space-y-3"
        >
          <div class="flex items-center justify-between">
            <Label class="text-sm font-medium">{{ grupo.group }}</Label>
            <div class="flex gap-2">
              <Button
                type="button"
                @click="selecionarTodas(grupo.key)"
                variant="outline"
                size="sm"
                class="text-xs"
              >
                Todas
              </Button>
              <Button
                type="button"
                @click="desselecionarTodas(grupo.key)"
                variant="outline"
                size="sm"
                class="text-xs"
              >
                Nenhuma
              </Button>
            </div>
          </div>
          
          <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <FormField
              v-for="permission in grupo.permissions"
              :key="permission.name"
              v-slot="{ value, handleChange }"
              type="checkbox"
              :name="`permissions`"
              :unchecked-value="false"
              :value="permission.name"
            >
              <FormItem class="flex flex-row items-start space-x-3 space-y-0">
                <FormControl>
                  <Checkbox
                    :checked="value?.includes?.(permission.name) || false"
                    @update:checked="(checked: boolean) => handlePermissionChange(checked, permission.name, handleChange, value)"
                  />
                </FormControl>
                <div class="space-y-1 leading-none">
                  <FormLabel class="text-sm font-normal cursor-pointer">
                    {{ permission.display_name }}
                  </FormLabel>
                </div>
              </FormItem>
            </FormField>
          </div>
        </div>
      </div>
      
      <div v-else class="text-center py-4 text-gray-500">
        Nenhuma permissão disponível
      </div>
    </div>

    <!-- Botões -->
    <div class="flex justify-end gap-3 pt-4 border-t">
      <Button
        type="button"
        variant="outline"
        @click="$emit('cancel')"
        :disabled="enviando"
      >
        Cancelar
      </Button>
      <Button
        type="submit"
        :disabled="enviando"
        class="min-w-[100px]"
      >
        <div v-if="enviando" class="flex items-center gap-2">
          <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
          <span>A guardar...</span>
        </div>
        <span v-else>
          {{ role ? 'Atualizar' : 'Criar' }}
        </span>
      </Button>
    </div>
  </form>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import { useForm } from 'vee-validate';
import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';
import { rolesService } from '@/services/rolesService';
import type { Role, PermissionGroup, CreateRoleRequest } from '@/types/roles';

// Shadcn Components
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Checkbox } from '@/components/ui/checkbox';
import { FormControl, FormField, FormItem, FormLabel, FormMessage } from '@/components/ui/form';

// Props e Emits
interface Props {
  role?: Role | null;
}

const props = withDefaults(defineProps<Props>(), {
  role: null,
});

const emit = defineEmits<{
  submit: [dados: CreateRoleRequest];
  cancel: [];
}>();

// Estado
const enviando = ref(false);
const carregandoPermissoes = ref(false);
const gruposPermissoes = ref<PermissionGroup[]>([]);

// Computed para filtrar grupos "Outras" vazios
const gruposPermissoesFiltrados = computed(() => {
  return gruposPermissoes.value.filter(grupo => 
    grupo.group !== 'Outras' || (grupo.permissions && grupo.permissions.length > 0)
  );
});

// Schema de validação
const formSchema = toTypedSchema(z.object({
  name: z.string()
    .min(1, 'Nome é obrigatório')
    .min(2, 'Nome deve ter pelo menos 2 caracteres')
    .max(255, 'Nome deve ter no máximo 255 caracteres'),
  estado: z.enum(['ativo', 'inativo']),
  permissions: z.array(z.string()).default([]),
}));

// Configurar formulário
const form = useForm({
  validationSchema: formSchema,
  initialValues: {
    name: '',
    estado: 'ativo' as const,
    permissions: [] as string[],
  },
});

// Handler de submit do formulário
const handleSubmit = form.handleSubmit(async (values) => {
  try {
    enviando.value = true;
    
    const dados: CreateRoleRequest = {
      name: values.name,
      estado: values.estado,
      permissions: values.permissions,
    };
    
    emit('submit', dados);
  } catch (error) {
    console.error('Erro ao submeter formulário:', error);
  } finally {
    enviando.value = false;
  }
});

// Handler para form nativo
const onSubmit = (event: Event) => {
  event.preventDefault();
  handleSubmit();
};

/**
 * Carregar permissões disponíveis
 */
const carregarPermissoes = async () => {
  try {
    carregandoPermissoes.value = true;
    const response = await rolesService.getPermissions();
    gruposPermissoes.value = response.permissions;
  } catch (error) {
    console.error('Erro ao carregar permissões:', error);
  } finally {
    carregandoPermissoes.value = false;
  }
};

/**
 * Manipular mudanças nas permissões
 */
const handlePermissionChange = (
  checked: boolean, 
  permissionName: string, 
  handleChange: (value: string[]) => void, 
  currentValue: string[]
) => {
  const currentPermissions = currentValue || [];
  
  if (checked) {
    // Adicionar permissão se não existir
    if (!currentPermissions.includes(permissionName)) {
      handleChange([...currentPermissions, permissionName]);
    }
  } else {
    // Remover permissão
    handleChange(currentPermissions.filter(p => p !== permissionName));
  }
};

/**
 * Selecionar todas as permissões de um grupo
 */
const selecionarTodas = (grupoKey: string) => {
  const grupo = gruposPermissoes.value.find(g => g.key === grupoKey);
  if (!grupo) return;
  
  const currentPermissions = form.values.permissions || [];
  const grupoPermissions = grupo.permissions.map(p => p.name);
  
  // Adicionar todas as permissões do grupo que ainda não estão selecionadas
  const novasPermissoes = [...currentPermissions];
  grupoPermissions.forEach(permission => {
    if (!novasPermissoes.includes(permission)) {
      novasPermissoes.push(permission);
    }
  });
  
  form.setFieldValue('permissions', novasPermissoes);
};

/**
 * Desselecionar todas as permissões de um grupo
 */
const desselecionarTodas = (grupoKey: string) => {
  const grupo = gruposPermissoes.value.find(g => g.key === grupoKey);
  if (!grupo) return;
  
  const currentPermissions = form.values.permissions || [];
  const grupoPermissions = grupo.permissions.map(p => p.name);
  
  // Remover todas as permissões do grupo
  const novasPermissoes = currentPermissions.filter(
    permission => !grupoPermissions.includes(permission)
  );
  
  form.setFieldValue('permissions', novasPermissoes);
};

/**
 * Preencher formulário quando role é passado
 */
watch(() => props.role, (newRole) => {
  if (newRole) {
    form.setValues({
      name: newRole.name,
      estado: 'ativo', // Assumindo que todos os roles existentes estão ativos
      permissions: newRole.permissions?.map(p => p.name) || [],
    });
  } else {
    form.resetForm();
  }
}, { immediate: true });

// Carregar dados na montagem
onMounted(() => {
  carregarPermissoes();
});
</script>