<template>
  <div class="p-4">
    <h2>Teste do Select de Grupos de Permissões</h2>
    
    <div class="mt-4">
      <label>Grupos carregados: {{ gruposPermissoes.length }}</label>
      <pre>{{ JSON.stringify(gruposPermissoes, null, 2) }}</pre>
    </div>
    
    <div class="mt-4">
      <Label>Teste do Select</Label>
      <Select v-model="selectedGroup">
        <SelectTrigger>
          <SelectValue placeholder="Selecionar grupo" />
        </SelectTrigger>
        <SelectContent>
          <SelectItem value="">Sem grupo</SelectItem>
          <SelectItem 
            v-for="grupo in gruposPermissoes" 
            :key="`test-${grupo.id}`"
            :value="grupo.id.toString()"
          >
            {{ grupo.nome }}
          </SelectItem>
        </SelectContent>
      </Select>
      
      <div class="mt-2">
        Selecionado: {{ selectedGroup }}
      </div>
    </div>
    
    <Button @click="carregarGrupos" class="mt-4">
      Recarregar Grupos
    </Button>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { utilizadoresService } from '@/services/utilizadoresService';

const gruposPermissoes = ref<Array<{ id: number; nome: string }>>([]);
const selectedGroup = ref('');

const carregarGrupos = async () => {
  try {
    console.log('Iniciando carregamento dos grupos...');
    const grupos = await utilizadoresService.obterGruposPermissoes();
    console.log('Grupos recebidos:', grupos);
    gruposPermissoes.value = grupos || [];
    console.log('Grupos definidos no estado:', gruposPermissoes.value);
  } catch (error) {
    console.error('Erro ao carregar grupos:', error);
    gruposPermissoes.value = [];
  }
};

onMounted(() => {
  carregarGrupos();
});
</script>