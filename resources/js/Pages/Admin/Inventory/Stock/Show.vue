<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as stockIndex } from '@/actions/App/Http/Controllers/Admin/Inventory/StockController'
import { Package, Warehouse, ArrowLeft, TrendingUp, TrendingDown, ArrowRight } from 'lucide-vue-next'

interface Movement {
    id: number
    type: string
    quantity: string
    balance_before: string
    balance_after: string
    notes: string | null
    created_at: string
    warehouse: { name: string }
    created_by: { name: string } | null
}

interface Product {
    id: number
    name: string
    sku: string
    category: { name: string } | null
    unit: { short_name: string } | null
}

interface StockWarehouse {
    id: number
    quantity: string
    reserved_quantity: string
    available_quantity: string
    warehouse: { id: number; name: string }
}

const props = defineProps<{
    product: Product
    stockSummary: {
        total_quantity: number
        total_reserved: number
        total_available: number
        warehouses: StockWarehouse[]
    }
    movements: Movement[]
}>()

const getMovementTypeLabel = (type: string) => {
    const labels: Record<string, string> = {
        in: 'Stock In',
        out: 'Stock Out',
        adjustment: 'Adjustment',
        transfer_in: 'Transfer In',
        transfer_out: 'Transfer Out',
        opening: 'Opening Stock',
        return: 'Return',
    }
    return labels[type] || type
}

const getMovementTypeColor = (type: string) => {
    const colors: Record<string, string> = {
        in: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        out: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
        adjustment: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
        transfer_in: 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
        transfer_out: 'bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-300',
        opening: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
        return: 'bg-orange-100 text-orange-700 dark:bg-orange-900 dark:text-orange-300',
    }
    return colors[type] || 'bg-gray-100 text-gray-700'
}

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' })
</script>

<template>
    <AdminLayout>
        <Head :title="`Stock - ${product.name}`" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="stockIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-xl flex items-center justify-center">
                        <Package class="w-6 h-6 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ product.name }}</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ product.sku }} • {{ product.category?.name || 'Uncategorized' }}</p>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Stock</p>
                        <Package class="w-5 h-5 text-blue-500" />
                    </div>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                        {{ stockSummary.total_quantity.toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                        <span class="text-sm font-normal text-gray-500">{{ product.unit?.short_name }}</span>
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Reserved</p>
                        <TrendingDown class="w-5 h-5 text-yellow-500" />
                    </div>
                    <p class="mt-2 text-3xl font-bold text-yellow-600 dark:text-yellow-400">
                        {{ stockSummary.total_reserved.toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Available</p>
                        <TrendingUp class="w-5 h-5 text-green-500" />
                    </div>
                    <p class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">
                        {{ stockSummary.total_available.toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                    </p>
                </div>
            </div>

            <!-- Stock by Warehouse -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Stock by Warehouse</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="stock in stockSummary.warehouses" :key="stock.id"
                        class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <div class="flex items-center gap-2 mb-3">
                            <Warehouse class="w-5 h-5 text-gray-400" />
                            <span class="font-medium text-gray-900 dark:text-white">{{ stock.warehouse.name }}</span>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Quantity</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ parseFloat(stock.quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Reserved</span>
                                <span class="text-yellow-600 dark:text-yellow-400">{{ parseFloat(stock.reserved_quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Available</span>
                                <span class="font-medium text-green-600 dark:text-green-400">{{ parseFloat(stock.available_quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-if="stockSummary.warehouses.length === 0" class="col-span-full text-center py-8 text-gray-500 dark:text-gray-400">
                        No stock in any warehouse
                    </div>
                </div>
            </div>

            <!-- Recent Movements -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Stock Movements</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Warehouse</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Quantity</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Balance</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="movement in movements" :key="movement.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                    {{ formatDate(movement.created_at) }}
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="getMovementTypeColor(movement.type)" class="px-2 py-1 text-xs font-medium rounded-full">
                                        {{ getMovementTypeLabel(movement.type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                    {{ movement.warehouse.name }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span :class="parseFloat(movement.quantity) >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'" class="font-medium">
                                        {{ parseFloat(movement.quantity) >= 0 ? '+' : '' }}{{ parseFloat(movement.quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span>{{ parseFloat(movement.balance_before).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</span>
                                        <ArrowRight class="w-4 h-4" />
                                        <span class="font-medium text-gray-900 dark:text-white">{{ parseFloat(movement.balance_after).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 max-w-xs truncate">
                                    {{ movement.notes || '-' }}
                                </td>
                            </tr>
                            <tr v-if="movements.length === 0">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    No stock movements recorded
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
