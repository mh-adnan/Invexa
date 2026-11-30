<script setup lang="ts">
import { inject, onMounted, ref, computed } from 'vue'
import type { HTMLAttributes } from 'vue'
import { cn } from '@/lib/utils'
import { Check } from 'lucide-vue-next'

const props = defineProps<{
  value: string | number
  class?: HTMLAttributes['class']
}>()

const { select, value: selectedValue, registerItem } = inject<any>('select')
const el = ref<HTMLElement | null>(null)

onMounted(() => {
    if (el.value) {
        // Register using text content as label
        registerItem(props.value, el.value.textContent?.trim() || String(props.value))
    }
})

const isSelected = computed(() => String(selectedValue.value) === String(props.value))

const handleClick = () => {
    select(props.value, el.value?.textContent?.trim() || String(props.value))
}
</script>

<template>
  <div
    ref="el"
    @click="handleClick"
    :class="cn(
      'relative flex w-full cursor-default select-none items-center rounded-sm py-1.5 pl-8 pr-2 text-sm outline-none focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50 hover:bg-accent hover:text-accent-foreground cursor-pointer',
      props.class
    )"
  >
    <span class="absolute left-2 flex h-3.5 w-3.5 items-center justify-center">
      <Check v-if="isSelected" class="h-4 w-4" />
    </span>
    <slot />
  </div>
</template>
