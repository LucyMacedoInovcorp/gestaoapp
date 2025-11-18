<template>
  <div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-3xl font-bold tracking-tight">Configurações da Empresa</h1>
        <p class="text-gray-600">Personalize os dados que aparecem ao longo da aplicação</p>
      </div>
      <div class="flex gap-2">
        <Button 
          @click="guardarConfiguracao" 
          :disabled="carregandoGuardar || !formularioAlterado" 
          class="flex items-center gap-2"
        >
          <Save :class="['h-4 w-4', carregandoGuardar && 'animate-spin']" />
          {{ carregandoGuardar ? 'A guardar...' : 'Guardar' }}
        </Button>
        <Button @click="carregarDados" variant="outline" :disabled="carregando" class="flex items-center gap-2">
          <RefreshCw :class="['h-4 w-4', carregando && 'animate-spin']" />
          Atualizar
        </Button>
      </div>
    </div>

    <div v-if="carregando && !empresa" class="flex justify-center items-center py-12">
      <div class="flex items-center gap-2">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900"></div>
        <span class="text-lg">A carregar configurações...</span>
      </div>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Logotipo da Empresa -->
      <Card class="lg:col-span-1">
        <CardHeader>
          <CardTitle class="flex items-center gap-2">
            <Image class="h-5 w-5" />
            Logotipo da Empresa
          </CardTitle>
          <p class="text-sm text-gray-600">
            Imagem que aparece no login e documentos (máximo 2MB)
          </p>
        </CardHeader>
        <CardContent class="space-y-4">
          <!-- Preview do logotipo atual -->
          <div class="flex flex-col items-center space-y-4">
            <div class="w-32 h-32 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50">
              <img 
                v-if="empresa?.logotipo_url" 
                :src="empresa.logotipo_url" 
                :alt="empresa.nome"
                class="max-w-full max-h-full object-contain rounded"
              />
              <div v-else class="text-center">
                <ImageIcon class="h-12 w-12 text-gray-400 mx-auto mb-2" />
                <p class="text-sm text-gray-500">Sem logotipo</p>
              </div>
            </div>

            <!-- Upload de novo logotipo -->
            <div class="w-full space-y-2">
              <input 
                ref="fileInput"
                type="file" 
                accept="image/*" 
                @change="selecionarFicheiro"
                class="hidden"
              />
              
              <Button 
                @click="abrirSeletorFicheiro" 
                variant="outline" 
                class="w-full"
                :disabled="carregandoLogotipo"
              >
                <Upload class="h-4 w-4 mr-2" />
                {{ carregandoLogotipo ? 'A carregar...' : 'Carregar Logotipo' }}
              </Button>

              <Button 
                v-if="empresa?.logotipo_url" 
                @click="removerLogotipo"
                variant="destructive" 
                size="sm"
                class="w-full"
                :disabled="carregandoLogotipo"
              >
                <Trash2 class="h-4 w-4 mr-2" />
                Remover Logotipo
              </Button>
            </div>
          </div>

          <!-- Informações sobre o ficheiro -->
          <div v-if="ficheiroPrevisto" class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="flex items-center justify-between text-sm">
              <span class="font-medium">{{ ficheiroPrevisto.name }}</span>
              <span class="text-gray-500">{{ formatarTamanhoFicheiro(ficheiroPrevisto.size) }}</span>
            </div>
            <div class="mt-2 flex gap-2">
              <Button @click="confirmarUpload" size="sm">Confirmar</Button>
              <Button @click="cancelarUpload" variant="outline" size="sm">Cancelar</Button>
            </div>
          </div>
        </CardContent>
      </Card>

      <!-- Dados da Empresa -->
      <Card class="lg:col-span-2">
        <CardHeader>
          <CardTitle class="flex items-center gap-2">
            <Building class="h-5 w-5" />
            Dados da Empresa
          </CardTitle>
        </CardHeader>
        <CardContent>
          <form @submit.prevent="guardarConfiguracao" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- Nome da Empresa -->
              <div class="md:col-span-2">
                <Label for="nome">Nome da Empresa *</Label>
                <Input
                  id="nome"
                  v-model="formulario.nome"
                  placeholder="Digite o nome da empresa"
                  required
                  :class="erros.nome ? 'border-red-500' : ''"
                  @input="marcarFormularioAlterado"
                />
                <p v-if="erros.nome" class="text-sm text-red-500 mt-1">{{ erros.nome[0] }}</p>
              </div>

              <!-- Morada -->
              <div class="md:col-span-2">
                <Label for="morada">Morada</Label>
                <Input
                  id="morada"
                  v-model="formulario.morada"
                  placeholder="Digite a morada da empresa"
                  @input="marcarFormularioAlterado"
                />
                <p v-if="erros.morada" class="text-sm text-red-500 mt-1">{{ erros.morada[0] }}</p>
              </div>

              <!-- Código Postal -->
              <div>
                <Label for="codigo_postal">Código Postal</Label>
                <Input
                  id="codigo_postal"
                  v-model="formulario.codigo_postal"
                  placeholder="0000-000"
                  @input="marcarFormularioAlterado"
                />
                <p v-if="erros.codigo_postal" class="text-sm text-red-500 mt-1">{{ erros.codigo_postal[0] }}</p>
              </div>

              <!-- Localidade -->
              <div>
                <Label for="localidade">Localidade</Label>
                <Input
                  id="localidade"
                  v-model="formulario.localidade"
                  placeholder="Digite a localidade"
                  @input="marcarFormularioAlterado"
                />
                <p v-if="erros.localidade" class="text-sm text-red-500 mt-1">{{ erros.localidade[0] }}</p>
              </div>

              <!-- Número de Contribuinte -->
              <div class="md:col-span-2">
                <Label for="numero_contribuinte">Número de Contribuinte</Label>
                <Input
                  id="numero_contribuinte"
                  v-model="formulario.numero_contribuinte"
                  placeholder="Digite o NIF da empresa"
                  @input="marcarFormularioAlterado"
                />
                <p v-if="erros.numero_contribuinte" class="text-sm text-red-500 mt-1">{{ erros.numero_contribuinte[0] }}</p>
              </div>
            </div>
          </form>
        </CardContent>
      </Card>
    </div>

    <!-- Notificações -->
    <div v-if="mensagem" class="fixed bottom-4 right-4 z-50">
      <div :class="[
        'p-4 rounded-lg shadow-lg max-w-md',
        mensagem.tipo === 'sucesso' ? 'bg-green-50 border border-green-200 text-green-800' :
        mensagem.tipo === 'erro' ? 'bg-red-50 border border-red-200 text-red-800' :
        'bg-blue-50 border border-blue-200 text-blue-800'
      ]">
        <div class="flex items-center gap-2">
          <CheckCircle v-if="mensagem.tipo === 'sucesso'" class="h-5 w-5" />
          <XCircle v-else-if="mensagem.tipo === 'erro'" class="h-5 w-5" />
          <Info v-else class="h-5 w-5" />
          <span>{{ mensagem.texto }}</span>
          <Button @click="mensagem = null" variant="ghost" size="sm" class="ml-auto">
            <X class="h-4 w-4" />
          </Button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue';
import { empresaService } from '@/services/empresaService';
import type { EmpresaResponse, EmpresaFormData } from '@/types/empresa';

// Shadcn Components
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

// Ícones
import { 
  Save, RefreshCw, Image, Upload, Trash2, Building, CheckCircle, 
  XCircle, Info, X, ImageIcon
} from 'lucide-vue-next';

// Estado reativo
const carregando = ref(false);
const carregandoGuardar = ref(false);
const carregandoLogotipo = ref(false);
const formularioAlterado = ref(false);

const empresa = ref<EmpresaResponse | null>(null);
const fileInput = ref<HTMLInputElement>();
const ficheiroPrevisto = ref<File | null>(null);

const formulario = reactive<EmpresaFormData>({
  nome: '',
  morada: '',
  codigo_postal: '',
  localidade: '',
  numero_contribuinte: '',
});

const erros = ref<Record<string, string[]>>({});

const mensagem = ref<{
  tipo: 'sucesso' | 'erro' | 'info';
  texto: string;
} | null>(null);

/**
 * Carregar dados da empresa
 */
const carregarDados = async () => {
  try {
    carregando.value = true;
    erros.value = {};
    
    const dados = await empresaService.getEmpresa();
    empresa.value = dados;
    
    // Preencher formulário
    formulario.nome = dados.nome || '';
    formulario.morada = dados.morada || '';
    formulario.codigo_postal = dados.codigo_postal || '';
    formulario.localidade = dados.localidade || '';
    formulario.numero_contribuinte = dados.numero_contribuinte || '';
    
    formularioAlterado.value = false;
  } catch (error: any) {
    console.error('Erro ao carregar dados da empresa:', error);
    mostrarMensagem('erro', 'Erro ao carregar dados da empresa');
  } finally {
    carregando.value = false;
  }
};

/**
 * Guardar configurações da empresa
 */
const guardarConfiguracao = async () => {
  try {
    carregandoGuardar.value = true;
    erros.value = {};
    
    const dados = await empresaService.updateEmpresa(formulario);
    empresa.value = dados;
    formularioAlterado.value = false;
    
    mostrarMensagem('sucesso', 'Configurações guardadas com sucesso');
  } catch (error: any) {
    console.error('Erro ao guardar configurações:', error);
    
    if (error.response?.status === 422) {
      erros.value = error.response.data.errors || {};
      mostrarMensagem('erro', 'Verifique os dados introduzidos');
    } else {
      mostrarMensagem('erro', 'Erro ao guardar configurações');
    }
  } finally {
    carregandoGuardar.value = false;
  }
};

/**
 * Marcar formulário como alterado
 */
const marcarFormularioAlterado = () => {
  formularioAlterado.value = true;
};

/**
 * Abrir seletor de ficheiros
 */
const abrirSeletorFicheiro = () => {
  fileInput.value?.click();
};

/**
 * Selecionar ficheiro para upload
 */
const selecionarFicheiro = (event: Event) => {
  const input = event.target as HTMLInputElement;
  const file = input.files?.[0];
  
  if (!file) return;
  
  // Validar ficheiro
  const validacao = empresaService.validarImagem(file);
  if (!validacao.valido) {
    mostrarMensagem('erro', validacao.erro!);
    input.value = '';
    return;
  }
  
  ficheiroPrevisto.value = file;
};

/**
 * Confirmar upload do logotipo
 */
const confirmarUpload = async () => {
  if (!ficheiroPrevisto.value) return;
  
  try {
    carregandoLogotipo.value = true;
    
    const resultado = await empresaService.uploadLogotipo(ficheiroPrevisto.value);
    
    // Atualizar dados da empresa
    if (empresa.value) {
      empresa.value.logotipo = resultado.logotipo;
      empresa.value.logotipo_url = resultado.logotipo_url;
    }
    
    ficheiroPrevisto.value = null;
    if (fileInput.value) fileInput.value.value = '';
    
    // Emitir evento para atualizar logo no header
    window.dispatchEvent(new CustomEvent('empresa-logo-atualizado'));
    
    mostrarMensagem('sucesso', 'Logotipo carregado com sucesso');
  } catch (error: any) {
    console.error('Erro ao carregar logotipo:', error);
    
    if (error.response?.status === 422) {
      const errorMsg = error.response.data.errors?.logotipo?.[0] || 'Ficheiro inválido';
      mostrarMensagem('erro', errorMsg);
    } else {
      mostrarMensagem('erro', 'Erro ao carregar logotipo');
    }
  } finally {
    carregandoLogotipo.value = false;
  }
};

/**
 * Cancelar upload
 */
const cancelarUpload = () => {
  ficheiroPrevisto.value = null;
  if (fileInput.value) fileInput.value.value = '';
};

/**
 * Remover logotipo
 */
const removerLogotipo = async () => {
  if (!confirm('Tem a certeza que pretende remover o logotipo?')) return;
  
  try {
    carregandoLogotipo.value = true;
    
    await empresaService.removerLogotipo();
    
    // Atualizar dados da empresa
    if (empresa.value) {
      empresa.value.logotipo = null;
      empresa.value.logotipo_url = null;
    }
    
    // Emitir evento para atualizar logo no header
    window.dispatchEvent(new CustomEvent('empresa-logo-atualizado'));
    
    mostrarMensagem('sucesso', 'Logotipo removido com sucesso');
  } catch (error: any) {
    console.error('Erro ao remover logotipo:', error);
    mostrarMensagem('erro', 'Erro ao remover logotipo');
  } finally {
    carregandoLogotipo.value = false;
  }
};

/**
 * Mostrar mensagem de notificação
 */
const mostrarMensagem = (tipo: 'sucesso' | 'erro' | 'info', texto: string) => {
  mensagem.value = { tipo, texto };
  setTimeout(() => {
    mensagem.value = null;
  }, 5000);
};

/**
 * Formatar tamanho do ficheiro
 */
const formatarTamanhoFicheiro = (bytes: number): string => {
  if (bytes === 0) return '0 B';
  
  const k = 1024;
  const sizes = ['B', 'KB', 'MB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  
  return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
};

// Inicializar
onMounted(() => {
  carregarDados();
});
</script>