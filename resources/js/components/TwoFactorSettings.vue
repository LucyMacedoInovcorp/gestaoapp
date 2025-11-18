<template>
  <Card>
    <CardHeader>
      <div class="flex items-center justify-between">
        <div>
          <CardTitle class="flex items-center gap-2">
            <Shield class="h-5 w-5" />
            Autenticação em Dois Fatores (2FA)
          </CardTitle>
          <CardDescription class="mt-2">
            Adicione uma camada extra de segurança à sua conta
          </CardDescription>
        </div>
        <Badge :variant="twoFactorEnabled ? 'default' : 'secondary'">
          {{ twoFactorEnabled ? 'Habilitado' : 'Desabilitado' }}
        </Badge>
      </div>
    </CardHeader>
    <CardContent class="space-y-6">
      <!-- Descrição -->
      <Alert>
        <Info class="h-4 w-4" />
        <AlertTitle>Como funciona?</AlertTitle>
        <AlertDescription>
          A autenticação em dois fatores adiciona uma camada extra de segurança, exigindo 
          um código gerado por um aplicativo autenticador (como Google Authenticator ou Authy) 
          além da sua senha.
        </AlertDescription>
      </Alert>

      <!-- Estado desabilitado -->
      <div v-if="!twoFactorEnabled && !showEnableForm" class="space-y-4">
        <p class="text-sm text-gray-600">
          Sua conta não está protegida com autenticação em dois fatores. 
          Habilite agora para aumentar a segurança.
        </p>
        <Button @click="startEnabling" class="flex items-center gap-2">
          <ShieldCheck class="h-4 w-4" />
          Habilitar 2FA
        </Button>
      </div>

      <!-- Formulário para habilitar -->
      <div v-if="!twoFactorEnabled && showEnableForm" class="space-y-6">
        <!-- Passo 1: Escanear QR Code -->
        <div v-if="step === 1" class="space-y-4">
          <div class="space-y-2">
            <h3 class="font-semibold">1. Escaneie o QR Code</h3>
            <p class="text-sm text-gray-600">
              Use um aplicativo autenticador (Google Authenticator, Authy, etc.) para escanear o código:
            </p>
            <div v-if="qrCode" class="flex justify-center p-4 bg-white border rounded-lg">
              <div v-html="qrCode"></div>
            </div>
            <div v-else class="flex justify-center p-8">
              <Loader2 class="h-8 w-8 animate-spin text-gray-400" />
            </div>
            <p class="text-xs text-gray-500 text-center">
              Ou insira manualmente a chave: <code class="bg-gray-100 px-2 py-1 rounded">{{ secretKey }}</code>
            </p>
          </div>

          <div class="space-y-2">
            <h3 class="font-semibold">2. Digite o código de verificação</h3>
            <Label for="code">Código de 6 dígitos</Label>
            <Input
              id="code"
              v-model="verificationCode"
              type="text"
              placeholder="000000"
              maxlength="6"
              @keyup.enter="confirmTwoFactor"
            />
          </div>

          <div class="flex gap-2">
            <Button @click="confirmTwoFactor" :disabled="verificationCode.length !== 6 || loading">
              <Loader2 v-if="loading" class="h-4 w-4 mr-2 animate-spin" />
              Confirmar e Habilitar
            </Button>
            <Button @click="cancelEnable" variant="outline">
              Cancelar
            </Button>
          </div>
        </div>

        <!-- Passo 2: Códigos de recuperação -->
        <div v-if="step === 2" class="space-y-4">
          <div class="space-y-2">
            <h3 class="font-semibold">1. Escaneie o QR Code</h3>
            <p class="text-sm text-gray-600">
              Use um aplicativo autenticador (Google Authenticator, Authy, etc.) para escanear o código:
            </p>
            <div v-if="qrCode" class="flex justify-center p-4 bg-white border rounded-lg">
              <div v-html="qrCode"></div>
            </div>
            <p class="text-xs text-gray-500 text-center">
              Ou insira manualmente a chave: <code class="bg-gray-100 px-2 py-1 rounded">{{ secretKey }}</code>
            </p>
          </div>

          <div class="space-y-2">
            <h3 class="font-semibold">2. Digite o código de verificação</h3>
            <Label for="code">Código de 6 dígitos</Label>
            <Input
              id="code"
              v-model="verificationCode"
              type="text"
              placeholder="000000"
              maxlength="6"
              @keyup.enter="confirmTwoFactor"
            />
          </div>

          <div class="flex gap-2">
            <Button @click="confirmTwoFactor" :disabled="verificationCode.length !== 6 || loading">
              <Loader2 v-if="loading" class="h-4 w-4 mr-2 animate-spin" />
              Confirmar e Habilitar
            </Button>
            <Button @click="cancelEnable" variant="outline">
              Cancelar
            </Button>
          </div>
        </div>

        <!-- Passo 3: Códigos de recuperação -->
        <div v-if="step === 3" class="space-y-4">
          <Alert variant="default">
            <CheckCircle class="h-4 w-4" />
            <AlertTitle>2FA Habilitado com Sucesso!</AlertTitle>
            <AlertDescription>
              Salve estes códigos de recuperação em um local seguro. 
              Você pode usá-los para acessar sua conta se perder acesso ao aplicativo autenticador.
            </AlertDescription>
          </Alert>

          <div class="bg-gray-50 p-4 rounded-lg border">
            <div class="flex justify-between items-center mb-2">
              <h3 class="font-semibold">Códigos de Recuperação</h3>
              <Button @click="copyRecoveryCodes" variant="outline" size="sm">
                <Copy class="h-4 w-4 mr-2" />
                Copiar
              </Button>
            </div>
            <div class="grid grid-cols-2 gap-2 font-mono text-sm">
              <div v-for="(code, index) in recoveryCodes" :key="index" class="bg-white p-2 rounded border">
                {{ code }}
              </div>
            </div>
          </div>

          <Button @click="finishSetup" class="w-full">
            Concluir
          </Button>
        </div>
      </div>

      <!-- Estado habilitado -->
      <div v-if="twoFactorEnabled" class="space-y-4">
        <Alert>
          <CheckCircle class="h-4 w-4" />
          <AlertTitle>Sua conta está protegida!</AlertTitle>
          <AlertDescription>
            A autenticação em dois fatores está ativa. Você precisará do código do seu 
            aplicativo autenticador ao fazer login.
          </AlertDescription>
        </Alert>

        <div class="flex gap-2">
          <Button @click="showRecoveryCodes" variant="outline">
            <Key class="h-4 w-4 mr-2" />
            Ver Códigos de Recuperação
          </Button>
          <Button @click="regenerateRecoveryCodesPrompt" variant="outline">
            <RefreshCw class="h-4 w-4 mr-2" />
            Regenerar Códigos
          </Button>
          <Button @click="disableTwoFactorPrompt" variant="destructive">
            <ShieldOff class="h-4 w-4 mr-2" />
            Desabilitar 2FA
          </Button>
        </div>
      </div>
    </CardContent>

    <!-- Dialog para mostrar códigos de recuperação -->
    <Dialog v-model:open="showRecoveryCodesDialog">
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Códigos de Recuperação</DialogTitle>
          <DialogDescription>
            Guarde estes códigos em local seguro. Cada código pode ser usado apenas uma vez.
          </DialogDescription>
        </DialogHeader>
        
        <div class="space-y-4">
          <div class="bg-gray-50 p-4 rounded-lg border">
            <div class="flex justify-between items-center mb-2">
              <p class="text-sm font-semibold">Seus códigos:</p>
              <Button @click="copyRecoveryCodes" variant="outline" size="sm">
                <Copy class="h-4 w-4 mr-2" />
                Copiar
              </Button>
            </div>
            <div class="grid grid-cols-2 gap-2 font-mono text-sm">
              <div v-for="(code, index) in recoveryCodes" :key="index" class="bg-white p-2 rounded border">
                {{ code }}
              </div>
            </div>
          </div>
        </div>

        <DialogFooter>
          <Button @click="showRecoveryCodesDialog = false">Fechar</Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>

    <!-- Dialog para desabilitar 2FA -->
    <Dialog v-model:open="showDisableDialog">
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Desabilitar Autenticação em Dois Fatores</DialogTitle>
          <DialogDescription>
            Tem certeza que deseja desabilitar a autenticação em dois fatores? 
            Sua conta ficará menos segura.
          </DialogDescription>
        </DialogHeader>
        
        <div class="space-y-4">
          <div class="space-y-2">
            <Label for="disable-password">Confirme sua senha</Label>
            <Input
              id="disable-password"
              v-model="disablePassword"
              type="password"
              placeholder="Digite sua senha"
            />
          </div>
        </div>

        <DialogFooter>
          <Button @click="showDisableDialog = false" variant="outline">Cancelar</Button>
          <Button @click="disableTwoFactor" variant="destructive" :disabled="!disablePassword || loading">
            <Loader2 v-if="loading" class="h-4 w-4 mr-2 animate-spin" />
            Desabilitar
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  </Card>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { 
  Shield, ShieldCheck, ShieldOff, Info, CheckCircle, Key, 
  RefreshCw, Copy, Loader2 
} from 'lucide-vue-next';
import { twoFactorService } from '@/services/twoFactorService';
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore();

// Estados
const twoFactorEnabled = ref(false);
const showEnableForm = ref(false);
const step = ref(1);
const password = ref('');
const qrCode = ref('');
const secretKey = ref('');
const verificationCode = ref('');
const recoveryCodes = ref<string[]>([]);
const loading = ref(false);
const showRecoveryCodesDialog = ref(false);
const showDisableDialog = ref(false);
const disablePassword = ref('');

// Verificar status do 2FA
const checkTwoFactorStatus = async () => {
  try {
    twoFactorEnabled.value = await twoFactorService.checkStatus();
  } catch (error) {
    console.error('Erro ao verificar status 2FA:', error);
  }
};

// Iniciar processo de habilitação
const startEnabling = async () => {
  showEnableForm.value = true;
  loading.value = true;
  
  try {
    // Habilitar 2FA (sem senha porque confirmPassword está false)
    await twoFactorService.enable('');
    
    // Obter QR Code
    const qrData = await twoFactorService.getQrCode();
    qrCode.value = qrData.svg;
    secretKey.value = qrData.secret;
    
    step.value = 1;
  } catch (error: any) {
    console.error('Erro ao habilitar 2FA:', error);
    alert(error.response?.data?.message || 'Erro ao habilitar 2FA.');
    showEnableForm.value = false;
  } finally {
    loading.value = false;
  }
};

// Confirmar 2FA
const confirmTwoFactor = async () => {
  if (verificationCode.value.length !== 6) return;
  
  loading.value = true;
  try {
    await twoFactorService.confirm(verificationCode.value);
    
    // Obter códigos de recuperação
    recoveryCodes.value = await twoFactorService.getRecoveryCodes();
    
    step.value = 2;
    verificationCode.value = '';
  } catch (error: any) {
    console.error('Erro ao confirmar 2FA:', error);
    alert(error.response?.data?.message || 'Código inválido. Tente novamente.');
  } finally {
    loading.value = false;
  }
};

// Finalizar configuração
const finishSetup = () => {
  showEnableForm.value = false;
  step.value = 1;
  twoFactorEnabled.value = true;
  recoveryCodes.value = [];
  
  // Mostrar mensagem de sucesso
  alert('Autenticação em dois fatores habilitada com sucesso! A partir de agora, você precisará do código do aplicativo autenticador ao fazer login.');
  
  // Recarregar dados do usuário
  authStore.checkAuth();
};

// Cancelar habilitação
const cancelEnable = () => {
  showEnableForm.value = false;
  step.value = 1;
  password.value = '';
  qrCode.value = '';
  secretKey.value = '';
  verificationCode.value = '';
};

// Mostrar códigos de recuperação
const showRecoveryCodes = async () => {
  loading.value = true;
  try {
    recoveryCodes.value = await twoFactorService.getRecoveryCodes();
    showRecoveryCodesDialog.value = true;
  } catch (error) {
    console.error('Erro ao obter códigos de recuperação:', error);
    alert('Erro ao obter códigos de recuperação.');
  } finally {
    loading.value = false;
  }
};

// Regenerar códigos de recuperação
const regenerateRecoveryCodesPrompt = async () => {
  if (!confirm('Deseja regenerar os códigos de recuperação? Os códigos antigos deixarão de funcionar.')) {
    return;
  }
  
  loading.value = true;
  try {
    recoveryCodes.value = await twoFactorService.regenerateRecoveryCodes();
    showRecoveryCodesDialog.value = true;
    alert('Códigos de recuperação regenerados com sucesso!');
  } catch (error) {
    console.error('Erro ao regenerar códigos:', error);
    alert('Erro ao regenerar códigos de recuperação.');
  } finally {
    loading.value = false;
  }
};

// Copiar códigos de recuperação
const copyRecoveryCodes = () => {
  const codes = recoveryCodes.value.join('\n');
  navigator.clipboard.writeText(codes);
  alert('Códigos copiados para a área de transferência!');
};

// Prompt para desabilitar
const disableTwoFactorPrompt = () => {
  disablePassword.value = '';
  showDisableDialog.value = true;
};

// Desabilitar 2FA
const disableTwoFactor = async () => {
  if (!disablePassword.value) return;
  
  loading.value = true;
  try {
    await twoFactorService.disable(disablePassword.value);
    
    twoFactorEnabled.value = false;
    showDisableDialog.value = false;
    disablePassword.value = '';
    
    alert('Autenticação em dois fatores desabilitada.');
    
    // Recarregar dados do usuário
    authStore.checkAuth();
  } catch (error: any) {
    console.error('Erro ao desabilitar 2FA:', error);
    alert(error.response?.data?.message || 'Erro ao desabilitar 2FA. Verifique sua senha.');
  } finally {
    loading.value = false;
  }
};

// Lifecycle
onMounted(() => {
  checkTwoFactorStatus();
});
</script>
