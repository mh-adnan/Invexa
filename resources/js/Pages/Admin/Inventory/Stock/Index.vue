<script setup lang="ts">
import { Head, router, usePage, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as stockIndex } from '@/actions/App/Http/Controllers/Admin/Inventory/StockController'
import { show as showStock } from '@/actions/App/Http/Controllers/Admin/Inventory/StockController'
import { Package, Search, AlertTriangle, Warehouse, Filter } from 'lucide-vue-next'
import { ref, watch } from 'vue'

interface Stock {
    id: number
    quantity: string
    reserved_quantity: string
    available_quantity: string
    product: {
        id: number
        name: string
        sku: string
        min_stock_level: string | null
        primary_image?: { url: string }
    }
    warehouse: {
        id: number
        name: string
    }
}

interface Warehouse {
    id: number
    name: string
}

const props = defineProps<{
    stocks: { data: Stock[]; links: any[]; current_page: number; last_page: number }
    warehouses: Warehouse[]
    filters: { search?: string; warehouse_id?: number; low_stock?: boolean }
}>()

const search = ref(props.filters.search || '')
const warehouseId = ref(props.filters.warehouse_id || '')
const lowStock = ref(props.filters.low_stock || false)

const applyFilters = () => {
    router.get(stockIndex(), {
        search: search.value || undefined,
        warehouse_id: warehouseId.value || undefined,
        low_stock: lowStock.value || undefined,
    }, { preserveState: true })
}

watch([search, warehouseId, lowStock], () => {
    applyFilters()
}, { debounce: 300 } as any)

const isLowStock = (stock: Stock) => {
    if (!stock.product.min_stock_level) return false
    return parseFloat(stock.quantity) <= parseFloat(stock.product.min_stock_level)
}
</script>

<template>
    <AdminLayout>
        <Head title="Stock Levels" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Stock Levels</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Monitor stock across all warehouses</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[300px] relative">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Search products..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                </div>
                <SearchableSelect
                    v-model="warehouseId"
                    :options="[{ id: '', name: 'All Warehouses' }, ...warehouses]"
                    :placeholder="__('Select Warehouse')"
                    class="w-full md:w-[200px]"
                />
                <label class="flex items-center gap-2 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700">
                    <input v-model="lowStock" type="checkbox" class="w-4 h-4 text-red-600 rounded" />
                    <AlertTriangle class="w-4 h-4 text-red-500" />
                    <span class="text-sm text-gray-700 dark:text-gray-300">Low Stock Only</span>
                </label>
            </div>

            <!-- Stock Table -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Warehouse</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Quantity</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Reserved</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Available</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="stock in stocks.data" :key="stock.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center overflow-hidden">
                                        <img v-if="stock.product.primary_image" :src="stock.product.primary_image.url" :alt="stock.product.name" class="w-full h-full object-cover">
                                        <Package v-else class="w-5 h-5 text-blue-600 dark:text-blue-400" />
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white">{{ stock.product.name }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ stock.product.sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <Warehouse class="w-4 h-4 text-gray-400" />
                                    <span class="text-gray-900 dark:text-white">{{ stock.warehouse.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-gray-900 dark:text-white">
                                {{ parseFloat(stock.quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                            </td>
                            <td class="px-6 py-4 text-right text-gray-500 dark:text-gray-400">
                                {{ parseFloat(stock.reserved_quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-green-600 dark:text-green-400">
                                {{ parseFloat(stock.available_quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span v-if="isLowStock(stock)" class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300 rounded-full">
                                    <AlertTriangle class="w-3 h-3" />
                                    Low Stock
                                </span>
                                <span v-else class="inline-flex px-2 py-1 text-xs font-medium bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 rounded-full">
                                    OK
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <Link :href="showStock({ product: stock.product.id })" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                                    View Details
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="stocks.data.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No stock records found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="stocks.last_page > 1" class="flex justify-center gap-2">
                <Link v-for="link in stocks.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>
    </AdminLayout>
</template>
