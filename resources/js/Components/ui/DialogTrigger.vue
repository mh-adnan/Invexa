<script setup lang="ts">
import { inject } from 'vue'
const { toggle } = inject<any>('dialog')
</script>
<template>
  <div @click="toggle" class="inline-block cursor-pointer">
    <slot />
  </div>
</template>
