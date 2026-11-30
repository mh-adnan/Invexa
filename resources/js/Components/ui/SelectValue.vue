<script setup lang="ts">
import { inject } from 'vue'

const props = defineProps<{
  placeholder?: string
}>()

const { selectedLabel, value } = inject<any>('select')
</script>

<template>
  <span class="block truncate">
    <template v-if="selectedLabel">{{ selectedLabel }}</template>
    <template v-else-if="value">{{ value }}</template>
    <template v-else>{{ placeholder }}</template>
  </span>
</template>
