<script setup lang="ts">
import { type ButtonHTMLAttributes, type HTMLAttributes, computed } from 'vue'
import { Link } from '@inertiajs/vue3'

interface Props {
  variant?: 'default' | 'destructive' | 'outline' | 'secondary' | 'ghost' | 'link'
  size?: 'default' | 'sm' | 'lg' | 'icon'
  as?: string
  asChild?: boolean
  class?: HTMLAttributes['class']
  href?: string
}

const props = withDefaults(defineProps<Props>(), {
  variant: 'default',
  size: 'default',
  asChild: false,
})

const getVariantClass = (variant: string) => {
    switch (variant) {
        case 'destructive': return 'bg-destructive text-destructive-foreground hover:bg-destructive/90 shadow-red-500/20 shadow-lg'
        case 'outline': return 'border border-input bg-background hover:bg-accent hover:text-accent-foreground'
        case 'secondary': return 'bg-secondary text-secondary-foreground hover:bg-secondary/80'
        case 'ghost': return 'hover:bg-accent hover:text-accent-foreground shadow-none'
        case 'link': return 'text-primary underline-offset-4 hover:underline shadow-none'
        default: return 'bg-brand-600 text-white hover:bg-brand-700 shadow-brand-600/20 shadow-xl'
    }
}

const getSizeClass = (size: string) => {
    switch (size) {
        case 'sm': return 'h-8 px-3 text-xs'
        case 'lg': return 'h-12 px-8 text-base'
        case 'icon': return 'h-10 w-10 p-0 flex items-center justify-center'
        default: return 'h-10 px-6 py-2'
    }
}

const computedClass = computed(() => {
    return [
        'inline-flex items-center justify-center whitespace-nowrap rounded-2xl text-sm font-bold ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 active:scale-95 shadow-sm',
        getVariantClass(props.variant),
        getSizeClass(props.size),
        props.class
    ].join(' ')
})
</script>

<template>
  <component
    :is="asChild || href ? (href ? Link : 'slot') : 'button'"
    :class="computedClass"
    :href="href"
    v-bind="$attrs"
  >
    <slot />
  </component>
</template>
