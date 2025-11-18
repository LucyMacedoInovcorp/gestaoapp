<script setup lang="ts">
import { computed, type HTMLAttributes } from 'vue'
import { cn } from '@/lib/utils'

export interface AlertTitleProps {
  class?: HTMLAttributes['class']
}

const props = defineProps<AlertTitleProps>()

const classes = computed(() => cn('mb-1 font-medium leading-none tracking-tight', props.class))
</script>

<template>
  <h5 :class="classes">
    <slot />
  </h5>
</template>
