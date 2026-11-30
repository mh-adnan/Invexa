<script setup lang="ts">
import { provide, ref, watch } from 'vue'

const props = defineProps<{
  open?: boolean
  defaultOpen?: boolean
}>()

const emits = defineEmits<{
  (e: 'update:open', value: boolean): void
}>()

const open = ref(props.open || props.defaultOpen || false)

watch(() => props.open, (val) => {
    if (val !== undefined) open.value = val
})

watch(open, (val) => {
    emits('update:open', val)
})

provide('dialog', {
    open,
    toggle: () => open.value = !open.value,
    close: () => open.value = false,
    setOpen: (val: boolean) => open.value = val
})
</script>
<template><slot/></template>
