<script setup lang="ts">
import { inject } from 'vue'
import type { HTMLAttributes } from 'vue'
import { cn } from '@/lib/utils'

const props = defineProps<{
  class?: HTMLAttributes['class']
  position?: 'popper' | 'item-aligned'
}>()

const { open } = inject<any>('select')
</script>

<template>
  <div
    v-if="open"
    :class="cn(
      'absolute z-50 min-w-[8rem] overflow-hidden rounded-md border bg-popover text-popover-foreground shadow-md animate-in fade-in-0 zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 top-[calc(100%+4px)] w-full',
      position === 'popper' && 'translate-y-1',
      props.class
    )"
  >
    <div class="h-full w-full p-1 overflow-auto max-h-96">
      <slot />
    </div>
  </div>
</template>
