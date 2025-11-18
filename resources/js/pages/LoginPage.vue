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
import { Checkbox } from '@/components/ui/checkbox'
import Alert from '@/components/ui/alert/Alert.vue'
import AlertDescription from '@/components/ui/alert/AlertDescription.vue'
import { Lock, Mail, AlertCircle } from 'lucide-vue-next'

const router = useRouter()
const authStore = useAuthStore()

const empresa = ref<EmpresaResponse | null>(null)
const form = reactive({
  email: '',
  password: '',
  remember: false
})

const loading = ref(false)
const error = ref<string | null>(null)

onMounted(async () => {
  try {
    empresa.value = await empresaService.getEmpresa()
  } catch (err) {
    console.error('Erro ao carregar empresa:', err)
  }
})

const handleSubmit = async () => {
  error.value = null
  loading.value = true

  try {
    const result = await authStore.login(form)
    
    // Verificar se precisa de 2FA
    if (result && typeof result === 'object' && 'two_factor' in result && result.two_factor) {
      router.push('/two-factor-challenge')
      return
    }
    
    router.push('/')
  } catch (err: any) {
    console.error('Erro no login:', err)
    
    // Tratar diferentes tipos de erro
    if (err.response?.status === 422) {
      error.value = 'Email ou senha inválidos.'
    } else if (err.response?.status === 429) {
      error.value = 'Muitas tentativas de login. Por favor, aguarde alguns minutos.'
    } else if (err.response?.data?.message) {
      error.value = err.response.data.message
    } else {
      error.value = 'Erro ao fazer login. Por favor, tente novamente.'
    }
  } finally {
    loading.value = false
  }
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

      <!-- Card de Login -->
      <Card class="shadow-xl">
        <CardHeader class="space-y-1">
          <CardTitle class="text-2xl font-bold text-center">
            Entrar
          </CardTitle>
          <CardDescription class="text-center">
            Acesse sua conta TechHardware Pro
          </CardDescription>
        </CardHeader>

        <form @submit.prevent="handleSubmit">
          <CardContent class="space-y-4">
            <!-- Alerta de erro -->
            <Alert v-if="error" variant="destructive" class="mb-4">
              <AlertCircle class="h-4 w-4" />
              <AlertDescription>{{ error }}</AlertDescription>
            </Alert>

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
                  required
                  autocomplete="email"
                  :disabled="loading"
                />
              </div>
            </div>

            <!-- Senha -->
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <Label for="password">Senha</Label>
                <a 
                  href="/forgot-password" 
                  class="text-sm text-primary hover:underline"
                  tabindex="-1"
                >
                  Esqueceu a senha?
                </a>
              </div>
              <div class="relative">
                <Lock class="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                <Input
                  id="password"
                  v-model="form.password"
                  type="password"
                  placeholder="••••••••"
                  class="pl-10"
                  required
                  autocomplete="current-password"
                  :disabled="loading"
                />
              </div>
            </div>

            <!-- Lembrar-me -->
            <div class="flex items-center space-x-2">
              <Checkbox 
                id="remember" 
                v-model:checked="form.remember"
                :disabled="loading"
              />
              <Label 
                for="remember" 
                class="text-sm font-normal cursor-pointer"
              >
                Lembrar-me
              </Label>
            </div>
          </CardContent>

          <CardFooter class="flex flex-col space-y-4">
            <Button 
              type="submit" 
              class="w-full"
              :disabled="loading"
            >
              <span v-if="loading">Entrando...</span>
              <span v-else>Entrar</span>
            </Button>

            <!-- Link para registro -->
            <div class="text-center text-sm text-muted-foreground">
              Não tem uma conta?
              <router-link to="/register" class="text-primary hover:underline ml-1 font-medium">
                Criar conta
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
