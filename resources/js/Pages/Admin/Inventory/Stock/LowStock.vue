<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as stockIndex } from '@/actions/App/Http/Controllers/Admin/Inventory/StockController'
import { show as showStock } from '@/actions/App/Http/Controllers/Admin/Inventory/StockController'
import { Package, AlertTriangle, Warehouse, ArrowLeft } from 'lucide-vue-next'

interface LowStockItem {
    id: number
    quantity: string
    available_quantity: string
    product: {
        id: number
        name: string
        sku: string
        min_stock_level: string
        category: { name: string } | null
        unit: { short_name: string } | null
    }
    warehouse: { id: number; name: string }
}

const props = defineProps<{
    items: LowStockItem[]
}>()
</script>

<template>
    <AdminLayout>
        <Head title="Low Stock Alert" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="stockIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-xl flex items-center justify-center">
                        <AlertTriangle class="w-6 h-6 text-red-600 dark:text-red-400" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Low Stock Alert</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ items.length }} product(s) below minimum stock level</p>
                    </div>
                </div>
            </div>

            <!-- Alert Banner -->
            <div v-if="items.length > 0" class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <AlertTriangle class="w-5 h-5 text-red-600 dark:text-red-400" />
                    <p class="text-red-700 dark:text-red-300">
                        The following products have fallen below their minimum stock levels and may need reordering.
                    </p>
                </div>
            </div>

            <!-- Low Stock Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="item in items" :key="item.id"
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 border-l-4 border-red-500">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center flex-shrink-0">
                            <Package class="w-5 h-5 text-red-600 dark:text-red-400" />
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-medium text-gray-900 dark:text-white truncate">{{ item.product.name }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ item.product.sku }}</p>
                            <div class="flex items-center gap-2 mt-1 text-xs text-gray-500 dark:text-gray-400">
                                <Warehouse class="w-3 h-3" />
                                {{ item.warehouse.name }}
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Current</p>
                            <p class="text-lg font-bold text-red-600 dark:text-red-400">{{ parseFloat(item.quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Available</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ parseFloat(item.available_quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Min Level</p>
                            <p class="text-lg font-bold text-gray-500 dark:text-gray-400">{{ parseFloat(item.product.min_stock_level).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <Link :href="showStock({ product: item.product.id })"
                            class="block w-full text-center px-4 py-2 text-sm font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/40 rounded-lg transition">
                            View Stock Details
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="items.length === 0" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center">
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <Package class="w-8 h-8 text-green-600 dark:text-green-400" />
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">All Stock Levels OK</h3>
                <p class="text-gray-500 dark:text-gray-400">No products are currently below their minimum stock level.</p>
            </div>
        </div>
    </AdminLayout>
</template>
