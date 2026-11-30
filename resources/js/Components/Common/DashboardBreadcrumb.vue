<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { ChevronRight, Home } from 'lucide-vue-next'

interface Crumb {
    label: string
    href?: string
}

defineProps<{
    crumbs: Crumb[]
}>()
</script>

<template>
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <Link :href="route('admin.dashboard')" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                    <Home class="w-4 h-4 mr-2" />
                    Dashboard
                </Link>
            </li>
            <li v-for="(crumb, index) in crumbs" :key="index">
                <div class="flex items-center">
                    <ChevronRight class="w-4 h-4 text-gray-400" />
                    <Link v-if="crumb.href" :href="crumb.href" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2 dark:text-gray-400 dark:hover:text-white">
                        {{ crumb.label }}
                    </Link>
                    <span v-else class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">
                        {{ crumb.label }}
                    </span>
                </div>
            </li>
        </ol>
    </nav>
</template>
