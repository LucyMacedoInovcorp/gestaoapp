<template>
  <form @submit="onSubmit" class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Nome -->
      <FormField v-slot="{ componentField }" name="name">
        <FormItem>
          <FormLabel>Nome *</FormLabel>
          <FormControl>
            <Input 
              v-bind="componentField" 
              placeholder="Digite o nome completo" 
            />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Email -->
      <FormField v-slot="{ componentField }" name="email">
        <FormItem>
          <FormLabel>Email *</FormLabel>
          <FormControl>
            <Input 
              v-bind="componentField" 
              type="email"
              placeholder="exemplo@email.com" 
            />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Telemóvel -->
      <FormField v-slot="{ componentField }" name="telemovel">
        <FormItem>
          <FormLabel>Telemóvel</FormLabel>
          <FormControl>
            <Input 
              v-bind="componentField" 
              placeholder="+351 912 345 678" 
            />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Grupo de Permissões -->
      <FormField v-slot="{ componentField }" name="grupo_permissoes_id">
        <FormItem>
          <FormLabel>Grupo de Permissões</FormLabel>
          <Select v-bind="componentField" @update:model-value="componentField['onUpdate:modelValue']">
            <FormControl>
              <SelectTrigger>
                <SelectValue placeholder="Selecionar grupo (opcional)" />
              </SelectTrigger>
            </FormControl>
            <SelectContent>
              <SelectItem 
                v-for="grupo in (gruposPermissoes || [])" 
                :key="`form-grupo-${grupo.id}`"
                :value="grupo.id?.toString()"
              >
                {{ grupo.nome }}
              </SelectItem>
            </SelectContent>
          </Select>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Password (apenas para criação) -->
      <FormField v-if="!utilizador" v-slot="{ componentField }" name="password">
        <FormItem>
          <FormLabel>Password *</FormLabel>
          <FormControl>
            <Input 
              v-bind="componentField" 
              type="password"
              placeholder="Digite a password" 
            />
          </FormControl>
          <FormDescription>
            Mínimo 8 caracteres
          </FormDescription>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Confirmação de Password (apenas para criação) -->
      <FormField v-if="!utilizador" v-slot="{ componentField }" name="password_confirmation">
        <FormItem>
          <FormLabel>Confirmar Password *</FormLabel>
          <FormControl>
            <Input 
              v-bind="componentField" 
              type="password"
              placeholder="Confirme a password" 
            />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Password (para edição - opcional) -->
      <FormField v-if="utilizador" v-slot="{ componentField }" name="password">
        <FormItem>
          <FormLabel>Nova Password</FormLabel>
          <FormControl>
            <Input 
              v-bind="componentField" 
              type="password"
              placeholder="Deixe vazio para manter a atual" 
            />
          </FormControl>
          <FormDescription>
            Deixe vazio se não quiser alterar a password
          </FormDescription>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Confirmação de Password (para edição) -->
      <FormField v-if="utilizador && form.values.password" v-slot="{ componentField }" name="password_confirmation">
        <FormItem>
          <FormLabel>Confirmar Nova Password</FormLabel>
          <FormControl>
            <Input 
              v-bind="componentField" 
              type="password"
              placeholder="Confirme a nova password" 
            />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Estado -->
      <FormField v-slot="{ componentField }" name="estado">
        <FormItem>
          <FormLabel>Estado *</FormLabel>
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
    </div>

    <!-- Botões de Ação -->
    <div class="flex justify-end gap-3 pt-6 border-t">
      <Button type="button" variant="outline" @click="emit('cancel')">
        Cancelar
      </Button>
      <Button type="submit" :disabled="enviando">
        <Loader2 v-if="enviando" class="w-4 h-4 mr-2 animate-spin" />
        {{ utilizador ? 'Atualizar' : 'Criar' }} Utilizador
      </Button>
    </div>
  </form>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { useForm } from 'vee-validate';
import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { FormControl, FormDescription, FormField, FormItem, FormLabel, FormMessage } from '@/components/ui/form';
import { Loader2 } from 'lucide-vue-next';
import type { User, UserForm } from '@/types/utilizadores';

// Props
interface Props {
  utilizador?: User | null;
  gruposPermissoes?: Array<{ id: number; nome: string }>;
}

const props = withDefaults(defineProps<Props>(), {
  utilizador: null,
  gruposPermissoes: () => []
});

// Emits
const emit = defineEmits<{
  submit: [data: UserForm];
  cancel: [];
}>();

// Estados
const enviando = ref(false);

// Schema de validação
const formSchema = toTypedSchema(
  z.object({
    name: z.string().min(1, 'Nome é obrigatório').min(2, 'Nome deve ter pelo menos 2 caracteres'),
    email: z.string().min(1, 'Email é obrigatório').email('Email inválido'),
    telemovel: z.string().optional(),
    grupo_permissoes_id: z.union([z.string(), z.number(), z.null(), z.undefined()]).optional().nullable(),
    estado: z.enum(['ativo', 'inativo'], {
      required_error: 'Estado é obrigatório'
    }),
    password: props.utilizador 
      ? z.string().optional().refine((val) => !val || val.length >= 8, 'Password deve ter pelo menos 8 caracteres')
      : z.string().min(8, 'Password deve ter pelo menos 8 caracteres'),
    password_confirmation: props.utilizador
      ? z.string().optional()
      : z.string().min(1, 'Confirmação de password é obrigatória')
  }).refine((data) => {
    // Validar confirmação de password apenas se password foi fornecida
    if (data.password && data.password.length > 0) {
      return data.password === data.password_confirmation;
    }
    return true;
  }, {
    message: 'As passwords não coincidem',
    path: ['password_confirmation']
  })
);

// Form
const form = useForm({
  validationSchema: formSchema,
  initialValues: {
    name: props.utilizador?.name || '',
    email: props.utilizador?.email || '',
    telemovel: props.utilizador?.telemovel || '',
    grupo_permissoes_id: props.utilizador?.roles?.[0]?.id?.toString() || undefined,
    estado: props.utilizador?.estado || 'ativo',
    password: '',
    password_confirmation: '',
  },
});

// Watch para resetar confirmação quando password muda
watch(() => form.values.password, () => {
  if (props.utilizador) {
    form.setFieldValue('password_confirmation', '');
  }
});

// Função de submit
const handleSubmit = form.handleSubmit(async (values) => {
  try {
    enviando.value = true;
    
    // Preparar dados convertendo tipos
    const dados: Partial<UserForm> = {
      name: values.name,
      email: values.email,
      estado: values.estado,
    };
    
    // Adicionar telemóvel se fornecido
    if (values.telemovel && values.telemovel.trim() !== '') {
      dados.telemovel = values.telemovel;
    }
    
    // Converter grupo_permissoes_id de string para number se não estiver vazio
    if (values.grupo_permissoes_id) {
      if (typeof values.grupo_permissoes_id === 'string') {
        dados.grupo_permissoes_id = Number(values.grupo_permissoes_id);
      } else if (typeof values.grupo_permissoes_id === 'number') {
        dados.grupo_permissoes_id = values.grupo_permissoes_id;
      }
    }
    
    // Adicionar password apenas se fornecida
    if (values.password && values.password.trim() !== '') {
      dados.password = values.password;
      dados.password_confirmation = values.password_confirmation;
    } else if (!props.utilizador) {
      // Se é criação e não tem password, é erro (não deveria acontecer)
      throw new Error('Password é obrigatória para criar utilizador');
    }
    
    console.log('Enviando dados:', dados);
    emit('submit', dados as UserForm);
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
</script>