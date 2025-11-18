<script setup lang="ts">
import { computed, type HTMLAttributes } from 'vue'
import { cn } from '@/lib/utils'

export interface AlertDescriptionProps {
  class?: HTMLAttributes['class']
}

const props = defineProps<AlertDescriptionProps>()

const classes = computed(() => cn('text-sm [&_p]:leading-relaxed', props.class))
</script>

<template>
  <div :class="classes">
    <slot />
  </div>
</template>
