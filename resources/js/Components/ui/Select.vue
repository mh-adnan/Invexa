<script setup lang="ts">
import { provide, ref, watch, toRef } from 'vue'
import { onClickOutside } from '@vueuse/core'

const props = defineProps<{
  modelValue?: string | number | null
  defaultValue?: string | number | null
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', payload: string | number | null): void
}>()

const open = ref(false)
const value = ref(props.modelValue !== undefined ? props.modelValue : props.defaultValue)
const selectedLabel = ref<string>('')
const items = ref(new Map<string | number, string>())
const containerRef = ref<HTMLElement | null>(null)

// Watch props.modelValue updates
watch(() => props.modelValue, (val) => {
    if (val !== undefined) {
        value.value = val
        updateLabel()
    }
})

const updateLabel = () => {
    if (value.value !== null && value.value !== undefined && items.value.has(value.value)) {
        selectedLabel.value = items.value.get(value.value) || ''
    }
}

const registerItem = (val: string | number, label: string) => {
    items.value.set(val, label)
    // Check equality with loose comparison for number vs string issues
    if (String(val) === String(value.value)) {
        selectedLabel.value = label
    }
}

provide('select', {
  value,
  open,
  toggle: () => open.value = !open.value,
  close: () => open.value = false,
  select: (val: string | number, label: string) => {
      value.value = val
      selectedLabel.value = label
      open.value = false
      emit('update:modelValue', val)
  },
  selectedLabel,
  registerItem
})

onClickOutside(containerRef, () => {
    open.value = false
})
</script>

<template>
  <div ref="containerRef" class="relative block w-full">
    <slot />
  </div>
</template>
