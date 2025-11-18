<template>
  <div class="p-6 space-y-6">
    <!-- Header -->
    <div>
      <h1 class="text-3xl font-bold tracking-tight">Configurações de Segurança</h1>
      <p class="text-gray-600">Gerencie as configurações de segurança da sua conta</p>
    </div>

    <!-- Autenticação em Dois Fatores -->
    <TwoFactorSettings />
  </div>
</template>

<script setup lang="ts">
import TwoFactorSettings from '@/components/TwoFactorSettings.vue';
</script>
