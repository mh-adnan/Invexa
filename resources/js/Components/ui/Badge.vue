<script setup lang="ts">
import { type HTMLAttributes, computed } from 'vue'

const props = defineProps<{
  variant?: 'default' | 'secondary' | 'destructive' | 'outline' | 'warning' | 'success' | 'info'
  class?: HTMLAttributes['class']
}>()

const variantClasses = {
  default: 'border-transparent bg-primary text-primary-foreground hover:bg-primary/80',
  secondary: 'border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80',
  destructive: 'border-transparent bg-destructive text-destructive-foreground hover:bg-destructive/80',
  outline: 'text-foreground',
  warning: 'border-transparent bg-yellow-500 text-white hover:bg-yellow-600',
  success: 'border-transparent bg-green-500 text-white hover:bg-green-600',
  info: 'border-transparent bg-blue-500 text-white hover:bg-blue-600',
}

const computedClass = computed(() => {
  return [
    'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2',
    variantClasses[props.variant || 'default'],
    props.class,
  ].join(' ')
})
</script>

<template>
  <div :class="computedClass">
    <slot />
  </div>
</template>
