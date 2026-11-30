<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as batchesIndex, show as showBatch } from '@/actions/App/Http/Controllers/Admin/Inventory/BatchController'
import { ArrowLeft, AlertTriangle, Package, Warehouse, Calendar, Clock } from 'lucide-vue-next'

interface Batch {
    id: number
    batch_number: string
    quantity: string
    available_quantity: string
    expiry_date: string
    days_until_expiry: number
    product: { id: number; name: string; sku: string }
    warehouse: { id: number; name: string }
}

const props = defineProps<{
    batches: Batch[]
    expiredBatches: Batch[]
    days: number
}>()

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
</script>

<template>
    <AdminLayout>
        <Head title="Expiry Alerts" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="batchesIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900 rounded-xl flex items-center justify-center">
                        <AlertTriangle class="w-6 h-6 text-yellow-600 dark:text-yellow-400" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Expiry Alerts</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Batches expiring within {{ days }} days</p>
                    </div>
                </div>
            </div>

            <!-- Expired Batches -->
            <div v-if="expiredBatches.length > 0" class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl">
                <div class="px-6 py-4 border-b border-red-200 dark:border-red-800">
                    <h2 class="text-lg font-semibold text-red-700 dark:text-red-300 flex items-center gap-2">
                        <AlertTriangle class="w-5 h-5" />
                        Expired Batches ({{ expiredBatches.length }})
                    </h2>
                </div>
                <div class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <Link v-for="batch in expiredBatches" :key="batch.id" :href="showBatch({ batch: batch.id })"
                        class="bg-white dark:bg-gray-800 rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex items-center gap-3 mb-3">
                            <Package class="w-5 h-5 text-gray-400" />
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ batch.product.name }}</p>
                                <p class="text-xs text-gray-500">{{ batch.batch_number }}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-1 text-gray-500">
                                <Warehouse class="w-4 h-4" />
                                {{ batch.warehouse.name }}
                            </div>
                            <div class="text-red-600 dark:text-red-400 font-medium">
                                Expired {{ formatDate(batch.expiry_date) }}
                            </div>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Expiring Soon Batches -->
            <div v-if="batches.length > 0" class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl">
                <div class="px-6 py-4 border-b border-yellow-200 dark:border-yellow-800">
                    <h2 class="text-lg font-semibold text-yellow-700 dark:text-yellow-300 flex items-center gap-2">
                        <Clock class="w-5 h-5" />
                        Expiring Soon ({{ batches.length }})
                    </h2>
                </div>
                <div class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <Link v-for="batch in batches" :key="batch.id" :href="showBatch({ batch: batch.id })"
                        class="bg-white dark:bg-gray-800 rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex items-center gap-3 mb-3">
                            <Package class="w-5 h-5 text-gray-400" />
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ batch.product.name }}</p>
                                <p class="text-xs text-gray-500">{{ batch.batch_number }}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-1 text-gray-500">
                                <Warehouse class="w-4 h-4" />
                                {{ batch.warehouse.name }}
                            </div>
                            <div class="flex items-center gap-1 text-yellow-600 dark:text-yellow-400 font-medium">
                                <Calendar class="w-4 h-4" />
                                {{ batch.days_until_expiry }} days
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-yellow-500 h-2 rounded-full" :style="{ width: `${Math.max(5, 100 - (batch.days_until_expiry / days) * 100)}%` }"></div>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="batches.length === 0 && expiredBatches.length === 0"
                class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center">
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <Package class="w-8 h-8 text-green-600 dark:text-green-400" />
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Expiry Alerts</h3>
                <p class="text-gray-500 dark:text-gray-400">All batches are within safe expiry limits.</p>
            </div>
        </div>
    </AdminLayout>
</template>
