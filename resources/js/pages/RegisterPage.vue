<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { empresaService } from '@/services/empresaService'
import type { EmpresaResponse } from '@/types/empresa'
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import Alert from '@/components/ui/alert/Alert.vue'
import AlertDescription from '@/components/ui/alert/AlertDescription.vue'
import { Lock, Mail, User, AlertCircle } from 'lucide-vue-next'

const router = useRouter()
const authStore = useAuthStore()

const empresa = ref<EmpresaResponse | null>(null)
const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const loading = ref(false)
const error = ref<string | null>(null)
const errors = ref<Record<string, string[]>>({})

onMounted(async () => {
  try {
    empresa.value = await empresaService.getEmpresa()
  } catch (err) {
    console.error('Erro ao carregar empresa:', err)
  }
})

const handleSubmit = async () => {
  error.value = null
  errors.value = {}
  loading.value = true

  try {
    await authStore.register(form)
    router.push('/')
  } catch (err: any) {
    console.error('Erro no registro:', err)
    
    // Tratar diferentes tipos de erro
    if (err.response?.status === 422) {
      // Erros de validação
      errors.value = err.response.data.errors || {}
      error.value = 'Por favor, corrija os erros abaixo.'
    } else if (err.response?.data?.message) {
      error.value = err.response.data.message
    } else {
      error.value = 'Erro ao criar conta. Por favor, tente novamente.'
    }
  } finally {
    loading.value = false
  }
}

const getFieldError = (field: string): string | null => {
  return errors.value[field]?.[0] || null
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 p-4">
    <div class="w-full max-w-md">
      <!-- Logo -->
      <div class="flex justify-center mb-8">
        <img 
          :src="empresa?.logotipo_url || '/assets/images/techhardware-pro-logo-hd.svg'" 
          :alt="empresa?.nome || 'TechHardware Pro'" 
          class="h-20 w-auto drop-shadow-lg"
        />
      </div>

      <!-- Card de Registro -->
      <Card class="shadow-xl">
        <CardHeader class="space-y-1">
          <CardTitle class="text-2xl font-bold text-center">
            Criar Conta
          </CardTitle>
          <CardDescription class="text-center">
            Preencha os dados para criar sua conta
          </CardDescription>
        </CardHeader>

        <form @submit.prevent="handleSubmit">
          <CardContent class="space-y-4">
            <!-- Alerta de erro -->
            <Alert v-if="error" variant="destructive" class="mb-4">
              <AlertCircle class="h-4 w-4" />
              <AlertDescription>{{ error }}</AlertDescription>
            </Alert>

            <!-- Nome -->
            <div class="space-y-2">
              <Label for="name">Nome Completo</Label>
              <div class="relative">
                <User class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                <Input
                  id="name"
                  v-model="form.name"
                  type="text"
                  placeholder="Seu nome completo"
                  class="pl-10"
                  :class="{ 'border-red-500': getFieldError('name') }"
                  required
                  autocomplete="name"
                  :disabled="loading"
                />
              </div>
              <p v-if="getFieldError('name')" class="text-sm text-red-500">
                {{ getFieldError('name') }}
              </p>
            </div>

            <!-- Email -->
            <div class="space-y-2">
              <Label for="email">Email</Label>
              <div class="relative">
                <Mail class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                <Input
                  id="email"
                  v-model="form.email"
                  type="email"
                  placeholder="seu@email.com"
                  class="pl-10"
                  :class="{ 'border-red-500': getFieldError('email') }"
                  required
                  autocomplete="email"
                  :disabled="loading"
                />
              </div>
              <p v-if="getFieldError('email')" class="text-sm text-red-500">
                {{ getFieldError('email') }}
              </p>
            </div>

            <!-- Senha -->
            <div class="space-y-2">
              <Label for="password">Senha</Label>
              <div class="relative">
                <Lock class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                <Input
                  id="password"
                  v-model="form.password"
                  type="password"
                  placeholder="••••••••"
                  class="pl-10"
                  :class="{ 'border-red-500': getFieldError('password') }"
                  required
                  autocomplete="new-password"
                  :disabled="loading"
                />
              </div>
              <p v-if="getFieldError('password')" class="text-sm text-red-500">
                {{ getFieldError('password') }}
              </p>
            </div>

            <!-- Confirmar Senha -->
            <div class="space-y-2">
              <Label for="password_confirmation">Confirmar Senha</Label>
              <div class="relative">
                <Lock class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                <Input
                  id="password_confirmation"
                  v-model="form.password_confirmation"
                  type="password"
                  placeholder="••••••••"
                  class="pl-10"
                  required
                  autocomplete="new-password"
                  :disabled="loading"
                />
              </div>
            </div>
          </CardContent>

          <CardFooter class="flex flex-col space-y-4">
            <Button 
              type="submit" 
              class="w-full"
              :disabled="loading"
            >
              <span v-if="loading">Criando conta...</span>
              <span v-else>Criar Conta</span>
            </Button>

            <!-- Link para login -->
            <div class="text-center text-sm text-muted-foreground">
              Já tem uma conta?
              <router-link to="/login" class="text-primary hover:underline ml-1 font-medium">
                Entrar
              </router-link>
            </div>
          </CardFooter>
        </form>
      </Card>

      <!-- Footer -->
      <p class="text-center text-sm text-muted-foreground mt-6">
        © {{ new Date().getFullYear() }} TechHardware Pro. Todos os direitos reservados.
      </p>
    </div>
  </div>
</template>
