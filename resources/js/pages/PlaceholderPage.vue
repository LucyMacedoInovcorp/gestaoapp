<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import Card from '@/components/ui/card/Card.vue'
import CardContent from '@/components/ui/card/CardContent.vue'
import CardDescription from '@/components/ui/card/CardDescription.vue'
import CardHeader from '@/components/ui/card/CardHeader.vue'
import CardTitle from '@/components/ui/card/CardTitle.vue'
import Badge from '@/components/ui/badge/Badge.vue'
import { Building, CreditCard, Settings, Shield, Users } from 'lucide-vue-next'

const route = useRoute()

const pageInfo = computed(() => {
  const routeName = route.name as string
  const config = {
    'financeiro': {
      title: 'Financeiro',
      description: 'Sistema financeiro e de pagamentos',
      icon: CreditCard,
      features: [
        'Contas a Pagar',
        'Contas a Receber',
        'Fluxo de Caixa',
        'Relatórios Financeiros'
      ]
    },
    'bancos': {
      title: 'Bancos',
      description: 'Sistema de contas bancárias',
      icon: Building,
      features: [
        'Contas Bancárias',
        'Movimentos Bancários',
        'Conciliação',
        'Extratos'
      ]
    },
    'documentos': {
      title: 'Documentos',
      description: 'Sistema de documentos',
      icon: Building,
      features: [
        'Faturas',
        'Recibos',
        'Notas de Crédito',
        'Guias de Remessa'
      ]
    },
    'acessos': {
      title: 'Gestão de Acessos',
      description: 'Controle de utilizadores e permissões',
      icon: Shield,
      features: [
        'Utilizadores',
        'Grupos e Permissões',
        'Logs de Acesso',
        'Políticas de Segurança'
      ]
    },
    'utilizadores': {
      title: 'Utilizadores',
      description: 'Gestão de utilizadores do sistema',
      icon: Users,
      features: [
        'Criar Utilizadores',
        'Definir Perfis',
        'Gerir Permissões',
        'Ativação/Desativação'
      ]
    },
    'configuracoes': {
      title: 'Configurações',
      description: 'Configurações do sistema',
      icon: Settings,
      features: [
        'Parâmetros Gerais',
        'Configurações Fiscais',
        'Backup e Restore',
        'Integrações'
      ]
    },
    'empresa': {
      title: 'Empresa',
      description: 'Dados da empresa',
      icon: Building,
      features: [
        'Dados Gerais',
        'Configurações Fiscais',
        'Logótipos',
        'Certificados'
      ]
    }
  }

  return config[routeName as keyof typeof config] || {
    title: 'Página',
    description: 'Funcionalidade em desenvolvimento',
    icon: Building,
    features: []
  }
})
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center space-x-4">
      <div class="rounded-lg bg-primary/10 p-3">
        <component :is="pageInfo.icon" class="h-8 w-8 text-primary" />
      </div>
      <div>
        <h1 class="text-3xl font-bold tracking-tight">{{ pageInfo.title }}</h1>
        <p class="text-muted-foreground">{{ pageInfo.description }}</p>
      </div>
    </div>

    <Card>
      <CardHeader>
        <CardTitle class="flex items-center gap-2">
          🚧 Em Desenvolvimento
          <Badge variant="secondary">Brevemente</Badge>
        </CardTitle>
        <CardDescription>
          Esta funcionalidade está a ser desenvolvida e estará disponível em breve.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <div class="space-y-4">
          <div>
            <h4 class="text-sm font-medium mb-2">Funcionalidades Planeadas:</h4>
            <ul class="space-y-2">
              <li v-for="feature in pageInfo.features" :key="feature" 
                  class="flex items-center gap-2 text-sm text-muted-foreground">
                <div class="w-1.5 h-1.5 bg-primary rounded-full"></div>
                {{ feature }}
              </li>
            </ul>
          </div>
          
          <div class="pt-4 border-t">
            <p class="text-sm text-muted-foreground">
              Para mais informações sobre o desenvolvimento desta funcionalidade, 
              contacte a equipa de desenvolvimento.
            </p>
          </div>
        </div>
      </CardContent>
    </Card>

    <!-- Card de Status do Desenvolvimento -->
    <div class="grid gap-4 md:grid-cols-2">
      <Card>
        <CardHeader class="pb-3">
          <CardTitle class="text-base">Status do Projeto</CardTitle>
        </CardHeader>
        <CardContent>
          <div class="space-y-2 text-sm">
            <div class="flex justify-between">
              <span class="text-muted-foreground">Progresso Geral</span>
              <span class="font-medium">45%</span>
            </div>
            <div class="w-full bg-secondary rounded-full h-2">
              <div class="bg-primary h-2 rounded-full w-[45%]"></div>
            </div>
          </div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="pb-3">
          <CardTitle class="text-base">Próximas Entregas</CardTitle>
        </CardHeader>
        <CardContent>
          <div class="space-y-2 text-sm">
            <div class="flex items-center gap-2">
              <Badge variant="outline" class="text-xs">Q1 2025</Badge>
              <span class="text-muted-foreground">Funcionalidades básicas</span>
            </div>
            <div class="flex items-center gap-2">
              <Badge variant="outline" class="text-xs">Q2 2025</Badge>
              <span class="text-muted-foreground">Relatórios avançados</span>
            </div>
          </div>
        </CardContent>
      </Card>
    </div>
  </div>
</template>