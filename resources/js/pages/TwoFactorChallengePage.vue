<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div>
        <div class="flex justify-center">
          <img 
            v-if="empresa?.logotipo_url" 
            :src="empresa.logotipo_url" 
            alt="Logo" 
            class="h-16 w-auto"
          />
        </div>
        <h2 class="mt-6 text-center text-3xl font-bold text-gray-900">
          Autenticação em Dois Fatores
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
          Digite o código de 6 dígitos do seu aplicativo autenticador
        </p>
      </div>

      <!-- Tabs para alternar entre código e recovery -->
      <div class="flex gap-2 border-b">
        <button
          @click="useRecovery = false"
          :class="[
            'flex-1 py-2 text-sm font-medium border-b-2 transition-colors',
            !useRecovery 
              ? 'border-blue-500 text-blue-600' 
              : 'border-transparent text-gray-500 hover:text-gray-700'
          ]"
        >
          Código do App
        </button>
        <button
          @click="useRecovery = true"
          :class="[
            'flex-1 py-2 text-sm font-medium border-b-2 transition-colors',
            useRecovery 
              ? 'border-blue-500 text-blue-600' 
              : 'border-transparent text-gray-500 hover:text-gray-700'
          ]"
        >
          Código de Recuperação
        </button>
      </div>

      <form @submit.prevent="handleSubmit" class="mt-8 space-y-6">
        <!-- Mensagem de erro -->
        <Alert v-if="error" variant="destructive">
          <AlertCircle class="h-4 w-4" />
          <AlertTitle>Erro</AlertTitle>
          <AlertDescription>{{ error }}</AlertDescription>
        </Alert>

        <!-- Código do Autenticador -->
        <div v-if="!useRecovery">
          <Label for="code">Código de Autenticação</Label>
          <Input
            id="code"
            v-model="code"
            type="text"
            inputmode="numeric"
            maxlength="6"
            placeholder="000000"
            required
            autofocus
            class="mt-2 text-center text-2xl tracking-widest"
            @input="formatCode"
          />
          <p class="mt-2 text-xs text-gray-500 text-center">
            Digite o código de 6 dígitos do Google Authenticator, Authy ou similar
          </p>
        </div>

        <!-- Código de Recuperação -->
        <div v-else>
          <Label for="recovery_code">Código de Recuperação</Label>
          <Input
            id="recovery_code"
            v-model="recoveryCode"
            type="text"
            placeholder="xxxx-xxxx-xxxx-xxxx"
            required
            autofocus
            class="mt-2 text-center font-mono"
          />
          <p class="mt-2 text-xs text-gray-500 text-center">
            Use um dos códigos de recuperação que você salvou ao configurar 2FA
          </p>
        </div>

        <div class="flex flex-col gap-3">
          <Button type="submit" :disabled="loading" class="w-full">
            <Loader2 v-if="loading" class="mr-2 h-4 w-4 animate-spin" />
            Verificar
          </Button>

          <Button type="button" @click="logout" variant="outline" class="w-full">
            <LogOut class="mr-2 h-4 w-4" />
            Voltar para Login
          </Button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { AlertCircle, Loader2, LogOut } from 'lucide-vue-next';
import { useAuthStore } from '@/stores/auth';
import { empresaService } from '@/services/empresaService';
import type { EmpresaResponse } from '@/types/empresa';
import axios from 'axios';

const router = useRouter();
const authStore = useAuthStore();

const code = ref('');
const recoveryCode = ref('');
const useRecovery = ref(false);
const loading = ref(false);
const error = ref('');
const empresa = ref<EmpresaResponse | null>(null);

const BASE_URL = 'http://127.0.0.1:8000';

const formatCode = (e: Event) => {
  const input = e.target as HTMLInputElement;
  code.value = input.value.replace(/\D/g, '').substring(0, 6);
};

const handleSubmit = async () => {
  error.value = '';
  loading.value = true;

  try {
    // Obter CSRF cookie
    await axios.get(`${BASE_URL}/sanctum/csrf-cookie`, {
      withCredentials: true,
    });

    // Preparar payload
    const payload = useRecovery.value
      ? { recovery_code: recoveryCode.value }
      : { code: code.value };

    // Enviar desafio 2FA (rota do Fortify, SEM prefixo /api)
    await axios.post(`${BASE_URL}/two-factor-challenge`, payload, {
      withCredentials: true,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      }
    });

    // Login bem-sucedido, verificar autenticação
    await authStore.fetchUser();
    
    // Redirecionar para home
    router.push('/');
  } catch (err: any) {
    console.error('Erro no 2FA:', err);
    error.value = err.response?.data?.message || 'Código inválido. Tente novamente.';
    
    // Limpar campos
    code.value = '';
    recoveryCode.value = '';
  } finally {
    loading.value = false;
  }
};

const logout = async () => {
  await authStore.logout();
  router.push('/login');
};

onMounted(async () => {
  // Carregar dados da empresa
  try {
    empresa.value = await empresaService.getEmpresa();
  } catch (error) {
    console.error('Erro ao carregar dados da empresa:', error);
  }
});
</script>
